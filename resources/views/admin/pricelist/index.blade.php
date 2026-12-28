<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-slate-800 dark:text-purple-100 leading-tight text-lg">Daftar Harga (Pricelist)</h2>
                <p class="text-xs text-slate-400 font-medium">Pilih produk lalu cetak PDF A4 atau salin teks siap kirim ke WhatsApp</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ $publicUrl }}" target="_blank" rel="noopener"
                   class="px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-xl text-xs font-bold inline-flex items-center gap-1.5 transition">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                    </svg>
                    Lihat Halaman Publik
                </a>
            </div>
        </div>
    </x-slot>

    <style>
        .pl-wrap { width: 100%; max-width: 1280px; margin: 0 auto; }
        .pl-alert-err {
            margin-bottom: 16px; padding: 12px 16px; border-radius: 14px;
            background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239;
            font-size: 13px; font-weight: 700;
        }
        .pl-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr);
            gap: 20px;
            align-items: start;
        }
        .pl-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            min-width: 0;
        }
        .dark .pl-card {
            background: #1e1635;
            border-color: rgba(139, 92, 246, 0.22);
        }
        .pl-card--sticky { position: sticky; top: 18px; }
        .pl-section-head {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: 8px; padding-bottom: 10px; margin-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .dark .pl-section-head { border-color: rgba(139, 92, 246, 0.2); }
        .pl-section-title {
            font-size: 13px; font-weight: 800; color: #065f46; margin: 0;
        }
        .dark .pl-section-title { color: #34d399; }
        .pl-section-sub {
            font-size: 11.5px; color: #64748b; font-weight: 600;
        }
        .pl-search {
            width: 100%; border: 1.5px solid #cbd5e1; border-radius: 12px;
            padding: 9px 13px; font-size: 13.5px; font-weight: 600;
            color: #0f172a; background: #ffffff; box-sizing: border-box;
        }
        .pl-search:focus {
            outline: none; border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14);
        }
        .dark .pl-search {
            background: #140e29; border-color: rgba(139, 92, 246, 0.35); color: #f8fafc;
        }
        .pl-toggles {
            display: flex; flex-wrap: wrap; gap: 8px 16px; margin-top: 12px; align-items: center;
        }
        .pl-check-label {
            display: inline-flex; align-items: center; gap: 7px;
            font-size: 12.5px; font-weight: 600; color: #334155; cursor: pointer; user-select: none;
        }
        .dark .pl-check-label { color: #e2e8f0; }
        .pl-check-label input[type="checkbox"] {
            width: 16px; height: 16px; accent-color: #065f46; cursor: pointer;
        }
        .pl-cats {
            display: flex; flex-wrap: wrap; gap: 6px; margin-top: 12px;
        }
        .pl-cat-chip {
            border: 1px solid #cbd5e1; background: #f8fafc; color: #334155;
            border-radius: 999px; padding: 5px 11px; font-size: 11.5px; font-weight: 700;
            cursor: pointer; transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }
        .pl-cat-chip:hover { border-color: #065f46; color: #065f46; }
        .pl-cat-chip--active {
            background: #065f46; border-color: #065f46; color: #ffffff;
        }
        .dark .pl-cat-chip { background: #140e29; border-color: rgba(139, 92, 246, 0.3); color: #cbd5e1; }
        .dark .pl-cat-chip--active { background: #059669; border-color: #059669; color: #ffffff; }
        .pl-toolbar {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: 8px; margin-top: 14px; padding: 9px 12px; border-radius: 12px;
            background: #f0fdf4; border: 1px solid #bbf7d0;
        }
        .dark .pl-toolbar { background: rgba(6, 95, 70, 0.25); border-color: rgba(16, 185, 129, 0.3); }
        .pl-count-pill {
            font-size: 12px; font-weight: 800; color: #065f46;
        }
        .dark .pl-count-pill { color: #6ee7b7; }
        .pl-mini-btn {
            border: 1px solid #cbd5e1; background: #ffffff; color: #334155;
            border-radius: 9px; padding: 5px 10px; font-size: 11.5px; font-weight: 700;
            cursor: pointer; transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .pl-mini-btn:hover { border-color: #065f46; color: #065f46; background: #ecfdf5; }
        .dark .pl-mini-btn { background: #140e29; border-color: rgba(139, 92, 246, 0.3); color: #e2e8f0; }
        .pl-list {
            margin-top: 12px;
            max-height: 540px;
            overflow-y: auto;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            background: #ffffff;
        }
        .dark .pl-list { background: #140e29; border-color: rgba(139, 92, 246, 0.25); }
        .pl-cat-group-head {
            display: flex; align-items: center; justify-content: space-between; gap: 8px;
            padding: 8px 12px; background: #f1f5f9; border-bottom: 1px solid #e2e8f0;
            position: sticky; top: 0; z-index: 2;
        }
        .dark .pl-cat-group-head { background: #261b47; border-color: rgba(139, 92, 246, 0.25); }
        .pl-cat-group-name { font-size: 12px; font-weight: 800; color: #0f172a; }
        .dark .pl-cat-group-name { color: #f8fafc; }
        .pl-row {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px; border-bottom: 1px solid #f1f5f9;
            cursor: pointer; transition: background-color 0.12s ease;
        }
        .pl-row:last-child { border-bottom: none; }
        .pl-row:hover { background: #f8fafc; }
        .pl-row--selected { background: #f0fdf4; }
        .dark .pl-row { border-color: rgba(139, 92, 246, 0.14); }
        .dark .pl-row:hover { background: rgba(139, 92, 246, 0.1); }
        .dark .pl-row--selected { background: rgba(6, 95, 70, 0.22); }
        .pl-row input[type="checkbox"] {
            width: 17px; height: 17px; accent-color: #065f46; flex-shrink: 0; cursor: pointer;
        }
        .pl-row-main { min-width: 0; flex: 1; }
        .pl-row-name {
            font-size: 13px; font-weight: 700; color: #0f172a;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .dark .pl-row-name { color: #f1f5f9; }
        .pl-row-meta {
            display: flex; flex-wrap: wrap; align-items: center; gap: 6px;
            margin-top: 3px; font-size: 11px; color: #64748b;
        }
        .pl-badge {
            display: inline-flex; align-items: center; padding: 1.5px 7px;
            border-radius: 999px; font-size: 10.5px; font-weight: 700;
        }
        .pl-badge--ready { background: #dcfce7; color: #166534; }
        .pl-badge--out { background: #fee2e2; color: #991b1b; }
        .pl-badge--shop { background: #e0f2fe; color: #075985; }
        .pl-row-price {
            text-align: right; flex-shrink: 0; font-variant-numeric: tabular-nums;
        }
        .pl-price-main { font-size: 13px; font-weight: 800; color: #065f46; }
        .dark .pl-price-main { color: #34d399; }
        .pl-price-sub { font-size: 10.5px; color: #64748b; margin-top: 1px; }
        .pl-empty {
            padding: 36px 16px; text-align: center; font-size: 13px; color: #64748b;
        }
        .pl-field { margin-bottom: 12px; }
        .pl-label {
            display: block; font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 5px;
        }
        .dark .pl-label { color: #cbd5e1; }
        .pl-input, .pl-textarea {
            width: 100%; border: 1.5px solid #cbd5e1; border-radius: 11px;
            padding: 8px 11px; font-size: 13px; font-weight: 600;
            color: #0f172a; background: #ffffff; box-sizing: border-box;
        }
        .pl-textarea { font-weight: 500; font-size: 12.2px; line-height: 1.48; resize: vertical; }
        .pl-input:focus, .pl-textarea:focus {
            outline: none; border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14);
        }
        .dark .pl-input, .dark .pl-textarea {
            background: #140e29; border-color: rgba(139, 92, 246, 0.3); color: #f8fafc;
        }
        .pl-btn-primary {
            width: 100%; border: none; border-radius: 12px; padding: 11px 16px;
            background: #065f46; color: #ffffff; font-size: 13px; font-weight: 800;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            transition: background-color 0.15s ease;
        }
        .pl-btn-primary:hover { background: #022c22; }
        .pl-btn-primary:disabled { background: #cbd5e1; color: #64748b; cursor: not-allowed; }
        .pl-btn-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; margin-top: 8px; }
        .pl-btn-wa {
            border: none; border-radius: 11px; padding: 10px 12px;
            background: #16a34a; color: #ffffff; font-size: 12.5px; font-weight: 800;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            transition: background-color 0.15s ease;
        }
        .pl-btn-wa:hover { background: #15803d; }
        .pl-btn-wa:disabled { background: #cbd5e1; color: #64748b; cursor: not-allowed; }
        .pl-btn-sec {
            border: 1.5px solid #065f46; border-radius: 11px; padding: 9px 12px;
            background: #ffffff; color: #065f46; font-size: 12.5px; font-weight: 800;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            transition: background-color 0.15s ease;
        }
        .pl-btn-sec:hover { background: #ecfdf5; }
        .pl-btn-sec:disabled { border-color: #cbd5e1; color: #94a3b8; cursor: not-allowed; }
        .dark .pl-btn-sec { background: #140e29; border-color: #34d399; color: #6ee7b7; }
        .pl-toast {
            margin-top: 8px; padding: 7px 10px; border-radius: 9px;
            background: #dcfce7; color: #166534; font-size: 12px; font-weight: 700; text-align: center;
        }
        .pl-divider { border: none; border-top: 1px solid #e2e8f0; margin: 16px 0; }
        .dark .pl-divider { border-color: rgba(139, 92, 246, 0.22); }
        .pl-public-box {
            padding: 11px 12px; border-radius: 12px; background: #f8fafc; border: 1px solid #e2e8f0;
            display: flex; flex-direction: column; gap: 8px;
        }
        .dark .pl-public-box { background: #140e29; border-color: rgba(139, 92, 246, 0.25); }
        .pl-public-url {
            font-size: 11.5px; color: #334155; word-break: break-all; font-weight: 600;
        }
        .dark .pl-public-url { color: #cbd5e1; }
        @media (max-width: 1024px) {
            .pl-grid { grid-template-columns: 1fr; }
            .pl-card--sticky { position: static; }
        }
        @media (max-width: 560px) {
            .pl-card { padding: 14px; }
            .pl-btn-row { grid-template-columns: 1fr; }
        }
    </style>

    <div class="pl-wrap" x-data="pricelistAdminState()">
        @if(session('error'))
            <div class="pl-alert-err">{{ session('error') }}</div>
        @endif

        <div class="pl-grid">
            <!-- ── Kolom Kiri: Filter & Seleksi Produk ── -->
            <div class="pl-card">
                <div class="pl-section-head">
                    <h3 class="pl-section-title">Pilih Produk Pricelist</h3>
                    <span class="pl-section-sub">Update data: {{ $updatedAt }} &bull; Total {{ count($products) }} produk aktif</span>
                </div>

                <input type="text"
                       x-model="search"
                       placeholder="Cari nama produk, kategori, atau SKU..."
                       class="pl-search"
                       aria-label="Cari produk pricelist">

                <div class="pl-toggles">
                    <label class="pl-check-label">
                        <input type="checkbox" x-model="shopOnly">
                        <span>Hanya aktif di /shop</span>
                    </label>
                    <label class="pl-check-label">
                        <input type="checkbox" x-model="readyOnly">
                        <span>Hanya stok ready</span>
                    </label>
                    <label class="pl-check-label">
                        <input type="checkbox" x-model="showStock">
                        <span>Tampilkan status Ready/Habis</span>
                    </label>
                </div>

                <div class="pl-cats">
                    <button type="button"
                            @click="selectedCategory = 'all'"
                            class="pl-cat-chip"
                            :class="{ 'pl-cat-chip--active': selectedCategory === 'all' }">
                        Semua (<span x-text="baseFilteredProducts.length"></span>)
                    </button>
                    <template x-for="cat in categories" :key="cat">
                        <button type="button"
                                @click="selectedCategory = cat"
                                class="pl-cat-chip"
                                :class="{ 'pl-cat-chip--active': selectedCategory === cat }"
                                x-show="countByCategory(cat) > 0"
                                x-text="cat + ' (' + countByCategory(cat) + ')'"></button>
                    </template>
                </div>

                <div class="pl-toolbar">
                    <span class="pl-count-pill">
                        <span x-text="selectedIds.length"></span> produk dipilih
                        <span style="font-weight:500;color:#475569;">(tampil <span x-text="filteredProducts.length"></span>)</span>
                    </span>
                    <div style="display:flex;flex-wrap:wrap;gap:6px;">
                        <button type="button" @click="selectAllFiltered()" class="pl-mini-btn">Pilih Semua yang Tampil</button>
                        <button type="button" @click="clearSelection()" class="pl-mini-btn">Kosongkan</button>
                    </div>
                </div>

                <div class="pl-list">
                    <div x-show="filteredProducts.length === 0" class="pl-empty">
                        Tidak ada produk yang cocok dengan filter saat ini. Coba ubah kata kunci atau matikan filter stok/shop.
                    </div>

                    <template x-for="group in groupedFiltered" :key="group.category">
                        <div>
                            <div class="pl-cat-group-head">
                                <span class="pl-cat-group-name" x-text="group.category + ' (' + group.items.length + ')'"></span>
                                <button type="button"
                                        @click="toggleCategory(group.category)"
                                        class="pl-mini-btn"
                                        x-text="isCategoryAllSelected(group.category) ? 'Batal Kategori' : 'Pilih Kategori'"></button>
                            </div>
                            <template x-for="p in group.items" :key="p.id">
                                <label class="pl-row" :class="{ 'pl-row--selected': isSelected(p.id) }">
                                    <input type="checkbox"
                                           :checked="isSelected(p.id)"
                                           @change="toggleProduct(p.id)">
                                    <div class="pl-row-main">
                                        <div class="pl-row-name" x-text="p.name"></div>
                                        <div class="pl-row-meta">
                                            <span x-text="p.sku || '-'"></span>
                                            <span class="pl-badge pl-badge--ready" x-show="p.is_ready">Ready</span>
                                            <span class="pl-badge pl-badge--out" x-show="!p.is_ready">Habis</span>
                                            <span class="pl-badge pl-badge--shop" x-show="p.is_active_in_shop">Shop</span>
                                        </div>
                                    </div>
                                    <div class="pl-row-price">
                                        <div class="pl-price-main" x-text="formatRp(p.display_price) + ' / ' + p.display_unit"></div>
                                        <div class="pl-price-sub" x-show="p.gram_breakdown"
                                             x-text="p.gram_breakdown ? ('250g: ' + formatRp(p.gram_breakdown.p250) + ' | 1kg: ' + formatRp(p.gram_breakdown.p1000)) : ''"></div>
                                    </div>
                                </label>
                            </template>
                        </div>
                    </template>
                </div>
            </div>

            <!-- ── Kolom Kanan: Output PDF A4 & Teks WhatsApp ── -->
            <div class="pl-card pl-card--sticky">
                <div class="pl-section-head">
                    <h3 class="pl-section-title">Cetak PDF &amp; Kirim WhatsApp</h3>
                    <span class="pl-section-sub" x-text="effectiveProducts.length + ' produk'"></span>
                </div>

                <div class="pl-field">
                    <label class="pl-label" for="pl-title-input">Judul Pricelist</label>
                    <input id="pl-title-input" type="text" x-model="customTitle" class="pl-input" maxlength="120"
                           placeholder="Contoh: Daftar Harga Kurma Ramadan">
                </div>

                <div class="pl-field">
                    <label class="pl-label" for="pl-notes-input">Catatan Kaki (PDF &amp; WA)</label>
                    <textarea id="pl-notes-input" rows="2" x-model="customNotes" class="pl-textarea" maxlength="400"
                              placeholder="Contoh: Harga dapat berubah sewaktu-waktu."></textarea>
                </div>

                <form method="POST" action="{{ route('pricelist.pdf') }}" target="_blank">
                    @csrf
                    <input type="hidden" name="title" :value="customTitle">
                    <input type="hidden" name="notes" :value="customNotes">
                    <input type="hidden" name="show_stock" :value="showStock ? 1 : 0">
                    <input type="hidden" name="shop_only" :value="shopOnly ? 1 : 0">
                    <input type="hidden" name="ready_only" :value="readyOnly ? 1 : 0">
                    <input type="hidden" name="selected_ids" :value="selectedIds.join(',')">
                    <button type="submit" :disabled="effectiveProducts.length === 0" class="pl-btn-primary">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                        </svg>
                        Unduh PDF A4 (<span x-text="effectiveProducts.length"></span> Produk)
                    </button>
                </form>

                <hr class="pl-divider">

                <div class="pl-field">
                    <label class="pl-label" for="pl-wa-preview">Pratinjau Teks WhatsApp</label>
                    <textarea id="pl-wa-preview" rows="9" readonly :value="whatsappText" class="pl-textarea"></textarea>
                </div>

                <div class="pl-field">
                    <label class="pl-label" for="pl-wa-phone">No. WA Tujuan (Opsional)</label>
                    <input id="pl-wa-phone" type="text" x-model="waTargetPhone" class="pl-input"
                           placeholder="Contoh: 0812xxxxxxxx (kosongkan jika pilih kontak di WA)">
                </div>

                <div class="pl-btn-row">
                    <button type="button" @click="copyText(whatsappText, 'Teks pricelist WA berhasil disalin.')"
                            :disabled="effectiveProducts.length === 0" class="pl-btn-sec">
                        Salin Teks WA
                    </button>
                    <button type="button" @click="openWhatsapp()"
                            :disabled="effectiveProducts.length === 0" class="pl-btn-wa">
                        Kirim ke WhatsApp
                    </button>
                </div>

                <div x-show="copiedToast" x-cloak class="pl-toast" x-text="copiedToast"></div>

                <hr class="pl-divider">

                <div class="pl-public-box">
                    <div class="pl-label" style="margin-bottom:0;">Link Halaman Pricelist Publik</div>
                    <div class="pl-public-url" x-text="publicUrl"></div>
                    <div class="pl-btn-row" style="margin-top:0;">
                        <button type="button" @click="copyText(publicUrl, 'Link pricelist publik disalin.')" class="pl-mini-btn">
                            Salin Link
                        </button>
                        <a :href="publicUrl" target="_blank" rel="noopener" class="pl-mini-btn" style="text-align:center;text-decoration:none;">
                            Buka /shop/pricelist
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function pricelistAdminState() {
            const products = @js($products);
            const categories = @js($categories);
            const profile = @js($profile);
            const updatedAt = @js($updatedAt);
            const publicUrl = @js($publicUrl);

            return {
                products,
                categories,
                profile,
                updatedAt,
                publicUrl,
                search: '',
                selectedCategory: 'all',
                shopOnly: true,
                readyOnly: false,
                showStock: true,
                selectedIds: [],
                customTitle: 'Daftar Harga ' + (profile.name || 'Pusat Kurma'),
                customNotes: 'Harga dapat berubah sewaktu-waktu. Melayani pembelian ecer, grosir, dan kirim seluruh Indonesia.',
                waTargetPhone: '',
                copiedToast: '',
                toastTimer: null,

                init() {
                    // Awalnya centang otomatis seluruh produk yang sesuai filter default (aktif di /shop).
                    this.selectedIds = this.products
                        .filter(p => !this.shopOnly || p.is_active_in_shop)
                        .map(p => p.id);
                },

                get baseFilteredProducts() {
                    const q = this.search.trim().toLowerCase();
                    return this.products.filter(p => {
                        if (this.shopOnly && !p.is_active_in_shop) return false;
                        if (this.readyOnly && !p.is_ready) return false;
                        if (q !== '') {
                            const nameMatch = (p.name || '').toLowerCase().includes(q);
                            const skuMatch = (p.sku || '').toLowerCase().includes(q);
                            const catMatch = (p.category || '').toLowerCase().includes(q);
                            if (!nameMatch && !skuMatch && !catMatch) return false;
                        }
                        return true;
                    });
                },

                get filteredProducts() {
                    if (this.selectedCategory === 'all') return this.baseFilteredProducts;
                    return this.baseFilteredProducts.filter(p => p.category === this.selectedCategory);
                },

                get groupedFiltered() {
                    const map = {};
                    this.filteredProducts.forEach(p => {
                        const cat = p.category || 'Lainnya';
                        if (!map[cat]) map[cat] = [];
                        map[cat].push(p);
                    });
                    return Object.keys(map).sort((a, b) => a.localeCompare(b, 'id')).map(cat => ({
                        category: cat,
                        items: map[cat],
                    }));
                },

                get effectiveProducts() {
                    if (this.selectedIds.length === 0) return [];
                    const set = new Set(this.selectedIds);
                    return this.products.filter(p => set.has(p.id));
                },

                countByCategory(cat) {
                    return this.baseFilteredProducts.filter(p => p.category === cat).length;
                },

                isSelected(id) {
                    return this.selectedIds.includes(id);
                },

                toggleProduct(id) {
                    const idx = this.selectedIds.indexOf(id);
                    if (idx >= 0) {
                        this.selectedIds.splice(idx, 1);
                    } else {
                        this.selectedIds.push(id);
                    }
                },

                selectAllFiltered() {
                    const set = new Set(this.selectedIds);
                    this.filteredProducts.forEach(p => set.add(p.id));
                    this.selectedIds = Array.from(set);
                },

                clearSelection() {
                    this.selectedIds = [];
                },

                isCategoryAllSelected(cat) {
                    const items = this.filteredProducts.filter(p => p.category === cat);
                    return items.length > 0 && items.every(p => this.selectedIds.includes(p.id));
                },

                toggleCategory(cat) {
                    const items = this.filteredProducts.filter(p => p.category === cat);
                    const allSelected = this.isCategoryAllSelected(cat);
                    const set = new Set(this.selectedIds);
                    items.forEach(p => {
                        if (allSelected) {
                            set.delete(p.id);
                        } else {
                            set.add(p.id);
                        }
                    });
                    this.selectedIds = Array.from(set);
                },

                formatRp(num) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num || 0));
                },

                get whatsappText() {
                    const list = this.effectiveProducts;
                    if (list.length === 0) {
                        return 'Belum ada produk yang dipilih.';
                    }

                    const grouped = {};
                    list.forEach(p => {
                        const cat = p.category || 'Lainnya';
                        if (!grouped[cat]) grouped[cat] = [];
                        grouped[cat].push(p);
                    });

                    const lines = [];
                    lines.push('*' + (this.customTitle || 'Daftar Harga').toUpperCase() + '*');
                    lines.push('Update: ' + this.updatedAt);
                    lines.push('');

                    Object.keys(grouped).sort((a, b) => a.localeCompare(b, 'id')).forEach(cat => {
                        lines.push('*' + cat + '*');
                        grouped[cat].forEach(p => {
                            let line = '- ' + p.name + ' — *' + this.formatRp(p.display_price) + '/' + p.display_unit + '*';
                            if (p.gram_breakdown) {
                                line += ' (1kg: ' + this.formatRp(p.gram_breakdown.p1000) + ')';
                            }
                            if (this.showStock) {
                                line += p.is_ready ? ' [Ready]' : ' [Habis]';
                            }
                            lines.push(line);
                        });
                        lines.push('');
                    });

                    if (this.customNotes && this.customNotes.trim() !== '') {
                        lines.push('_' + this.customNotes.trim() + '_');
                        lines.push('');
                    }

                    lines.push('Cek harga terbaru: ' + this.publicUrl);
                    return lines.join('\n');
                },

                copyText(text, successMsg) {
                    if (!text) return;
                    const done = () => {
                        this.copiedToast = successMsg;
                        if (this.toastTimer) clearTimeout(this.toastTimer);
                        this.toastTimer = setTimeout(() => { this.copiedToast = ''; }, 2600);
                    };

                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(text).then(done).catch(() => {
                            this.fallbackCopy(text);
                            done();
                        });
                    } else {
                        this.fallbackCopy(text);
                        done();
                    }
                },

                fallbackCopy(text) {
                    const ta = document.createElement('textarea');
                    ta.value = text;
                    ta.style.position = 'fixed';
                    ta.style.opacity = '0';
                    document.body.appendChild(ta);
                    ta.select();
                    try { document.execCommand('copy'); } catch (e) {}
                    document.body.removeChild(ta);
                },

                openWhatsapp() {
                    const text = encodeURIComponent(this.whatsappText);
                    let digits = (this.waTargetPhone || '').replace(/[^0-9]/g, '');
                    if (digits.startsWith('0')) {
                        digits = '62' + digits.slice(1);
                    }
                    const url = digits ? ('https://wa.me/' + digits + '?text=' + text) : ('https://wa.me/?text=' + text);
                    window.open(url, '_blank', 'noopener');
                },
            };
        }
    </script>
</x-app-layout>
