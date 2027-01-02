<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\StockLocation;
use App\Models\Transaction;
use App\Services\DokuService;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    /**
     * GET /admin/orders
     * Daftar semua pesanan online dengan filter status & pencarian.
     */
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');
        $search = $request->input('search', '');

        $query = Order::with('orderItems.product')->latest();

        if ($status !== 'all') {
            $query->where('payment_status', $status);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', '%' . $search . '%')
                  ->orWhere('customer_name', 'like', '%' . $search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $search . '%');
            });
        }

        $orders = $query->paginate(20)->withQueryString();

        $counts = [
            'all'     => Order::count(),
            'pending' => Order::where('payment_status', 'pending')->count(),
            'paid'    => Order::where('payment_status', 'paid')->count(),
            'failed'  => Order::where('payment_status', 'failed')->count(),
        ];

        $locations = StockLocation::active()->orderBy('name')->get(['id', 'name', 'type']);

        return view('admin.orders.index', compact('orders', 'counts', 'status', 'search', 'locations'));
    }

    /**
     * GET /admin/orders/{order}
     * Detail satu pesanan lengkap dengan item produk.
     */
    public function show(Order $order)
    {
        $order->load('orderItems.product');
        $locations = StockLocation::active()->orderBy('name')->get(['id', 'name', 'type']);
        return view('admin.orders.show', compact('order', 'locations'));
    }

    /**
     * POST /admin/orders/{order}/status
     * AJAX: Update status pembayaran pesanan.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status'            => 'nullable|in:pending,paid,processing,shipped,completed,cancelled,failed',
            'payment_status'    => 'nullable|in:pending,paid,failed',
            'stock_location_id' => 'nullable|integer|exists:stock_locations,id',
            'deduct_stock'      => 'nullable|boolean',
        ]);

        $newStatus        = $request->status;
        $newPaymentStatus = $request->payment_status;
        $wasPaid          = $order->payment_status === 'paid';

        $updates = [];

        if ($newStatus) {
            $updates['status'] = $newStatus;
            // Jika status pengiriman maju ke paid/processing/shipped/completed, otomatis set payment_status = paid
            if (in_array($newStatus, ['paid', 'processing', 'shipped', 'completed']) && $order->payment_status !== 'paid') {
                $updates['payment_status'] = 'paid';
            } elseif ($newStatus === 'pending') {
                $updates['payment_status'] = 'pending';
            } elseif ($newStatus === 'cancelled' || $newStatus === 'failed') {
                $updates['payment_status'] = 'failed';
            }
        }

        if ($newPaymentStatus) {
            $updates['payment_status'] = $newPaymentStatus;
            if ($newPaymentStatus === 'paid' && in_array($order->status, ['pending', 'failed', 'cancelled'])) {
                $updates['status'] = 'paid';
            }
        }

        try {
            $freshOrder = \Illuminate\Support\Facades\DB::transaction(function () use ($order, $updates, $wasPaid, $request) {
                $locked = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();
                $locked->update($updates);
                $fresh = $locked->fresh();

                $stockService = app(StockService::class);
                $isNowPaid = $fresh->payment_status === 'paid';

                if ($isNowPaid && !$wasPaid) {
                    $locationId = $request->filled('stock_location_id') ? (int) $request->stock_location_id : null;
                    $deductStock = $request->has('deduct_stock') ? (bool) $request->boolean('deduct_stock') : ($locationId !== null);
                    $stockService->deductOrderStock($fresh, $locationId, $deductStock);
                } elseif (!$isNowPaid && $wasPaid) {
                    $stockService->restoreOrderStock(
                        $fresh,
                        "Pengembalian stok: Pesanan Online #{$fresh->order_code} dibatalkan / dikembalikan ke pending"
                    );
                    $trx = Transaction::where('transaction_code', 'TRX-ONL-' . $fresh->order_code)->first();
                    if ($trx) {
                        $trx->delete();
                    }
                }

                return $fresh;
            });
        } catch (\Throwable $e) {
            Log::error("Order #{$order->order_code} updateStatus failed: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status pesanan: ' . $e->getMessage(),
            ], 422);
        }

        Log::info("Order #{$order->order_code} status updated to " . json_encode($updates) . " by admin " . auth()->id());

        $statusLabels = [
            'pending'    => 'Menunggu Pembayaran',
            'paid'       => 'Pembayaran Lunas',
            'processing' => 'Diproses & Dikemas',
            'shipped'    => 'Dalam Pengiriman',
            'completed'  => 'Pesanan Selesai',
            'cancelled'  => 'Dibatalkan',
            'failed'     => 'Gagal',
        ];

        $displayLabel = $statusLabels[$freshOrder->status] ?? strtoupper($freshOrder->status);

        return response()->json([
            'success'        => true,
            'message'        => 'Status pesanan berhasil diperbarui menjadi "' . $displayLabel . '".',
            'new_status'     => $freshOrder->status,
            'payment_status' => $freshOrder->payment_status,
            'step_number'    => $freshOrder->step_number,
        ]);
    }

    /**
     * DELETE /admin/orders/{order}
     * Hapus pesanan (hanya jika belum lunas).
     */
    public function destroy(Order $order)
    {
        if ($order->payment_status === 'paid') {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan yang sudah LUNAS tidak dapat dihapus.',
            ], 422);
        }

        $code = $order->order_code;
        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($order) {
                $locked = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();
                if ($locked->payment_status === 'paid') {
                    throw new \RuntimeException('Pesanan yang sudah LUNAS tidak dapat dihapus.');
                }
                $locked->delete();
            });
        } catch (\Throwable $e) {
            Log::error("Order #{$code} destroy failed: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus pesanan: ' . $e->getMessage(),
            ], 422);
        }

        Log::info("Order #{$code} deleted by admin " . auth()->id());

        return response()->json([
            'success' => true,
            'message' => "Pesanan #{$code} berhasil dihapus.",
        ]);
    }

    /**
     * GET /admin/orders/{order}/check-payment
     * AJAX: Cek status pembayaran langsung ke DOKU dan update order jika sudah lunas.
     * Dipanggil otomatis saat admin membuka detail pesanan dengan status pending.
     */
    public function checkPayment(Order $order)
    {
        // Hanya cek untuk pesanan yang masih pending
        if ($order->payment_status !== 'pending') {
            return response()->json([
                'updated'        => false,
                'payment_status' => $order->payment_status,
                'message'        => 'Status sudah final, tidak perlu dicek.',
            ]);
        }

        if (!config('doku.enabled', true)) {
            return response()->json([
                'updated'        => false,
                'payment_status' => $order->payment_status,
                'message'        => 'DOKU tidak diaktifkan.',
            ]);
        }

        $dokuStatus = DokuService::checkPaymentStatus(
            $order->order_code,
            (int) $order->total_amount
        );

        Log::info("DOKU CheckPayment: Order #{$order->order_code} → status DOKU: {$dokuStatus}");

        if ($dokuStatus === 'SUCCESS') {
            $order->update(['payment_status' => 'paid']);
            return response()->json([
                'updated'        => true,
                'payment_status' => 'paid',
                'message'        => 'Pembayaran dikonfirmasi LUNAS dari DOKU.',
            ]);
        }

        if ($dokuStatus === 'FAILED' || $dokuStatus === 'EXPIRED') {
            $order->update(['payment_status' => 'failed']);
            return response()->json([
                'updated'        => true,
                'payment_status' => 'failed',
                'message'        => 'Pembayaran dikonfirmasi GAGAL/KEDALUWARSA dari DOKU.',
            ]);
        }

        return response()->json([
            'updated'        => false,
            'payment_status' => $order->payment_status,
            'doku_status'    => $dokuStatus,
            'message'        => 'Status pembayaran masih menunggu atau tidak dapat dikonfirmasi.',
        ]);
    }

    /**
     * Form input pesanan online baru oleh Admin.
     */
    public function create()
    {
        $products = \App\Models\Product::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'sku', 'name', 'category', 'selling_price', 'price_unit', 'price_tiers']);
        $locations = StockLocation::active()->orderBy('name')->get(['id', 'name', 'type']);

        $promoService = app(\App\Services\PromoService::class);
        $activeAutoPromos = $promoService->getActiveAutoPromos('shop');
        $freeGiftPromos = $promoService->getActiveFreeGiftPromos('shop');
        $productPromos = [];
        foreach ($products as $p) {
            $resolved = $promoService->resolveProductPromo($p, $activeAutoPromos, false);
            if ($resolved) {
                $productPromos[(int) $p->id] = $resolved;
            }
        }

        return view('admin.orders.create', compact('products', 'locations', 'freeGiftPromos', 'productPromos'));
    }

    /**
     * Simpan pesanan online baru yang diinput Admin.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|min:2|max:120',
            'customer_phone' => 'required|string|min:8|max:25',
            'shipping_address' => 'required|string|min:5|max:500',
            'destination_city_name' => 'nullable|string|max:100',
            'shipping_cost' => 'nullable|integer|min:0|max:10000000',
            'discount' => 'nullable|integer|min:0|max:100000000',
            'shipping_notes' => 'nullable|string|max:500',
            'payment_status' => 'required|in:pending,paid',
            'stock_location_id' => 'nullable|integer|exists:stock_locations,id',
            'items' => 'required|array|min:1|max:50',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.qty' => 'required|numeric|min:1|max:100000',
            'items.*.unit_price' => 'nullable|integer|min:0|max:1000000000',
            'items.*.is_free_gift' => 'nullable|boolean',
            'items.*.gift_promo_id' => 'nullable|integer',
        ]);

        $productIds = collect($validated['items'])->pluck('product_id')->unique()->values()->all();
        $products = \App\Models\Product::whereIn('id', $productIds)->get()->keyBy('id');
        $claimedGiftPromoIds = [];

        $order = \Illuminate\Support\Facades\DB::transaction(function () use ($validated, $products, &$claimedGiftPromoIds) {
            $subtotal = 0;
            $orderItemsData = [];

            foreach ($validated['items'] as $row) {
                $product = $products->get((int) $row['product_id']);
                if (!$product) {
                    continue;
                }
                $qty = (float) $row['qty'];
                $isFreeGift = !empty($row['is_free_gift']);
                if ($isFreeGift) {
                    $unitPrice = 0;
                    if (!empty($row['gift_promo_id'])) {
                        $claimedGiftPromoIds[] = (int) $row['gift_promo_id'];
                    }
                } else {
                    $hasCustomPrice = array_key_exists('unit_price', $row) && $row['unit_price'] !== null && $row['unit_price'] !== '';
                    $unitPrice = $hasCustomPrice ? (int) $row['unit_price'] : (int) $product->getPriceForQuantity($qty);
                }
                $lineTotal = (int) round($unitPrice * $qty);
                $subtotal += $lineTotal;

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'price' => $unitPrice,
                    'subtotal' => $lineTotal,
                ];
            }

            $shippingCost = (int) ($validated['shipping_cost'] ?? 0);
            $discount = min($subtotal + $shippingCost, max(0, (int) ($validated['discount'] ?? 0)));
            $paymentStatus = $validated['payment_status'];

            $order = Order::create([
                'order_code' => 'PK-ORD-' . now()->format('Ymd') . '-' . strtoupper(\Illuminate\Support\Str::random(4)),
                'customer_name' => trim($validated['customer_name']),
                'customer_phone' => trim($validated['phone'] ?? $validated['customer_phone']),
                'customer_email' => '-',
                'shipping_address' => trim($validated['shipping_address']),
                'shipping_notes' => trim((string) ($validated['shipping_notes'] ?? '')),
                'destination_city_name' => trim((string) ($validated['destination_city_name'] ?? '')) ?: null,
                'shipping_courier' => 'admin',
                'shipping_service_name' => 'Input Manual Admin',
                'shipping_cost' => $shippingCost,
                'subtotal_amount' => $subtotal,
                'coupon_code' => $discount > 0 ? 'ADMIN-DISC' : null,
                'coupon_discount' => $discount,
                'payment_fee' => 0,
                'payment_channel' => 'admin',
                'total_amount' => max(0, $subtotal + $shippingCost - $discount),
                'payment_status' => $paymentStatus,
                'status' => $paymentStatus === 'paid' ? 'paid' : 'pending',
            ]);

            foreach ($orderItemsData as $itemData) {
                $order->orderItems()->create($itemData);
            }

            if ($paymentStatus === 'paid') {
                $locationId = !empty($validated['stock_location_id']) ? (int) $validated['stock_location_id'] : null;
                app(StockService::class)->deductOrderStock($order, $locationId, $locationId !== null);
            }

            return $order;
        });

        if (!empty($claimedGiftPromoIds)) {
            app(\App\Services\PromoService::class)->incrementUsageByIds($claimedGiftPromoIds);
        }

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Pesanan online ' . $order->order_code . ' berhasil ditambahkan.');
    }

    /**
     * GET /admin/orders/{order}/edit
     * Form edit pesanan online (data penerima, alamat, ongkir, diskon, status bayar, & item produk).
     */
    public function edit(Order $order)
    {
        $order->load('orderItems.product');

        $existingProductIds = $order->orderItems->pluck('product_id')->filter()->unique()->values()->all();
        $products = \App\Models\Product::query()
            ->where('is_active', true)
            ->when(!empty($existingProductIds), fn ($q) => $q->orWhereIn('id', $existingProductIds))
            ->orderBy('name')
            ->get(['id', 'sku', 'name', 'category', 'selling_price', 'price_unit', 'price_tiers']);

        $locations = StockLocation::active()->orderBy('name')->get(['id', 'name', 'type']);

        $activeLocationId = app(StockService::class)->getActiveOrderDeductionLocationId($order);
        $defaultLocationId = $order->payment_status === 'paid'
            ? $activeLocationId
            : $locations->first()?->id;

        $promoService = app(\App\Services\PromoService::class);
        $activeAutoPromos = $promoService->getActiveAutoPromos('shop');
        $freeGiftPromos = $promoService->getActiveFreeGiftPromos('shop');
        $productPromos = [];
        foreach ($products as $p) {
            $resolved = $promoService->resolveProductPromo($p, $activeAutoPromos, false);
            if ($resolved) {
                $productPromos[(int) $p->id] = $resolved;
            }
        }

        return view('admin.orders.edit', compact('order', 'products', 'locations', 'defaultLocationId', 'activeLocationId', 'freeGiftPromos', 'productPromos'));
    }

    /**
     * PUT /admin/orders/{order}
     * Simpan perubahan pesanan online beserta penyesuaian stok & sinkronisasi omset Transaction.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|min:2|max:120',
            'customer_phone' => 'required|string|min:8|max:25',
            'shipping_address' => 'required|string|min:5|max:500',
            'destination_city_name' => 'nullable|string|max:100',
            'shipping_cost' => 'nullable|integer|min:0|max:10000000',
            'discount' => 'nullable|integer|min:0|max:100000000',
            'shipping_notes' => 'nullable|string|max:500',
            'payment_status' => 'required|in:pending,paid,failed',
            'stock_location_id' => 'nullable|integer|exists:stock_locations,id',
            'items' => 'required|array|min:1|max:50',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.qty' => 'required|numeric|min:1|max:100000',
            'items.*.unit_price' => 'nullable|integer|min:0|max:1000000000',
            'items.*.is_free_gift' => 'nullable|boolean',
            'items.*.gift_promo_id' => 'nullable|integer',
        ]);

        $productIds = collect($validated['items'])->pluck('product_id')->unique()->values()->all();
        $products = \App\Models\Product::whereIn('id', $productIds)->get()->keyBy('id');

        $updatedOrder = \Illuminate\Support\Facades\DB::transaction(function () use ($order, $validated, $products) {
            $locked = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            $subtotal = 0;
            $orderItemsData = [];

            foreach ($validated['items'] as $row) {
                $product = $products->get((int) $row['product_id']);
                if (!$product) {
                    continue;
                }
                $qty = (float) $row['qty'];
                $isFreeGift = !empty($row['is_free_gift']);
                if ($isFreeGift) {
                    $unitPrice = 0;
                } else {
                    $hasCustomPrice = array_key_exists('unit_price', $row) && $row['unit_price'] !== null && $row['unit_price'] !== '';
                    $unitPrice = $hasCustomPrice ? (int) $row['unit_price'] : (int) $product->getPriceForQuantity($qty);
                }
                $lineTotal = (int) round($unitPrice * $qty);
                $subtotal += $lineTotal;

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'price' => $unitPrice,
                    'subtotal' => $lineTotal,
                ];
            }

            if (empty($orderItemsData)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'items' => 'Minimal harus ada 1 produk yang valid di dalam pesanan.',
                ]);
            }

            $shippingCost = (int) ($validated['shipping_cost'] ?? 0);
            $paymentFee = (int) ($locked->payment_fee ?? 0);
            $discount = min($subtotal + $shippingCost + $paymentFee, max(0, (int) ($validated['discount'] ?? 0)));
            $paymentStatus = $validated['payment_status'];

            if ($paymentStatus === 'paid') {
                $newStatus = in_array($locked->status, ['paid', 'processing', 'shipped', 'completed'], true)
                    ? $locked->status
                    : 'paid';
            } elseif ($paymentStatus === 'pending') {
                $newStatus = 'pending';
            } else {
                $newStatus = 'cancelled';
            }

            $locked->update([
                'customer_name' => trim($validated['customer_name']),
                'customer_phone' => trim($validated['customer_phone']),
                'shipping_address' => trim($validated['shipping_address']),
                'shipping_notes' => trim((string) ($validated['shipping_notes'] ?? '')),
                'destination_city_name' => trim((string) ($validated['destination_city_name'] ?? '')) ?: null,
                'shipping_cost' => $shippingCost,
                'subtotal_amount' => $subtotal,
                'coupon_code' => $discount > 0 ? ($locked->coupon_code ?: 'ADMIN-DISC') : null,
                'coupon_discount' => $discount,
                'referral_discount' => 0,
                'total_amount' => max(0, $subtotal + $shippingCost + $paymentFee - $discount),
                'payment_status' => $paymentStatus,
                'status' => $newStatus,
            ]);

            $locked->orderItems()->delete();
            foreach ($orderItemsData as $itemData) {
                $locked->orderItems()->create($itemData);
            }

            $locationId = !empty($validated['stock_location_id']) ? (int) $validated['stock_location_id'] : null;
            app(StockService::class)->syncEditedOrder(
                $locked->fresh('orderItems.product'),
                $locationId,
                $locationId !== null
            );

            return $locked->fresh('orderItems.product');
        });

        Log::info("Order #{$updatedOrder->order_code} edited by admin " . auth()->id() . " -> total={$updatedOrder->total_amount}, payment_status={$updatedOrder->payment_status}");

        return redirect()->route('admin.orders.show', $updatedOrder)
            ->with('success', 'Pesanan online ' . $updatedOrder->order_code . ' berhasil diperbarui.');
    }

    /**
     * PATCH /admin/orders/{order}/items-price
     * Ubah harga satuan per item pada pesanan online (bisa lebih murah atau lebih mahal)
     * dan sinkronkan subtotal/total pesanan (+ transaksi jika sudah lunas).
     */
    public function updateItemPrices(Request $request, Order $order)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer',
            'items.*.price' => 'required|integer|min:0|max:1000000000',
        ]);

        try {
            $freshOrder = \Illuminate\Support\Facades\DB::transaction(function () use ($order, $validated) {
                $locked = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();
                $locked->load('orderItems.product');

                $priceMap = collect($validated['items'])->keyBy('id');
                $newSubtotal = 0;

                foreach ($locked->orderItems as $item) {
                    if ($priceMap->has($item->id)) {
                        $newPrice = (int) $priceMap->get($item->id)['price'];
                        $newLineSubtotal = (int) round($newPrice * (float) $item->qty);
                        $item->update([
                            'price' => $newPrice,
                            'subtotal' => $newLineSubtotal,
                        ]);
                        $newSubtotal += $newLineSubtotal;
                    } else {
                        $newSubtotal += (int) $item->subtotal;
                    }
                }

                $totalDiscount = (int) ($locked->coupon_discount ?? 0) + (int) ($locked->referral_discount ?? 0);
                $newTotal = max(0, $newSubtotal + (int) $locked->shipping_cost + (int) ($locked->payment_fee ?? 0) - $totalDiscount);

                $locked->update([
                    'subtotal_amount' => $newSubtotal,
                    'total_amount' => $newTotal,
                ]);

                // Jika pesanan sudah masuk ke tabel transactions (lunas), ikut sinkronkan nominal & ringkasan itemnya
                $trx = Transaction::where('transaction_code', 'TRX-ONL-' . $locked->order_code)->first();
                if ($trx) {
                    $locked->load('orderItems.product');
                    $itemsSummary = $locked->orderItems->map(function ($item) {
                        $name = $item->product->name ?? ('Produk #' . $item->product_id);
                        $unit = $item->product->price_unit ?? 'pcs';
                        return $name . ' (' . $item->qty . ' ' . $unit . ' x ' . (int) $item->price . ')';
                    })->join(', ');

                    $trx->update([
                        'items_summary' => $itemsSummary,
                        'total_price' => $newSubtotal,
                    ]);
                }

                return $locked->fresh('orderItems.product');
            });
        } catch (\Throwable $e) {
            Log::error("Order #{$order->order_code} updateItemPrices failed: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui harga item: ' . $e->getMessage(),
            ], 422);
        }

        Log::info("Order #{$order->order_code} item prices updated by admin " . auth()->id() . " -> total={$freshOrder->total_amount}");

        return response()->json([
            'success' => true,
            'message' => 'Harga item pesanan berhasil diperbarui.',
            'subtotal_amount' => (int) $freshOrder->subtotal_amount,
            'total_amount' => (int) $freshOrder->total_amount,
        ]);
    }

    /**
     * Ekstrak opsi custom / mode reseller cetak resi pesanan online.
     */
    private function extractReceiptOptions(Request $request): array
    {
        return [
            'show_shop_name'        => $request->has('show_shop_name') ? $request->boolean('show_shop_name') : true,
            'show_shop_address'     => $request->has('show_shop_address') ? $request->boolean('show_shop_address') : true,
            'show_shop_phone'       => $request->has('show_shop_phone') ? $request->boolean('show_shop_phone') : true,
            'show_prices'           => $request->has('show_prices') ? $request->boolean('show_prices') : true,
            'show_product_names'    => $request->has('show_product_names') ? $request->boolean('show_product_names') : true,
            'show_customer_phone'   => $request->has('show_customer_phone') ? $request->boolean('show_customer_phone') : true,
            'show_customer_address' => $request->has('show_customer_address') ? $request->boolean('show_customer_address') : true,
            'sender_name'           => mb_substr(trim((string) $request->query('sender_name', '')), 0, 120),
            'sender_phone'          => mb_substr(trim((string) $request->query('sender_phone', '')), 0, 40),
        ];
    }

    /**
     * Halaman cetak HTML interaktif Resi Pengiriman / Packing List
     * dengan dukungan penggabungan PDF Resi Everpro client-side (PDF.js).
     */
    public function printReceipt(Request $request, Order $order)
    {
        $order->load(['orderItems.product']);
        $profile = \App\Models\Setting::shopProfile();
        $options = $this->extractReceiptOptions($request);

        $layoutParam = (string) $request->query('layout', '');
        $validLayouts = ['a4-horizontal', 'a4-vertical', 'thermal-a6'];
        $hasExplicitLayout = in_array($layoutParam, $validLayouts, true);
        $defaultLayout = $hasExplicitLayout ? $layoutParam : 'a4-horizontal';

        return view('admin.orders.print_receipt', compact('order', 'profile', 'options', 'defaultLayout', 'hasExplicitLayout'));
    }

    /**
     * Cetak Resi Pesanan Online PDF ukuran A4 (alamat + daftar pesanan).
     * Mendukung opsi custom / mode reseller (sembunyikan info toko, harga, no HP penerima, atau ganti pengirim).
     */
    public function receiptPdf(Request $request, Order $order)
    {
        $order->load(['orderItems.product']);
        $profile = \App\Models\Setting::shopProfile();
        $options = $this->extractReceiptOptions($request);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.orders.receipt_pdf', compact('order', 'profile', 'options'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Resi-' . $order->order_code . '.pdf');
    }
}
