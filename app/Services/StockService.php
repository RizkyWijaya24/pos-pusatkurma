<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Order;
use App\Models\Transaction;
use App\Models\ProductStock;
use App\Models\StockAdjustmentLog;
use App\Models\StockLocation;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StockService
{
    // ═══════════════════════════════════════════════════════
    // INISIALISASI STOK
    // ═══════════════════════════════════════════════════════

    /**
     * Inisialisasi stok produk di lokasi tertentu.
     * Dipakai oleh seeder saat setup pertama kali.
     *
     * @param Product       $product
     * @param StockLocation $location
     * @param float         $qty
     * @param User          $createdBy
     */
    public function initializeStock(Product $product, StockLocation $location, float $qty, User $createdBy): void
    {
        DB::transaction(function () use ($product, $location, $qty, $createdBy) {
            $ps = ProductStock::getOrCreate($product->id, $location->id);
            $before = $ps->stock;
            $ps->stock = $qty;
            $ps->save();

            // Catat di log
            StockAdjustmentLog::create([
                'product_id'      => $product->id,
                'location_id'     => $location->id,
                'type'            => 'initial',
                'quantity_before' => $before,
                'quantity_change' => $qty - $before,
                'quantity_after'  => $qty,
                'created_by'      => $createdBy->id,
                'notes'           => 'Stok awal sistem',
                'created_at'      => now(),
            ]);

            // Sync stok global produk
            $this->syncGlobalStock($product);
        });
    }

    // ═══════════════════════════════════════════════════════
    // TRANSFER STOK
    // ═══════════════════════════════════════════════════════

    /**
     * Buat transfer/request stok baru.
     * - Admin/Owner: status = 'pending' (langsung siap diproses)
     * - Kasir: status = 'requested' (harus diproses admin dulu)
     *
     * @param array $data  { from_location_id, to_location_id, items[], notes }
     * @param User  $requestedBy
     * @return StockTransfer
     * @throws \Exception
     */
    public function createTransfer(array $data, User $requestedBy): StockTransfer
    {
        // Tentukan status awal berdasarkan role
        $status = $requestedBy->isKasir() ? 'requested' : 'pending';

        return DB::transaction(function () use ($data, $requestedBy, $status) {
            // Validasi stok tersedia (hanya jika bukan kasir request dan ada from_location)
            if (!$requestedBy->isKasir() && !empty($data['from_location_id'])) {
                foreach ($data['items'] as $item) {
                    $ps = ProductStock::getOrCreate($item['product_id'], $data['from_location_id']);
                    if ($ps->stock < $item['quantity']) {
                        $product = Product::find($item['product_id']);
                        throw new \Exception(
                            "Stok {$product->name} tidak mencukupi di lokasi asal. " .
                            "Tersedia: {$ps->stock}, diminta: {$item['quantity']}"
                        );
                    }
                }
            }

            // Buat header transfer
            $transfer = StockTransfer::create([
                'transfer_code'    => StockTransfer::generateCode(),
                'from_location_id' => $data['from_location_id'] ?? null,
                'to_location_id'   => $data['to_location_id'],
                'requested_by'     => $requestedBy->id,
                'status'           => $status,
                'notes'            => $data['notes'] ?? null,
            ]);

            // Buat detail item
            foreach ($data['items'] as $item) {
                $product = Product::find($item['product_id']);
                $unit = !empty($item['unit']) && strtolower(trim($item['unit'])) !== 'pcs'
                    ? trim($item['unit'])
                    : ($product?->price_unit ?? $item['unit'] ?? 'pcs');

                StockTransferItem::create([
                    'transfer_id' => $transfer->id,
                    'product_id'  => $item['product_id'],
                    'quantity'    => $item['quantity'],
                    'unit'        => $unit,
                    'notes'       => $item['notes'] ?? null,
                ]);
            }

            return $transfer;
        });
    }

    /**
     * Approve transfer: stok benar-benar dipindahkan antar lokasi.
     *
     * @param StockTransfer $transfer
     * @param User          $approvedBy
     * @throws \Exception
     */
    public function approveTransfer(StockTransfer $transfer, User $approvedBy): void
    {
        if (!in_array($transfer->status, ['requested', 'pending'])) {
            throw new \Exception('Transfer tidak bisa di-approve. Status saat ini: ' . $transfer->status);
        }

        DB::transaction(function () use ($transfer, $approvedBy) {
            // Muat relasi
            $transfer->load('items.product', 'fromLocation', 'toLocation');

            foreach ($transfer->items as $item) {
                $product = $item->product;
                $qty     = $item->quantity;

                // 1. Kurangi stok di lokasi ASAL (jika ada)
                if ($transfer->from_location_id) {
                    $fromPs = ProductStock::getOrCreate($product->id, $transfer->from_location_id);
                    if ($fromPs->stock < $qty) {
                        throw new \Exception(
                            "Stok {$product->name} tidak mencukupi di {$transfer->fromLocation->name}. " .
                            "Tersedia: {$fromPs->stock}, dipindahkan: {$qty}"
                        );
                    }
                    $beforeFrom = $fromPs->stock;
                    $fromPs->decrementStock($qty);

                    StockAdjustmentLog::create([
                        'product_id'      => $product->id,
                        'location_id'     => $transfer->from_location_id,
                        'type'            => 'transfer_out',
                        'quantity_before' => $beforeFrom,
                        'quantity_change' => -$qty,
                        'quantity_after'  => $fromPs->stock,
                        'reference_type'  => StockTransfer::class,
                        'reference_id'    => $transfer->id,
                        'created_by'      => $approvedBy->id,
                        'notes'           => "Transfer ke {$transfer->toLocation->name}",
                        'created_at'      => now(),
                    ]);
                }

                // 2. Tambah stok di lokasi TUJUAN
                $toPs = ProductStock::getOrCreate($product->id, $transfer->to_location_id);
                $beforeTo = $toPs->stock;
                $toPs->incrementStock($qty);

                StockAdjustmentLog::create([
                    'product_id'      => $product->id,
                    'location_id'     => $transfer->to_location_id,
                    'type'            => 'transfer_in',
                    'quantity_before' => $beforeTo,
                    'quantity_change' => $qty,
                    'quantity_after'  => $toPs->stock,
                    'reference_type'  => StockTransfer::class,
                    'reference_id'    => $transfer->id,
                    'created_by'      => $approvedBy->id,
                    'notes'           => $transfer->from_location_id
                        ? "Transfer dari {$transfer->fromLocation->name}"
                        : "Pengadaan baru / stok masuk",
                    'created_at'      => now(),
                ]);

                // 3. Sync stok global produk
                $this->syncGlobalStock($product);
            }

            // Update status transfer
            $transfer->update([
                'status'      => 'approved',
                'approved_by' => $approvedBy->id,
                'approved_at' => now(),
            ]);
        });
    }

    /**
     * Reject transfer.
     *
     * @param StockTransfer $transfer
     * @param User          $rejectedBy
     * @param string        $reason
     * @throws \Exception
     */
    public function rejectTransfer(StockTransfer $transfer, User $rejectedBy, string $reason = ''): void
    {
        if (!in_array($transfer->status, ['requested', 'pending'])) {
            throw new \Exception('Transfer tidak bisa ditolak. Status saat ini: ' . $transfer->status);
        }

        $transfer->update([
            'status'           => 'rejected',
            'rejection_reason' => $reason,
            'approved_by'      => $rejectedBy->id,
            'approved_at'      => now(),
        ]);
    }

    /**
     * Batalkan transfer (oleh requester atau admin).
     *
     * @param StockTransfer $transfer
     * @throws \Exception
     */
    public function cancelTransfer(StockTransfer $transfer): void
    {
        if (!in_array($transfer->status, ['requested', 'pending'])) {
            throw new \Exception('Transfer tidak bisa dibatalkan. Status saat ini: ' . $transfer->status);
        }

        $transfer->update(['status' => 'cancelled']);
    }

    /**
     * Approve transfer dengan penyesuaian jumlah oleh admin.
     * Admin bisa mengubah jumlah tiap item (misal: kasir minta 5, gudang hanya ada 4).
     *
     * @param StockTransfer $transfer
     * @param User          $approvedBy
     * @param array         $approvedQuantities  [ transfer_item_id => float approved_qty ]
     * @throws \Exception
     */
    public function approveTransferWithAdjustment(StockTransfer $transfer, User $approvedBy, array $approvedQuantities): void
    {
        if (!in_array($transfer->status, ['requested', 'pending'])) {
            throw new \Exception('Transfer tidak bisa di-approve. Status saat ini: ' . $transfer->status);
        }

        DB::transaction(function () use ($transfer, $approvedBy, $approvedQuantities) {
            // Muat relasi
            $transfer->load('items.product', 'fromLocation', 'toLocation');

            // Validasi dan update approved_quantity tiap item
            foreach ($transfer->items as $item) {
                $approvedQty = isset($approvedQuantities[$item->id])
                    ? (float) $approvedQuantities[$item->id]
                    : $item->quantity; // default = jumlah asli jika tidak diubah

                // Validasi tidak boleh negatif
                if ($approvedQty < 0) {
                    throw new \Exception("Jumlah yang disetujui tidak boleh negatif untuk produk {$item->product->name}.");
                }

                // Validasi stok gudang cukup untuk jumlah yang disetujui
                if ($transfer->from_location_id && $approvedQty > 0) {
                    $ps = ProductStock::getOrCreate($item->product_id, $transfer->from_location_id);
                    if ($ps->stock < $approvedQty) {
                        throw new \Exception(
                            "Stok {$item->product->name} tidak mencukupi di gudang. " .
                            "Tersedia: {$ps->stock}, Jumlah disetujui: {$approvedQty}"
                        );
                    }
                }

                // Simpan jumlah yang disetujui ke kolom approved_quantity
                $item->update(['approved_quantity' => $approvedQty]);
            }

            // Refresh items setelah update
            $transfer->load('items.product');

            // Proses transfer stok untuk setiap item
            foreach ($transfer->items as $item) {
                $product     = $item->product;
                $qty         = $item->approved_quantity ?? $item->quantity;

                // Skip item yang disetujui 0 (admin tidak mengirimkan produk ini)
                if ($qty <= 0) {
                    continue;
                }

                // 1. Kurangi stok di lokasi ASAL (jika ada)
                if ($transfer->from_location_id) {
                    $fromPs = ProductStock::getOrCreate($product->id, $transfer->from_location_id);
                    $beforeFrom = $fromPs->stock;
                    $fromPs->decrementStock($qty);

                    StockAdjustmentLog::create([
                        'product_id'      => $product->id,
                        'location_id'     => $transfer->from_location_id,
                        'type'            => 'transfer_out',
                        'quantity_before' => $beforeFrom,
                        'quantity_change' => -$qty,
                        'quantity_after'  => $fromPs->stock,
                        'reference_type'  => StockTransfer::class,
                        'reference_id'    => $transfer->id,
                        'created_by'      => $approvedBy->id,
                        'notes'           => "Transfer ke {$transfer->toLocation->name}" .
                                            ($item->quantity != $qty ? " (disesuaikan dari {$item->quantity} → {$qty})" : ""),
                        'created_at'      => now(),
                    ]);
                }

                // 2. Tambah stok di lokasi TUJUAN
                $toPs = ProductStock::getOrCreate($product->id, $transfer->to_location_id);
                $beforeTo = $toPs->stock;
                $toPs->incrementStock($qty);

                StockAdjustmentLog::create([
                    'product_id'      => $product->id,
                    'location_id'     => $transfer->to_location_id,
                    'type'            => 'transfer_in',
                    'quantity_before' => $beforeTo,
                    'quantity_change' => $qty,
                    'quantity_after'  => $toPs->stock,
                    'reference_type'  => StockTransfer::class,
                    'reference_id'    => $transfer->id,
                    'created_by'      => $approvedBy->id,
                    'notes'           => $transfer->from_location_id
                        ? "Transfer dari {$transfer->fromLocation->name}" .
                          ($item->quantity != $qty ? " (disesuaikan dari {$item->quantity} → {$qty})" : "")
                        : "Pengadaan baru / stok masuk",
                    'created_at'      => now(),
                ]);

                // 3. Sync stok global produk
                $this->syncGlobalStock($product);
            }

            // Update status transfer menjadi approved
            $transfer->update([
                'status'      => 'approved',
                'approved_by' => $approvedBy->id,
                'approved_at' => now(),
            ]);
        });
    }


    // ═══════════════════════════════════════════════════════
    // PENJUALAN (DEDUCT STOCK)
    // ═══════════════════════════════════════════════════════

    /**
     * Kurangi stok saat penjualan di cabang kasir.
     * Dipanggil dari TransactionController::store().
     *
     * @param Product       $product
     * @param StockLocation $location   Lokasi cabang kasir
     * @param float         $qty
     * @param int           $transactionId
     * @param User          $soldBy
     * @return bool  true jika stok berhasil dikurangi, false jika stok tidak tersedia di cabang
     */
    public function deductSaleStock(
        Product $product,
        StockLocation $location,
        float $qty,
        int $transactionId,
        User $soldBy,
        ?string $customNote = null
    ): bool {
        if ($product->is_bundle) {
            $product->loadMissing('bundleItems.product');
            foreach ($product->bundleItems as $item) {
                $requiredQty = $item->quantity * $qty;
                $this->deductSaleStock(
                    $item->product,
                    $location,
                    $requiredQty,
                    $transactionId,
                    $soldBy,
                    $customNote ?? "Penjualan Paket Bundling: {$product->name} (x{$qty}) di {$location->name}"
                );
            }
            $this->syncGlobalStock($product);
            return true;
        }

        $ps = ProductStock::getOrCreate($product->id, $location->id);

        // Jika stok tidak cukup di lokasi ini, masih bisa jual tapi catat selisih
        $actualDeduct = min($qty, $ps->stock);
        $before = $ps->stock;

        $ps->stock = max(0, $ps->stock - $qty);
        $ps->save();

        StockAdjustmentLog::create([
            'product_id'      => $product->id,
            'location_id'     => $location->id,
            'type'            => 'sale',
            'quantity_before' => $before,
            'quantity_change' => -$qty,
            'quantity_after'  => $ps->stock,
            'reference_type'  => \App\Models\Transaction::class,
            'reference_id'    => $transactionId,
            'created_by'      => $soldBy->id,
            'notes'           => $customNote ?? "Penjualan di {$location->name}",
            'created_at'      => now(),
        ]);

        $this->syncGlobalStock($product);

        return true;
    }

    /**
     * Kurangi stok & catat omset ke tabel transactions saat pesanan online LUNAS.
     *
     * @param Order    $order
     * @param int|null $locationId Lokasi cabang pilihan admin (null = skip potong stok, hanya jika explicit)
     * @param bool     $deductStock Apakah stok ikut dipotong
     */
    public function deductOrderStock(Order $order, ?int $locationId = null, bool $deductStock = true): void
    {
        DB::transaction(function () use ($order, $locationId, $deductStock) {
            $onlineLocation = null;
            if ($locationId) {
                $onlineLocation = StockLocation::where('id', $locationId)
                    ->where('is_active', true)
                    ->first();
            }

            if (!$onlineLocation) {
                $onlineLocation = StockLocation::where('name', 'Cabang Rumah')
                    ->where('is_active', true)
                    ->first()
                    ?? StockLocation::gudang()->first()
                    ?? StockLocation::active()->first()
                    ?? StockLocation::first();
            }

            $order->loadMissing('orderItems.product');

            // Cek apakah stok untuk order ini sedang dalam kondisi terpotong (berdasarkan net balance mutasi)
            $isCurrentlyDeducted = $this->getNetDeductedOrderStocks($order->id)->isNotEmpty();

            if ($deductStock && $onlineLocation && !$isCurrentlyDeducted) {
                foreach ($order->orderItems as $item) {
                    if (!$item->product) {
                        continue;
                    }
                    $this->deductSingleProductOrderStock(
                        $item->product,
                        $onlineLocation,
                        (float) $item->qty,
                        $order
                    );
                }
            }

            // Integrasikan omset ke tabel transactions
            $trxCode = 'TRX-ONL-' . $order->order_code;
            $existingTrx = Transaction::where('transaction_code', $trxCode)->first();
            $branchName = $onlineLocation?->name ?? 'Online Shop';

            if ($existingTrx) {
                if ($existingTrx->payment_status === 'cancelled') {
                    $existingTrx->update([
                        'payment_status' => 'paid',
                        'branch' => $branchName,
                    ]);
                }
                return;
            }

            $itemsSummary = $order->orderItems->map(function ($item) {
                $name = $item->product->name ?? ('Produk #' . $item->product_id);
                $unit = $item->product->price_unit ?? 'pcs';
                return $name . ' (' . $item->qty . ' ' . $unit . ' x ' . (int) $item->price . ')';
            })->join(', ');

            $totalCost = $order->orderItems->sum(function ($item) {
                return round(($item->product->cost_price ?? 0) * (float) $item->qty);
            });

            $paymentMethod = match ($order->payment_channel) {
                'whatsapp' => 'WHATSAPP',
                'admin' => 'ADMIN',
                default => strtoupper((string) ($order->payment_channel ?: 'ONLINE')),
            };

            $totalDiscount = (int) ($order->coupon_discount ?? 0) + (int) ($order->referral_discount ?? 0);

            Transaction::create([
                'cashier_id'       => auth()->id() ?? User::where('role', 'admin')->first()?->id ?? User::first()?->id,
                'transaction_code' => $trxCode,
                'transaction_type' => 'online',
                'customer_name'    => $order->customer_name,
                'customer_phone'   => $order->customer_phone,
                'items_summary'    => $itemsSummary,
                'total_price'      => (int) $order->subtotal_amount,
                'discount'         => $totalDiscount,
                'shipping_cost'    => (int) $order->shipping_cost,
                'total_cost'       => (int) $totalCost,
                'payment_method'   => $paymentMethod,
                'payment_status'   => 'paid',
                'branch'           => $branchName,
            ]);
        });
    }

    /**
     * Helper untuk memotong stok satu produk (atau komponen bundlenya) untuk pesanan online.
     */
    private function deductSingleProductOrderStock(
        Product $product,
        StockLocation $location,
        float $qty,
        Order $order,
        ?string $customNote = null
    ): void {
        if ($product->is_bundle) {
            $product->loadMissing('bundleItems.product');
            foreach ($product->bundleItems as $item) {
                $requiredQty = $item->quantity * $qty;
                $this->deductSingleProductOrderStock(
                    $item->product,
                    $location,
                    $requiredQty,
                    $order,
                    $customNote ?? "Penjualan Online Paket Bundling: {$product->name} (x{$qty}) - {$order->order_code}"
                );
            }
            $this->syncGlobalStock($product);
            return;
        }

        $productStock = ProductStock::getOrCreate($product->id, $location->id);
        $qtyBefore = (float) $productStock->stock;

        // Kurangi stok (memastikan tidak negatif)
        $qtyAfter = max(0.00, $qtyBefore - $qty);
        $productStock->update(['stock' => $qtyAfter]);

        // Catat log mutasi stok POS untuk audit history
        StockAdjustmentLog::create([
            'product_id'      => $product->id,
            'location_id'     => $location->id,
            'type'            => 'sale',
            'quantity_before' => $qtyBefore,
            'quantity_change' => -$qty,
            'quantity_after'  => $qtyAfter,
            'reference_type'  => Order::class,
            'reference_id'    => $order->id,
            'created_by'      => auth()->id() ?? User::where('role', 'admin')->first()?->id ?? User::first()?->id,
            'notes'           => $customNote ?? 'Penjualan Online: ' . $order->order_code,
            'created_at'      => now(),
        ]);

        // Sinkronisasi stok global produk
        $this->syncGlobalStock($product);
    }

    // ═══════════════════════════════════════════════════════
    // PENGEMBALIAN STOK DARI TRANSAKSI HAPUS / BATAL
    // ═══════════════════════════════════════════════════════

    /**
     * Kembalikan stok produk saat transaksi dibatalkan atau dihapus.
     *
     * @param Transaction $transaction
     * @param string|null $reason
     * @return int Jumlah item produk yang dikembalikan stoknya
     */
    public function restoreTransactionStock(Transaction $transaction, ?string $reason = null): int
    {
        return DB::transaction(function () use ($transaction, $reason) {
            // 0. JIKA transaksi dicatat tanpa potong stok (barang sudah didata/dikeluarkan sebelumnya),
            // JANGAN kembalikan stok agar tidak menghasilkan stok siluman (phantom stock)!
            if (method_exists($transaction, 'isStockDeductionSkipped') && $transaction->isStockDeductionSkipped()) {
                return 0;
            }
            if ($transaction->items_summary && (
                str_contains($transaction->items_summary, '[Stok Sudah Didata]') ||
                str_contains($transaction->items_summary, '[Tanpa Potong Stok]') ||
                str_contains($transaction->items_summary, '[Piutang Manual]') ||
                str_starts_with($transaction->transaction_code, 'PTM-') ||
                str_contains($transaction->transaction_code, 'NOSTK') ||
                str_contains($transaction->transaction_code, '-NS-')
            )) {
                return 0;
            }

            // 0b. Transaksi mirroring Pesanan Online (TRX-ONL-...) mencatat mutasi stok di reference_type = Order::class.
            // Gunakan net balance Order::class agar tidak pernah terjadi pengembalian stok ganda atau stok siluman.
            if ($transaction->transaction_type === 'online' || str_starts_with((string) $transaction->transaction_code, 'TRX-ONL-')) {
                $orderCode = str_starts_with((string) $transaction->transaction_code, 'TRX-ONL-')
                    ? substr((string) $transaction->transaction_code, 8)
                    : '';
                $linkedOrder = $orderCode !== '' ? Order::where('order_code', $orderCode)->first() : null;
                if (!$linkedOrder) {
                    return 0;
                }

                $netDeducted = $this->getNetDeductedOrderStocks((int) $linkedOrder->id);
                if ($netDeducted->isEmpty()) {
                    return 0;
                }

                $restored = 0;
                $userId = auth()->id() ?? $transaction->cashier_id ?? User::first()?->id ?? 1;
                $note = $reason ?? "Pengembalian stok: Pesanan Online #{$linkedOrder->order_code} (transaksi dihapus/dibatalkan)";

                foreach ($netDeducted as $row) {
                    $product = Product::find($row['product_id']);
                    if (!$product || $row['qty'] <= 0) {
                        continue;
                    }

                    $ps = ProductStock::getOrCreate($product->id, $row['location_id']);
                    $before = (float) $ps->stock;
                    $after = $before + (float) $row['qty'];
                    $ps->update(['stock' => $after]);

                    StockAdjustmentLog::create([
                        'product_id'      => $product->id,
                        'location_id'     => $row['location_id'],
                        'type'            => 'return',
                        'quantity_before' => $before,
                        'quantity_change' => (float) $row['qty'],
                        'quantity_after'  => $after,
                        'reference_type'  => Order::class,
                        'reference_id'    => $linkedOrder->id,
                        'created_by'      => $userId,
                        'notes'           => $note,
                        'created_at'      => now(),
                    ]);

                    $this->syncGlobalStock($product);
                    $restored++;
                }

                return $restored;
            }

            // 1. Cek apakah stok transaksi ini sudah pernah dikembalikan sebelumnya (mencegah dobel kembalikan)
            $alreadyReturned = StockAdjustmentLog::where('reference_type', Transaction::class)
                ->where('reference_id', $transaction->id)
                ->where('type', 'return')
                ->exists();

            if ($alreadyReturned) {
                return 0;
            }

            $restoredCount = 0;
            $defaultReason = $reason ?? "Pengembalian stok: Transaksi #{$transaction->transaction_code} dibatalkan / dihapus";
            $userId = auth()->id() ?? $transaction->cashier_id ?? User::first()?->id ?? 1;

            // 2. Cek apakah ada catatan mutasi penjualan (StockAdjustmentLog) terkait transaksi ini
            $saleLogs = StockAdjustmentLog::where('reference_type', Transaction::class)
                ->where('reference_id', $transaction->id)
                ->where('type', 'sale')
                ->get();

            if ($saleLogs->isNotEmpty()) {
                foreach ($saleLogs as $log) {
                    $qtyToReturn = abs((float) $log->quantity_change);
                    if ($qtyToReturn <= 0) continue;

                    $product = Product::find($log->product_id);
                    if (!$product) continue;

                    $locationId = $log->location_id;
                    $ps = ProductStock::getOrCreate($product->id, $locationId);
                    $before = (float) $ps->stock;
                    $after = $before + $qtyToReturn;
                    $ps->update(['stock' => $after]);

                    StockAdjustmentLog::create([
                        'product_id'      => $product->id,
                        'location_id'     => $locationId,
                        'type'            => 'return',
                        'quantity_before' => $before,
                        'quantity_change' => $qtyToReturn,
                        'quantity_after'  => $after,
                        'reference_type'  => Transaction::class,
                        'reference_id'    => $transaction->id,
                        'created_by'      => $userId,
                        'notes'           => $defaultReason,
                        'created_at'      => now(),
                    ]);

                    $this->syncGlobalStock($product);
                    $restoredCount++;
                }
            } else {
                // Fallback: Jika tidak ada log mutasi (misal transaksi partai/wholesale lama atau manual),
                // parse items dari items_summary dan kembalikan ke cabang transaksi
                $location = StockLocation::findByBranchName($transaction->branch);
                if (!$location) {
                    $location = StockLocation::where('name', 'Cabang Rumah')->first() 
                        ?? StockLocation::gudang()->first() 
                        ?? StockLocation::first();
                }

                $items = $transaction->parsed_items;
                foreach ($items as $item) {
                    $product = Product::where('name', $item['name'])->first();
                    if (!$product) continue;

                    $qtyToReturn = (float) $item['qty'];
                    if ($qtyToReturn <= 0) continue;

                    if ($product->is_bundle) {
                        $product->loadMissing('bundleItems.product');
                        foreach ($product->bundleItems as $bItem) {
                            $subQty = $bItem->quantity * $qtyToReturn;
                            if ($location) {
                                $ps = ProductStock::getOrCreate($bItem->product->id, $location->id);
                                $before = (float) $ps->stock;
                                $after = $before + $subQty;
                                $ps->update(['stock' => $after]);

                                StockAdjustmentLog::create([
                                    'product_id'      => $bItem->product->id,
                                    'location_id'     => $location->id,
                                    'type'            => 'return',
                                    'quantity_before' => $before,
                                    'quantity_change' => $subQty,
                                    'quantity_after'  => $after,
                                    'reference_type'  => Transaction::class,
                                    'reference_id'    => $transaction->id,
                                    'created_by'      => $userId,
                                    'notes'           => $defaultReason . " (Paket Bundling: {$product->name})",
                                    'created_at'      => now(),
                                ]);

                                $this->syncGlobalStock($bItem->product);
                            }
                        }
                        $this->syncGlobalStock($product);
                        $restoredCount++;
                    } else {
                        if ($location) {
                            $ps = ProductStock::getOrCreate($product->id, $location->id);
                            $before = (float) $ps->stock;
                            $after = $before + $qtyToReturn;
                            $ps->update(['stock' => $after]);

                            StockAdjustmentLog::create([
                                'product_id'      => $product->id,
                                'location_id'     => $location->id,
                                'type'            => 'return',
                                'quantity_before' => $before,
                                'quantity_change' => $qtyToReturn,
                                'quantity_after'  => $after,
                                'reference_type'  => Transaction::class,
                                'reference_id'    => $transaction->id,
                                'created_by'      => $userId,
                                'notes'           => $defaultReason,
                                'created_at'      => now(),
                            ]);

                            $this->syncGlobalStock($product);
                        } else {
                            $product->increment('stock', $qtyToReturn);
                            \App\Support\PosCache::flushProducts();
                        }
                        $restoredCount++;
                    }
                }
            }

            return $restoredCount;
        });
    }

    /**
     * Potong kembali stok jika transaksi yang sebelumnya berstatus batal diubah menjadi lunas/tempo.
     *
     * @param Transaction $transaction
     * @param string|null $reason
     * @return int
     */
    public function reDeductTransactionStock(Transaction $transaction, ?string $reason = null): int
    {
        return DB::transaction(function () use ($transaction, $reason) {
            // Cek apakah memang pernah dikembalikan stoknya
            $returnLogs = StockAdjustmentLog::where('reference_type', Transaction::class)
                ->where('reference_id', $transaction->id)
                ->where('type', 'return')
                ->get();

            if ($returnLogs->isEmpty()) {
                return 0;
            }

            $deductedCount = 0;
            $defaultReason = $reason ?? "Potong ulang stok: Transaksi #{$transaction->transaction_code} diaktifkan kembali";
            $userId = auth()->id() ?? $transaction->cashier_id ?? User::first()?->id ?? 1;

            foreach ($returnLogs as $retLog) {
                $qtyToDeduct = (float) $retLog->quantity_change;
                if ($qtyToDeduct <= 0) continue;

                $product = Product::find($retLog->product_id);
                if (!$product) continue;

                $ps = ProductStock::getOrCreate($product->id, $retLog->location_id);
                $before = (float) $ps->stock;
                $after = max(0.0, $before - $qtyToDeduct);
                $ps->update(['stock' => $after]);

                StockAdjustmentLog::create([
                    'product_id'      => $product->id,
                    'location_id'     => $retLog->location_id,
                    'type'            => 'sale',
                    'quantity_before' => $before,
                    'quantity_change' => -$qtyToDeduct,
                    'quantity_after'  => $after,
                    'reference_type'  => Transaction::class,
                    'reference_id'    => $transaction->id,
                    'created_by'      => $userId,
                    'notes'           => $defaultReason,
                    'created_at'      => now(),
                ]);

                $this->syncGlobalStock($product);
                $deductedCount++;
            }

            // Hapus log return agar siklus bisa berulang jika dibatalkan lagi di masa depan
            StockAdjustmentLog::where('reference_type', Transaction::class)
                ->where('reference_id', $transaction->id)
                ->where('type', 'return')
                ->delete();

            return $deductedCount;
        });
    }

    /**
     * Kembalikan stok pesanan online yang dibatalkan / gagal / dihapus.
     *
    /**
     * Hitung net potongan stok yang sedang aktif ditahan oleh sebuah Order per (product_id, location_id).
     * Mengembalikan koleksi item dengan net_change < -0.0001 (artinya masih terpotong sebesar qty = abs(net_change)).
     */
    private function getNetDeductedOrderStocks(int $orderId): \Illuminate\Support\Collection
    {
        $logs = StockAdjustmentLog::where('reference_type', Order::class)
            ->where('reference_id', $orderId)
            ->get(['product_id', 'location_id', 'quantity_change']);

        if ($logs->isEmpty()) {
            return collect();
        }

        return $logs
            ->groupBy(fn ($l) => $l->product_id . ':' . $l->location_id)
            ->map(function ($group) {
                $first = $group->first();
                $net = (float) $group->sum('quantity_change');
                return [
                    'product_id'  => (int) $first->product_id,
                    'location_id' => (int) $first->location_id,
                    'net_change'  => $net,
                    'qty'         => abs($net),
                ];
            })
            ->filter(fn ($row) => $row['net_change'] < -0.0001)
            ->values();
    }

    /**
     * Ambil ID lokasi cabang tempat stok pesanan online saat ini sedang dipotong (atau null jika tidak/belum dipotong).
     */
    public function getActiveOrderDeductionLocationId(Order $order): ?int
    {
        $active = $this->getNetDeductedOrderStocks((int) $order->id)->first();
        return $active ? (int) $active['location_id'] : null;
    }

    /**
     * Sinkronkan mutasi stok & catatan omset Transaction setelah pesanan online diedit oleh Admin.
     */
    public function syncEditedOrder(Order $order, ?int $locationId = null, bool $deductStock = true): void
    {
        DB::transaction(function () use ($order, $locationId, $deductStock) {
            $userId = auth()->id() ?? User::where('role', 'admin')->first()?->id ?? User::first()?->id ?? 1;

            // 1. Kembalikan seluruh potongan stok aktif dari item/cabang sebelum edit (0 phantom stock jika sebelumnya tanpa potong stok)
            $netDeducted = $this->getNetDeductedOrderStocks((int) $order->id);
            foreach ($netDeducted as $row) {
                $product = Product::find($row['product_id']);
                if (!$product) {
                    continue;
                }
                $qtyToReturn = (float) $row['qty'];
                if ($qtyToReturn <= 0) {
                    continue;
                }

                $ps = ProductStock::getOrCreate($product->id, $row['location_id']);
                $before = (float) $ps->stock;
                $after = $before + $qtyToReturn;
                $ps->update(['stock' => $after]);

                StockAdjustmentLog::create([
                    'product_id'      => $product->id,
                    'location_id'     => $row['location_id'],
                    'type'            => 'return',
                    'quantity_before' => $before,
                    'quantity_change' => $qtyToReturn,
                    'quantity_after'  => $after,
                    'reference_type'  => Order::class,
                    'reference_id'    => $order->id,
                    'created_by'      => $userId,
                    'notes'           => "Revisi Pesanan Online (kembalikan stok lama): #{$order->order_code}",
                    'created_at'      => now(),
                ]);

                $this->syncGlobalStock($product);
            }

            $trxCode = 'TRX-ONL-' . $order->order_code;
            $existingTrx = Transaction::where('transaction_code', $trxCode)->first();

            // 2. Jika status pembayaran bukan paid (pending / failed), hapus mirroring Transaction
            if ($order->payment_status !== 'paid') {
                if ($existingTrx) {
                    $existingTrx->delete();
                }
                return;
            }

            // 3. Jika status pembayaran paid: potong stok item terbaru (jika cabang dipilih) & update/buat Transaction
            $order->load('orderItems.product');

            $onlineLocation = null;
            if ($deductStock && $locationId) {
                $onlineLocation = StockLocation::where('id', $locationId)
                    ->where('is_active', true)
                    ->first();
            }

            if ($deductStock && $onlineLocation) {
                foreach ($order->orderItems as $item) {
                    if (!$item->product) {
                        continue;
                    }
                    $this->deductSingleProductOrderStock(
                        $item->product,
                        $onlineLocation,
                        (float) $item->qty,
                        $order,
                        "Penjualan Online (Update): {$order->order_code}"
                    );
                }
            }

            $itemsSummary = $order->orderItems->map(function ($item) {
                $name = $item->product->name ?? ('Produk #' . $item->product_id);
                $unit = $item->product->price_unit ?? 'pcs';
                return $name . ' (' . $item->qty . ' ' . $unit . ' x ' . (int) $item->price . ')';
            })->join(', ');

            $totalCost = $order->orderItems->sum(function ($item) {
                return round(($item->product->cost_price ?? 0) * (float) $item->qty);
            });

            $paymentMethod = match ($order->payment_channel) {
                'whatsapp' => 'WHATSAPP',
                'admin'    => 'ADMIN',
                default    => strtoupper((string) ($order->payment_channel ?: 'ONLINE')),
            };

            $totalDiscount = (int) ($order->coupon_discount ?? 0) + (int) ($order->referral_discount ?? 0);
            $branchName = ($deductStock && $onlineLocation)
                ? $onlineLocation->name
                : ($existingTrx?->branch ?? 'Online Shop');

            if ($existingTrx) {
                $existingTrx->update([
                    'customer_name'  => $order->customer_name,
                    'customer_phone' => $order->customer_phone,
                    'items_summary'  => $itemsSummary,
                    'total_price'    => (int) $order->subtotal_amount,
                    'discount'       => $totalDiscount,
                    'shipping_cost'  => (int) $order->shipping_cost,
                    'total_cost'     => (int) $totalCost,
                    'payment_status' => 'paid',
                    'branch'         => $branchName,
                ]);
            } else {
                Transaction::create([
                    'cashier_id'       => $userId,
                    'transaction_code' => $trxCode,
                    'transaction_type' => 'online',
                    'customer_name'    => $order->customer_name,
                    'customer_phone'   => $order->customer_phone,
                    'items_summary'    => $itemsSummary,
                    'total_price'      => (int) $order->subtotal_amount,
                    'discount'         => $totalDiscount,
                    'shipping_cost'    => (int) $order->shipping_cost,
                    'total_cost'       => (int) $totalCost,
                    'payment_method'   => $paymentMethod,
                    'payment_status'   => 'paid',
                    'branch'           => $branchName,
                ]);
            }
        });
    }

    /**
     * @param Order $order
     * @param string|null $reason
     * @return int
     */
    public function restoreOrderStock(Order $order, ?string $reason = null): int
    {
        return DB::transaction(function () use ($order, $reason) {
            $restoredCount = 0;
            $defaultReason = $reason ?? "Pengembalian stok: Pesanan Online #{$order->order_code} dibatalkan / dihapus";
            $userId = auth()->id() ?? User::where('role', 'admin')->first()?->id ?? User::first()?->id ?? 1;

            $netDeducted = $this->getNetDeductedOrderStocks((int) $order->id);
            $hasAnyOrderLogs = StockAdjustmentLog::where('reference_type', Order::class)
                ->where('reference_id', $order->id)
                ->exists();
            $trxCode = 'TRX-ONL-' . $order->order_code;
            $trx = Transaction::where('transaction_code', $trxCode)->first();

            if ($netDeducted->isNotEmpty()) {
                foreach ($netDeducted as $row) {
                    $qtyToReturn = (float) $row['qty'];
                    if ($qtyToReturn <= 0) continue;

                    $product = Product::find($row['product_id']);
                    if (!$product) continue;

                    $ps = ProductStock::getOrCreate($product->id, $row['location_id']);
                    $before = (float) $ps->stock;
                    $after = $before + $qtyToReturn;
                    $ps->update(['stock' => $after]);

                    StockAdjustmentLog::create([
                        'product_id'      => $product->id,
                        'location_id'     => $row['location_id'],
                        'type'            => 'return',
                        'quantity_before' => $before,
                        'quantity_change' => $qtyToReturn,
                        'quantity_after'  => $after,
                        'reference_type'  => Order::class,
                        'reference_id'    => $order->id,
                        'created_by'      => $userId,
                        'notes'           => $defaultReason,
                        'created_at'      => now(),
                    ]);

                    $this->syncGlobalStock($product);
                    $restoredCount++;
                }
            } elseif (!$hasAnyOrderLogs && !$trx) {
                // Fallback khusus order legacy lama yang pernah lunas sebelum sistem TRX-ONL & log mutasi ada
                if ($order->payment_status === 'paid' || $order->status === 'paid') {
                    $onlineLocation = StockLocation::where('name', 'Cabang Rumah')->first() 
                        ?? StockLocation::gudang()->first() 
                        ?? StockLocation::first();

                    $order->loadMissing('orderItems.product');
                    foreach ($order->orderItems as $item) {
                        $product = $item->product;
                        if (!$product) continue;

                        $qtyToReturn = (float) $item->qty;
                        if ($onlineLocation) {
                            $ps = ProductStock::getOrCreate($product->id, $onlineLocation->id);
                            $before = (float) $ps->stock;
                            $after = $before + $qtyToReturn;
                            $ps->update(['stock' => $after]);

                            StockAdjustmentLog::create([
                                'product_id'      => $product->id,
                                'location_id'     => $onlineLocation->id,
                                'type'            => 'return',
                                'quantity_before' => $before,
                                'quantity_change' => $qtyToReturn,
                                'quantity_after'  => $after,
                                'reference_type'  => Order::class,
                                'reference_id'    => $order->id,
                                'created_by'      => $userId,
                                'notes'           => $defaultReason,
                                'created_at'      => now(),
                            ]);

                            $this->syncGlobalStock($product);
                            $restoredCount++;
                        }
                    }
                }
            }

            // Juga batalkan transaksi mirroring jika ada
            $trxCode = 'TRX-ONL-' . $order->order_code;
            $trx = Transaction::where('transaction_code', $trxCode)->first();
            if ($trx) {
                $trx->update(['payment_status' => 'cancelled']);
            }

            return $restoredCount;
        });
    }

    // ═══════════════════════════════════════════════════════
    // KOREKSI STOK MANUAL
    // ═══════════════════════════════════════════════════════

    /**
     * Koreksi stok manual oleh admin/owner.
     *
     * @param Product       $product
     * @param StockLocation $location
     * @param float         $newQty    Jumlah stok yang benar
     * @param User          $by
     * @param string        $reason
     */
    public function adjustStock(
        Product $product,
        StockLocation $location,
        float $newQty,
        User $by,
        string $reason = ''
    ): void {
        DB::transaction(function () use ($product, $location, $newQty, $by, $reason) {
            $ps = ProductStock::getOrCreate($product->id, $location->id);
            $before = $ps->stock;
            $change = $newQty - $before;

            $ps->stock = $newQty;
            $ps->save();

            StockAdjustmentLog::create([
                'product_id'      => $product->id,
                'location_id'     => $location->id,
                'type'            => 'adjustment',
                'quantity_before' => $before,
                'quantity_change' => $change,
                'quantity_after'  => $newQty,
                'created_by'      => $by->id,
                'notes'           => $reason ?: 'Koreksi stok manual',
                'created_at'      => now(),
            ]);

            $this->syncGlobalStock($product);
        });
    }

    // ═══════════════════════════════════════════════════════
    // SINKRONISASI & REPORTING
    // ═══════════════════════════════════════════════════════

    /**
     * Sinkronisasi kolom 'stock' di tabel products (agregat total semua lokasi).
     * Kolom ini dipertahankan untuk backward compatibility.
     *
     * @param Product $product
     */
    public function syncGlobalStock(Product $product): void
    {
        if ($product->is_bundle) {
            $totalVirtualStock = 0.0;
            $locations = StockLocation::where('is_active', true)->get();
            foreach ($locations as $loc) {
                $totalVirtualStock += $product->getStockAtLocation($loc->id);
            }
            $product->update(['stock' => $totalVirtualStock]);
            return;
        }

        // Hitung total stok dari product_stocks
        $totalStock = (float) ProductStock::where('product_id', $product->id)->sum('stock');

        // Jalankan migrasi stock dari kolom legacy ke tabel product_stocks
        // HANYA jika data product_stocks masih 0 dan legacy stock ada nilainya
        if ($totalStock == 0 && (float) $product->getRawOriginal('stock') > 0) {
            $hasAnyStockRecord = ProductStock::where('product_id', $product->id)->exists();
            if (!$hasAnyStockRecord) {
                $mainLocation = StockLocation::gudang()->first() ?? StockLocation::first();
                if ($mainLocation) {
                    ProductStock::create([
                        'product_id'  => $product->id,
                        'location_id' => $mainLocation->id,
                        'stock'       => (float) $product->getRawOriginal('stock'),
                    ]);
                    $totalStock = (float) $product->getRawOriginal('stock');
                }
            }
        }

        $product->update(['stock' => $totalStock]);
    }

    /**
     * Sinkronisasi stok global untuk semua produk.
     */
    public function syncAllGlobalStocks(): void
    {
        Product::each(function (Product $product) {
            $this->syncGlobalStock($product);
        });
    }

    /**
     * Ambil daftar produk dengan stok kritis per lokasi.
     *
     * @param float $threshold  Batas minimum stok
     * @return array
     */
    public function getLowStockAlerts(float $threshold = 10): array
    {
        return ProductStock::with(['product', 'location'])
            ->where('stock', '<=', $threshold)
            ->where('stock', '>', 0) // Tampilkan yang hampir habis juga
            ->orderBy('stock')
            ->get()
            ->groupBy('location.name')
            ->map(function ($stocks) {
                return $stocks->map(fn($ps) => [
                    'product'  => $ps->product->name,
                    'stock'    => $ps->stock,
                    'unit'     => $ps->product->price_unit,
                    'location' => $ps->location->name,
                ]);
            })
            ->toArray();
    }

    /**
     * Ambil matrix stok: semua produk × semua lokasi.
     * Format: ['product_id' => ['location_id' => qty, ...], ...]
     *
     * @return array
     */
    public function getStockMatrix(): array
    {
        $allStocks = ProductStock::with(['product', 'location'])
            ->get()
            ->groupBy('product_id');

        $matrix = [];
        foreach ($allStocks as $productId => $stocks) {
            foreach ($stocks as $ps) {
                $matrix[$productId][$ps->location_id] = $ps->stock;
            }
        }
        return $matrix;
    }

    /**
     * Memproses repack / pecah stok dari produk bulk ke produk eceran/kemasan kecil.
     *
     * @param int    $locationId
     * @param int    $sourceProductId
     * @param float  $sourceQty
     * @param array  $targets
     * @param int    $userId
     * @param string $notes
     * @return \App\Models\RepackLog
     * @throws \Exception
     */
    public function repackProduct(
        int $locationId,
        int $sourceProductId,
        float $sourceQty,
        array $targets,
        int $userId,
        string $notes = '',
        bool $updateTargetCostPrice = true
    ): \App\Models\RepackLog {
        $repackLog = DB::transaction(function () use ($locationId, $sourceProductId, $sourceQty, $targets, $userId, $notes, $updateTargetCostPrice) {
            $sourceProduct = Product::findOrFail($sourceProductId);

            // 1. Validasi stok sumber & potong stok di lokasi terpilih (lock baris stok)
            ProductStock::getOrCreate($sourceProductId, $locationId);
            $sourcePs = ProductStock::where('product_id', $sourceProductId)
                ->where('location_id', $locationId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($sourcePs->stock < $sourceQty) {
                throw new \Exception(
                    "Stok {$sourceProduct->name} tidak mencukupi untuk di-repack. " .
                    "Tersedia: {$sourcePs->stock}, diminta: {$sourceQty}"
                );
            }

            $beforeSource = $sourcePs->stock;
            $sourcePs->decrementStock($sourceQty);

            // Log mutasi stok produk asal
            StockAdjustmentLog::create([
                'product_id'      => $sourceProductId,
                'location_id'     => $locationId,
                'type'            => 'adjustment',
                'quantity_before' => $beforeSource,
                'quantity_change' => -$sourceQty,
                'quantity_after'  => $sourcePs->stock,
                'created_by'      => $userId,
                'notes'           => "Pecah stok / repack (Bahan Baku) - Kode RPK",
                'created_at'      => now(),
            ]);

            $this->syncGlobalStock($sourceProduct);

            // 2. Buat header log repack
            $repackLog = \App\Models\RepackLog::create([
                'repack_code'       => \App\Models\RepackLog::generateCode(),
                'location_id'       => $locationId,
                'source_product_id' => $sourceProductId,
                'source_quantity'   => $sourceQty,
                'created_by'        => $userId,
                'notes'             => $notes ?: 'Pecah stok / kemas ulang',
                'created_at'        => now(),
            ]);

            // 3. Kalkulasi total HPP (Harga Modal) bahan baku
            $totalSourceCost = $sourceProduct->cost_price * $sourceQty;

            // Hitung total ekivalen yield dalam unit source
            $totalSourceEquivalents = 0.0;
            $targetDataList = [];

            foreach ($targets as $target) {
                $targetProductId = $target['target_product_id'];
                $targetQty = floatval($target['target_quantity']);
                $packagingCost = intval($target['additional_packaging_cost'] ?? 0);

                if ($targetQty <= 0) {
                    continue;
                }

                // Cari conversion_rate dari database
                $conversion = \App\Models\ProductConversion::where('source_product_id', $sourceProductId)
                    ->where('target_product_id', $targetProductId)
                    ->first();
                $rate = $conversion ? floatval($conversion->conversion_rate) : 1.0;
                if ($rate <= 0) {
                    $rate = 1.0;
                }

                $sourceEquivalent = $targetQty / $rate;
                $totalSourceEquivalents += $sourceEquivalent;

                $targetDataList[] = [
                    'product_id'         => $targetProductId,
                    'quantity'           => $targetQty,
                    'rate'               => $rate,
                    'source_equivalent'  => $sourceEquivalent,
                    'packaging_cost'     => $packagingCost,
                ];
            }

            // Jika tidak ada target valid, batalkan
            if (empty($targetDataList)) {
                throw new \Exception("Daftar produk hasil repack tidak valid.");
            }

            // Hindari division by zero jika yield = 0
            $totalSourceEquivalentsForCost = $totalSourceEquivalents > 0 ? $totalSourceEquivalents : 1.0;

            // 4. Tambah stok untuk setiap produk target & update cost_price
            foreach ($targetDataList as $item) {
                $targetProduct = Product::findOrFail($item['product_id']);
                $targetQty     = $item['quantity'];

                // Tambah stok di lokasi
                $targetPs = ProductStock::getOrCreate($item['product_id'], $locationId);
                $beforeTarget = $targetPs->stock;
                $targetPs->incrementStock($targetQty);

                // Hitung HPP per unit
                // Rumus: (bagian total source cost yang diserap / kuantitas target) + biaya kemasan per unit
                // Bagian total source cost diserap = (ekivalen unit / total ekivalen) * totalSourceCost
                $allocatedSourceCost = ($item['source_equivalent'] / $totalSourceEquivalentsForCost) * $totalSourceCost;
                $unitSourceCost = $targetQty > 0 ? ($allocatedSourceCost / $targetQty) : 0;
                $calculatedCostPrice = round($unitSourceCost + $item['packaging_cost']);

                // Log repack item
                \App\Models\RepackLogItem::create([
                    'repack_log_id'             => $repackLog->id,
                    'target_product_id'         => $item['product_id'],
                    'target_quantity'           => $targetQty,
                    'additional_packaging_cost' => $item['packaging_cost'],
                    'calculated_cost_price'      => $calculatedCostPrice,
                ]);

                // Log mutasi stok produk target
                StockAdjustmentLog::create([
                    'product_id'      => $item['product_id'],
                    'location_id'     => $locationId,
                    'type'            => 'adjustment',
                    'quantity_before' => $beforeTarget,
                    'quantity_change' => $targetQty,
                    'quantity_after'  => $targetPs->stock,
                    'created_by'      => $userId,
                    'notes'           => "Hasil repack - Kode {$repackLog->repack_code}",
                    'created_at'      => now(),
                ]);

                $this->syncGlobalStock($targetProduct);

                // Update cost price produk hasil repack hanya jika diizinkan (Admin)
                if ($updateTargetCostPrice) {
                    $targetProduct->update([
                        'cost_price' => $calculatedCostPrice
                    ]);
                }
            }

            return $repackLog;
        });

        \App\Support\PosCache::flushProducts();

        return $repackLog;
    }
}
