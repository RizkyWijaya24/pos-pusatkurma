<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\PurchasePayment;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\StockLocation;
use App\Models\StockAdjustmentLog;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PurchaseController extends Controller
{
    /**
     * Display a listing of purchases, accounts payable, and stock receipt form.
     */
    public function index(Request $request)
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        // Query Purchases
        $query = Purchase::with(['supplier', 'location', 'creator', 'items.product', 'payments']);

        // Filter by Date
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('purchase_date', [$request->start_date, $request->end_date]);
        }

        // Filter by Supplier
        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        // Filter by Payment Status
        if ($request->filled('status')) {
            if ($request->status === 'debt') {
                $query->whereIn('payment_status', ['unpaid', 'partial']);
            } else {
                $query->where('payment_status', $request->status);
            }
        }

        // Filter by Location
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        $purchases = $query->latest('purchase_date')->latest('id')->paginate(15)->withQueryString();

        // Outstanding Payables (Buku Utang Supplier)
        $payables = Purchase::with(['supplier', 'location', 'payments'])
            ->whereIn('payment_status', ['unpaid', 'partial'])
            ->whereRaw('total_amount > paid_amount')
            ->orderBy('due_date', 'asc')
            ->get();

        // Summary Stats — gunakan DB aggregation, bukan PHP collection sum/count
        $monthlyStats   = Purchase::whereBetween('purchase_date', [$startOfMonth, $endOfMonth])
            ->selectRaw('SUM(total_amount) as total, COUNT(id) as cnt')
            ->first();
        $monthlyTotal   = (int) ($monthlyStats->total ?? 0);
        $monthlyCount   = (int) ($monthlyStats->cnt ?? 0);

        $totalOutstandingDebt = $payables->sum(fn($p) => $p->remaining_debt);
        $overdueCount         = $payables->filter(fn($p) => $p->is_overdue)->count();

        // Customer Receivables Stats — select hanya kolom yang diperlukan
        $activeReceivables = Transaction::where('transaction_type', 'wholesale')
            ->where('payment_method', 'Piutang / Tempo')
            ->where('payment_status', 'unpaid')
            ->select('id', 'total_price', 'customer_name')
            ->with(['installments:id,transaction_id,amount'])
            ->get();

        $totalReceivablesAmount = $activeReceivables->sum(function ($trx) {
            return max(0, $trx->total_price - $trx->installments->sum('amount'));
        });
        $receivablesCustomerCount = $activeReceivables->groupBy(function ($item) {
            return strtolower(trim($item->customer_name));
        })->count();
        $receivablesInvoicesCount = $activeReceivables->count();

        // Master Data for Form — di-cache 10 menit (data jarang berubah)
        $suppliers = Cache::remember('active_suppliers_list', 600,
            fn() => Supplier::where('is_active', true)->orderBy('name')->get()
        );
        $locations = Cache::remember('active_locations_list', 600,
            fn() => StockLocation::where('is_active', true)->orderBy('name')->get()
        );
        $products = Cache::remember('active_products_purchase_form_v2', 300,
            fn() => Product::where(function ($q) {
                    $q->where('is_active', true)
                      ->orWhere(function ($sub) {
                          $sub->where('is_active', false)
                              ->where('selling_price', '<=', 0);
                      });
                })
                ->select('id', 'sku', 'name', 'category', 'cost_price', 'selling_price', 'price_unit', 'stock', 'is_active')
                ->orderBy('name')
                ->get()
        );
        $ownerWhatsapp = \App\Models\Setting::get('owner_whatsapp', '');
        $categories = \App\Models\Category::pluck('name')
            ->merge(Product::distinct()->whereNotNull('category')->pluck('category'))
            ->filter(fn($c) => !empty(trim($c)))
            ->map(fn($c) => trim($c))
            ->unique()
            ->sort()
            ->values();

        return view('admin.purchases.index', compact(
            'purchases',
            'payables',
            'suppliers',
            'locations',
            'products',
            'categories',
            'ownerWhatsapp',
            'monthlyTotal',
            'monthlyCount',
            'totalOutstandingDebt',
            'overdueCount',
            'totalReceivablesAmount',
            'receivablesCustomerCount',
            'receivablesInvoicesCount'
        ));
    }

    /**
     * Store a newly created incoming purchase order & increase stock.
     */
    public function store(Request $request)
    {
        if ($request->has('is_tempo')) {
            $request->merge([
                'is_tempo' => filter_var($request->is_tempo, FILTER_VALIDATE_BOOLEAN),
            ]);
        }

        $validated = $request->validate([
            'supplier_name'   => 'required|string|max:255',
            'supplier_phone'  => 'nullable|string|max:50',
            'invoice_number'  => 'nullable|string|max:100',
            'location_id'     => 'required|exists:stock_locations,id',
            'purchase_date'   => 'required|date',
            'payment_method'  => 'required|string|max:50',
            'is_tempo'        => 'nullable|boolean',
            'skip_stock_increment' => 'nullable|boolean',
            'due_date'        => 'nullable|required_if:is_tempo,true,1|date',
            'initial_deposit' => 'nullable|numeric|min:0',
            'notes'           => 'nullable|string|max:1000',
            'items'           => 'required|array|min:1',
            'items.*.product_id'          => 'required|exists:products,id',
            'items.*.quantity'            => 'required|numeric|min:0.001',
            'items.*.unit'                => 'required|string|max:50',
            'items.*.unit_cost'           => 'required|numeric|min:0',
            'items.*.update_product_cost' => 'nullable|boolean',
            'items.*.expired_date'        => 'nullable|date',
        ]);

        $skipStock = $request->boolean('skip_stock_increment');

        DB::beginTransaction();
        try {
            // 1. Find or create supplier
            $supplier = null;
            if (!empty($validated['supplier_name'])) {
                $supplier = Supplier::firstOrCreate(
                    ['name' => trim($validated['supplier_name'])],
                    ['phone' => $validated['supplier_phone'] ?? null]
                );
            }

            // 2. Generate unique purchase code
            $datePrefix = Carbon::parse($validated['purchase_date'])->format('Ymd');
            $randomSuffix = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
            $purchaseCode = "PO-{$datePrefix}-{$randomSuffix}";

            // 3. Calculate total amount
            $totalAmount = 0;
            $itemsSummaryArray = [];

            foreach ($validated['items'] as $itemData) {
                $subtotal = round((float) $itemData['quantity'] * (float) $itemData['unit_cost'], 2);
                $totalAmount += $subtotal;

                $prod = Product::find($itemData['product_id']);
                $pName = $prod ? $prod->name : 'Produk';
                $formattedQty = round($itemData['quantity'], 2) == round($itemData['quantity']) 
                    ? (int)$itemData['quantity'] 
                    : number_format($itemData['quantity'], 2, ',', '.');
                $itemsSummaryArray[] = "{$pName} ({$formattedQty} {$itemData['unit']} @ Rp " . number_format($itemData['unit_cost'], 0, ',', '.') . ")";
            }

            // 4. Determine payment amounts & status
            $isTempo = !empty($validated['is_tempo']);
            $initialDeposit = floatval($validated['initial_deposit'] ?? 0);

            if (!$isTempo) {
                $paidAmount = $totalAmount;
                $paymentStatus = 'paid';
                $dueDate = null;
            } else {
                $paidAmount = min($totalAmount, $initialDeposit);
                $paymentStatus = ($paidAmount >= $totalAmount) ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');
                $dueDate = $validated['due_date'];
            }

            $notes = $validated['notes'] ?? null;
            if ($skipStock) {
                $notes = ($notes ? $notes . ' ' : '') . '[Stok Sudah Didata / Masuk Sebelumnya]';
            }

            // 5. Create Purchase record
            $purchase = Purchase::create([
                'purchase_code'  => $purchaseCode,
                'invoice_number' => $validated['invoice_number'] ?? null,
                'supplier_id'    => $supplier ? $supplier->id : null,
                'supplier_name'  => trim($validated['supplier_name']),
                'supplier_phone' => $validated['supplier_phone'] ?? ($supplier ? $supplier->phone : null),
                'location_id'    => $validated['location_id'],
                'created_by'     => auth()->id(),
                'purchase_date'  => $validated['purchase_date'],
                'items_summary'  => implode(', ', $itemsSummaryArray),
                'total_amount'   => $totalAmount,
                'paid_amount'    => $paidAmount,
                'payment_method' => $validated['payment_method'],
                'payment_status' => $paymentStatus,
                'due_date'       => $dueDate,
                'notes'          => $notes,
            ]);

            $hasExpiredCol = \Illuminate\Support\Facades\Schema::hasColumn('purchase_items', 'expired_date');

            // 6. Create Purchase Items & update stocks
            foreach ($validated['items'] as $itemData) {
                $prod = Product::find($itemData['product_id']);
                $subtotal = round((float) $itemData['quantity'] * (float) $itemData['unit_cost'], 2);
                $shouldUpdateCost = !isset($itemData['update_product_cost']) || (bool) $itemData['update_product_cost'];

                $itemAttrs = [
                    'purchase_id'         => $purchase->id,
                    'product_id'          => $prod->id,
                    'product_name'        => $prod->name,
                    'quantity'            => $itemData['quantity'],
                    'unit'                => $itemData['unit'],
                    'unit_cost'           => $itemData['unit_cost'],
                    'subtotal'            => $subtotal,
                    'update_product_cost' => $shouldUpdateCost,
                ];
                if ($hasExpiredCol) {
                    $itemAttrs['expired_date'] = !empty($itemData['expired_date']) ? $itemData['expired_date'] : null;
                }
                PurchaseItem::create($itemAttrs);

                // Hitung konversi kuantitas stok dan HPP terhadap master unit produk (misal: kg vs gram)
                $conversion = $this->resolveUnitConversion($prod, (float) $itemData['quantity'], $itemData['unit'], (float) $itemData['unit_cost']);
                $stockDelta = $conversion['stock_quantity'];
                $masterHpp  = $conversion['master_unit_cost'];

                if (!$skipStock) {
                    // Update location stock
                    $productStock = ProductStock::firstOrCreate([
                        'product_id'  => $prod->id,
                        'location_id' => $validated['location_id'],
                    ], [
                        'stock' => 0,
                    ]);

                    $qtyBefore = (float) $productStock->stock;
                    $productStock->incrementStock($stockDelta);
                    $qtyAfter = (float) $productStock->stock;

                    // Update product total stock
                    $prod->stock = (float) $prod->stock + $stockDelta;
                }

                // Update product HPP if requested
                if ($shouldUpdateCost && (float) $masterHpp > 0) {
                    $newHpp = (int) round($masterHpp);
                    $prod->cost_price = $newHpp;
                    \App\Models\ProductActivityLog::withContext(
                        'purchase_hpp',
                        "Update HPP otomatis dari {$purchase->purchase_code} ({$purchase->supplier_name})",
                        fn () => $prod->save()
                    );
                } elseif (!$skipStock) {
                    $prod->save();
                }

                if (!$skipStock) {
                    $conversionNote = ($conversion['conversion_ratio'] != 1)
                        ? " ({$itemData['quantity']} {$itemData['unit']} = " . number_format($stockDelta, 2, ',', '.') . " {$prod->price_unit})"
                        : "";

                    // Log into StockAdjustmentLog
                    StockAdjustmentLog::create([
                        'product_id'      => $prod->id,
                        'location_id'     => $validated['location_id'],
                        'type'            => 'adjustment',
                        'quantity_before' => $qtyBefore,
                        'quantity_change' => $stockDelta,
                        'quantity_after'  => $qtyAfter,
                        'reference_type'  => 'purchase',
                        'reference_id'    => $purchase->id,
                        'created_by'      => auth()->id(),
                        'notes'           => "Penerimaan Barang Masuk ({$purchase->purchase_code}) dari {$purchase->supplier_name}{$conversionNote}",
                        'created_at'      => now(),
                    ]);
                }
            }

            // 7. If initial payment made (either full or DP), create PurchasePayment
            if ($paidAmount > 0) {
                PurchasePayment::create([
                    'purchase_id'      => $purchase->id,
                    'payment_code'     => 'PAY-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
                    'amount'           => $paidAmount,
                    'payment_date'     => $validated['purchase_date'],
                    'payment_method'   => $validated['payment_method'],
                    'reference_number' => $validated['invoice_number'] ?? null,
                    'created_by'       => auth()->id(),
                    'notes'            => $isTempo ? 'Pembayaran Uang Muka (DP) Pembelian' : 'Pembayaran Lunas Pembelian',
                ]);
            }

            DB::commit();

            $successMsg = $skipStock
                ? "Faktur pembelian & utang supplier berhasil dicatat ({$purchase->purchase_code}) tanpa menambah stok lagi!"
                : "Stok masuk & faktur pembelian berhasil dicatat dengan kode {$purchase->purchase_code}!";

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $successMsg,
                    'purchase' => $purchase,
                ]);
            }

            return redirect()->route('admin.purchases.index')
                ->with('success', $successMsg);
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan faktur pembelian: ' . $e->getMessage(),
                ], 422);
            }
            return back()->withInput()->with('error', 'Gagal menyimpan faktur pembelian: ' . $e->getMessage());
        }
    }

    /**
     * Record a debt payment / installment for a purchase order.
     */
    public function payDebt(Request $request, Purchase $purchase)
    {
        $remaining = $purchase->remaining_debt;

        $validated = $request->validate([
            'amount'           => "required|numeric|min:1|max:{$remaining}",
            'payment_date'     => 'required|date',
            'payment_method'   => 'required|string|max:50',
            'reference_number' => 'nullable|string|max:100',
            'notes'            => 'nullable|string|max:255',
        ], [
            'amount.max' => 'Nominal pembayaran tidak boleh melebihi sisa utang (Rp ' . number_format($remaining, 0, ',', '.') . ').',
        ]);

        DB::beginTransaction();
        try {
            $paymentCode = 'PAY-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

            PurchasePayment::create([
                'purchase_id'      => $purchase->id,
                'payment_code'     => $paymentCode,
                'amount'           => $validated['amount'],
                'payment_date'     => $validated['payment_date'],
                'payment_method'   => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'created_by'       => auth()->id(),
                'notes'            => $validated['notes'] ?? 'Cicilan Pelunasan Utang Supplier',
            ]);

            $purchase->paid_amount += (float) $validated['amount'];
            if ($purchase->paid_amount >= $purchase->total_amount) {
                $purchase->payment_status = 'paid';
            } else {
                $purchase->payment_status = 'partial';
            }
            $purchase->save();

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Pembayaran utang sebesar Rp " . number_format($validated['amount'], 0, ',', '.') . " berhasil dicatat!",
                    'purchase' => $purchase->load('payments'),
                ]);
            }

            return redirect()->route('admin.purchases.index')
                ->with('success', "Pembayaran utang berhasil dicatat! Sisa utang: Rp " . number_format($purchase->remaining_debt, 0, ',', '.'));
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mencatat pembayaran: ' . $e->getMessage(),
                ], 422);
            }
            return back()->with('error', 'Gagal mencatat pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Get details of a purchase including items and payments history (JSON).
     */
    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'location', 'creator', 'items.product', 'payments.creator']);
        return response()->json([
            'success' => true,
            'purchase' => $purchase,
        ]);
    }

    /**
     * Quick-create a new SKU/product directly from the procurement screen.
     */
    public function quickCreateProduct(Request $request)
    {
        $isDraft = $request->boolean('is_draft')
            || ($request->selling_price === null || $request->selling_price === '' || (float) $request->selling_price <= 0);

        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'sku'           => 'nullable|string|max:100|unique:products,sku',
            'category'      => 'required|string|max:255',
            'price_unit'    => 'required|string|in:pcs,pack,dus,kg,gram',
            'cost_price'    => 'required|numeric|min:0',
            'selling_price' => $isDraft ? 'nullable|numeric|min:0' : 'required|numeric|min:1',
            'is_draft'      => 'nullable|boolean',
        ]);

        $sellPrice = $isDraft ? 0 : (int) round((float) $validated['selling_price']);
        $costPrice = (int) round((float) $validated['cost_price']);

        if (!$isDraft && $sellPrice < $costPrice) {
            return response()->json([
                'success' => false,
                'message' => 'Harga jual (Rp ' . number_format($sellPrice, 0, ',', '.') . ') tidak boleh lebih rendah dari harga modal (Rp ' . number_format($costPrice, 0, ',', '.') . '). Mohon periksa kembali input Anda.'
            ], 422);
        }

        if (empty($validated['sku'])) {
            $validated['sku'] = 'PK-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        }

        if (!empty($validated['category'])) {
            \App\Models\Category::firstOrCreate(['name' => trim($validated['category'])]);
        }

        $product = \App\Models\ProductActivityLog::withContext(
            'purchase_quick_create',
            $isDraft
                ? 'Draft produk baru dari form Pembelian (Menunggu Harga Jual dari Owner)'
                : 'Didaftarkan cepat dari form Pembelian & Stok Masuk',
            fn () => Product::create([
                'sku'               => trim($validated['sku']),
                'name'              => trim($validated['name']),
                'category'          => trim($validated['category']),
                'cost_price'        => $costPrice,
                'selling_price'     => $sellPrice,
                'price_unit'        => $validated['price_unit'],
                'stock'             => 0, // Stock will be incremented when the purchase order is saved
                'is_active'         => !$isDraft,
                'is_active_in_shop' => false,
                'is_bundle'         => false,
            ])
        );

        return response()->json([
            'success'  => true,
            'is_draft' => $isDraft,
            'message'  => $isDraft
                ? "Draft SKU \"{$product->name}\" berhasil didaftarkan (Menunggu Harga Jual Owner)."
                : "SKU baru \"{$product->name}\" berhasil didaftarkan!",
            'product'  => [
                'id'            => $product->id,
                'sku'           => $product->sku,
                'name'          => $product->name,
                'category'      => $product->category,
                'cost_price'    => (int) $product->cost_price,
                'selling_price' => (int) $product->selling_price,
                'price_unit'    => $product->price_unit,
                'stock'         => 0,
                'is_active'     => (bool) $product->is_active,
            ],
        ]);
    }

    /**
     * Catat Utang Supplier Manual (Hanya Nominal & Catatan tanpa pilih produk).
     */
    public function storeManualDebt(Request $request)
    {
        $validated = $request->validate([
            'supplier_name'   => 'required|string|max:255',
            'supplier_phone'  => 'nullable|string|max:50',
            'invoice_number'  => 'nullable|string|max:100',
            'amount'          => 'required|numeric|min:1',
            'notes'           => 'required|string|max:1000',
            'initial_deposit' => 'nullable|numeric|min:0',
            'purchase_date'   => 'nullable|date',
            'due_date'        => 'nullable|date',
            'payment_method'  => 'nullable|string|max:50',
            'location_id'     => 'nullable|exists:stock_locations,id',
        ]);

        DB::beginTransaction();
        try {
            $supplier = null;
            if (!empty($validated['supplier_name'])) {
                $supplier = Supplier::firstOrCreate(
                    ['name' => trim($validated['supplier_name'])],
                    ['phone' => $validated['supplier_phone'] ?? null]
                );
            }

            $purchaseDate = $request->filled('purchase_date') ? $validated['purchase_date'] : Carbon::now()->toDateString();
            $datePrefix = Carbon::parse($purchaseDate)->format('Ymd');
            $randomSuffix = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
            $purchaseCode = "PO-M-{$datePrefix}-{$randomSuffix}";

            $totalAmount = floatval($validated['amount']);
            $initialDeposit = floatval($validated['initial_deposit'] ?? 0);
            $paidAmount = min($totalAmount, $initialDeposit);
            $paymentStatus = ($paidAmount >= $totalAmount) ? 'paid' : ($paidAmount > 0 ? 'partial' : 'unpaid');

            $locationId = $validated['location_id'] 
                ?? StockLocation::where('is_active', true)->first()?->id 
                ?? StockLocation::first()?->id;

            $itemsSummary = trim($validated['notes']) . ' (Rp ' . number_format($totalAmount, 0, ',', '.') . ')';
            $fullNotes = trim($validated['notes']) . ' [Utang Manual / Saldo Awal - Tanpa Tambah Stok]';

            $purchase = Purchase::create([
                'purchase_code'  => $purchaseCode,
                'invoice_number' => $validated['invoice_number'] ?? null,
                'supplier_id'    => $supplier ? $supplier->id : null,
                'supplier_name'  => trim($validated['supplier_name']),
                'supplier_phone' => $validated['supplier_phone'] ?? ($supplier ? $supplier->phone : null),
                'location_id'    => $locationId,
                'created_by'     => auth()->id(),
                'purchase_date'  => $purchaseDate,
                'items_summary'  => $itemsSummary,
                'total_amount'   => $totalAmount,
                'paid_amount'    => $paidAmount,
                'payment_method' => $validated['payment_method'] ?? 'Transfer Bank',
                'payment_status' => $paymentStatus,
                'due_date'       => $validated['due_date'] ?? null,
                'notes'          => $fullNotes,
            ]);

            if ($paidAmount > 0) {
                PurchasePayment::create([
                    'purchase_id'      => $purchase->id,
                    'payment_code'     => 'PAY-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6)),
                    'amount'           => $paidAmount,
                    'payment_date'     => $purchaseDate,
                    'payment_method'   => $validated['payment_method'] ?? 'Transfer Bank',
                    'reference_number' => $validated['invoice_number'] ?? null,
                    'created_by'       => auth()->id(),
                    'notes'            => 'Pembayaran Uang Muka (DP) Utang Supplier',
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Utang supplier berhasil dicatat dengan kode {$purchase->purchase_code}!",
                'purchase' => $purchase,
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal mencatat utang supplier: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Update an existing purchase order / manual debt.
     */
    public function update(Request $request, Purchase $purchase)
    {
        $isManual = empty($purchase->items) || $purchase->items->count() === 0;

        $validated = $request->validate([
            'supplier_name'   => 'required|string|max:255',
            'supplier_phone'  => 'nullable|string|max:50',
            'invoice_number'  => 'nullable|string|max:100',
            'location_id'     => 'required|exists:stock_locations,id',
            'purchase_date'   => 'required|date',
            'due_date'        => 'nullable|date',
            'payment_method'  => 'nullable|string|max:50',
            'notes'           => 'nullable|string|max:1000',
            'total_amount'    => 'nullable|numeric|min:0',
            'items'           => 'nullable|array',
            'items.*.product_id'          => 'required_with:items|exists:products,id',
            'items.*.quantity'            => 'required_with:items|numeric|min:0.001',
            'items.*.unit'                => 'required_with:items|string|max:50',
            'items.*.unit_cost'           => 'required_with:items|numeric|min:0',
            'items.*.update_product_cost' => 'nullable|boolean',
            'items.*.expired_date'        => 'nullable|date',
        ]);

        DB::beginTransaction();
        try {
            // 1. Find or create supplier
            $supplier = null;
            if (!empty($validated['supplier_name'])) {
                $supplier = Supplier::firstOrCreate(
                    ['name' => trim($validated['supplier_name'])],
                    ['phone' => $validated['supplier_phone'] ?? null]
                );
            }

            $oldLocationId = $purchase->location_id;
            $newLocationId = (int) $validated['location_id'];

            // 2. If purchase has items and updated items are provided
            if (isset($validated['items']) && is_array($validated['items']) && count($validated['items']) > 0) {
                // A. Revert old stock from old location
                foreach ($purchase->items as $oldItem) {
                    $oldProd = Product::find($oldItem->product_id);
                    $oldConversion = $oldProd 
                        ? $this->resolveUnitConversion($oldProd, (float) $oldItem->quantity, $oldItem->unit, (float) $oldItem->unit_cost)
                        : ['stock_quantity' => (float)$oldItem->quantity];
                    $revertStockQty = $oldConversion['stock_quantity'];

                    $oldProductStock = ProductStock::where('product_id', $oldItem->product_id)
                        ->where('location_id', $oldLocationId)
                        ->first();
                    if ($oldProductStock) {
                        $oldProductStock->stock = max(0, (float)$oldProductStock->stock - $revertStockQty);
                        $oldProductStock->save();
                    }

                    if ($oldProd) {
                        $oldProd->stock = max(0, (float)$oldProd->stock - $revertStockQty);
                        $oldProd->save();
                    }
                }

                // Delete old items
                $purchase->items()->delete();

                // B. Insert updated items and apply new stock to new location
                $calculatedTotal = 0;
                $itemsSummaryArr = [];

                $hasExpiredCol = \Illuminate\Support\Facades\Schema::hasColumn('purchase_items', 'expired_date');

                foreach ($validated['items'] as $itemData) {
                    $prod = Product::find($itemData['product_id']);
                    $subtotal = round((float) $itemData['quantity'] * (float) $itemData['unit_cost'], 2);
                    $calculatedTotal += $subtotal;
                    $shouldUpdateCost = !isset($itemData['update_product_cost']) || (bool) $itemData['update_product_cost'];

                    $itemAttrs = [
                        'purchase_id'         => $purchase->id,
                        'product_id'          => $prod->id,
                        'product_name'        => $prod->name,
                        'quantity'            => $itemData['quantity'],
                        'unit'                => $itemData['unit'],
                        'unit_cost'           => $itemData['unit_cost'],
                        'subtotal'            => $subtotal,
                        'update_product_cost' => $shouldUpdateCost,
                    ];
                    if ($hasExpiredCol) {
                        $itemAttrs['expired_date'] = !empty($itemData['expired_date']) ? $itemData['expired_date'] : null;
                    }
                    PurchaseItem::create($itemAttrs);

                    // Hitung konversi kuantitas stok dan HPP terhadap master unit produk
                    $conversion = $this->resolveUnitConversion($prod, (float) $itemData['quantity'], $itemData['unit'], (float) $itemData['unit_cost']);
                    $stockDelta = $conversion['stock_quantity'];
                    $masterHpp  = $conversion['master_unit_cost'];

                    // Update location stock
                    $newProductStock = ProductStock::firstOrCreate([
                        'product_id'  => $prod->id,
                        'location_id' => $newLocationId,
                    ], [
                        'stock' => 0,
                    ]);
                    $qtyBefore = (float) $newProductStock->stock;
                    $newProductStock->incrementStock($stockDelta);
                    $qtyAfter = (float) $newProductStock->stock;

                    // Update product total stock
                    $prod->stock = (float) $prod->stock + $stockDelta;

                    if ($shouldUpdateCost && (float) $masterHpp > 0) {
                        $prod->cost_price = (int) round($masterHpp);
                        \App\Models\ProductActivityLog::withContext(
                            'purchase_hpp',
                            "Update HPP dari edit faktur {$purchase->purchase_code} ({$purchase->supplier_name})",
                            fn () => $prod->save()
                        );
                    } else {
                        $prod->save();
                    }

                    $conversionNote = ($conversion['conversion_ratio'] != 1)
                        ? " ({$itemData['quantity']} {$itemData['unit']} = " . number_format($stockDelta, 2, ',', '.') . " {$prod->price_unit})"
                        : "";

                    $itemsSummaryArr[] = "{$prod->name} ({$itemData['quantity']} {$itemData['unit']})";

                    // Stock Adjustment Log
                    StockAdjustmentLog::create([
                        'product_id'      => $prod->id,
                        'location_id'     => $newLocationId,
                        'type'            => 'adjustment',
                        'quantity_before' => $qtyBefore,
                        'quantity_change' => $stockDelta,
                        'quantity_after'  => $qtyAfter,
                        'reference_type'  => 'purchase_edit',
                        'reference_id'    => $purchase->id,
                        'created_by'      => auth()->id(),
                        'notes'           => "Penyesuaian Edit Faktur Pembelian ({$purchase->purchase_code}){$conversionNote}",
                        'created_at'      => now(),
                    ]);
                }

                $purchase->total_amount = $calculatedTotal;
                $purchase->items_summary = implode(', ', array_slice($itemsSummaryArr, 0, 3)) . (count($itemsSummaryArr) > 3 ? ' +' . (count($itemsSummaryArr) - 3) . ' lainnya' : '');
            } elseif ($isManual && isset($validated['total_amount'])) {
                // If manual debt and total_amount passed
                $purchase->total_amount = (float) $validated['total_amount'];
                if (!empty($validated['notes'])) {
                    $purchase->items_summary = trim($validated['notes']) . ' (Rp ' . number_format($purchase->total_amount, 0, ',', '.') . ')';
                }
            }

            // 3. Update payment status based on paid_amount vs new total_amount
            if ($purchase->paid_amount >= $purchase->total_amount && $purchase->total_amount > 0) {
                $purchase->payment_status = 'paid';
            } elseif ($purchase->paid_amount > 0) {
                $purchase->payment_status = 'partial';
            } else {
                $purchase->payment_status = 'unpaid';
            }

            // 4. Update Header Fields
            $purchase->supplier_id    = $supplier ? $supplier->id : $purchase->supplier_id;
            $purchase->supplier_name  = trim($validated['supplier_name']);
            $purchase->supplier_phone = $validated['supplier_phone'] ?? ($supplier ? $supplier->phone : null);
            $purchase->invoice_number = $validated['invoice_number'] ?? null;
            $purchase->location_id    = $newLocationId;
            $purchase->purchase_date  = $validated['purchase_date'];
            $purchase->due_date       = $validated['due_date'] ?? null;
            if (!empty($validated['payment_method'])) {
                $purchase->payment_method = $validated['payment_method'];
            }
            if (isset($validated['notes'])) {
                $purchase->notes = $validated['notes'];
            }

            $purchase->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Faktur pembelian {$purchase->purchase_code} berhasil diperbarui!",
                'purchase' => $purchase->load(['items.product', 'supplier', 'location', 'payments']),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui faktur pembelian: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Delete an existing purchase order / manual debt.
     */
    public function destroy(Purchase $purchase)
    {
        DB::beginTransaction();
        try {
            $purchaseCode = $purchase->purchase_code;
            $supplierName = $purchase->supplier_name;
            $locationId   = $purchase->location_id;

            // 1. Revert stock if purchase has items
            if ($purchase->items && $purchase->items->count() > 0) {
                foreach ($purchase->items as $item) {
                    $prod = Product::find($item->product_id);
                    $conversion = $prod 
                        ? $this->resolveUnitConversion($prod, (float) $item->quantity, $item->unit, (float) $item->unit_cost)
                        : ['stock_quantity' => (float)$item->quantity];
                    $revertStockQty = $conversion['stock_quantity'];

                    $productStock = ProductStock::where('product_id', $item->product_id)
                        ->where('location_id', $locationId)
                        ->first();

                    $qtyBefore = $productStock ? (float)$productStock->stock : 0;
                    $newStock = max(0, $qtyBefore - $revertStockQty);

                    if ($productStock) {
                        $productStock->stock = $newStock;
                        $productStock->save();
                    }

                    if ($prod) {
                        $prod->stock = max(0, (float)$prod->stock - $revertStockQty);
                        $prod->save();
                    }

                    StockAdjustmentLog::create([
                        'product_id'      => $item->product_id,
                        'location_id'     => $locationId,
                        'type'            => 'adjustment',
                        'quantity_before' => $qtyBefore,
                        'quantity_change' => -$revertStockQty,
                        'quantity_after'  => $newStock,
                        'reference_type'  => 'purchase_deleted',
                        'reference_id'    => $purchase->id,
                        'created_by'      => auth()->id(),
                        'notes'           => "Penghapusan Faktur Pembelian ({$purchaseCode}) dari {$supplierName}",
                        'created_at'      => now(),
                    ]);
                }
            }

            // 2. Delete StockAdjustmentLog with reference_type = purchase and reference_id = $purchase->id
            StockAdjustmentLog::where('reference_type', 'purchase')
                ->where('reference_id', $purchase->id)
                ->delete();

            // 3. Delete Purchase (cascade deletes items and payments)
            $purchase->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Faktur pembelian {$purchaseCode} berhasil dihapus dan stok telah disesuaikan kembali.",
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus faktur pembelian: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Menghitung konversi kuantitas stok dan HPP relatif terhadap satuan dasar (price_unit) master produk.
     *
     * Contoh:
     * - Master unit = 'gram', input = 5 kg @ Rp 175.000/kg
     *   -> stock_quantity = 5000 gram
     *   -> master_unit_cost = Rp 175 / gram
     *   -> conversion_ratio = 1000
     *
     * - Master unit = 'kg', input = 500 gram @ Rp 175/gram
     *   -> stock_quantity = 0.5 kg
     *   -> master_unit_cost = Rp 175.000 / kg
     *   -> conversion_ratio = 0.001
     *
     * @param Product $product
     * @param float $quantity
     * @param string|null $unit
     * @param float $unitCost
     * @return array [
     *     'stock_quantity'   => float,
     *     'master_unit_cost' => float,
     *     'conversion_ratio' => float,
     * ]
     */
    public function resolveUnitConversion(Product $product, float $quantity, ?string $unit, float $unitCost): array
    {
        $inputUnit  = strtolower(trim($unit ?? ''));
        $masterUnit = strtolower(trim($product->price_unit ?? ''));

        $isInputGram  = in_array($inputUnit, ['gram', 'gr', 'g']);
        $isInputKg    = in_array($inputUnit, ['kg', 'kilogram']);
        $isInputOns   = in_array($inputUnit, ['ons', 'ounce']);

        $isMasterGram = in_array($masterUnit, ['gram', 'gr', 'g']);
        $isMasterKg   = in_array($masterUnit, ['kg', 'kilogram']);
        $isMasterOns  = in_array($masterUnit, ['ons', 'ounce']);

        $ratio = 1.0;

        if ($isInputKg && $isMasterGram) {
            $ratio = 1000.0;
        } elseif ($isInputGram && $isMasterKg) {
            $ratio = 0.001;
        } elseif ($isInputOns && $isMasterGram) {
            $ratio = 100.0;
        } elseif ($isInputGram && $isMasterOns) {
            $ratio = 0.01;
        } elseif ($isInputKg && $isMasterOns) {
            $ratio = 10.0;
        } elseif ($isInputOns && $isMasterKg) {
            $ratio = 0.1;
        }

        $stockQuantity  = (float) $quantity * $ratio;
        $masterUnitCost = ($ratio != 0) ? ((float) $unitCost / $ratio) : (float) $unitCost;

        return [
            'stock_quantity'   => $stockQuantity,
            'master_unit_cost' => $masterUnitCost,
            'conversion_ratio' => $ratio,
        ];
    }
}
