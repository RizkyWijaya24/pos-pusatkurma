@extends('layouts.shop')

@section('title', 'Daftar Harga (Pricelist) — ' . $profile['name'])
@section('meta_description', 'Daftar harga resmi ' . $profile['name'] . '. Cek harga ecer terbaru, status stok ready, dan unduh PDF A4.')

@section('content')
<style>
    .spl-page {
        background: #faf8f4;
        min-height: 75vh;
        padding-bottom: 56px;
    }
    .spl-hero {
        background: linear-gradient(135deg, #022c22 0%, #065f46 100%);
        color: #ffffff;
        padding: 36px 20px 32px;
    }
    .spl-hero-inner {
        max-width: 1120px;
        margin: 0 auto;
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
    }
    .spl-title {
        font-size: clamp(26px, 4vw, 36px);
        font-weight: 800;
        line-height: 1.15;
        margin: 0 0 8px 0;
        letter-spacing: -0.02em;
    }
    .spl-sub {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.86);
        margin: 0;
        max-width: 560px;
    }
    .spl-meta {
        margin-top: 10px;
        font-size: 12.5px;
        color: #d1fae5;
        font-weight: 600;
    }
    .spl-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }
    .spl-btn-pdf {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 18px;
        border-radius: 12px;
        background: #ffffff;
        color: #065f46;
        font-size: 13.5px;
        font-weight: 800;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(2, 44, 34, 0.25);
        transition: transform 0.12s ease, background-color 0.15s ease;
    }
    .spl-btn-pdf:hover { background: #ecfdf5; transform: translateY(-1px); }
    .spl-btn-wa {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 16px;
        border-radius: 12px;
        background: #16a34a;
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        text-decoration: none;
        transition: background-color 0.15s ease;
    }
    .spl-btn-wa:hover { background: #15803d; }

    .spl-container {
        max-width: 1120px;
        margin: 0 auto;
        padding: 0 20px;
    }
    .spl-filter-bar {
        position: sticky;
        top: 68px;
        z-index: 20;
        margin-top: -18px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 16px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.07);
    }
    .spl-filter-top {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 14px;
        align-items: center;
    }
    .spl-search-wrap {
        position: relative;
        flex: 1 1 260px;
        min-width: 0;
    }
    .spl-search-wrap i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 13.5px;
    }
    .spl-search {
        width: 100%;
        border: 1.5px solid #cbd5e1;
        border-radius: 11px;
        padding: 9px 12px 9px 36px;
        font-size: 13.5px;
        color: #0f172a;
        background: #f8fafc;
        box-sizing: border-box;
    }
    .spl-search:focus {
        outline: none;
        border-color: #065f46;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(6, 95, 70, 0.12);
    }
    .spl-ready-toggle {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        cursor: pointer;
        user-select: none;
        padding: 8px 12px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .spl-ready-toggle input { width: 16px; height: 16px; accent-color: #065f46; cursor: pointer; }
    .spl-cats {
        display: flex;
        gap: 6px;
        overflow-x: auto;
        padding-top: 10px;
        scrollbar-width: thin;
    }
    .spl-cat-pill {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        border-radius: 999px;
        padding: 6px 13px;
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }
    .spl-cat-pill:hover { border-color: #065f46; color: #065f46; }
    .spl-cat-pill--active {
        background: #065f46;
        border-color: #065f46;
        color: #ffffff;
    }

    .spl-ledger {
        margin-top: 22px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .spl-cat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    }
    .spl-cat-head {
        background: #065f46;
        color: #ffffff;
        padding: 11px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .spl-cat-title {
        font-size: 15px;
        font-weight: 800;
        margin: 0;
    }
    .spl-cat-count {
        font-size: 12px;
        color: #d1fae5;
        font-weight: 600;
    }
    .spl-table {
        width: 100%;
        border-collapse: collapse;
    }
    .spl-table th {
        background: #f1f5f9;
        color: #475569;
        font-size: 11.5px;
        font-weight: 800;
        text-align: left;
        padding: 9px 16px;
        border-bottom: 1px solid #e2e8f0;
    }
    .spl-table th.right, .spl-table td.right { text-align: right; }
    .spl-table th.center, .spl-table td.center { text-align: center; }
    .spl-table td {
        padding: 11px 16px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13.5px;
        vertical-align: middle;
    }
    .spl-table tbody tr:last-child td { border-bottom: none; }
    .spl-table tbody tr:hover { background: #f8fafc; }
    .spl-prod-link {
        color: #0f172a;
        font-weight: 700;
        text-decoration: none;
    }
    .spl-prod-link:hover { color: #065f46; text-decoration: underline; }
    .spl-status {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
    }
    .spl-status--ready { background: #dcfce7; color: #166534; }
    .spl-status--out { background: #fee2e2; color: #991b1b; }
    .spl-price-main {
        font-size: 14.5px;
        font-weight: 800;
        color: #065f46;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .spl-price-unit {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
    }
    .spl-price-sub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 2px;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }
    .spl-btn-cart {
        border: none;
        border-radius: 9px;
        padding: 7px 12px;
        background: #065f46;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.15s ease;
    }
    .spl-btn-cart:hover { background: #022c22; }
    .spl-btn-cart--added { background: #16a34a; }
    .spl-btn-ask {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 11px;
        border-radius: 9px;
        border: 1px solid #16a34a;
        color: #166534;
        background: #f0fdf4;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
    }
    .spl-empty {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 48px 20px;
        text-align: center;
        color: #64748b;
        font-size: 14px;
    }
    .spl-note {
        margin-top: 20px;
        padding: 13px 16px;
        background: #fffbeb;
        border: 1px dashed #d97706;
        border-radius: 12px;
        font-size: 12.5px;
        color: #78350f;
        line-height: 1.5;
    }

    @media (max-width: 720px) {
        .spl-filter-bar { top: 60px; padding: 12px; }
        .spl-table thead { display: none; }
        .spl-table tbody tr {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 6px 10px;
            padding: 12px 14px;
            border-bottom: 1px solid #e2e8f0;
        }
        .spl-table td {
            padding: 0;
            border: none;
            text-align: left !important;
        }
        .spl-cell-name { grid-column: 1 / 2; }
        .spl-cell-status { grid-column: 2 / 3; justify-self: end; }
        .spl-cell-price { grid-column: 1 / 2; }
        .spl-cell-action { grid-column: 2 / 3; justify-self: end; align-self: end; }
    }
</style>

<div class="spl-page" x-data="shopPricelistState()">
    <section class="spl-hero">
        <div class="spl-hero-inner">
            <div>
                <h1 class="spl-title">Daftar Harga {{ $profile['name'] }}</h1>
                <p class="spl-sub">Lihat seluruh harga ecer terbaru beserta status stok ready. Bisa diunduh ke PDF A4 atau langsung dimasukkan ke keranjang.</p>
                <div class="spl-meta">
                    Diperbarui {{ $updatedAt }} &bull; <span x-text="products.length"></span> produk aktif
                </div>
            </div>
            <div class="spl-hero-actions">
                <a :href="pdfUrl" target="_blank" rel="noopener" class="spl-btn-pdf">
                    <i class="fa-solid fa-file-pdf"></i>
                    <span>Unduh PDF A4</span>
                </a>
                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}?text={{ urlencode('Halo ' . $profile['name'] . ', saya ingin tanya info stok / harga grosir dari halaman pricelist.') }}"
                   target="_blank" rel="noopener" class="spl-btn-wa">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>Tanya via WhatsApp</span>
                </a>
            </div>
        </div>
    </section>

    <div class="spl-container">
        <div class="spl-filter-bar">
            <div class="spl-filter-top">
                <div class="spl-search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text"
                           x-model="search"
                           class="spl-search"
                           placeholder="Cari nama produk, kurma, madu, coklat..."
                           aria-label="Cari produk di daftar harga">
                </div>
                <label class="spl-ready-toggle">
                    <input type="checkbox" x-model="readyOnly">
                    <span>Hanya stok ready</span>
                </label>
            </div>

            <div class="spl-cats">
                <button type="button"
                        @click="selectedCategory = 'all'"
                        class="spl-cat-pill"
                        :class="{ 'spl-cat-pill--active': selectedCategory === 'all' }">
                    Semua (<span x-text="baseFiltered.length"></span>)
                </button>
                <template x-for="cat in categories" :key="cat">
                    <button type="button"
                            @click="selectedCategory = cat"
                            class="spl-cat-pill"
                            :class="{ 'spl-cat-pill--active': selectedCategory === cat }"
                            x-show="countByCategory(cat) > 0"
                            x-text="cat + ' (' + countByCategory(cat) + ')'"></button>
                </template>
            </div>
        </div>

        <div class="spl-ledger">
            <div x-show="grouped.length === 0" class="spl-empty">
                Tidak ada produk yang cocok dengan pencarian Anda. Coba kata kunci lain atau matikan filter stok ready.
            </div>

            <template x-for="group in grouped" :key="group.category">
                <section class="spl-cat-card">
                    <div class="spl-cat-head">
                        <h2 class="spl-cat-title" x-text="group.category"></h2>
                        <span class="spl-cat-count" x-text="group.items.length + ' produk'"></span>
                    </div>
                    <table class="spl-table">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th class="center" style="width: 96px;">Status</th>
                                <th class="right" style="width: 210px;">Harga Ecer</th>
                                <th class="right" style="width: 140px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="p in group.items" :key="p.id">
                                <tr>
                                    <td class="spl-cell-name">
                                        <a :href="'/shop/product/' + p.id" class="spl-prod-link" x-text="p.name"></a>
                                    </td>
                                    <td class="center spl-cell-status">
                                        <span class="spl-status spl-status--ready" x-show="p.is_ready">Ready</span>
                                        <span class="spl-status spl-status--out" x-show="!p.is_ready">Habis</span>
                                    </td>
                                    <td class="right spl-cell-price">
                                        <div>
                                            <span class="spl-price-main" x-text="formatRp(p.display_price)"></span>
                                            <span class="spl-price-unit" x-text="'/ ' + p.display_unit"></span>
                                        </div>
                                        <div class="spl-price-sub" x-show="p.gram_breakdown"
                                             x-text="p.gram_breakdown ? ('250g: ' + formatRp(p.gram_breakdown.p250) + ' • 1kg: ' + formatRp(p.gram_breakdown.p1000)) : ''"></div>
                                    </td>
                                    <td class="right spl-cell-action">
                                        <button type="button"
                                                x-show="p.is_ready"
                                                @click="addItemToCart(p)"
                                                class="spl-btn-cart"
                                                :class="{ 'spl-btn-cart--added': addedId === p.id }"
                                                x-text="addedId === p.id ? 'Ditambahkan' : '+ Keranjang'"></button>
                                        <a x-show="!p.is_ready"
                                           :href="waAskUrl(p)"
                                           target="_blank" rel="noopener"
                                           class="spl-btn-ask">
                                            <i class="fa-brands fa-whatsapp"></i> Tanya WA
                                        </a>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </section>
            </template>
        </div>

        <div class="spl-note">
            <strong>Catatan:</strong> Harga dapat berubah sewaktu-waktu tanpa pemberitahuan sebelumnya. Untuk produk ecer per gram, tombol <em>+ Keranjang</em> memasukkan takaran default <strong>500g</strong> (jumlah bisa diubah di keranjang). Untuk pembelian grosir atau partai, silakan hubungi admin melalui WhatsApp.
        </div>
    </div>
</div>

<script>
    function shopPricelistState() {
        const products = @js($products);
        const categories = @js($categories);
        const basePdfUrl = @js(route('shop.pricelist.pdf'));
        const whatsapp = @js(preg_replace('/[^0-9]/', '', $whatsapp));
        const shopName = @js($profile['name']);

        return {
            products,
            categories,
            basePdfUrl,
            whatsapp,
            shopName,
            search: '',
            selectedCategory: 'all',
            readyOnly: false,
            addedId: null,
            addedTimer: null,

            get baseFiltered() {
                const q = this.search.trim().toLowerCase();
                return this.products.filter(p => {
                    if (this.readyOnly && !p.is_ready) return false;
                    if (q !== '') {
                        const matchName = (p.name || '').toLowerCase().includes(q);
                        const matchCat = (p.category || '').toLowerCase().includes(q);
                        const matchSku = (p.sku || '').toLowerCase().includes(q);
                        if (!matchName && !matchCat && !matchSku) return false;
                    }
                    return true;
                });
            },

            get filtered() {
                if (this.selectedCategory === 'all') return this.baseFiltered;
                return this.baseFiltered.filter(p => p.category === this.selectedCategory);
            },

            get grouped() {
                const map = {};
                this.filtered.forEach(p => {
                    const cat = p.category || 'Lainnya';
                    if (!map[cat]) map[cat] = [];
                    map[cat].push(p);
                });
                return Object.keys(map).sort((a, b) => a.localeCompare(b, 'id')).map(cat => ({
                    category: cat,
                    items: map[cat],
                }));
            },

            get pdfUrl() {
                const params = new URLSearchParams();
                if (this.selectedCategory && this.selectedCategory !== 'all') {
                    params.set('category', this.selectedCategory);
                }
                if (this.readyOnly) {
                    params.set('ready_only', '1');
                }
                if (this.search.trim() !== '') {
                    params.set('search', this.search.trim());
                }
                const qs = params.toString();
                return qs ? (this.basePdfUrl + '?' + qs) : this.basePdfUrl;
            },

            countByCategory(cat) {
                return this.baseFiltered.filter(p => p.category === cat).length;
            },

            formatRp(num) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(num || 0));
            },

            waAskUrl(p) {
                const msg = 'Halo ' + this.shopName + ', apakah produk *' + p.name + '* sudah ready kembali?';
                return 'https://wa.me/' + this.whatsapp + '?text=' + encodeURIComponent(msg);
            },

            addItemToCart(p) {
                const defaultQty = p.price_unit === 'gram' ? 500 : 1;
                if (window.addToCart) {
                    window.addToCart({
                        id: p.id,
                        name: p.name,
                        price_unit: p.price_unit,
                        selling_price: p.selling_price,
                        image_path: p.image_path || null,
                        weight_grams: p.weight_grams || 500,
                        price_tiers: p.price_tiers || null,
                    }, defaultQty);
                    this.addedId = p.id;
                    if (this.addedTimer) clearTimeout(this.addedTimer);
                    this.addedTimer = setTimeout(() => { this.addedId = null; }, 1200);
                }
            },
        };
    }
</script>
@endsection
