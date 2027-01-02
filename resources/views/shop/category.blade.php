@extends('layouts.shop')

@push('structured_data')
    @if(!empty($breadcrumbSchema))
        <script type="application/ld+json">{!! json_encode($breadcrumbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif
@endpush

@push('styles')
<style>
    .cat-page-shell {
        --cat-emerald-950: #022c22;
        --cat-emerald-900: #064e3b;
        --cat-emerald-800: #065f46;
        --cat-emerald-600: #059669;
        --cat-emerald-50:  #ecfdf5;
        --cat-gold-700:    #b45309;
        --cat-gold-600:    #d97706;
        --cat-gold-400:    #fbbf24;
        --cat-gold-50:     #fffbeb;
        --cat-ink:         #14231d;
        --cat-muted:       #52645c;
        --cat-border:      #dde5e0;
        --cat-card:        #ffffff;
    }
    .cat-breadcrumb-wrap {
        background: #ffffff;
        border-bottom: 1px solid var(--cat-border);
        padding: 12px 16px;
    }
    .cat-breadcrumb {
        max-width: 1280px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: var(--cat-muted);
        list-style: none;
        flex-wrap: wrap;
    }
    .cat-breadcrumb a { color: var(--cat-emerald-800); font-weight: 600; }
    .cat-breadcrumb a:hover { color: var(--cat-emerald-600); }
    .cat-hero {
        background: linear-gradient(135deg, var(--cat-emerald-950) 0%, var(--cat-emerald-900) 60%, var(--cat-emerald-800) 100%);
        color: #ffffff;
        padding: 32px 16px 34px;
        border-bottom: 3px solid rgba(217, 119, 6, 0.55);
    }
    .cat-hero-inner {
        max-width: 1280px;
        margin: 0 auto;
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }
    .cat-hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(251, 191, 36, 0.16);
        border: 1px solid rgba(251, 191, 36, 0.35);
        color: var(--cat-gold-400);
        font-size: 12px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 99px;
        margin-bottom: 10px;
    }
    .cat-hero-title {
        font-family: var(--font-heading);
        font-size: clamp(26px, 3.6vw, 40px);
        font-weight: 700;
        line-height: 1.18;
        color: #ffffff;
        text-transform: capitalize;
        margin-bottom: 8px;
    }
    .cat-hero-desc {
        font-size: 14.5px;
        color: rgba(255, 255, 255, 0.85);
        max-width: 620px;
        line-height: 1.6;
    }
    .cat-search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 2px solid rgba(251, 191, 36, 0.45);
        border-radius: 12px;
        padding: 5px 12px;
        min-width: min(320px, 100%);
    }
    .cat-search-input {
        flex: 1;
        min-width: 0;
        border: none;
        background: transparent;
        font: inherit;
        font-size: 14px;
        color: var(--cat-ink);
        outline: none;
        padding: 6px 0;
    }
    .cat-bar {
        background: #ffffff;
        border-bottom: 1px solid var(--cat-border);
        padding: 12px 16px;
    }
    .cat-bar-inner {
        max-width: 1280px;
        margin: 0 auto;
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .cat-bar-inner::-webkit-scrollbar { display: none; }
    .cat-chip-btn {
        display: inline-flex;
        align-items: center;
        padding: 7px 14px;
        min-height: 36px;
        border-radius: 99px;
        border: 1px solid var(--cat-border);
        background: #ffffff;
        color: var(--cat-muted);
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
        transition: var(--transition);
    }
    .cat-chip-btn:hover { border-color: var(--cat-emerald-600); color: var(--cat-emerald-800); }
    .cat-chip-btn.is-active {
        background: var(--cat-emerald-800);
        border-color: var(--cat-emerald-800);
        color: #ffffff;
    }
    .cat-main {
        max-width: 1280px;
        margin: 0 auto;
        padding: 28px 16px 56px;
    }
    .cat-section-head {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--cat-border);
    }
    .cat-section-title {
        font-family: var(--font-heading);
        font-size: clamp(20px, 2.4vw, 26px);
        color: var(--cat-emerald-950);
    }
    .cat-section-meta { font-size: 13.5px; color: var(--cat-muted); margin-top: 4px; }
    .catalog-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 18px; }

    /* Shared product card styles */
    .catalog-card {
        background: var(--cat-card);
        border: 1px solid var(--cat-border);
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        min-width: 0;
    }
    .catalog-card:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(2, 44, 34, 0.1); border-color: rgba(6, 95, 70, 0.35); }
    .catalog-card--featured { border: 1.5px solid rgba(217, 119, 6, 0.6); }
    .catalog-card--empty .catalog-card-img { opacity: 0.72; filter: grayscale(20%); }
    .catalog-card-media { position: relative; aspect-ratio: 1 / 1; background: #f7faf8; overflow: hidden; }
    .catalog-card-img-link { display: block; width: 100%; height: 100%; }
    .catalog-card-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.35s ease; }
    .catalog-card:hover .catalog-card-img { transform: scale(1.04); }
    .catalog-card-placeholder { width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; color: #7ea191; background: linear-gradient(145deg, #ecf4ef, #e1ede6); font-size: 12px; font-weight: 600; }
    .catalog-card-placeholder i { font-size: 28px; color: var(--cat-emerald-800); opacity: 0.5; }
    .catalog-card-top-badges { position: absolute; top: 10px; left: 10px; display: flex; flex-direction: column; gap: 5px; z-index: 2; pointer-events: none; }
    .catalog-pill-badge { display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 99px; font-size: 11px; font-weight: 700; width: fit-content; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14); }
    .catalog-pill-badge--featured { background: linear-gradient(135deg, var(--cat-gold-600), var(--cat-gold-700)); color: #fff; }
    .catalog-pill-badge--promo { background: linear-gradient(135deg, #e11d48, #be123c); color: #fff; }
    .catalog-pill-badge--shipping { background: var(--cat-emerald-800); color: #fff; }
    .catalog-card-quick-actions { position: absolute; top: 10px; right: 10px; display: flex; gap: 6px; z-index: 2; }
    .catalog-icon-btn { width: 34px; height: 34px; border-radius: 10px; border: 1px solid rgba(2, 44, 34, 0.12); background: rgba(255, 255, 255, 0.96); color: var(--cat-muted); display: inline-flex; align-items: center; justify-content: center; font-size: 13px; }
    .catalog-stock-badge { position: absolute; bottom: 10px; left: 10px; z-index: 2; display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 99px; font-size: 11.5px; font-weight: 700; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12); }
    .catalog-stock-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
    .catalog-stock-badge--available { background: rgba(236, 253, 245, 0.95); color: #065f46; border: 1px solid rgba(16, 185, 129, 0.35); }
    .catalog-stock-badge--available .catalog-stock-dot { background: #10b981; }
    .catalog-stock-badge--low { background: rgba(255, 251, 235, 0.95); color: #92400e; border: 1px solid rgba(245, 158, 11, 0.45); }
    .catalog-stock-badge--low .catalog-stock-dot { background: #f59e0b; }
    .catalog-stock-badge--empty { background: rgba(254, 242, 242, 0.95); color: #991b1b; border: 1px solid rgba(239, 68, 68, 0.35); }
    .catalog-stock-badge--empty .catalog-stock-dot { background: #ef4444; }
    .catalog-card-body { padding: 14px 14px 10px; display: flex; flex-direction: column; gap: 6px; flex: 1; }
    .catalog-card-category { font-size: 11.5px; font-weight: 600; color: var(--cat-emerald-600); text-transform: capitalize; }
    .catalog-card-title { font-size: 15px; font-weight: 700; line-height: 1.35; color: var(--cat-ink); text-transform: capitalize; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; min-height: 2.7em; }
    .catalog-card-title a:hover { color: var(--cat-emerald-800); }
    .catalog-price-main-row { display: flex; align-items: baseline; gap: 4px; flex-wrap: wrap; }
    .catalog-price-main { font-size: 18px; font-weight: 800; color: var(--cat-emerald-800); font-variant-numeric: tabular-nums; }
    .catalog-price-unit { font-size: 12px; font-weight: 500; color: var(--cat-muted); }
    .catalog-price-sub { font-size: 11.5px; color: var(--cat-muted); margin-top: 2px; font-variant-numeric: tabular-nums; }
    .catalog-price-strike { font-size: 12px; color: #94a3b8; text-decoration: line-through; }
    .catalog-portion-group { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 6px; margin-top: 8px; }
    .catalog-portion-btn { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 1px; padding: 6px 4px; border-radius: 10px; border: 1px solid var(--cat-border); background: #f9fbfa; color: var(--cat-ink); text-align: center; }
    .catalog-portion-btn.is-active { border-color: var(--cat-emerald-800); background: var(--cat-emerald-50); box-shadow: inset 0 0 0 1px var(--cat-emerald-800); }
    .catalog-portion-weight { font-size: 11px; font-weight: 700; color: var(--cat-emerald-950); }
    .catalog-portion-price { font-size: 10.5px; font-weight: 600; color: var(--cat-emerald-800); }
    .catalog-wholesale-box { margin-top: 6px; padding: 7px 10px; border-radius: 10px; background: var(--cat-gold-50); border: 1px solid rgba(217, 119, 6, 0.25); }
    .catalog-wholesale-title { display: flex; align-items: center; gap: 5px; font-size: 11px; font-weight: 700; color: var(--cat-gold-700); }
    .catalog-card-footer { padding: 10px 14px 14px; display: flex; flex-direction: column; gap: 8px; border-top: 1px solid #f0f4f1; }
    .catalog-footer-pair { display: grid; grid-template-columns: 0.72fr 1.28fr; gap: 8px; }
    .catalog-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; min-height: 38px; padding: 8px 12px; border-radius: 10px; font-size: 12.5px; font-weight: 700; border: 1px solid transparent; text-decoration: none; white-space: nowrap; }
    .catalog-btn--primary-wa { background: linear-gradient(135deg, #16a34a, #15803d); color: #fff; }
    .catalog-btn--secondary-wa { background: #ecfdf5; color: #15803d; border-color: rgba(22, 163, 74, 0.35); }
    .catalog-btn--detail { background: #f5f7f6; color: var(--cat-ink); border-color: var(--cat-border); }
    .catalog-btn--cart-primary { background: var(--cat-emerald-800); color: #fff; }
    .catalog-btn--cart-subtle { background: #ffffff; color: var(--cat-emerald-800); border-color: rgba(6, 95, 70, 0.35); }
    .catalog-btn--disabled { background: #f3f4f6; color: #9ca3af; border-color: #e5e7eb; cursor: not-allowed; }
    .cat-pagination { margin-top: 28px; display: flex; justify-content: center; align-items: center; gap: 6px; flex-wrap: wrap; }
    .cat-page-link { min-width: 38px; height: 38px; padding: 0 12px; border-radius: 10px; border: 1px solid var(--cat-border); background: #fff; color: var(--cat-ink); font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; }
    .cat-page-link.is-active { background: var(--cat-emerald-800); border-color: var(--cat-emerald-800); color: #fff; }
    @media (max-width: 1120px) { .catalog-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 640px) {
        .catalog-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .catalog-footer-pair { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="cat-page-shell" x-data="categoryPageApp({{ json_encode(['products' => $categoryProducts, 'whatsapp' => $whatsappNumber], JSON_UNESCAPED_UNICODE) }})">
    <nav class="cat-breadcrumb-wrap" aria-label="Breadcrumb">
        <ol class="cat-breadcrumb">
            <li><a href="{{ route('shop.index') }}">Katalog</a></li>
            <li aria-hidden="true"><i class="fa-solid fa-chevron-right" style="font-size:10px;"></i></li>
            <li style="color:var(--cat-ink);font-weight:700;text-transform:capitalize;">{{ $activeCategoryItem['label'] }}</li>
        </ol>
    </nav>

    <section class="cat-hero">
        <div class="cat-hero-inner">
            <div>
                <div class="cat-hero-badge">
                    <i class="fa-solid fa-layer-group" aria-hidden="true"></i>
                    <span>Kategori Katalog Pusat Kurma Al Karim</span>
                </div>
                <h1 class="cat-hero-title">{{ $activeCategoryItem['label'] }}</h1>
                <p class="cat-hero-desc">
                    Koleksi {{ $activeCategoryItem['label'] }} pilihan dari Pusat Kurma Al Karim Cianjur. Menyediakan aneka kurma pilihan, makanan khas Timur Tengah, serta oleh-oleh haji &amp; umroh — siap diambil di cabang Cianjur Kota Muka &amp; Ciranjang atau dikirim via WhatsApp.
                </p>
            </div>
            <div class="cat-search-box">
                <i class="fa-solid fa-magnifying-glass" style="color:var(--cat-emerald-800);" aria-hidden="true"></i>
                <input type="search"
                       class="cat-search-input"
                       x-model.debounce.120ms="searchQuery"
                       placeholder="Filter di kategori {{ $activeCategoryItem['label'] }}..."
                       aria-label="Filter produk dalam kategori">
            </div>
        </div>
    </section>

    <nav class="cat-bar" aria-label="Daftar kategori katalog">
        <div class="cat-bar-inner">
            <a href="{{ route('shop.index') }}" class="cat-chip-btn">Semua Produk</a>
            @foreach($categoryItems as $ci)
                <a href="{{ $ci['url'] }}"
                   class="cat-chip-btn {{ $ci['slug'] === $activeCategoryItem['slug'] ? 'is-active' : '' }}">
                    {{ $ci['label'] }} ({{ $ci['count'] }})
                </a>
            @endforeach
        </div>
    </nav>

    <section class="cat-main">
        <div class="cat-section-head">
            <div>
                <h2 class="cat-section-title">Daftar Produk {{ $activeCategoryItem['label'] }}</h2>
                <p class="cat-section-meta" x-show="searchQuery.trim() === ''">
                    Menampilkan <strong>{{ count($pagedProducts) }}</strong> dari <strong>{{ $totalItems }}</strong> produk aktif
                    @if($totalPages > 1) (Halaman {{ $currentPage }} dari {{ $totalPages }}) @endif
                </p>
                <p class="cat-section-meta" x-show="searchQuery.trim() !== ''" style="display:none;">
                    Ditemukan <strong x-text="filteredProducts.length"></strong> produk yang cocok dengan pencarian Anda.
                </p>
            </div>
            <a href="{{ route('shop.index') }}" class="cat-chip-btn">&larr; Kembali ke Semua Produk</a>
        </div>

        {{-- SSR Product Grid (Langsung Terbaca Googlebot) --}}
        <div class="catalog-grid" x-show="searchQuery.trim() === ''">
            @foreach($pagedProducts as $prod)
                @include('shop.partials.product_card', ['product' => $prod, 'alpineMode' => false, 'cardIdPrefix' => 'cat-'])
            @endforeach
        </div>

        {{-- Instant Client-Side Filter Grid saat user mengetik pencarian --}}
        <div class="catalog-grid" x-show="searchQuery.trim() !== '' && filteredProducts.length > 0" style="display:none;">
            <template x-for="product in filteredProducts" :key="'cat-flt-' + product.id">
                @include('shop.partials.product_card', ['alpineMode' => true, 'cardIdPrefix' => 'cat-flt-'])
            </template>
        </div>

        <div x-show="searchQuery.trim() !== '' && filteredProducts.length === 0"
             style="display:none;background:#fff;border:1px solid var(--cat-border);border-radius:16px;padding:36px 20px;text-align:center;">
            <p style="font-size:14px;color:var(--cat-muted);margin-bottom:12px;">Produk tidak ditemukan di kategori ini.</p>
            <button type="button" class="catalog-btn catalog-btn--cart-primary" @click="searchQuery = ''">Reset Pencarian</button>
        </div>

        @if($totalPages > 1)
            <nav class="cat-pagination" x-show="searchQuery.trim() === ''" aria-label="Paginasi halaman kategori">
                @if($currentPage > 1)
                    <a href="{{ url($activeCategoryItem['url']) . ($currentPage - 1 > 1 ? '?page=' . ($currentPage - 1) : '') }}" class="cat-page-link">&lsaquo; Sebelumnya</a>
                @endif
                @for($p = 1; $p <= $totalPages; $p++)
                    <a href="{{ url($activeCategoryItem['url']) . ($p > 1 ? '?page=' . $p : '') }}"
                       class="cat-page-link {{ $p === $currentPage ? 'is-active' : '' }}"
                       @if($p === $currentPage) aria-current="page" @endif>{{ $p }}</a>
                @endfor
                @if($currentPage < $totalPages)
                    <a href="{{ url($activeCategoryItem['url']) . '?page=' . ($currentPage + 1) }}" class="cat-page-link">Berikutnya &rsaquo;</a>
                @endif
            </nav>
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('categoryPageApp', (cfg) => ({
        allProducts: Array.isArray(cfg.products) ? cfg.products : [],
        catalogWhatsapp: cfg.whatsapp || '6282396572250',
        searchQuery: '',
        activeBranch: 'all',
        orderMode: 'delivery',
        get filteredProducts() {
            const q = this.searchQuery.trim().toLowerCase();
            if (!q) return this.allProducts;
            const words = q.split(/\s+/).filter(Boolean);
            return this.allProducts.filter(p => {
                const hay = `${p.name || ''} ${p.sku || ''}`.toLowerCase();
                return words.every(w => hay.includes(w));
            });
        },
        getBranchStatus(branchStatus) {
            if (!branchStatus) return 'empty';
            return branchStatus[this.activeBranch] || 'empty';
        },
        getStockStatusLabel(branchStatus) {
            const s = this.getBranchStatus(branchStatus);
            if (s === 'available') return 'Tersedia';
            if (s === 'low') return 'Stok Menipis';
            return 'Habis';
        },
        formatPrice(num) {
            return new Intl.NumberFormat('id-ID').format(Number(num) || 0);
        },
        getGramLabel(grams) {
            return grams === 1000 ? '1 kg' : `${grams}g`;
        },
        getGramTotalPrice(product, grams) {
            return (product.selling_price || 0) * grams;
        },
        buildWhatsappUrl(product, selectedGrams) {
            const qtyText = product.price_unit === 'gram'
                ? this.getGramLabel(selectedGrams || 500)
                : `1 ${product.price_unit}`;
            const message = [
                'Halo Admin Pusat Kurma Al Karim, saya ingin memesan:',
                `- Produk: *${product.name}* (${qtyText})`,
                '',
                'Mohon konfirmasi ketersediaan, cabang pengambilan atau ongkir, dan total pembayarannya. Terima kasih.'
            ].join('\n');
            return `https://wa.me/${this.catalogWhatsapp}?text=${encodeURIComponent(message)}`;
        },
        addProductToCart(product, selectedGrams) {
            if (this.getBranchStatus(product.branch_status) === 'empty') return;
            const qty = product.price_unit === 'gram' ? (selectedGrams || 500) : 1;
            if (typeof window.addToCart === 'function') {
                window.addToCart({
                    id: product.id,
                    sku: product.sku,
                    name: product.name,
                    selling_price: product.selling_price,
                    price_unit: product.price_unit,
                    image_path: product.image_path,
                    weight_grams: product.weight_grams || 500,
                    promo: product.promo || null,
                }, qty);
            }
        },
        handleWishlist(product) {
            if (typeof window.toggleWishlist === 'function') {
                window.toggleWishlist({
                    id: product.id,
                    name: product.name,
                    price: product.selling_price,
                    unit: product.price_unit,
                    img: product.image_url || '',
                    category: product.category || '',
                });
            }
        },
        handleCompare(product) {
            if (typeof window.toggleCompare === 'function') {
                window.toggleCompare({
                    id: product.id,
                    name: product.name,
                    price: product.selling_price,
                    unit: product.price_unit,
                    img: product.image_url || '',
                    category: product.category || '',
                });
            }
        },
    }));
});
</script>
@endpush
