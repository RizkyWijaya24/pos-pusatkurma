@extends('layouts.shop')

@section('title', 'Hampers & Simulasi Budget — ' . ($shopName ?? 'Pusat Kurma'))
@section('meta_description', 'Masukkan budget Anda untuk melihat 3 contoh paket kurma & oleh-oleh secara instan, atau rakit sendiri paket hampers impian Anda.')

@push('styles')
<style>
    .hampers-hero {
        background: linear-gradient(135deg, #064e3b 0%, #065f46 55%, #047857 100%);
        padding: 46px 24px 62px;
        position: relative;
        overflow: hidden;
        text-align: center;
    }
    .hampers-hero::before {
        content: ''; position: absolute; inset: 0;
        background: radial-gradient(ellipse 680px 360px at 50% 100%, rgba(217, 119, 6, 0.22) 0%, transparent 65%);
        pointer-events: none;
    }
    .hampers-hero-badge {
        display: inline-flex; align-items: center; gap: 7px;
        background: rgba(251, 191, 36, 0.16); border: 1px solid rgba(251, 191, 36, 0.38);
        color: #fde68a; font-size: 12px; font-weight: 700;
        letter-spacing: 0.5px; padding: 6px 14px; border-radius: 99px; margin-bottom: 16px;
        position: relative; z-index: 1;
    }
    .hampers-hero h1 {
        font-family: var(--font-heading); font-size: clamp(26px, 4vw, 44px);
        color: #ffffff; line-height: 1.15; margin-bottom: 10px; position: relative; z-index: 1;
    }
    .hampers-hero p {
        font-size: 15px; color: rgba(255, 255, 255, 0.82); max-width: 560px;
        margin: 0 auto; position: relative; z-index: 1; line-height: 1.5;
    }

    /* ── Client-Side Budget Simulator Box ── */
    .hb-budget-wrap {
        max-width: 1280px; margin: -34px auto 0; padding: 0 24px;
        position: relative; z-index: 5;
        font-variant-numeric: tabular-nums;
    }
    .hb-budget-card {
        background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px;
        box-shadow: 0 12px 32px rgba(6, 78, 59, 0.1); padding: 22px 24px;
    }
    .hb-budget-head {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 10px; margin-bottom: 14px;
    }
    .hb-budget-title {
        font-family: var(--font-heading); font-size: 20px; font-weight: 800; color: #064e3b;
        display: flex; align-items: center; gap: 8px;
    }
    .hb-budget-sub { font-size: 13px; color: #64748b; }

    .hb-budget-controls {
        display: grid; grid-template-columns: minmax(220px, 1.5fr) minmax(190px, 1.1fr) auto;
        gap: 12px; align-items: center;
    }
    @media (max-width: 820px) {
        .hb-budget-controls { grid-template-columns: 1fr; }
        .hb-budget-card { padding: 18px 16px; }
    }
    .hb-curr-box {
        display: flex; align-items: stretch; height: 46px;
        border: 1.5px solid #cbd5e1; border-radius: 12px; overflow: hidden; background: #fff;
    }
    .hb-curr-box:focus-within { border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14); }
    .hb-curr-pre {
        display: flex; align-items: center; padding: 0 14px;
        background: #ecfdf5; color: #065f46; font-weight: 800; font-size: 14px;
        border-right: 1px solid #d1fae5;
    }
    .hb-curr-in {
        flex: 1; min-width: 0; border: none; outline: none; padding: 0 12px;
        font-size: 16px; font-weight: 800; color: #0f172a;
    }
    .hb-select {
        height: 46px; border: 1.5px solid #cbd5e1; border-radius: 12px;
        padding: 0 12px; font-size: 13.5px; font-weight: 700; color: #0f172a; background: #fff;
        width: 100%;
    }
    .hb-gen-btn {
        height: 46px; padding: 0 22px; border-radius: 12px; border: none;
        background: linear-gradient(135deg, #065f46, #047857); color: #fff;
        font-size: 14px; font-weight: 700; cursor: pointer;
        display: inline-flex; align-items: center; justify-content: center; gap: 8px;
        box-shadow: 0 4px 12px rgba(6, 95, 70, 0.25); transition: transform 0.12s, filter 0.15s;
        white-space: nowrap;
    }
    .hb-gen-btn:hover { filter: brightness(1.06); transform: translateY(-1px); }

    .hb-presets { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 10px; align-items: center; }
    .hb-preset-lbl { font-size: 12px; color: #64748b; font-weight: 600; margin-right: 2px; }
    .hb-chip {
        padding: 5px 12px; border-radius: 99px; font-size: 12px; font-weight: 700;
        border: 1px solid #cbd5e1; background: #f8fafc; color: #334155;
        cursor: pointer; transition: all 0.14s;
    }
    .hb-chip:hover { border-color: #059669; background: #ecfdf5; color: #065f46; }
    .hb-chip.active { background: #065f46; border-color: #065f46; color: #ffffff; }

    /* Generated 3 Options Grid */
    .hb-results {
        display: none; margin-top: 18px; padding-top: 18px; border-top: 1px solid #e2e8f0;
    }
    .hb-results.show { display: block; }
    .hb-opt-grid {
        display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px;
    }
    @media (max-width: 960px) { .hb-opt-grid { grid-template-columns: 1fr; } }

    .hb-opt-card {
        border: 1.5px solid #e2e8f0; border-radius: 16px; overflow: hidden;
        background: #ffffff; display: flex; flex-direction: column;
    }
    .hb-opt-head { padding: 13px 15px; color: #fff; }
    .hb-opt-head.balanced { background: linear-gradient(135deg, #065f46, #047857); }
    .hb-opt-head.premium  { background: linear-gradient(135deg, #92400e, #b45309); }
    .hb-opt-head.value    { background: linear-gradient(135deg, #0c4a6e, #0369a1); }
    .hb-opt-badge {
        display: inline-block; padding: 2px 8px; border-radius: 99px;
        background: rgba(255, 255, 255, 0.22); font-size: 10.5px; font-weight: 700;
    }
    .hb-opt-title { font-size: 15px; font-weight: 800; margin-top: 4px; }
    .hb-opt-body { padding: 13px 15px; flex: 1; display: flex; flex-direction: column; gap: 8px; }
    .hb-opt-price-row {
        display: flex; align-items: baseline; justify-content: space-between;
        padding-bottom: 8px; border-bottom: 1px solid #f1f5f9;
    }
    .hb-opt-total { font-size: 18px; font-weight: 800; color: #064e3b; }
    .hb-opt-sisa {
        font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 6px;
        background: #dcfce7; color: #166534;
    }
    .hb-opt-list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 6px; font-size: 12.5px; }
    .hb-opt-list li { display: flex; justify-content: space-between; gap: 8px; color: #1e293b; }
    .hb-opt-list .qty { color: #64748b; font-weight: 700; white-space: nowrap; }
    .hb-opt-foot { padding: 11px 15px; background: #f8fafc; border-top: 1px solid #e2e8f0; }
    .hb-pick-btn {
        width: 100%; padding: 9px 14px; border-radius: 10px; border: none;
        background: #065f46; color: #fff; font-size: 13px; font-weight: 700;
        cursor: pointer; transition: filter 0.14s;
    }
    .hb-pick-btn:hover { filter: brightness(1.1); }

    /* Saved Shop Inspirations */
    .hb-inspo-wrap { max-width: 1280px; margin: 24px auto 0; padding: 0 24px; }
    .hb-inspo-title { font-family: var(--font-heading); font-size: 20px; font-weight: 800; color: #0f172a; margin-bottom: 12px; display: flex; align-items: center; gap: 8px; }

    /* Main Builder Layout */
    .hampers-section { padding: 34px 24px 80px; }
    .hampers-inner {
        max-width: 1280px; margin: 0 auto;
        display: grid; grid-template-columns: 1fr 370px;
        gap: 28px; align-items: start;
    }

    /* Category Tabs */
    .cat-tabs { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
    .cat-tab {
        padding: 7px 15px; border-radius: 99px; font-size: 13px; font-weight: 600;
        border: 1.5px solid var(--clr-border); color: var(--clr-text-muted);
        background: #fff; cursor: pointer; transition: var(--transition);
    }
    .cat-tab:hover { border-color: var(--clr-primary-light); color: var(--clr-primary); }
    .cat-tab.active { background: var(--clr-primary); color: #fff; border-color: var(--clr-primary); }

    /* Product Grid */
    .hampers-grid {
        display: grid; grid-template-columns: repeat(auto-fill, minmax(195px, 1fr));
        gap: 15px;
    }
    .hampers-product-card {
        background: #fff; border-radius: var(--radius-md);
        border: 2px solid var(--clr-border); overflow: hidden;
        cursor: pointer; transition: var(--transition); position: relative;
    }
    .hampers-product-card:hover { border-color: var(--clr-primary-light); transform: translateY(-2px); box-shadow: var(--shadow-md); }
    .hampers-product-card.selected { border-color: var(--clr-primary); box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.16); }

    .hampers-card-check {
        position: absolute; top: 10px; right: 10px; z-index: 2;
        width: 28px; height: 28px; border-radius: 50%;
        background: #fff; border: 2px solid var(--clr-border);
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; color: transparent; transition: var(--transition);
    }
    .hampers-product-card.selected .hampers-card-check {
        background: var(--clr-primary); border-color: var(--clr-primary); color: #fff;
    }

    .hampers-card-img {
        width: 100%; aspect-ratio: 1 / 1; object-fit: contain;
        background: #f8fafc; padding: 6px;
    }
    .hampers-card-placeholder {
        width: 100%; aspect-ratio: 1 / 1;
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        display: flex; align-items: center; justify-content: center;
        font-size: 38px; color: var(--clr-primary); opacity: 0.5;
    }
    .hampers-card-body { padding: 13px; }
    .hampers-card-name { font-size: 13.5px; font-weight: 700; color: var(--clr-text); margin-bottom: 4px; line-height: 1.3; }
    .hampers-card-price { font-size: 13px; color: var(--clr-primary); font-weight: 700; }
    .hampers-card-stock { font-size: 11px; color: var(--clr-text-muted); margin-top: 2px; }
    .hampers-card-out   { opacity: 0.48; pointer-events: none; }

    /* Qty control inside card */
    .hampers-qty-control {
        display: none; align-items: center; justify-content: space-between;
        margin-top: 10px; background: var(--clr-surface-2);
        border-radius: 8px; overflow: hidden; border: 1px solid var(--clr-border);
    }
    .hampers-product-card.selected .hampers-qty-control { display: flex; }
    .hqty-btn {
        width: 32px; height: 32px; border: none; background: none;
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; color: var(--clr-text-muted); cursor: pointer; transition: var(--transition);
    }
    .hqty-btn:hover { background: var(--clr-border); color: var(--clr-text); }
    .hqty-val {
        flex: 1; text-align: center; font-size: 13px; font-weight: 700;
        border: none; background: none; outline: none; min-width: 0;
    }

    /* Summary Panel */
    .hampers-summary {
        background: #fff; border-radius: var(--radius-lg);
        border: 1px solid var(--clr-border); box-shadow: var(--shadow-md);
        position: sticky; top: 80px; overflow: hidden;
    }
    .hampers-summary-header {
        background: linear-gradient(135deg, #064e3b, #047857);
        padding: 18px 20px; color: #fff;
        display: flex; align-items: center; justify-content: space-between; gap: 10px;
    }
    .hampers-summary-header h3 { font-family: var(--font-heading); font-size: 18px; margin-bottom: 2px; }
    .hampers-summary-header p  { font-size: 12.5px; color: rgba(255, 255, 255, 0.8); }
    .hampers-clear-btn {
        background: rgba(255, 255, 255, 0.16); color: #fff; border: none;
        border-radius: 8px; padding: 5px 10px; font-size: 11.5px; font-weight: 700; cursor: pointer;
    }
    .hampers-clear-btn:hover { background: rgba(255, 255, 255, 0.28); }

    .hampers-summary-body { padding: 18px 20px; }
    .hampers-empty-state { text-align: center; padding: 28px 0; color: var(--clr-text-muted); }
    .hampers-empty-state i { font-size: 42px; color: var(--clr-border); display: block; margin-bottom: 10px; }

    .hampers-item-list { display: flex; flex-direction: column; gap: 9px; max-height: 360px; overflow-y: auto; }
    .hampers-item {
        display: flex; gap: 10px; align-items: center;
        padding: 8px; border-radius: 10px; background: var(--clr-surface-2);
    }
    .hampers-item-img {
        width: 40px; height: 40px; border-radius: 8px; object-fit: cover;
        background: linear-gradient(135deg, #d1fae5, #a7f3d0); flex-shrink: 0;
    }
    .hampers-item-info { flex: 1; min-width: 0; }
    .hampers-item-name  { font-size: 12.5px; font-weight: 700; color: var(--clr-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .hampers-item-price { font-size: 11.5px; color: var(--clr-primary); font-weight: 600; }
    .hampers-item-remove {
        background: none; border: none; color: var(--clr-text-muted); font-size: 13px;
        cursor: pointer; transition: var(--transition); padding: 4px; flex-shrink: 0;
    }
    .hampers-item-remove:hover { color: var(--clr-danger); }

    .hampers-total-section { border-top: 1px solid var(--clr-border); padding-top: 12px; margin-top: 14px; }
    .hampers-total-row { display: flex; justify-content: space-between; font-size: 13px; padding: 3px 0; color: var(--clr-text-muted); }
    .hampers-total-row.grand { font-size: 17px; font-weight: 800; color: var(--clr-primary-dark); border-top: 1px solid var(--clr-border); padding-top: 10px; margin-top: 6px; }

    .hampers-add-btn {
        width: 100%; padding: 13px; border-radius: var(--radius-md);
        background: linear-gradient(135deg, #065f46, #059669);
        color: #fff; font-size: 14.5px; font-weight: 700; border: none;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        margin-top: 14px; cursor: pointer; transition: var(--transition);
        box-shadow: 0 4px 14px rgba(6, 95, 70, 0.28);
    }
    .hampers-add-btn:hover { transform: translateY(-1px); }
    .hampers-add-btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

    .hampers-wa-btn {
        width: 100%; padding: 11px; border-radius: var(--radius-md);
        background: #ecfdf5; border: 1.5px solid #a7f3d0; color: #065f46;
        font-size: 13.5px; font-weight: 700; text-decoration: none;
        display: flex; align-items: center; justify-content: center; gap: 8px;
        margin-top: 9px; cursor: pointer; transition: background 0.14s;
    }
    .hampers-wa-btn:hover { background: #d1fae5; }

    @media (max-width: 920px) {
        .hampers-inner { grid-template-columns: 1fr; }
        .hampers-summary { position: static; }
    }
</style>
@endpush

@section('content')
<div class="hampers-hero">
    <div class="hampers-hero-badge"><i class="fas fa-gift"></i> Hampers &amp; Simulasi Budget</div>
    <h1>Rakit Paket Sesuai Budget Anda</h1>
    <p>Masukkan nominal budget untuk melihat 3 contoh kombinasi paket siap pesan, atau pilih sendiri produk favorit di bawah.</p>
</div>

{{-- ══ 1. SIMULASI BUDGET CLIENT-SIDE (0 QUERY SERVER) ══ --}}
<div class="hb-budget-wrap">
    <div class="hb-budget-card">
        <div class="hb-budget-head">
            <div>
                <div class="hb-budget-title"><i class="fas fa-wand-magic-sparkles" style="color:#d97706;"></i> Punya Budget Berapa?</div>
                <div class="hb-budget-sub">Coba ketik budget Anda (contoh: Rp 1.200.000) — sistem langsung buatkan 3 contoh paket dari stok tersedia.</div>
            </div>
        </div>

        <div class="hb-budget-controls">
            <div class="hb-curr-box">
                <span class="hb-curr-pre">Rp</span>
                <input type="number" id="hbBudgetInput" class="hb-curr-in" min="50000" step="10000" value="500000" placeholder="Contoh: 1200000">
            </div>
            <select id="hbOccasionSelect" class="hb-select">
                <option value="umroh">Oleh-oleh Haji / Umroh</option>
                <option value="hampers">Hampers / Hadiah Keluarga</option>
                <option value="harian">Belanja Harian / Dapur</option>
                <option value="ibadah">Oleh-oleh Ibadah &amp; Wangi</option>
            </select>
            <button type="button" class="hb-gen-btn" onclick="runClientBudgetSimulator()">
                <i class="fas fa-sparkles"></i> Buatkan 3 Contoh Paket
            </button>
        </div>

        <div class="hb-presets">
            <span class="hb-preset-lbl">Coba cepat:</span>
            <button type="button" class="hb-chip" data-val="200000" onclick="pickBudgetPreset(200000, this)">Rp 200rb</button>
            <button type="button" class="hb-chip active" data-val="500000" onclick="pickBudgetPreset(500000, this)">Rp 500rb</button>
            <button type="button" class="hb-chip" data-val="1000000" onclick="pickBudgetPreset(1000000, this)">Rp 1 Jt</button>
            <button type="button" class="hb-chip" data-val="1200000" onclick="pickBudgetPreset(1200000, this)">Rp 1,2 Jt</button>
            <button type="button" class="hb-chip" data-val="2000000" onclick="pickBudgetPreset(2000000, this)">Rp 2 Jt</button>
        </div>

        <div class="hb-results" id="hbResultsWrap">
            <div class="hb-opt-grid" id="hbOptionsGrid"></div>
        </div>
    </div>
</div>

{{-- ══ 2. PAKET INSPIRASI PILIHAN TOKO (DARI BANK TEMPLATE MODUL 2) ══ --}}
@if(!empty($shopTemplates))
<div class="hb-inspo-wrap">
    <div class="hb-inspo-title"><i class="fas fa-bookmark" style="color:#d97706;"></i> Paket Rekomendasi Pilihan Toko</div>
    <div class="hb-opt-grid">
        @foreach($shopTemplates as $tpl)
            @if(!empty($tpl['items']))
            <div class="hb-opt-card">
                <div class="hb-opt-head balanced">
                    <span class="hb-opt-badge">{{ $tpl['occasion_label'] ?? 'Rekomendasi Toko' }}</span>
                    <div class="hb-opt-title">{{ $tpl['title'] }}</div>
                </div>
                <div class="hb-opt-body">
                    <div class="hb-opt-price-row">
                        <span class="hb-opt-total">Rp {{ number_format($tpl['total_all'], 0, ',', '.') }}</span>
                        <span class="hb-opt-sisa">{{ count($tpl['items']) }} item</span>
                    </div>
                    <ul class="hb-opt-list">
                        @foreach($tpl['items'] as $it)
                            <li>
                                <span>{{ $it['name'] }}</span>
                                <span class="qty">
                                    @if(strtolower($it['price_unit']) === 'gram')
                                        {{ $it['qty_per_package'] >= 1000 ? rtrim(rtrim(number_format($it['qty_per_package']/1000, 2, ',', '.'), '0'), ',') . ' kg' : $it['qty_per_package'] . 'g' }}
                                    @else
                                        {{ $it['qty_per_package'] }} {{ $it['price_unit'] }}
                                    @endif
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="hb-opt-foot">
                    <button type="button"
                            class="hb-pick-btn"
                            data-items='@json(collect($tpl["items"])->map(fn ($i) => ["id" => $i["product_id"], "qty" => $i["qty_per_package"]])->values())'
                            onclick="applyItemListFromJson(this.dataset.items, '{{ addslashes($tpl['title']) }}')">
                        <i class="fas fa-check-circle"></i> Pilih Paket Ini
                    </button>
                </div>
            </div>
            @endif
        @endforeach
    </div>
</div>
@endif

{{-- ══ 3. BUILDER MANUAL + RINGKASAN PAKET ══ --}}
<section class="hampers-section">
    <div class="hampers-inner">
        {{-- Left: Product Selector --}}
        <div>
            <div class="cat-tabs">
                <button class="cat-tab active" data-cat="all">Semua ({{ $products->count() }})</button>
                @foreach($categories as $cat)
                    <button class="cat-tab" data-cat="{{ $cat }}">{{ ucwords(strtolower($cat)) }}</button>
                @endforeach
            </div>

            <div class="hampers-grid" id="hampersGrid">
                @foreach($products as $product)
                @php
                    $isGram = strtolower($product->price_unit) === 'gram';
                    $minQty = $isGram ? 250 : 1;
                    $defaultQty = $isGram ? ($product->display_stock >= 500 ? 500 : 250) : 1;
                    $outOfStock = $product->display_stock < $minQty;
                    $displayUnitPrice = $isGram ? ($product->getPriceForQuantity(500) * 500) : $product->selling_price;
                @endphp
                <div
                    class="hampers-product-card {{ $outOfStock ? 'hampers-card-out' : '' }}"
                    data-id="{{ $product->id }}"
                    data-name="{{ $product->name }}"
                    data-price="{{ (int) $product->selling_price }}"
                    data-unit="{{ strtolower($product->price_unit) }}"
                    data-stock="{{ $product->display_stock }}"
                    data-cat="{{ $product->category }}"
                    data-family="{{ $product->budget_family ?? 'lainnya' }}"
                    data-tiers='@json($product->price_tiers ?: [])'
                    data-img="{{ $product->image_path ? '/storage/' . ltrim($product->image_path, '/') : '' }}"
                    onclick="toggleHampersItem(this)"
                >
                    <div class="hampers-card-check"><i class="fas fa-check"></i></div>

                    @if($product->image_path)
                        <img src="/storage/{{ ltrim($product->image_path, '/') }}" alt="{{ $product->name }}" class="hampers-card-img" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                        <div class="hampers-card-placeholder" style="display:none;"><i class="fas fa-seedling"></i></div>
                    @else
                        <div class="hampers-card-placeholder"><i class="fas fa-seedling"></i></div>
                    @endif

                    <div class="hampers-card-body">
                        <div class="hampers-card-name">{{ $product->name }}</div>
                        <div class="hampers-card-price">
                            @if($isGram)
                                Rp {{ number_format($displayUnitPrice, 0, ',', '.') }} / 500g
                            @else
                                Rp {{ number_format($product->selling_price, 0, ',', '.') }} / {{ $product->price_unit }}
                            @endif
                        </div>
                        <div class="hampers-card-stock">
                            @if($outOfStock)
                                <span style="color:var(--clr-danger);">Stok habis</span>
                            @else
                                Tersedia
                            @endif
                        </div>

                        <div class="hampers-qty-control" onclick="event.stopPropagation()">
                            <button type="button" class="hqty-btn" onclick="changeHampersQty(this, -1)"><i class="fas fa-minus"></i></button>
                            <input type="number" class="hqty-val" value="{{ $defaultQty }}" min="{{ $minQty }}" step="{{ $minQty }}" max="{{ $product->display_stock }}" onchange="updateHampersSummary()">
                            <button type="button" class="hqty-btn" onclick="changeHampersQty(this, 1)"><i class="fas fa-plus"></i></button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Right: Summary Panel --}}
        <div class="hampers-summary" id="hampersSummaryPanel">
            <div class="hampers-summary-header">
                <div>
                    <h3><i class="fas fa-gift" style="color:#fde68a;margin-right:6px;"></i>Paket Hampers Anda</h3>
                    <p id="selectedCount">0 produk dipilih</p>
                </div>
                <button type="button" id="hampersClearBtn" class="hampers-clear-btn" onclick="clearAllHampers()" style="display:none;">Reset</button>
            </div>
            <div class="hampers-summary-body">
                <div class="hampers-empty-state" id="hampersEmptyState">
                    <i class="fas fa-box-open"></i>
                    <p>Gunakan simulasi budget di atas atau klik produk di kiri untuk mulai merakit paket</p>
                </div>
                <div class="hampers-item-list" id="hampersItemList" style="display:none;"></div>

                <div class="hampers-total-section" id="hampersTotalSection" style="display:none;">
                    <div class="hampers-total-row grand">
                        <span>Total Estimasi</span>
                        <span id="hampersGrandTotal">Rp 0</span>
                    </div>
                </div>

                <button type="button" class="hampers-add-btn" id="hampersAddBtn" onclick="addHampersToCart()" disabled>
                    <i class="fas fa-shopping-cart"></i>
                    Masukkan ke Keranjang
                </button>
                <a href="#" class="hampers-wa-btn" id="hampersWaBtn" target="_blank" rel="noopener noreferrer" style="display:none;">
                    <i class="fab fa-whatsapp"></i>
                    Konsultasi Paket Ini via WA
                </a>
                <p style="text-align:center;font-size:12px;color:var(--clr-text-muted);margin-top:10px;">
                    Isi paket masih bisa disesuaikan saat konfirmasi via WhatsApp
                </p>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    const SHOP_WA_NUMBER = @js(preg_replace('/\D+/', '', (string) ($whatsapp ?? '6281234567890')));
    const SHOP_NAME_TEXT = @js($shopName ?? 'Pusat Kurma');
    let hampersItems = {}; // { id: { id, name, price, unit, stock, qty, img, tiers } }
    let lastSimOptions = [];

    function resolveTierPrice(basePrice, tiers, qty) {
        let p = Number(basePrice) || 0;
        if (Array.isArray(tiers)) {
            for (const t of tiers) {
                const min = t.min_qty !== '' && t.min_qty !== null ? parseFloat(t.min_qty) : 0;
                const max = t.max_qty !== '' && t.max_qty !== null && t.max_qty !== undefined ? parseFloat(t.max_qty) : Infinity;
                if (qty >= min && qty <= max) {
                    p = parseInt(t.price, 10) || p;
                    break;
                }
            }
        }
        return p;
    }

    function formatQtyShop(qty, unit) {
        const q = Number(qty) || 0;
        const u = String(unit || 'pcs').toLowerCase();
        if (u === 'gram') {
            if (q >= 1000) {
                return (q / 1000).toFixed(2).replace(/\.?0+$/, '').replace('.', ',') + ' kg';
            }
            return Math.round(q).toLocaleString('id-ID') + 'g';
        }
        return q + ' ' + u;
    }

    function getAllCatalogFromDom() {
        const list = [];
        document.querySelectorAll('.hampers-product-card').forEach(card => {
            const unit = (card.dataset.unit || 'pcs').toLowerCase();
            const step = unit === 'gram' ? 250 : 1;
            const stock = parseFloat(card.dataset.stock) || 0;
            const price = parseInt(card.dataset.price, 10) || 0;
            let tiers = [];
            try { tiers = JSON.parse(card.dataset.tiers || '[]'); } catch (e) {}
            const name = card.dataset.name || '';
            const family = card.dataset.family || 'lainnya';
            const isBulkSack = /\b(10\s*kg|15\s*kg|20\s*kg|25\s*kg|50\s*kg|karung)\b/i.test(name);
            const isArang = /(\barang\b|alumunium\s*foil|aluminium\s*foil)/i.test(name);
            if (price <= 0 || stock < step || family === 'kemasan' || isBulkSack || isArang) return;

            const stepPrice = Math.round(resolveTierPrice(price, tiers, step) * step);
            const isPremium = /(ajwa|medjool|premium|madu|kashmir|alsifa|al\s*shifa|pistachio|almond|zaitun|extra\s*virgin|dubai|truf+le|tangkai|ruthob)/i.test(name);
            const isDus = unit === 'dus' || /1\s*dus/i.test(name);

            list.push({
                id: card.dataset.id,
                name: name,
                price: price,
                unit: unit,
                step: step,
                stepPrice: stepPrice,
                stock: stock,
                cat: card.dataset.cat || '',
                family: family,
                tiers: tiers,
                img: card.dataset.img || '',
                isPremium: isPremium,
                isDus: isDus,
            });
        });
        return list;
    }

    function nextNiceGramQty(cur) {
        const ladder = [250, 500, 1000, 1500, 2000, 2500, 3000];
        for (const v of ladder) {
            if (v > cur) return v;
        }
        return cur + 500;
    }

    function prevNiceGramQty(cur) {
        const ladder = [250, 500, 1000, 1500, 2000, 2500, 3000];
        const below = ladder.filter(v => v < cur);
        return below.length > 0 ? below[below.length - 1] : 250;
    }

    function buildClientOption(strategy, occasion, catalog, budget, usedIds) {
        const slotsByOccasion = {
            umroh:   ['kurma', 'zamzam', 'kacang', 'kismis', 'coklat', 'madu', 'snack_arab'],
            hampers: ['kurma', 'madu', 'kacang', 'zaitun', 'coklat', 'snack_arab', 'kismis', 'minuman_teh'],
            harian:  ['kurma', 'bahan_masakan', 'madu', 'zaitun', 'kacang', 'minuman_teh', 'snack_arab'],
            ibadah:  ['alat_solat', 'parfum', 'bukhur', 'ornamen'],
        };
        const slots = slotsByOccasion[occasion] || slotsByOccasion.umroh;
        const pool = catalog.filter(p => slots.includes(p.family) && p.stepPrice <= budget && (budget < 150000 || p.stepPrice >= 10000 || p.unit === 'gram'));

        const maxP = pool.reduce((m, p) => Math.max(m, p.stepPrice), 1);
        const minP = pool.reduce((m, p) => Math.min(m, p.stepPrice), maxP);

        const ranked = pool.map(p => {
            const norm = maxP > minP ? ((p.stepPrice - minP) / (maxP - minP)) * 100 : 50;
            const reusePen = (usedIds[p.id] || 0) * -40;
            const dusPen = (p.isDus && p.family !== 'kurma' && p.family !== 'zamzam') ? -30 : 0;
            let score = 0;
            if (strategy === 'premium') {
                score = (p.isPremium ? 45 : 0) + (norm * 0.7) + dusPen + reusePen;
            } else if (strategy === 'value') {
                score = ((100 - norm) * 1.1) + dusPen + reusePen;
            } else {
                score = (100 - Math.abs(45 - norm)) * 0.8 + (p.isPremium ? 15 : 0) + dusPen + reusePen;
            }
            return { ...p, _score: score };
        }).sort((a, b) => b._score - a._score);

        const targetSlots = budget >= 800000 ? (strategy === 'premium' ? 5 : 6) : (budget >= 350000 ? 4 : 3);
        const selected = [];
        const usedFams = new Set();
        let spent = 0;

        const lineCost = (p, q) => Math.round(resolveTierPrice(p.price, p.tiers, q) * q);

        for (const fam of slots) {
            if (selected.length >= targetSlots) break;
            const famList = ranked.filter(p => p.family === fam);
            for (const cand of famList) {
                let qty = cand.unit === 'gram' ? (budget >= 250000 && cand.stock >= 500 ? 500 : 250) : 1;
                let cost = lineCost(cand, qty);
                if (cost > (budget - spent) && cand.unit === 'gram' && qty > 250) {
                    qty = 250;
                    cost = lineCost(cand, qty);
                }
                if (selected.length < 2 && cost > budget * 0.55 && famList.length > 1) continue;
                if (cost <= (budget - spent)) {
                    selected.push({ prod: cand, qty: qty });
                    usedFams.add(fam);
                    spent += cost;
                    break;
                }
            }
        }

        // Top-up qty secara proporsional hingga mendekati 95% budget (tanpa duplikat family!)
        const maxQty = strategy === 'value' ? 8 : (strategy === 'premium' ? 4 : 6);
        let guard = 0;
        while (spent < budget * 0.95 && guard < 40 && selected.length > 0) {
            guard++;
            let moved = false;
            for (const entry of selected) {
                const p = entry.prod;
                const nextQty = p.unit === 'gram' ? nextNiceGramQty(entry.qty) : (entry.qty + 1);
                if (nextQty > p.stock) continue;
                if (p.unit === 'gram' && nextQty > 2000) continue;
                if (p.unit !== 'gram' && nextQty > maxQty) continue;
                const oldC = lineCost(p, entry.qty);
                const newC = lineCost(p, nextQty);
                const delta = newC - oldC;
                if (guard <= 15 && newC > budget * 0.42 && selected.length >= 3) continue;
                if (delta > 0 && spent + delta <= budget) {
                    entry.qty = nextQty;
                    spent += delta;
                    moved = true;
                }
            }
            if (!moved) {
                if (guard <= 15) { guard = 16; continue; }
                break;
            }
        }

        const meta = strategy === 'premium'
            ? { cls: 'premium', badge: 'Eksklusif', title: 'Opsi B — Paket Premium' }
            : (strategy === 'value'
                ? { cls: 'value', badge: 'Porsi Maksimal', title: 'Opsi C — Paket Hemat' }
                : { cls: 'balanced', badge: 'Paling Disarankan', title: 'Opsi A — Paket Favorit' });

        const items = selected.map(e => ({
            id: e.prod.id,
            name: e.prod.name,
            unit: e.prod.unit,
            qty: e.qty,
            subtotal: lineCost(e.prod, e.qty),
        }));

        return {
            ...meta,
            items: items,
            total: spent,
            remaining: budget - spent,
        };
    }

    function pickBudgetPreset(val, btn) {
        document.getElementById('hbBudgetInput').value = val;
        document.querySelectorAll('.hb-chip').forEach(c => c.classList.remove('active'));
        if (btn) btn.classList.add('active');
        runClientBudgetSimulator();
    }

    function runClientBudgetSimulator() {
        const budget = parseInt(document.getElementById('hbBudgetInput').value, 10) || 0;
        const occasion = document.getElementById('hbOccasionSelect').value || 'umroh';
        if (budget < 50000) {
            showToast('Masukkan budget minimal Rp 50.000', 'error');
            return;
        }

        const catalog = getAllCatalogFromDom();
        const usedIds = {};
        lastSimOptions = [];

        ['balanced', 'premium', 'value'].forEach(strat => {
            const opt = buildClientOption(strat, occasion, catalog, budget, usedIds);
            lastSimOptions.push(opt);
            opt.items.forEach(it => { usedIds[it.id] = (usedIds[it.id] || 0) + 1; });
        });

        const grid = document.getElementById('hbOptionsGrid');
        grid.innerHTML = lastSimOptions.map((opt, idx) => {
            if (opt.items.length === 0) {
                return `
                    <div class="hb-opt-card">
                        <div class="hb-opt-head ${opt.cls}">
                            <span class="hb-opt-badge">${opt.badge}</span>
                            <div class="hb-opt-title">${opt.title}</div>
                        </div>
                        <div class="hb-opt-body">
                            <p style="font-size:12.5px;color:#64748b;">Belum ada kombinasi yang pas untuk tema &amp; budget ini. Coba naikkan budget atau pilih tema lain.</p>
                        </div>
                    </div>`;
            }
            const listHtml = opt.items.map(it => `
                <li>
                    <span>${it.name}</span>
                    <span class="qty">${formatQtyShop(it.qty, it.unit)}</span>
                </li>
            `).join('');
            return `
                <div class="hb-opt-card">
                    <div class="hb-opt-head ${opt.cls}">
                        <span class="hb-opt-badge">${opt.badge}</span>
                        <div class="hb-opt-title">${opt.title}</div>
                    </div>
                    <div class="hb-opt-body">
                        <div class="hb-opt-price-row">
                            <span class="hb-opt-total">Rp ${opt.total.toLocaleString('id-ID')}</span>
                            <span class="hb-opt-sisa">Sisa Rp ${Math.max(0, opt.remaining).toLocaleString('id-ID')}</span>
                        </div>
                        <ul class="hb-opt-list">${listHtml}</ul>
                    </div>
                    <div class="hb-opt-foot">
                        <button type="button" class="hb-pick-btn" onclick="applySimulatedOption(${idx})">
                            <i class="fas fa-check-circle"></i> Pilih Paket Ini
                        </button>
                    </div>
                </div>`;
        }).join('');

        document.getElementById('hbResultsWrap').classList.add('show');
    }

    function applySimulatedOption(optIdx) {
        const opt = lastSimOptions[optIdx];
        if (!opt || !opt.items || opt.items.length === 0) return;
        applyItemList(opt.items.map(i => ({ id: i.id, qty: i.qty })), opt.title);
    }

    function applyItemListFromJson(jsonStr, label) {
        try {
            const arr = JSON.parse(jsonStr || '[]');
            applyItemList(arr, label);
        } catch (e) {
            showToast('Gagal memuat paket.', 'error');
        }
    }

    function applyItemList(itemList, label) {
        clearAllHampers(true);
        let applied = 0;
        (itemList || []).forEach(entry => {
            const card = document.querySelector(`.hampers-product-card[data-id="${entry.id}"]`);
            if (!card || card.classList.contains('hampers-card-out')) return;
            const unit = (card.dataset.unit || 'pcs').toLowerCase();
            const stock = parseFloat(card.dataset.stock) || 0;
            const qty = Math.min(stock, Math.max(unit === 'gram' ? 250 : 1, parseFloat(entry.qty) || 1));
            let tiers = [];
            try { tiers = JSON.parse(card.dataset.tiers || '[]'); } catch (e) {}

            card.classList.add('selected');
            const input = card.querySelector('.hqty-val');
            if (input) input.value = qty;

            hampersItems[String(entry.id)] = {
                id: String(entry.id),
                name: card.dataset.name,
                price: parseInt(card.dataset.price, 10) || 0,
                unit: unit,
                stock: stock,
                qty: qty,
                img: card.dataset.img || '',
                tiers: tiers,
            };
            applied++;
        });
        updateHampersSummary();
        if (applied > 0) {
            showToast(`"${label}" (${applied} produk) siap dimasukkan ke keranjang!`, 'success');
            const summaryEl = document.getElementById('hampersSummaryPanel');
            if (summaryEl) summaryEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            showToast('Produk pada paket ini sedang habis stok.', 'error');
        }
    }

    function clearAllHampers(silent = false) {
        hampersItems = {};
        document.querySelectorAll('.hampers-product-card.selected').forEach(c => c.classList.remove('selected'));
        updateHampersSummary();
        if (!silent) showToast('Pilihan hampers dikosongkan.', 'success');
    }

    function toggleHampersItem(card) {
        const id = card.dataset.id;
        const isSelected = card.classList.toggle('selected');
        const unit = (card.dataset.unit || 'pcs').toLowerCase();
        const stock = parseFloat(card.dataset.stock) || 0;
        let tiers = [];
        try { tiers = JSON.parse(card.dataset.tiers || '[]'); } catch (e) {}

        if (isSelected) {
            const input = card.querySelector('.hqty-val');
            const qty = Math.min(stock, Math.max(unit === 'gram' ? 250 : 1, parseFloat(input ? input.value : 1) || (unit === 'gram' ? 500 : 1)));
            if (input) input.value = qty;
            hampersItems[id] = {
                id: id,
                name: card.dataset.name,
                price: parseInt(card.dataset.price, 10) || 0,
                unit: unit,
                stock: stock,
                qty: qty,
                img: card.dataset.img || '',
                tiers: tiers,
            };
        } else {
            delete hampersItems[id];
        }
        updateHampersSummary();
    }

    function changeHampersQty(btn, delta) {
        const card  = btn.closest('.hampers-product-card');
        const input = card.querySelector('.hqty-val');
        const id    = card.dataset.id;
        const unit  = (card.dataset.unit || 'pcs').toLowerCase();
        const stock = parseFloat(card.dataset.stock) || 0;
        const cur   = parseFloat(input.value) || (unit === 'gram' ? 250 : 1);

        let val = unit === 'gram'
            ? (delta > 0 ? nextNiceGramQty(cur) : prevNiceGramQty(cur))
            : (cur + delta);
        val = Math.max(unit === 'gram' ? 250 : 1, Math.min(stock, val));
        input.value = val;
        if (hampersItems[id]) {
            hampersItems[id].qty = val;
        }
        updateHampersSummary();
    }

    function updateHampersSummary() {
        document.querySelectorAll('.hampers-product-card.selected').forEach(card => {
            const id  = card.dataset.id;
            const unit = (card.dataset.unit || 'pcs').toLowerCase();
            const minQ = unit === 'gram' ? 250 : 1;
            const qty = Math.max(minQ, parseFloat(card.querySelector('.hqty-val').value) || minQ);
            if (hampersItems[id]) hampersItems[id].qty = qty;
        });

        const items = Object.values(hampersItems);
        const count = items.length;

        document.getElementById('selectedCount').textContent = count + ' produk dipilih';
        document.getElementById('hampersClearBtn').style.display = count > 0 ? '' : 'none';

        const emptyState  = document.getElementById('hampersEmptyState');
        const itemList    = document.getElementById('hampersItemList');
        const totalSec    = document.getElementById('hampersTotalSection');
        const addBtn      = document.getElementById('hampersAddBtn');
        const waBtn       = document.getElementById('hampersWaBtn');

        if (count === 0) {
            emptyState.style.display = 'block';
            itemList.style.display = 'none';
            totalSec.style.display = 'none';
            addBtn.disabled = true;
            waBtn.style.display = 'none';
            return;
        }

        emptyState.style.display = 'none';
        itemList.style.display = 'flex';
        totalSec.style.display = 'block';
        addBtn.disabled = false;
        waBtn.style.display = 'flex';

        let html = '';
        let total = 0;
        const waLines = [`Halo Admin *${SHOP_NAME_TEXT}*, saya ingin konsultasi / pesan paket hampers berikut:`];

        items.forEach((item, idx) => {
            const unitPrice = resolveTierPrice(item.price, item.tiers, item.qty);
            const lineTotal = Math.round(unitPrice * item.qty);
            total += lineTotal;
            const qtyLabel = formatQtyShop(item.qty, item.unit);
            waLines.push(`${idx + 1}. ${item.name} (${qtyLabel}) = Rp ${lineTotal.toLocaleString('id-ID')}`);

            const imgHtml = item.img
                ? `<img src="${item.img}" class="hampers-item-img" onerror="this.style.background='#d1fae5'">`
                : `<div class="hampers-item-img" style="display:flex;align-items:center;justify-content:center;font-size:18px;color:#065f46;background:linear-gradient(135deg,#d1fae5,#a7f3d0)"><i class="fas fa-seedling"></i></div>`;
            html += `
                <div class="hampers-item">
                    ${imgHtml}
                    <div class="hampers-item-info">
                        <div class="hampers-item-name">${item.name}</div>
                        <div class="hampers-item-price">${qtyLabel} = Rp ${lineTotal.toLocaleString('id-ID')}</div>
                    </div>
                    <button type="button" class="hampers-item-remove" onclick="removeHampersItem('${item.id}')">
                        <i class="fas fa-times"></i>
                    </button>
                </div>`;
        });

        waLines.push('', `*Total Estimasi: Rp ${total.toLocaleString('id-ID')}*`, 'Mohon info ketersediaan & ongkirnya ya Kak 🙏');
        let cleanWa = SHOP_WA_NUMBER;
        if (cleanWa.startsWith('0')) cleanWa = '62' + cleanWa.slice(1);
        waBtn.href = `https://wa.me/${cleanWa}?text=${encodeURIComponent(waLines.join('\n'))}`;

        itemList.innerHTML = html;
        document.getElementById('hampersGrandTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    function removeHampersItem(id) {
        delete hampersItems[id];
        const card = document.querySelector(`.hampers-product-card[data-id="${id}"]`);
        if (card) card.classList.remove('selected');
        updateHampersSummary();
    }

    function addHampersToCart() {
        const items = Object.values(hampersItems);
        if (items.length === 0) return;

        items.forEach(item => {
            if (typeof CartManager !== 'undefined') {
                CartManager.addItem({
                    id: parseInt(item.id, 10),
                    name: item.name,
                    price: item.price,
                    unit: item.unit,
                    stock: item.stock,
                    qty: item.qty,
                    img: item.img,
                    price_tiers: item.tiers || null,
                });
            }
        });

        showToast(items.length + ' produk paket berhasil ditambahkan ke keranjang!', 'success');
        setTimeout(() => {
            if (typeof openCart === 'function') openCart();
        }, 650);
    }

    function showToast(msg, type = 'success') {
        const t = document.createElement('div');
        t.style.cssText = `
            position:fixed;bottom:96px;left:50%;transform:translateX(-50%);
            background:${type === 'success' ? '#065f46' : '#991b1b'};
            color:#fff;padding:11px 22px;border-radius:99px;
            font-size:13.5px;font-weight:700;z-index:9999;
            box-shadow:0 8px 24px rgba(0,0,0,.22);
        `;
        t.textContent = msg;
        document.body.appendChild(t);
        setTimeout(() => t.remove(), 3000);
    }

    // Category filter
    document.querySelectorAll('.cat-tab').forEach(tab => {
        tab.addEventListener('click', () => {
            document.querySelectorAll('.cat-tab').forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            const cat = tab.dataset.cat;
            document.querySelectorAll('.hampers-product-card').forEach(card => {
                card.style.display = (cat === 'all' || card.dataset.cat === cat) ? '' : 'none';
            });
        });
    });

    // Auto-run jika dibuka dari Chatbot (?budget=1200000&occasion=umroh)
    document.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        const qBudget = parseInt(params.get('budget'), 10);
        const qOccasion = params.get('occasion');
        if (qOccasion && document.querySelector(`#hbOccasionSelect option[value="${qOccasion}"]`)) {
            document.getElementById('hbOccasionSelect').value = qOccasion;
        }
        if (qBudget && qBudget >= 50000) {
            document.getElementById('hbBudgetInput').value = qBudget;
            document.querySelectorAll('.hb-chip').forEach(c => {
                c.classList.toggle('active', parseInt(c.dataset.val, 10) === qBudget);
            });
            runClientBudgetSimulator();
        }
    });
</script>
@endpush
