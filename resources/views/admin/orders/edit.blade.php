<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.orders.show', $order) }}"
                   class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl transition"
                   title="Kembali ke Detail Pesanan">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-extrabold text-slate-800 dark:text-purple-100 leading-tight text-lg">Edit Pesanan Online</h2>
                    <p class="text-xs font-mono text-emerald-600 font-bold">{{ $order->order_code }}</p>
                </div>
            </div>
            <a href="{{ route('admin.orders.index') }}"
               class="px-3.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">
                Daftar Pesanan
            </a>
        </div>
    </x-slot>

    <style>
        .aoc-wrap { width: 100%; max-width: 1180px; margin: 0 auto; }
        .aoc-grid { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(0, 1fr); gap: 24px; align-items: start; }
        .aoc-col { display: flex; flex-direction: column; gap: 20px; min-width: 0; }
        .aoc-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px;
            padding: 22px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .dark .aoc-card { background: #1e1635; border-color: rgba(139, 92, 246, 0.2); }
        .aoc-card--sticky { position: sticky; top: 20px; }
        .aoc-title {
            font-size: 13px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em;
            color: #065f46; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 16px;
        }
        .dark .aoc-title { color: #34d399; border-color: rgba(139, 92, 246, 0.2); }
        .aoc-row-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 14px; }
        .aoc-row-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 14px; }
        .aoc-field { margin-bottom: 14px; }
        .aoc-field:last-child { margin-bottom: 0; }
        .aoc-label { display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 6px; }
        .dark .aoc-label { color: #cbd5e1; }
        .aoc-input {
            width: 100%; border: 1.5px solid #cbd5e1; border-radius: 12px; padding: 9px 12px;
            font-size: 13.5px; font-weight: 600; color: #0f172a; background: #ffffff;
            box-sizing: border-box;
        }
        .aoc-input:focus { outline: none; border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14); }
        .dark .aoc-input { background: #140e29; border-color: rgba(139, 92, 246, 0.3); color: #f8fafc; }
        .aoc-hint {
            margin-top: 6px; font-size: 11.5px; color: #64748b; line-height: 1.45;
        }
        .aoc-products-list {
            display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px;
            max-height: 290px; overflow-y: auto; padding-right: 4px; margin-top: 12px;
        }
        .aoc-prod-btn {
            text-align: left; padding: 11px 12px; border-radius: 14px;
            border: 1.5px solid #e2e8f0; background: #ffffff; cursor: pointer;
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .aoc-prod-btn:hover { border-color: #059669; background: #ecfdf5; }
        .dark .aoc-prod-btn { background: #140e29; border-color: rgba(139, 92, 246, 0.25); }
        .aoc-prod-name { font-size: 12.5px; font-weight: 700; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .dark .aoc-prod-name { color: #f1f5f9; }
        .aoc-prod-meta { font-size: 11px; color: #64748b; margin-top: 2px; font-variant-numeric: tabular-nums; }
        .aoc-plus {
            width: 26px; height: 26px; border-radius: 8px; background: #d1fae5; color: #065f46;
            font-weight: 800; font-size: 14px; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .aoc-cart-list { display: flex; flex-direction: column; gap: 10px; max-height: 380px; overflow-y: auto; }
        .aoc-cart-item {
            padding: 12px; border-radius: 14px; background: #f8fafc; border: 1px solid #e2e8f0;
            display: flex; flex-direction: column; gap: 8px;
        }
        .dark .aoc-cart-item { background: #140e29; border-color: rgba(139, 92, 246, 0.25); }
        .aoc-cart-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
        .aoc-cart-controls { display: grid; grid-template-columns: minmax(0, 0.9fr) minmax(0, 1.35fr); gap: 8px; align-items: end; }
        .aoc-mini-label { display: block; font-size: 10.5px; font-weight: 700; color: #64748b; margin-bottom: 3px; text-transform: uppercase; letter-spacing: 0.03em; }
        .dark .aoc-mini-label { color: #94a3b8; }
        .aoc-qty-wrap { display: flex; align-items: center; gap: 5px; }
        .aoc-qty-input {
            width: 72px; border: 1.5px solid #cbd5e1; border-radius: 8px; padding: 5px 8px;
            font-size: 13px; font-weight: 700; color: #0f172a; background: #fff; box-sizing: border-box;
        }
        .aoc-price-wrap {
            display: flex; align-items: center; border: 1.5px solid #cbd5e1; border-radius: 8px;
            background: #fff; overflow: hidden; transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .aoc-price-wrap:focus-within { border-color: #059669; box-shadow: 0 0 0 2px rgba(5, 150, 105, 0.14); }
        .aoc-price-wrap--cheaper { border-color: #10b981; background: #f0fdf4; }
        .aoc-price-wrap--higher { border-color: #f59e0b; background: #fffbeb; }
        .aoc-price-prefix {
            padding: 5px 6px 5px 8px; font-size: 11.5px; font-weight: 700; color: #64748b; user-select: none;
        }
        .aoc-price-input {
            width: 100%; min-width: 0; border: none; background: transparent; padding: 5px 8px 5px 2px;
            font-size: 13px; font-weight: 700; color: #0f172a; font-variant-numeric: tabular-nums;
            outline: none; box-sizing: border-box;
        }
        .dark .aoc-qty-input, .dark .aoc-price-wrap { background: #1e1635; border-color: rgba(139, 92, 246, 0.35); }
        .dark .aoc-qty-input, .dark .aoc-price-input { color: #f8fafc; }
        .aoc-cart-bottom { display: flex; justify-content: space-between; align-items: center; gap: 8px; padding-top: 6px; border-top: 1px dashed #e2e8f0; }
        .dark .aoc-cart-bottom { border-color: rgba(139, 92, 246, 0.2); }
        .aoc-price-badge {
            display: inline-flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700;
            padding: 2px 7px; border-radius: 999px;
        }
        .aoc-price-badge--cheaper { background: #dcfce7; color: #166534; }
        .aoc-price-badge--higher { background: #fef3c7; color: #92400e; }
        .aoc-price-reset {
            border: none; background: none; color: #475569; font-size: 11px; font-weight: 700;
            text-decoration: underline; cursor: pointer; padding: 0 2px;
        }
        .aoc-price-reset:hover { color: #0f172a; }
        .aoc-promo-tag {
            display: inline-block; margin-top: 3px; padding: 1.5px 6px; border-radius: 999px;
            background: #fef3c7; color: #92400e; font-size: 10px; font-weight: 800;
        }
        .aoc-gift-nudge {
            margin-bottom: 12px; padding: 10px 12px; border-radius: 12px;
            background: #fffbeb; border: 1px solid #fde68a; font-size: 12px; color: #78350f;
        }
        .aoc-gift-bar { width: 100%; height: 6px; background: #fde68a; border-radius: 999px; overflow: hidden; margin-top: 6px; }
        .aoc-gift-bar > div { height: 100%; background: #d97706; border-radius: 999px; }
        .aoc-gift-box {
            margin-bottom: 12px; padding: 12px; border-radius: 14px;
            background: #ecfdf5; border: 2px solid #34d399; display: flex; flex-direction: column; gap: 8px;
        }
        .aoc-gift-pill {
            display: inline-block; padding: 2px 8px; border-radius: 999px;
            background: #065f46; color: #fff; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em;
        }
        .aoc-gift-btn {
            width: 100%; text-align: left; padding: 8px 11px; border: none; border-radius: 10px;
            background: #047857; color: #fff; font-size: 12px; font-weight: 800; cursor: pointer;
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
        }
        .aoc-gift-btn:hover { background: #065f46; }
        .aoc-cart-item--gift { background: #ecfdf5 !important; border-color: #6ee7b7 !important; }
        .aoc-auto-promo-bar {
            margin-bottom: 10px; padding: 9px 11px; border-radius: 11px;
            background: #fffbeb; border: 1px solid #fcd34d; display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 12px; color: #78350f;
        }
        .aoc-auto-promo-apply {
            border: none; border-radius: 8px; padding: 5px 10px; background: #d97706; color: #fff;
            font-size: 11px; font-weight: 800; cursor: pointer; white-space: nowrap;
        }
        .aoc-summary { border-top: 1px solid #e2e8f0; margin-top: 14px; padding-top: 14px; display: flex; flex-direction: column; gap: 8px; font-size: 13.5px; }
        .aoc-summary-row { display: flex; justify-content: space-between; color: #475569; }
        .dark .aoc-summary-row { color: #cbd5e1; }
        .aoc-summary-total {
            display: flex; justify-content: space-between; align-items: baseline;
            padding-top: 10px; border-top: 2px dashed #cbd5e1; font-size: 16px; font-weight: 800; color: #065f46;
        }
        .dark .aoc-summary-total { color: #34d399; border-color: rgba(139, 92, 246, 0.3); }
        .aoc-submit-btn {
            width: 100%; margin-top: 16px; padding: 13px 16px; border: none; border-radius: 14px;
            background: #047857; color: #ffffff; font-size: 13px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.05em; cursor: pointer;
            box-shadow: 0 6px 16px rgba(4, 120, 87, 0.25);
        }
        .aoc-submit-btn:hover { background: #065f46; }
        .aoc-submit-btn:disabled { background: #cbd5e1; color: #64748b; box-shadow: none; cursor: not-allowed; }
        .aoc-cancel-btn {
            display: block; width: 100%; margin-top: 10px; padding: 10px 16px; border-radius: 12px;
            background: #f1f5f9; color: #475569; font-size: 12.5px; font-weight: 700;
            text-align: center; text-decoration: none; box-sizing: border-box;
        }
        .aoc-cancel-btn:hover { background: #e2e8f0; color: #0f172a; }
        @media (max-width: 1024px) {
            .aoc-grid { grid-template-columns: 1fr; }
            .aoc-card--sticky { position: static; }
        }
        @media (max-width: 640px) {
            .aoc-row-2, .aoc-row-3, .aoc-products-list { grid-template-columns: 1fr; }
            .aoc-card { padding: 16px; }
        }
    </style>

    @php
        $productPromosMap = $productPromos ?? [];
        $catalogPayload = $products->map(fn ($p) => [
            'id' => (int) $p->id,
            'sku' => (string) ($p->sku ?? ''),
            'name' => (string) $p->name,
            'selling_price' => (int) $p->selling_price,
            'price_unit' => (string) $p->price_unit,
            'price_tiers' => $p->price_tiers ?: [],
            'promo' => $productPromosMap[(int) $p->id] ?? null,
        ])->values();

        $existingItemsPayload = $order->orderItems->map(fn ($it) => [
            'product_id' => (int) $it->product_id,
            'name' => $it->product ? (string) $it->product->name : ('Produk #' . $it->product_id),
            'price_unit' => $it->product ? (string) $it->product->price_unit : 'pcs',
            'selling_price' => $it->product ? (int) $it->product->selling_price : (int) $it->price,
            'price_tiers' => ($it->product && $it->product->price_tiers) ? $it->product->price_tiers : [],
            'qty' => (float) $it->qty,
            'unit_price' => (int) $it->price,
            'is_free_gift' => (int) $it->price === 0,
            'gift_promo_id' => null,
        ])->values();

        $initialDiscount = (int) ($order->coupon_discount ?? 0) + (int) ($order->referral_discount ?? 0);
        $selectedLocValue = old('stock_location_id', $defaultLocationId !== null ? (string) $defaultLocationId : '');
    @endphp

    <div class="aoc-wrap" x-data="editOnlineOrderState()">
        @if($errors->any())
            <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="aoc-grid">
            @csrf
            @method('PUT')

            <div class="aoc-col">
                <div class="aoc-card">
                    <h3 class="aoc-title">Data Penerima &amp; Pengiriman</h3>

                    <div class="aoc-row-2">
                        <div>
                            <label class="aoc-label">Nama Lengkap *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name', $order->customer_name) }}" required
                                   placeholder="Nama pelanggan" class="aoc-input">
                        </div>
                        <div>
                            <label class="aoc-label">Nomor WhatsApp *</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone', $order->customer_phone) }}" required
                                   placeholder="08xxxxxxxxxx" class="aoc-input">
                        </div>
                    </div>

                    <div class="aoc-field">
                        <label class="aoc-label">Alamat Lengkap *</label>
                        <textarea name="shipping_address" rows="2" required
                                  placeholder="Jalan, RT/RW, Kecamatan, Kota/Kabupaten atau Ambil di Toko..."
                                  class="aoc-input">{{ old('shipping_address', $order->shipping_address) }}</textarea>
                    </div>

                    <div class="aoc-row-3">
                        <div>
                            <label class="aoc-label">Kota / Cabang Tujuan</label>
                            <input type="text" name="destination_city_name" value="{{ old('destination_city_name', $order->destination_city_name) }}"
                                   placeholder="Contoh: Cianjur" class="aoc-input">
                        </div>
                        <div>
                            <label class="aoc-label">Ongkos Kirim (Rp)</label>
                            <input type="number" name="shipping_cost" min="0" x-model="shippingCost" class="aoc-input">
                        </div>
                        <div>
                            <label class="aoc-label">Diskon (Rp)</label>
                            <input type="number" name="discount" min="0" x-model="discount" class="aoc-input">
                        </div>
                    </div>

                    <div class="aoc-row-2">
                        <div>
                            <label class="aoc-label">Status Pembayaran</label>
                            <select name="payment_status" x-model="paymentStatus" class="aoc-input">
                                <option value="pending">Pending (Belum Lunas)</option>
                                <option value="paid">Lunas (Paid)</option>
                                <option value="failed">Gagal / Dibatalkan</option>
                            </select>
                        </div>
                        <div x-show="paymentStatus === 'paid'" style="display:none;">
                            <label class="aoc-label">Potong Stok Cabang &amp; Catat Omset</label>
                            <select name="stock_location_id" class="aoc-input">
                                <option value="" {{ $selectedLocValue === '' ? 'selected' : '' }}>Jangan Potong Stok (Hanya Catat Omset)</option>
                                @foreach($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ (string) $selectedLocValue === (string) $loc->id ? 'selected' : '' }}>
                                        {{ $loc->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <p class="aoc-hint" x-show="paymentStatus === 'paid'" style="display:none;">
                        Saat disimpan dalam status <strong>Lunas</strong>, potongan stok lama otomatis dikembalikan terlebih dahulu lalu disesuaikan dengan daftar produk &amp; cabang terbaru, serta nominal omset di Riwayat Transaksi ikut diperbarui.
                    </p>

                    <div class="aoc-field" style="margin-top: 14px;">
                        <label class="aoc-label">Catatan (Opsional)</label>
                        <input type="text" name="shipping_notes" value="{{ old('shipping_notes', $order->shipping_notes) }}"
                               placeholder="Catatan pengiriman / kemasan" class="aoc-input">
                    </div>
                </div>

                <div class="aoc-card">
                    <div class="aoc-title" style="display:flex;justify-content:space-between;align-items:center;">
                        <span>Tambah / Pilih Produk</span>
                        <span style="font-size:11px;font-weight:500;text-transform:none;color:#64748b;">Klik produk untuk menambahkan ke pesanan</span>
                    </div>

                    <input type="text" x-model="search" placeholder="Cari nama produk atau SKU..." class="aoc-input">

                    <div class="aoc-products-list">
                        <template x-for="p in filteredProducts" :key="p.id">
                            <button type="button" @click="addProduct(p)" class="aoc-prod-btn">
                                <div style="min-width:0;flex:1;">
                                    <div class="aoc-prod-name" x-text="p.name"></div>
                                    <div class="aoc-prod-meta" x-text="(p.sku || '-') + ' · ' + formatRp(p.selling_price) + '/' + p.price_unit"></div>
                                    <span class="aoc-promo-tag" x-show="p.promo" x-text="p.promo ? p.promo.badge : ''"></span>
                                </div>
                                <span class="aoc-plus">+</span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            <div class="aoc-card aoc-card--sticky">
                <h3 class="aoc-title">Daftar Pesanan (<span x-text="items.length"></span>)</h3>

                <!-- Progress menuju promo Hadiah Produk Gratis -->
                <template x-if="upcomingFreeGiftPromo && eligibleFreeGiftPromos.length === 0">
                    <div class="aoc-gift-nudge">
                        <div style="display:flex;justify-content:space-between;font-weight:800;">
                            <span x-text="'Tambah ' + formatRp(upcomingFreeGiftPromo.remainingAmount) + ' lagi!'"></span>
                            <span x-text="upcomingFreeGiftPromo.progressPct + '%'"></span>
                        </div>
                        <div style="margin-top:2px;"
                             x-text="'Gratis ' + upcomingFreeGiftPromo.promo.gift_qty + ' ' + ((upcomingFreeGiftPromo.promo.gift_products[0] && upcomingFreeGiftPromo.promo.gift_products[0].name) || 'produk') + ' (' + upcomingFreeGiftPromo.promo.name + ')'"></div>
                        <div class="aoc-gift-bar"><div :style="'width:' + upcomingFreeGiftPromo.progressPct + '%'"></div></div>
                    </div>
                </template>

                <!-- Banner Hadiah Produk Gratis Terbuka -->
                <template x-for="gp in eligibleFreeGiftPromos" :key="'ord-gift-' + gp.id">
                    <div class="aoc-gift-box">
                        <div>
                            <span class="aoc-gift-pill">Hadiah Gratis Terbuka</span>
                            <div style="font-size:12.5px;font-weight:800;color:#022c22;margin-top:4px;" x-text="gp.name"></div>
                            <div style="font-size:11.5px;color:#065f46;font-weight:600;"
                                 x-text="gp.remainingQty > 0 ? ('Berhak ambil ' + gp.remainingQty + ' produk gratis lagi (kuota ' + gp.maxQty + ').') : ('Hadiah gratis (' + gp.maxQty + ') sudah masuk pesanan.')"></div>
                        </div>
                        <template x-if="gp.remainingQty > 0">
                            <div style="display:flex;flex-direction:column;gap:6px;">
                                <template x-for="gprod in gp.gift_products" :key="'ord-gbtn-' + gp.id + '-' + gprod.id">
                                    <button type="button" @click="claimFreeGift(gp, gprod)" class="aoc-gift-btn">
                                        <span x-text="'+ Gratis ' + gprod.name"></span>
                                        <span style="font-size:10.5px;opacity:.9;" x-text="'Rp 0 / ' + gprod.price_unit"></span>
                                    </button>
                                </template>
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Rekomendasi Potongan Promo Otomatis -->
                <template x-if="autoPromoDiscount > 0">
                    <div class="aoc-auto-promo-bar">
                        <div>
                            <strong>Promo Otomatis:</strong>
                            <span x-text="formatRp(autoPromoDiscount)"></span>
                        </div>
                        <button type="button" @click="discount = autoPromoDiscount" class="aoc-auto-promo-apply">
                            Terapkan ke Diskon
                        </button>
                    </div>
                </template>

                <div x-show="items.length === 0" style="padding:32px 12px;text-align:center;font-size:13px;color:#94a3b8;">
                    Belum ada produk di dalam pesanan. Klik produk di sebelah kiri.
                </div>

                <div class="aoc-cart-list" x-show="items.length > 0">
                    <template x-for="(item, idx) in items" :key="item.uid">
                        <div class="aoc-cart-item" :class="{ 'aoc-cart-item--gift': item.is_free_gift }">
                            <input type="hidden" :name="'items[' + idx + '][product_id]'" :value="item.product_id">
                            <input type="hidden" :name="'items[' + idx + '][is_free_gift]'" :value="item.is_free_gift ? 1 : 0">
                            <input type="hidden" :name="'items[' + idx + '][gift_promo_id]'" :value="item.gift_promo_id || ''">
                            <div class="aoc-cart-top">
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;min-width:0;">
                                    <span x-show="item.is_free_gift" class="aoc-gift-pill">GRATIS</span>
                                    <div class="aoc-prod-name" style="white-space:normal;" x-text="item.name"></div>
                                </div>
                                <button type="button" @click="removeItem(idx)" style="border:none;background:none;color:#e11d48;font-size:12px;font-weight:700;cursor:pointer;flex-shrink:0;">Hapus</button>
                            </div>
                            <div class="aoc-cart-controls">
                                <div>
                                    <label class="aoc-mini-label">Jumlah</label>
                                    <div class="aoc-qty-wrap">
                                        <input type="number" step="any" min="1"
                                               :name="'items[' + idx + '][qty]'"
                                               x-model="item.qty"
                                               @input="onQtyChange(item)"
                                               class="aoc-qty-input">
                                        <span style="font-size:12px;color:#64748b;font-weight:600;" x-text="item.price_unit"></span>
                                    </div>
                                </div>
                                <div>
                                    <label class="aoc-mini-label" x-text="'Harga / ' + item.price_unit"></label>
                                    <div class="aoc-price-wrap"
                                         :class="{
                                             'aoc-price-wrap--cheaper': !item.is_free_gift && getPriceDiff(item) < 0,
                                             'aoc-price-wrap--higher': !item.is_free_gift && getPriceDiff(item) > 0
                                         }">
                                        <span class="aoc-price-prefix">Rp</span>
                                        <input type="number" min="0" step="1"
                                               :name="'items[' + idx + '][unit_price]'"
                                               x-model="item.unit_price"
                                               :readonly="item.is_free_gift"
                                               @input="onPriceChange(item)"
                                               class="aoc-price-input">
                                    </div>
                                </div>
                            </div>
                            <div class="aoc-cart-bottom">
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;min-width:0;">
                                    <template x-if="item.is_free_gift">
                                        <span class="aoc-price-badge aoc-price-badge--cheaper">Hadiah Promo (Rp 0)</span>
                                    </template>
                                    <template x-if="!item.is_free_gift && getPriceDiff(item) < 0">
                                        <span class="aoc-price-badge aoc-price-badge--cheaper"
                                              x-text="'Lebih murah ' + formatRp(Math.abs(getPriceDiff(item)))"></span>
                                    </template>
                                    <template x-if="!item.is_free_gift && getPriceDiff(item) > 0">
                                        <span class="aoc-price-badge aoc-price-badge--higher"
                                              x-text="'Lebih mahal +' + formatRp(getPriceDiff(item))"></span>
                                    </template>
                                    <template x-if="!item.is_free_gift && getPriceDiff(item) === 0">
                                        <span style="font-size:11px;color:#64748b;" x-text="'Harga normal'"></span>
                                    </template>
                                    <button type="button"
                                            x-show="!item.is_free_gift && getPriceDiff(item) !== 0"
                                            @click="resetItemPrice(item)"
                                            class="aoc-price-reset">Reset</button>
                                </div>
                                <div style="font-size:13.5px;font-weight:800;color:#047857;white-space:nowrap;"
                                     x-text="formatRp(getUnitPrice(item) * (parseFloat(item.qty) || 0))"></div>
                            </div>
                        </div>
                    </template>
                </div>

                <div class="aoc-summary">
                    <div class="aoc-summary-row">
                        <span>Subtotal Barang</span>
                        <strong x-text="formatRp(subtotal)"></strong>
                    </div>
                    <div class="aoc-summary-row">
                        <span>Ongkos Kirim</span>
                        <strong x-text="formatRp(shippingCost)"></strong>
                    </div>
                    <div class="aoc-summary-row" x-show="paymentFee > 0" style="color:#2563eb;display:none;">
                        <span>Biaya Transaksi</span>
                        <strong x-text="formatRp(paymentFee)"></strong>
                    </div>
                    <div class="aoc-summary-row" x-show="(parseInt(discount) || 0) > 0" style="color:#e11d48;display:none;">
                        <span>Diskon</span>
                        <strong x-text="'- ' + formatRp(discount)"></strong>
                    </div>
                    <div class="aoc-summary-total">
                        <span>Total</span>
                        <span x-text="formatRp(grandTotal)"></span>
                    </div>
                </div>

                <button type="submit" :disabled="items.length === 0" class="aoc-submit-btn">
                    Simpan Perubahan Pesanan
                </button>
                <a href="{{ route('admin.orders.show', $order) }}" class="aoc-cancel-btn">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <script>
        function editOnlineOrderState() {
            const products = @js($catalogPayload);
            const existingItems = @js($existingItemsPayload);
            const oldItems = @js(array_values(old('items', [])));
            const freeGiftPromos = @js($freeGiftPromos ?? []);

            return {
                products,
                freeGiftPromos,
                uidSeq: 1,
                search: '',
                shippingCost: @js((int) old('shipping_cost', $order->shipping_cost)),
                discount: @js((int) old('discount', $initialDiscount)),
                paymentFee: @js((int) ($order->payment_fee ?? 0)),
                paymentStatus: @js((string) old('payment_status', $order->payment_status)),
                items: [],

                init() {
                    const source = (Array.isArray(oldItems) && oldItems.length > 0) ? oldItems : existingItems;
                    source.forEach(it => {
                        const p = this.products.find(prod => Number(prod.id) === Number(it.product_id));
                        const priceUnit = p ? p.price_unit : (it.price_unit || 'pcs');
                        const sellingPrice = p ? p.selling_price : (parseInt(it.selling_price, 10) || parseInt(it.unit_price, 10) || 0);
                        const priceTiers = p ? p.price_tiers : (it.price_tiers || []);
                        const qty = Math.max(1, Number(it.qty) || (priceUnit === 'gram' ? 500 : 1));
                        const defaultPrice = this.getTierPrice({ selling_price: sellingPrice, price_tiers: priceTiers, qty });
                        const isFreeGift = Boolean(it.is_free_gift && Number(it.is_free_gift) !== 0) || (Number(it.unit_price) === 0 && defaultPrice > 0);
                        const customPrice = isFreeGift
                            ? 0
                            : ((it.unit_price !== undefined && it.unit_price !== null && it.unit_price !== '')
                                ? Math.max(0, parseInt(it.unit_price, 10) || 0)
                                : defaultPrice);

                        this.items.push({
                            uid: 'it_' + (this.uidSeq++),
                            product_id: p ? p.id : Number(it.product_id),
                            name: p ? p.name : (it.name || ('Produk #' + it.product_id)),
                            price_unit: priceUnit,
                            selling_price: sellingPrice,
                            price_tiers: priceTiers,
                            promo: p ? (p.promo || null) : null,
                            qty,
                            unit_price: customPrice,
                            is_custom_price: !isFreeGift && (customPrice !== defaultPrice),
                            is_free_gift: isFreeGift,
                            gift_promo_id: it.gift_promo_id ? Number(it.gift_promo_id) : null,
                        });
                    });
                },

                addProduct(p) {
                    const existing = this.items.find(i => !i.is_free_gift && Number(i.product_id) === Number(p.id));
                    const step = p.price_unit === 'gram' ? 500 : 1;
                    if (existing) {
                        existing.qty = Number(existing.qty) + step;
                        if (!existing.is_custom_price) {
                            existing.unit_price = this.getTierPrice(existing);
                        }
                    } else {
                        const newItem = {
                            uid: 'it_' + (this.uidSeq++),
                            product_id: p.id,
                            name: p.name,
                            price_unit: p.price_unit,
                            selling_price: p.selling_price,
                            price_tiers: p.price_tiers,
                            promo: p.promo || null,
                            qty: step,
                            unit_price: p.selling_price,
                            is_custom_price: false,
                            is_free_gift: false,
                            gift_promo_id: null,
                        };
                        newItem.unit_price = this.getTierPrice(newItem);
                        this.items.push(newItem);
                    }
                },

                getMaxGiftQty(promo) {
                    const minPurchase = parseInt(promo.min_purchase || 0, 10);
                    if (this.subtotal < minPurchase) return 0;
                    const baseQty = Math.max(1, parseInt(promo.gift_qty || 1, 10));
                    if (promo.allow_multiple && minPurchase > 0) {
                        return Math.floor(this.subtotal / minPurchase) * baseQty;
                    }
                    return baseQty;
                },

                getClaimedGiftQty(promo) {
                    const giftIds = new Set((promo.gift_products || []).map(g => Number(g.id)));
                    return this.items
                        .filter(i => i.is_free_gift && (Number(i.gift_promo_id) === Number(promo.id) || (!i.gift_promo_id && giftIds.has(Number(i.product_id)))))
                        .reduce((sum, i) => sum + (parseFloat(i.qty) || 0), 0);
                },

                get eligibleFreeGiftPromos() {
                    return (this.freeGiftPromos || []).map(promo => {
                        const maxQty = this.getMaxGiftQty(promo);
                        if (maxQty <= 0) return null;
                        const claimedQty = this.getClaimedGiftQty(promo);
                        return {
                            ...promo,
                            maxQty,
                            claimedQty,
                            remainingQty: Math.max(0, maxQty - claimedQty),
                        };
                    }).filter(Boolean);
                },

                get upcomingFreeGiftPromo() {
                    if (this.subtotal <= 0) return null;
                    const next = (this.freeGiftPromos || []).find(p => parseInt(p.min_purchase || 0, 10) > this.subtotal);
                    if (!next) return null;
                    const target = Math.max(1, parseInt(next.min_purchase || 0, 10));
                    return {
                        promo: next,
                        remainingAmount: Math.max(0, target - this.subtotal),
                        progressPct: Math.min(100, Math.round((this.subtotal / target) * 100)),
                    };
                },

                claimFreeGift(promo, gprod) {
                    const remaining = Math.max(0, this.getMaxGiftQty(promo) - this.getClaimedGiftQty(promo));
                    if (remaining <= 0) return;
                    const existing = this.items.find(i => i.is_free_gift && Number(i.gift_promo_id) === Number(promo.id) && Number(i.product_id) === Number(gprod.id));
                    if (existing) {
                        existing.qty = (parseFloat(existing.qty) || 0) + remaining;
                    } else {
                        this.items.push({
                            uid: 'gift_' + (this.uidSeq++),
                            product_id: Number(gprod.id),
                            name: gprod.name,
                            price_unit: gprod.price_unit || 'pcs',
                            selling_price: gprod.normal_price || 0,
                            price_tiers: [],
                            promo: null,
                            qty: remaining,
                            unit_price: 0,
                            is_custom_price: false,
                            is_free_gift: true,
                            gift_promo_id: Number(promo.id),
                        });
                    }
                },

                get autoPromoDiscount() {
                    return this.items.reduce((sum, item) => {
                        if (item.is_free_gift || !item.promo) return sum;
                        const qty = parseFloat(item.qty) || 0;
                        const unitPrice = this.getUnitPrice(item);
                        if (qty <= 0 || unitPrice <= 0) return sum;
                        const pr = item.promo;
                        if (pr.discount_type === 'buy_x_get_y') {
                            const buy = Math.max(1, parseInt(pr.buy_qty || 2, 10));
                            const get = Math.max(1, parseInt(pr.get_qty || 1, 10));
                            return sum + Math.floor(qty / (buy + get)) * get * unitPrice;
                        }
                        if (pr.discount_type === 'percent') {
                            let perUnit = Math.round(unitPrice * (parseInt(pr.discount_value || 0, 10) / 100));
                            if (pr.max_discount) perUnit = Math.min(perUnit, parseInt(pr.max_discount, 10));
                            return sum + Math.round(Math.min(perUnit, unitPrice) * qty);
                        }
                        return sum + Math.round(Math.min(parseInt(pr.discount_value || 0, 10), unitPrice) * qty);
                    }, 0);
                },

                removeItem(idx) {
                    this.items.splice(idx, 1);
                },

                getTierPrice(item) {
                    let price = parseInt(item.selling_price, 10) || 0;
                    const qty = parseFloat(item.qty) || 0;
                    if (Array.isArray(item.price_tiers)) {
                        for (const t of item.price_tiers) {
                            const min = t.min_qty !== '' && t.min_qty !== null ? parseFloat(t.min_qty) : 0;
                            const max = t.max_qty !== '' && t.max_qty !== null && t.max_qty !== undefined ? parseFloat(t.max_qty) : Infinity;
                            if (qty >= min && qty <= max) {
                                price = parseInt(t.price, 10) || 0;
                                break;
                            }
                        }
                    }
                    return price;
                },

                getUnitPrice(item) {
                    if (item && item.is_free_gift) return 0;
                    const val = parseInt(item.unit_price, 10);
                    if (!Number.isNaN(val) && val >= 0) return val;
                    return this.getTierPrice(item);
                },

                onQtyChange(item) {
                    if (!item.is_free_gift && !item.is_custom_price) {
                        item.unit_price = this.getTierPrice(item);
                    }
                },

                onPriceChange(item) {
                    if (item.is_free_gift) return;
                    const parsed = Math.max(0, parseInt(item.unit_price, 10) || 0);
                    item.is_custom_price = (parsed !== this.getTierPrice(item));
                },

                resetItemPrice(item) {
                    item.unit_price = this.getTierPrice(item);
                    item.is_custom_price = false;
                },

                getPriceDiff(item) {
                    return this.getUnitPrice(item) - this.getTierPrice(item);
                },

                get subtotal() {
                    return this.items.reduce((sum, item) => sum + Math.round(this.getUnitPrice(item) * (parseFloat(item.qty) || 0)), 0);
                },

                get grandTotal() {
                    return Math.max(0, this.subtotal + (parseInt(this.shippingCost, 10) || 0) + (parseInt(this.paymentFee, 10) || 0) - (parseInt(this.discount, 10) || 0));
                },

                formatRp(num) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num || 0));
                },

                get filteredProducts() {
                    const q = this.search.trim().toLowerCase();
                    if (!q) return this.products.slice(0, 12);
                    return this.products.filter(p =>
                        (p.name || '').toLowerCase().includes(q) || (p.sku || '').toLowerCase().includes(q)
                    ).slice(0, 16);
                },
            };
        }
    </script>
</x-app-layout>
