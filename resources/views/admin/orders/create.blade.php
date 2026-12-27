<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.orders.index') }}"
                   class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                </a>
                <div>
                    <h2 class="font-extrabold text-slate-800 dark:text-purple-100 leading-tight text-lg">Input Pesanan Online</h2>
                    <p class="text-xs text-slate-400 font-medium">Catat pesanan pelanggan dari WhatsApp atau manual admin</p>
                </div>
            </div>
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
        .aoc-summary { border-top: 1px solid #e2e8f0; margin-top: 14px; padding-top: 14px; display: flex; flex-direction: column; gap: 8px; font-size: 13.5px; }
        .aoc-summary-row { display: flex; justify-content: space-between; color: #475569; }
        .aoc-summary-total {
            display: flex; justify-content: space-between; align-items: baseline;
            padding-top: 10px; border-top: 2px dashed #cbd5e1; font-size: 16px; font-weight: 800; color: #065f46;
        }
        .aoc-submit-btn {
            width: 100%; margin-top: 16px; padding: 13px 16px; border: none; border-radius: 14px;
            background: #047857; color: #ffffff; font-size: 13px; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.05em; cursor: pointer;
            box-shadow: 0 6px 16px rgba(4, 120, 87, 0.25);
        }
        .aoc-submit-btn:hover { background: #065f46; }
        .aoc-submit-btn:disabled { background: #cbd5e1; color: #64748b; box-shadow: none; cursor: not-allowed; }
        @media (max-width: 1024px) {
            .aoc-grid { grid-template-columns: 1fr; }
            .aoc-card--sticky { position: static; }
        }
        @media (max-width: 640px) {
            .aoc-row-2, .aoc-row-3, .aoc-products-list { grid-template-columns: 1fr; }
            .aoc-card { padding: 16px; }
        }
    </style>

    <div class="aoc-wrap" x-data="{
        products: {{ json_encode($products->map(fn ($p) => [
            'id' => $p->id,
            'sku' => $p->sku,
            'name' => $p->name,
            'selling_price' => (int) $p->selling_price,
            'price_unit' => $p->price_unit,
            'price_tiers' => $p->price_tiers ?: [],
        ])->values()) }},
        search: '',
        shippingCost: {{ (int) old('shipping_cost', 0) }},
        discount: {{ (int) old('discount', 0) }},
        paymentStatus: '{{ old('payment_status', 'pending') }}',
        prefillNotice: '',
        oldItems: {{ json_encode(array_values(old('items', []))) }},
        items: [],
        init() {
            if (Array.isArray(this.oldItems) && this.oldItems.length > 0) {
                this.oldItems.forEach(it => {
                    const p = this.products.find(prod => Number(prod.id) === Number(it.product_id));
                    if (!p) return;
                    const qty = Math.max(1, Number(it.qty) || (p.price_unit === 'gram' ? 500 : 1));
                    const defaultPrice = this.getTierPrice({ selling_price: p.selling_price, price_tiers: p.price_tiers, qty });
                    const customPrice = (it.unit_price !== undefined && it.unit_price !== null && it.unit_price !== '')
                        ? Math.max(0, parseInt(it.unit_price, 10) || 0)
                        : defaultPrice;
                    this.items.push({
                        product_id: p.id,
                        name: p.name,
                        price_unit: p.price_unit,
                        selling_price: p.selling_price,
                        price_tiers: p.price_tiers,
                        qty: qty,
                        unit_price: customPrice,
                        is_custom_price: customPrice !== defaultPrice,
                    });
                });
                return;
            }
            try {
                const raw = sessionStorage.getItem('budget_planner_prefill');
                if (!raw) return;
                sessionStorage.removeItem('budget_planner_prefill');
                const data = JSON.parse(raw);
                if (!data || !Array.isArray(data.items) || data.items.length === 0) return;

                let loadedCount = 0;
                data.items.forEach(it => {
                    const p = this.products.find(prod => Number(prod.id) === Number(it.product_id));
                    if (!p) return;
                    const qty = Math.max(1, Number(it.qty) || (p.price_unit === 'gram' ? 500 : 1));
                    const defaultPrice = this.getTierPrice({ selling_price: p.selling_price, price_tiers: p.price_tiers, qty });
                    const customPrice = (it.unit_price !== undefined && it.unit_price !== null && it.unit_price !== '')
                        ? Math.max(0, parseInt(it.unit_price, 10) || 0)
                        : defaultPrice;
                    this.items.push({
                        product_id: p.id,
                        name: p.name,
                        price_unit: p.price_unit,
                        selling_price: p.selling_price,
                        price_tiers: p.price_tiers,
                        qty: qty,
                        unit_price: customPrice,
                        is_custom_price: customPrice !== defaultPrice,
                    });
                    loadedCount++;
                });

                this.$nextTick(() => {
                    const nameEl = document.querySelector('input[name=customer_name]');
                    const phoneEl = document.querySelector('input[name=customer_phone]');
                    const notesEl = document.querySelector('input[name=shipping_notes]');
                    if (nameEl && !nameEl.value && data.customer_name) nameEl.value = data.customer_name;
                    if (phoneEl && !phoneEl.value && data.customer_phone) phoneEl.value = data.customer_phone;
                    if (notesEl && !notesEl.value && data.notes) notesEl.value = data.notes;
                });

                if (loadedCount > 0) {
                    this.prefillNotice = loadedCount + ' produk dari Simulasi Paket Budget telah dimuat otomatis. Lengkapi alamat penerima lalu simpan.';
                }
            } catch (e) {
                console.error(e);
            }
        },
        addProduct(p) {
            const existing = this.items.find(i => i.product_id === p.id);
            const step = p.price_unit === 'gram' ? 500 : 1;
            if (existing) {
                existing.qty = Number(existing.qty) + step;
                if (!existing.is_custom_price) {
                    existing.unit_price = this.getTierPrice(existing);
                }
            } else {
                const newItem = {
                    product_id: p.id,
                    name: p.name,
                    price_unit: p.price_unit,
                    selling_price: p.selling_price,
                    price_tiers: p.price_tiers,
                    qty: step,
                    unit_price: p.selling_price,
                    is_custom_price: false,
                };
                newItem.unit_price = this.getTierPrice(newItem);
                this.items.push(newItem);
            }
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
            const val = parseInt(item.unit_price, 10);
            if (!Number.isNaN(val) && val >= 0) return val;
            return this.getTierPrice(item);
        },
        onQtyChange(item) {
            if (!item.is_custom_price) {
                item.unit_price = this.getTierPrice(item);
            }
        },
        onPriceChange(item) {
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
            return Math.max(0, this.subtotal + (parseInt(this.shippingCost) || 0) - (parseInt(this.discount) || 0));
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
        }
    }">
        <template x-if="prefillNotice">
            <div class="mb-5 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-bold flex items-center justify-between gap-3">
                <span x-text="prefillNotice"></span>
                <button type="button" @click="prefillNotice = ''" class="text-emerald-700 hover:text-emerald-900 font-black px-2">×</button>
            </div>
        </template>

        @if($errors->any())
            <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.orders.store') }}" class="aoc-grid">
            @csrf

            <div class="aoc-col">
                <div class="aoc-card">
                    <h3 class="aoc-title">Data Penerima &amp; Alamat</h3>

                    <div class="aoc-row-2">
                        <div>
                            <label class="aoc-label">Nama Lengkap *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required
                                   placeholder="Nama pelanggan" class="aoc-input">
                        </div>
                        <div>
                            <label class="aoc-label">Nomor WhatsApp *</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" required
                                   placeholder="08xxxxxxxxxx" class="aoc-input">
                        </div>
                    </div>

                    <div class="aoc-field">
                        <label class="aoc-label">Alamat Lengkap *</label>
                        <textarea name="shipping_address" rows="2" required
                                  placeholder="Jalan, RT/RW, Kecamatan, Kota/Kabupaten atau Ambil di Toko..."
                                  class="aoc-input">{{ old('shipping_address') }}</textarea>
                    </div>

                    <div class="aoc-row-3">
                        <div>
                            <label class="aoc-label">Kota / Cabang Tujuan</label>
                            <input type="text" name="destination_city_name" value="{{ old('destination_city_name') }}"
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
                        <div>
                            <label class="aoc-label">Status Pembayaran</label>
                            <select name="payment_status" x-model="paymentStatus" class="aoc-input">
                                <option value="pending">Pending (Belum Lunas)</option>
                                <option value="paid">Lunas (Paid)</option>
                            </select>
                        </div>
                    </div>

                    <div class="aoc-field" x-show="paymentStatus === 'paid'" style="display:none;">
                        <label class="aoc-label">Potong Stok Cabang &amp; Catat Omset</label>
                        <select name="stock_location_id" class="aoc-input">
                            <option value="">Jangan Potong Stok (Hanya Catat Omset)</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc->id }}" {{ old('stock_location_id', $locations->first()?->id) == $loc->id ? 'selected' : '' }}>
                                    {{ $loc->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="aoc-field">
                        <label class="aoc-label">Catatan (Opsional)</label>
                        <input type="text" name="shipping_notes" value="{{ old('shipping_notes') }}"
                               placeholder="Catatan pengiriman / kemasan" class="aoc-input">
                    </div>
                </div>

                <div class="aoc-card">
                    <div class="aoc-title" style="display:flex;justify-content:space-between;align-items:center;">
                        <span>Pilih Produk</span>
                        <span style="font-size:11px;font-weight:500;text-transform:none;color:#64748b;">Klik produk untuk menambahkan</span>
                    </div>

                    <input type="text" x-model="search" placeholder="Cari nama produk atau SKU..." class="aoc-input">

                    <div class="aoc-products-list">
                        <template x-for="p in filteredProducts" :key="p.id">
                            <button type="button" @click="addProduct(p)" class="aoc-prod-btn">
                                <div style="min-width:0;flex:1;">
                                    <div class="aoc-prod-name" x-text="p.name"></div>
                                    <div class="aoc-prod-meta" x-text="(p.sku || '-') + ' · ' + formatRp(p.selling_price) + '/' + p.price_unit"></div>
                                </div>
                                <span class="aoc-plus">+</span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            <div class="aoc-card aoc-card--sticky">
                <h3 class="aoc-title">Daftar Pesanan (<span x-text="items.length"></span>)</h3>

                <div x-show="items.length === 0" style="padding:32px 12px;text-align:center;font-size:13px;color:#94a3b8;">
                    Belum ada produk dipilih. Klik produk di sebelah kiri.
                </div>

                <div class="aoc-cart-list" x-show="items.length > 0">
                    <template x-for="(item, idx) in items" :key="item.product_id">
                        <div class="aoc-cart-item">
                            <input type="hidden" :name="'items[' + idx + '][product_id]'" :value="item.product_id">
                            <div class="aoc-cart-top">
                                <div class="aoc-prod-name" style="white-space:normal;" x-text="item.name"></div>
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
                                             'aoc-price-wrap--cheaper': getPriceDiff(item) < 0,
                                             'aoc-price-wrap--higher': getPriceDiff(item) > 0
                                         }">
                                        <span class="aoc-price-prefix">Rp</span>
                                        <input type="number" min="0" step="1"
                                               :name="'items[' + idx + '][unit_price]'"
                                               x-model="item.unit_price"
                                               @input="onPriceChange(item)"
                                               class="aoc-price-input">
                                    </div>
                                </div>
                            </div>
                            <div class="aoc-cart-bottom">
                                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;min-width:0;">
                                    <template x-if="getPriceDiff(item) < 0">
                                        <span class="aoc-price-badge aoc-price-badge--cheaper"
                                              x-text="'Lebih murah ' + formatRp(Math.abs(getPriceDiff(item)))"></span>
                                    </template>
                                    <template x-if="getPriceDiff(item) > 0">
                                        <span class="aoc-price-badge aoc-price-badge--higher"
                                              x-text="'Lebih mahal +' + formatRp(getPriceDiff(item))"></span>
                                    </template>
                                    <template x-if="getPriceDiff(item) === 0">
                                        <span style="font-size:11px;color:#64748b;" x-text="'Harga normal'"></span>
                                    </template>
                                    <button type="button"
                                            x-show="getPriceDiff(item) !== 0"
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
                    Simpan Pesanan Online
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
