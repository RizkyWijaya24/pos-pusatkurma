@extends('layouts.shop')

@section('title', 'Katalog Digital Pusat Kurma Cianjur')
@section('meta_description', 'Katalog digital Pusat Kurma Premium Cianjur. Cek ketersediaan stok cabang Cianjur Kota Muka dan Ciranjang, pilih Takeaway atau Delivery, dan pesan langsung via WhatsApp.')

@push('styles')
<style>
    /* ═══════════════════════════════════════════════════════════
       KATALOG DIGITAL PUBLIK — EMERALD GOLD MOBILE-FIRST
    ═══════════════════════════════════════════════════════════ */
    .catalog-shell {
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

    /* ─── 1. Hero Banner Proporsional ─── */
    .catalog-hero {
        position: relative;
        background: linear-gradient(140deg, var(--cat-emerald-950) 0%, var(--cat-emerald-900) 58%, var(--cat-emerald-800) 100%);
        color: #fff;
        padding: 36px 16px 40px;
        border-bottom: 3px solid rgba(217, 119, 6, 0.55);
        overflow: hidden;
    }
    .catalog-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 520px 320px at 90% 15%, rgba(217, 119, 6, 0.16) 0%, transparent 70%),
            radial-gradient(ellipse 420px 260px at 8% 95%, rgba(5, 150, 105, 0.24) 0%, transparent 65%);
        pointer-events: none;
    }
    .catalog-hero-inner {
        position: relative;
        z-index: 1;
        max-width: 1280px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(0, 0.85fr);
        gap: 28px;
        align-items: center;
    }
    .catalog-hero-title {
        font-family: var(--font-heading);
        font-size: clamp(26px, 3.6vw, 42px);
        font-weight: 700;
        line-height: 1.16;
        color: #fff;
        margin-bottom: 10px;
        letter-spacing: -0.01em;
    }
    .catalog-hero-subtitle {
        font-size: clamp(14px, 1.5vw, 16px);
        line-height: 1.6;
        color: rgba(255, 255, 255, 0.84);
        max-width: 560px;
        margin-bottom: 20px;
    }

    /* Integrated Search inside Hero */
    .hero-search-wrap {
        max-width: 560px;
    }
    .hero-search-box {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        border: 2px solid rgba(251, 191, 36, 0.45);
        border-radius: 14px;
        padding: 6px 8px 6px 14px;
        box-shadow: 0 12px 28px rgba(2, 44, 34, 0.28);
        transition: var(--transition);
    }
    .hero-search-box:focus-within {
        border-color: var(--cat-gold-400);
        box-shadow: 0 0 0 4px rgba(251, 191, 36, 0.2), 0 14px 32px rgba(2, 44, 34, 0.34);
    }
    .hero-search-icon {
        color: var(--cat-emerald-800);
        font-size: 15px;
        flex-shrink: 0;
    }
    .hero-search-input {
        flex: 1;
        min-width: 0;
        border: none;
        background: transparent;
        font-family: inherit;
        font-size: 15px;
        font-weight: 500;
        color: var(--cat-ink);
        outline: none;
        padding: 8px 0;
    }
    .hero-search-input::placeholder {
        color: #7c8b84;
    }
    .hero-search-clear {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: none;
        background: #f1f5f2;
        color: #4b5e55;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
        transition: var(--transition);
    }
    .hero-search-clear:hover {
        background: #e2ebe6;
        color: var(--cat-emerald-950);
    }
    .hero-search-meta {
        margin-top: 8px;
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.78);
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    /* Compact Hero Stats Card */
    .hero-stats-panel {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(251, 191, 36, 0.28);
        border-radius: 18px;
        padding: 18px;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
        backdrop-filter: blur(8px);
    }
    .hero-stat-item {
        padding: 6px 8px;
        border-right: 1px solid rgba(255, 255, 255, 0.14);
    }
    .hero-stat-item:last-child {
        border-right: none;
    }
    .hero-stat-val {
        font-size: clamp(20px, 2.2vw, 28px);
        font-weight: 800;
        color: var(--cat-gold-400);
        line-height: 1.15;
        font-variant-numeric: tabular-nums;
    }
    .hero-stat-lbl {
        font-size: 12px;
        color: rgba(255, 255, 255, 0.8);
        margin-top: 4px;
        line-height: 1.3;
    }

    /* ─── 2. Control Bar (Branch Switcher + Mode Toggle + Filters) ─── */
    .catalog-controls-bar {
        position: sticky;
        top: 60px;
        z-index: 500;
        background: rgba(255, 255, 255, 0.98);
        border-bottom: 1px solid var(--cat-border);
        box-shadow: 0 4px 14px rgba(2, 44, 34, 0.05);
    }
    .catalog-controls-inner {
        max-width: 1280px;
        margin: 0 auto;
        padding: 12px 16px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .controls-top-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }
    .control-group {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .control-group-label {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--cat-muted);
        white-space: nowrap;
    }

    /* Segmented Pill Bar (No native select / checkbox) */
    .segmented-pill-bar {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px;
        background: #eef3ef;
        border: 1px solid #d5e1da;
        border-radius: 99px;
    }
    .segmented-pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        min-height: 38px;
        border-radius: 99px;
        border: none;
        background: transparent;
        color: var(--cat-muted);
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        transition: var(--transition);
        -webkit-tap-highlight-color: transparent;
    }
    .segmented-pill-btn:hover {
        color: var(--cat-emerald-950);
    }
    .segmented-pill-btn.is-active {
        background: var(--cat-emerald-800);
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(6, 95, 70, 0.25);
    }
    .segmented-pill-btn.is-active-gold {
        background: linear-gradient(135deg, var(--cat-gold-600), var(--cat-gold-700));
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(180, 83, 9, 0.26);
    }

    .controls-context-note {
        font-size: 12.5px;
        color: var(--cat-muted);
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        padding-top: 2px;
    }
    .controls-context-note strong {
        color: var(--cat-emerald-900);
        font-weight: 700;
    }

    /* Category & Sort Scroll Row */
    .controls-filter-row {
        display: flex;
        align-items: center;
        gap: 10px;
        border-top: 1px solid #edf2ee;
        padding-top: 10px;
    }
    .filter-scroll-track {
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        scroll-snap-type: x proximity;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding: 2px 16px 2px 0;
        flex: 1 1 auto;
        min-width: 0;
    }
    .filter-scroll-track::-webkit-scrollbar {
        display: none;
    }
    .cat-chip-btn {
        scroll-snap-align: start;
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
        -webkit-tap-highlight-color: transparent;
    }
    .cat-chip-btn:hover {
        border-color: var(--cat-emerald-600);
        color: var(--cat-emerald-800);
    }
    .cat-chip-btn.is-active {
        background: var(--cat-emerald-800);
        border-color: var(--cat-emerald-800);
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(6, 95, 70, 0.2);
    }

    .sort-pill-wrap {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-shrink: 0;
        padding: 3px;
        background: #f5f7f5;
        border: 1px solid var(--cat-border);
        border-radius: 99px;
    }
    .sort-pill-btn {
        padding: 6px 11px;
        min-height: 32px;
        border-radius: 99px;
        border: none;
        background: transparent;
        color: var(--cat-muted);
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
        transition: var(--transition);
    }
    .sort-pill-btn:hover {
        color: var(--cat-emerald-950);
    }
    .sort-pill-btn.is-active {
        background: #ffffff;
        color: var(--cat-emerald-800);
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
    }

    /* ─── 3. Promo Slider (Preserved) ─── */
    .promo-slider-section {
        max-width: 1280px;
        margin: 24px auto 0;
        padding: 0 16px;
    }
    .promo-slider-inner {
        position: relative;
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow-md);
        border: 1px solid rgba(6, 95, 70, 0.1);
        background: #fff;
    }
    .promo-slider-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 18px;
        background: var(--cat-emerald-50);
        border-bottom: 1px solid rgba(6, 95, 70, 0.1);
    }
    .promo-slider-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 700;
        color: var(--cat-emerald-800);
    }
    .promo-slider-dots { display: flex; gap: 6px; align-items: center; }
    .promo-dot {
        width: 8px; height: 8px; border-radius: 50%;
        background: rgba(6, 95, 70, .2); cursor: pointer; transition: var(--transition); border: none; padding: 0;
    }
    .promo-dot.active { width: 20px; border-radius: 4px; background: var(--cat-emerald-800); }
    .promo-track-wrap { overflow: hidden; }
    .promo-track { display: flex; transition: transform .5s cubic-bezier(.4,0,.2,1); }
    .promo-slide {
        min-width: 100%; position: relative; aspect-ratio: 16/5;
        display: flex; align-items: center; overflow: hidden;
    }
    .promo-slide-bg { position: absolute; inset: 0; }
    .promo-slide-img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: .35; }
    .promo-slide-content { position: relative; z-index: 2; padding: 28px 44px; color: #fff; }
    .promo-slide-badge {
        display: inline-flex; align-items: center; gap: 5px;
        background: rgba(255,255,255,.18); border: 1px solid rgba(255,255,255,.3);
        border-radius: 99px; padding: 4px 12px; font-size: 11px; font-weight: 700; margin-bottom: 10px;
    }
    .promo-slide-title {
        font-family: var(--font-heading); font-size: clamp(20px, 2.8vw, 34px);
        font-weight: 700; line-height: 1.2; margin-bottom: 8px;
    }
    .promo-slide-subtitle { font-size: clamp(13px, 1.4vw, 15px); opacity: .9; margin-bottom: 16px; max-width: 480px; }
    .promo-slide-btn {
        display: inline-flex; align-items: center; gap: 7px; padding: 9px 20px;
        border-radius: 99px; background: #fff; font-size: 13px; font-weight: 700; text-decoration: none;
    }
    .promo-nav-btn {
        position: absolute; top: 50%; transform: translateY(-50%); width: 36px; height: 36px;
        border-radius: 50%; background: rgba(255,255,255,.25); border: 1px solid rgba(255,255,255,.35);
        color: #fff; display: flex; align-items: center; justify-content: center; z-index: 10;
    }
    .promo-nav-prev { left: 12px; }
    .promo-nav-next { right: 12px; }

    /* ─── 4. Catalog & Featured Sections ─── */
    .catalog-section {
        max-width: 1280px;
        margin: 0 auto;
        padding: 28px 16px 12px;
    }
    .catalog-section--main {
        padding-bottom: 56px;
    }
    .catalog-section-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--cat-border);
    }
    .catalog-section-title {
        font-family: var(--font-heading);
        font-size: clamp(21px, 2.5vw, 28px);
        font-weight: 700;
        color: var(--cat-emerald-950);
        line-height: 1.2;
    }
    .catalog-section-meta {
        font-size: 13.5px;
        color: var(--cat-muted);
        margin-top: 4px;
    }
    .catalog-section-meta strong {
        color: var(--cat-emerald-800);
        font-variant-numeric: tabular-nums;
    }
    .reset-filter-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 99px;
        border: 1px solid var(--cat-border);
        background: #fff;
        color: var(--cat-ink);
        font-size: 13px;
        font-weight: 600;
        transition: var(--transition);
    }
    .reset-filter-btn:hover {
        border-color: var(--cat-emerald-800);
        color: var(--cat-emerald-800);
    }

    /* Responsive Catalog Grid */
    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 18px;
    }

    /* Horizontal Slider for Featured Products */
    .featured-slider-track {
        display: grid;
        grid-auto-flow: column;
        grid-auto-columns: calc((100% - 54px) / 4);
        gap: 18px;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
        scroll-behavior: smooth;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding: 4px 2px 10px;
    }
    .featured-slider-track::-webkit-scrollbar { display: none; }
    .featured-slider-track > .catalog-card {
        scroll-snap-align: start;
    }
    .featured-nav-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .featured-nav-btn {
        width: 36px;
        height: 36px;
        border-radius: 99px;
        border: 1px solid var(--cat-border);
        background: #fff;
        color: var(--cat-emerald-900);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        transition: var(--transition);
    }
    .featured-nav-btn:hover {
        background: var(--cat-emerald-800);
        border-color: var(--cat-emerald-800);
        color: #fff;
    }
    @media (max-width: 1120px) {
        .featured-slider-track {
            grid-auto-columns: calc((100% - 32px) / 3);
            gap: 16px;
        }
    }
    @media (max-width: 640px) {
        .featured-slider-track {
            grid-auto-columns: 62%;
            gap: 10px;
        }
    }

    /* ─── 5. Product Card Design ─── */
    .catalog-card {
        background: var(--cat-card);
        border: 1px solid var(--cat-border);
        border-radius: 16px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
        min-width: 0;
        content-visibility: auto;
        contain-intrinsic-size: 360px;
    }
    .catalog-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 28px rgba(2, 44, 34, 0.1);
        border-color: rgba(6, 95, 70, 0.35);
    }
    .catalog-card--featured {
        border: 1.5px solid rgba(217, 119, 6, 0.6);
        box-shadow: 0 8px 22px rgba(217, 119, 6, 0.08);
    }
    .catalog-card--empty .catalog-card-img {
        opacity: 0.72;
        filter: grayscale(20%);
    }

    .catalog-card-media {
        position: relative;
        aspect-ratio: 1 / 1;
        background: #f7faf8;
        overflow: hidden;
    }
    .catalog-card-img-link {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        padding: 6px;
    }
    .catalog-card-img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        transition: transform 0.35s ease;
    }
    .catalog-card:hover .catalog-card-img {
        transform: scale(1.03);
    }
    .catalog-card-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        color: #7ea191;
        background: linear-gradient(145deg, #ecf4ef, #e1ede6);
        font-size: 12px;
        font-weight: 600;
    }
    .catalog-card-placeholder i {
        font-size: 28px;
        color: var(--cat-emerald-800);
        opacity: 0.5;
    }

    .catalog-card-top-badges {
        position: absolute;
        top: 10px;
        left: 10px;
        display: flex;
        flex-direction: column;
        gap: 5px;
        z-index: 2;
        pointer-events: none;
    }
    .catalog-pill-badge {
        display: inline-flex;
        align-items: center;
        padding: 3px 9px;
        border-radius: 99px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.3;
        width: fit-content;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.14);
    }
    .catalog-pill-badge--featured {
        background: linear-gradient(135deg, var(--cat-gold-600), var(--cat-gold-700));
        color: #fff;
    }
    .catalog-pill-badge--shipping {
        background: var(--cat-emerald-800);
        color: #fff;
    }

    .catalog-card-quick-actions {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        gap: 6px;
        z-index: 2;
    }
    .catalog-icon-btn {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: 1px solid rgba(2, 44, 34, 0.12);
        background: rgba(255, 255, 255, 0.96);
        color: var(--cat-muted);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        transition: var(--transition);
    }
    .catalog-icon-btn:hover {
        background: #fff;
        color: var(--cat-emerald-800);
        transform: scale(1.06);
    }

    /* Real-time Stock Badge (Safe Status Only) */
    .catalog-stock-badge {
        position: absolute;
        bottom: 10px;
        left: 10px;
        z-index: 2;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 99px;
        font-size: 11.5px;
        font-weight: 700;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
    }
    .catalog-stock-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .catalog-stock-badge--available {
        background: rgba(236, 253, 245, 0.95);
        color: #065f46;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }
    .catalog-stock-badge--available .catalog-stock-dot { background: #10b981; }
    .catalog-stock-badge--low {
        background: rgba(255, 251, 235, 0.95);
        color: #92400e;
        border: 1px solid rgba(245, 158, 11, 0.45);
    }
    .catalog-stock-badge--low .catalog-stock-dot { background: #f59e0b; }
    .catalog-stock-badge--empty {
        background: rgba(254, 242, 242, 0.95);
        color: #991b1b;
        border: 1px solid rgba(239, 68, 68, 0.35);
    }
    .catalog-stock-badge--empty .catalog-stock-dot { background: #ef4444; }

    /* Card Body */
    .catalog-card-body {
        padding: 14px 14px 10px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        flex: 1;
    }
    .catalog-card-category {
        font-size: 11.5px;
        font-weight: 600;
        color: var(--cat-emerald-600);
    }
    .catalog-card-title {
        font-size: 15px;
        font-weight: 700;
        line-height: 1.35;
        color: var(--cat-ink);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 2.7em;
    }
    .catalog-card-title a:hover {
        color: var(--cat-emerald-800);
    }

    .catalog-price-section {
        margin-top: 2px;
    }
    .catalog-price-main-row {
        display: flex;
        align-items: baseline;
        gap: 4px;
        flex-wrap: wrap;
    }
    .catalog-price-main {
        font-size: 18px;
        font-weight: 800;
        color: var(--cat-emerald-800);
        font-variant-numeric: tabular-nums;
    }
    .catalog-price-unit {
        font-size: 12px;
        font-weight: 500;
        color: var(--cat-muted);
    }
    .catalog-price-sub {
        font-size: 11.5px;
        color: var(--cat-muted);
        margin-top: 2px;
        font-variant-numeric: tabular-nums;
    }

    /* Gram Portion Selector */
    .catalog-portion-group {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 6px;
        margin-top: 8px;
    }
    .catalog-portion-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 1px;
        padding: 6px 4px;
        border-radius: 10px;
        border: 1px solid var(--cat-border);
        background: #f9fbfa;
        color: var(--cat-ink);
        transition: var(--transition);
        text-align: center;
    }
    .catalog-portion-btn:hover {
        border-color: var(--cat-emerald-600);
    }
    .catalog-portion-btn.is-active {
        border-color: var(--cat-emerald-800);
        background: var(--cat-emerald-50);
        box-shadow: inset 0 0 0 1px var(--cat-emerald-800);
    }
    .catalog-portion-weight {
        font-size: 11px;
        font-weight: 700;
        color: var(--cat-emerald-950);
    }
    .catalog-portion-price {
        font-size: 10.5px;
        font-weight: 600;
        color: var(--cat-emerald-800);
        font-variant-numeric: tabular-nums;
    }
    .catalog-portion-save {
        font-size: 9.5px;
        font-weight: 700;
        color: var(--cat-gold-700);
    }

    /* Wholesale Tier Info */
    .catalog-wholesale-box {
        margin-top: 6px;
        padding: 7px 10px;
        border-radius: 10px;
        background: var(--cat-gold-50);
        border: 1px solid rgba(217, 119, 6, 0.25);
    }
    .catalog-wholesale-title {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 11px;
        font-weight: 700;
        color: var(--cat-gold-700);
        margin-bottom: 2px;
    }
    .catalog-wholesale-list {
        font-size: 11px;
        line-height: 1.4;
        color: #78350f;
        font-variant-numeric: tabular-nums;
    }

    /* Card Footer */
    .catalog-card-footer {
        padding: 10px 14px 14px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        border-top: 1px solid #f0f4f1;
    }
    .catalog-footer-pair {
        display: grid;
        grid-template-columns: 0.72fr 1.28fr;
        gap: 8px;
    }
    .catalog-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-height: 38px;
        padding: 8px 12px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        border: 1px solid transparent;
        text-decoration: none;
        transition: var(--transition);
        white-space: nowrap;
    }
    .catalog-btn--primary-wa {
        background: linear-gradient(135deg, #16a34a, #15803d);
        color: #fff;
        box-shadow: 0 4px 12px rgba(21, 128, 61, 0.22);
    }
    .catalog-btn--primary-wa:hover {
        filter: brightness(1.06);
        transform: translateY(-1px);
    }
    .catalog-btn--secondary-wa {
        background: #ecfdf5;
        color: #15803d;
        border-color: rgba(22, 163, 74, 0.35);
    }
    .catalog-btn--secondary-wa:hover {
        background: #dcfce7;
    }
    .catalog-btn--detail {
        background: #f5f7f6;
        color: var(--cat-ink);
        border-color: var(--cat-border);
    }
    .catalog-btn--detail:hover {
        background: #e9efec;
    }
    .catalog-btn--cart-primary {
        background: var(--cat-emerald-800);
        color: #fff;
        box-shadow: 0 4px 12px rgba(6, 95, 70, 0.22);
    }
    .catalog-btn--cart-primary:hover {
        background: var(--cat-emerald-900);
    }
    .catalog-btn--cart-subtle {
        background: #ffffff;
        color: var(--cat-emerald-800);
        border-color: rgba(6, 95, 70, 0.35);
    }
    .catalog-btn--cart-subtle:hover {
        background: var(--cat-emerald-50);
    }
    .catalog-btn--disabled {
        background: #f3f4f6;
        color: #9ca3af;
        border-color: #e5e7eb;
        cursor: not-allowed;
    }

    /* Empty State & Toast */
    .catalog-empty-state {
        background: #fff;
        border: 1px solid var(--cat-border);
        border-radius: 18px;
        padding: 48px 20px;
        text-align: center;
    }
    .catalog-empty-state i {
        font-size: 42px;
        color: var(--cat-emerald-800);
        opacity: 0.45;
        margin-bottom: 12px;
    }
    .catalog-empty-state h3 {
        font-family: var(--font-heading);
        font-size: 20px;
        color: var(--cat-emerald-950);
        margin-bottom: 6px;
    }
    .catalog-empty-state p {
        font-size: 14px;
        color: var(--cat-muted);
        margin-bottom: 18px;
    }

    /* ─── Responsive Breakpoints ─── */
    @media (max-width: 1120px) {
        .catalog-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
    }
    @media (max-width: 900px) {
        .catalog-hero-inner {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        .controls-top-row {
            flex-direction: column;
            align-items: stretch;
        }
        .control-group {
            justify-content: space-between;
        }
        .controls-filter-row {
            flex-direction: column;
            align-items: stretch;
            gap: 8px;
        }
        .sort-pill-wrap {
            overflow-x: auto;
            scrollbar-width: none;
        }
        .sort-pill-wrap::-webkit-scrollbar { display: none; }
    }
    @media (max-width: 640px) {
        .catalog-hero {
            padding: 26px 14px 28px;
        }
        .hero-stats-panel {
            padding: 12px;
        }
        .catalog-controls-bar {
            top: 58px;
        }
        .catalog-controls-inner {
            padding: 10px 12px;
            gap: 8px;
        }
        .control-group {
            gap: 6px;
        }
        .control-group-label {
            display: none;
        }
        .segmented-pill-bar {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .segmented-pill-btn {
            justify-content: center;
            padding: 8px 8px;
            font-size: 12.5px;
        }
        .promo-slide { aspect-ratio: 16/7; }
        .promo-slide-content { padding: 18px 20px; }
        .catalog-section {
            padding: 22px 12px 10px;
        }
        .catalog-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        .catalog-card-body {
            padding: 10px 10px 8px;
            gap: 5px;
        }
        .catalog-card-title {
            font-size: 13.5px;
        }
        .catalog-price-main {
            font-size: 15.5px;
        }
        .catalog-portion-group {
            gap: 4px;
        }
        .catalog-portion-btn {
            padding: 5px 2px;
        }
        .catalog-portion-price {
            font-size: 9.5px;
        }
        .catalog-card-footer {
            padding: 8px 10px 10px;
            gap: 6px;
        }
        .catalog-footer-pair {
            grid-template-columns: 1fr;
            gap: 6px;
        }
        .catalog-btn {
            min-height: 36px;
            font-size: 12px;
            padding: 7px 10px;
        }
    }
    @media (max-width: 360px) {
        .catalog-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
@php
    $catalogPayload = [
        'products' => $catalogProducts,
        'branches' => $branches,
        'whatsapp' => $whatsappNumber,
        'initial' => $initialState,
    ];
@endphp

<script type="application/json" id="shop-catalog-payload">{!! json_encode($catalogPayload, JSON_UNESCAPED_UNICODE) !!}</script>

<div class="catalog-shell" x-data="catalogApp()">

    {{-- ══════════════════ HERO BANNER ══════════════════ --}}
    <section class="catalog-hero" id="shop-hero">
        <div class="catalog-hero-inner">
            <div>
                @if(!empty($shop_settings['shop_hero_badge']))
                    <div style="display:inline-flex;align-items:center;gap:6px;background:rgba(251,191,36,.15);border:1px solid rgba(251,191,36,.35);color:var(--cat-gold-400);font-size:12px;font-weight:700;padding:5px 12px;border-radius:99px;margin-bottom:12px;">
                        {{ $shop_settings['shop_hero_badge'] }}
                    </div>
                @endif
                <h1 class="catalog-hero-title">
                    {!! !empty($shop_settings['shop_hero_title']) ? $shop_settings['shop_hero_title'] : 'Katalog Digital Pusat Kurma Cianjur' !!}
                </h1>
                <p class="catalog-hero-subtitle">
                    {{ !empty($shop_settings['shop_hero_desc']) ? $shop_settings['shop_hero_desc'] : 'Cek pilihan kurma premium, oleh-oleh haji, dan status ketersediaan dari cabang Cianjur Kota Muka dan Ciranjang.' }}
                </p>

                <div class="hero-search-wrap">
                    <div class="hero-search-box">
                        <i class="fa-solid fa-magnifying-glass hero-search-icon" aria-hidden="true"></i>
                        <input type="search"
                               class="hero-search-input"
                               id="hero-instant-search"
                               placeholder="Cari kurma sukari, ajwa, medjool, madu, atau kategori..."
                               x-model.debounce.120ms="searchQuery"
                               aria-label="Cari produk di katalog">
                        <button type="button"
                                class="hero-search-clear"
                                x-show="searchQuery.trim().length > 0"
                                @click="searchQuery = ''"
                                aria-label="Hapus pencarian"
                                style="display: none;">
                            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="hero-search-meta">
                        <span x-show="!isFiltering">
                            Ketik nama produk untuk mencari instan tanpa muat ulang halaman.
                        </span>
                        <span x-show="isFiltering" style="display: none;">
                            Ditemukan <strong x-text="filteredProducts.length" style="color: var(--cat-gold-400);"></strong> produk yang cocok.
                        </span>
                    </div>
                </div>
            </div>

            <div class="hero-stats-panel" aria-label="Ringkasan katalog">
                <div class="hero-stat-item">
                    <div class="hero-stat-val">{{ $totalCatalogCount }}</div>
                    <div class="hero-stat-lbl">Produk Aktif</div>
                </div>
                <div class="hero-stat-item">
                    <div class="hero-stat-val">{{ $categories->count() }}</div>
                    <div class="hero-stat-lbl">Kategori Pilihan</div>
                </div>
                <div class="hero-stat-item">
                    <div class="hero-stat-val">2</div>
                    <div class="hero-stat-lbl">Cabang Cianjur</div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════ STICKY CONTROL BAR (CABANG + MODE + FILTER + SORT) ══════════════════ --}}
    <section class="catalog-controls-bar" id="shop-control-bar" aria-label="Kontrol cabang, mode layanan, dan filter produk">
        <div class="catalog-controls-inner">

            <div class="controls-context-note">
                <i class="fa-solid fa-circle-info" style="color: var(--cat-emerald-600);" aria-hidden="true"></i>
                <span>Status stok adalah gabungan semua cabang. Pilihan ambil di toko atau kirim kurir diisi saat checkout.</span>
            </div>

            {{-- Row 2: Horizontal Category Chips + Sort Pills --}}
            <div class="controls-filter-row">
                <div class="filter-scroll-track" role="tablist" aria-label="Filter kategori">
                    <button type="button"
                            class="cat-chip-btn"
                            :class="activeCategory === '' ? 'is-active' : ''"
                            @click="activeCategory = ''"
                            id="filter-all">
                        Semua ({{ $totalCatalogCount }})
                    </button>
                    @foreach($categories as $cat)
                        <button type="button"
                                class="cat-chip-btn"
                                :class="activeCategory === {{ json_encode($cat) }} ? 'is-active' : ''"
                                @click="activeCategory = {{ json_encode($cat) }}"
                                id="filter-cat-{{ Str::slug($cat) }}">
                            {{ $cat }}
                        </button>
                    @endforeach
                </div>

                <div class="sort-pill-wrap" role="group" aria-label="Urutkan produk">
                    <button type="button"
                            class="sort-pill-btn"
                            :class="sortBy === 'name_asc' ? 'is-active' : ''"
                            @click="sortBy = 'name_asc'">
                        A–Z
                    </button>
                    <button type="button"
                            class="sort-pill-btn"
                            :class="sortBy === 'price_asc' ? 'is-active' : ''"
                            @click="sortBy = 'price_asc'">
                        Termurah
                    </button>
                    <button type="button"
                            class="sort-pill-btn"
                            :class="sortBy === 'price_desc' ? 'is-active' : ''"
                            @click="sortBy = 'price_desc'">
                        Termahal
                    </button>
                    <button type="button"
                            class="sort-pill-btn"
                            :class="sortBy === 'name_desc' ? 'is-active' : ''"
                            @click="sortBy = 'name_desc'">
                        Z–A
                    </button>
                </div>
            </div>

        </div>
    </section>

    {{-- ══════════════════ BANNER PROMO SLIDER ══════════════════ --}}
    @if(isset($banners) && $banners->isNotEmpty())
        <section class="promo-slider-section" id="promo-slider-section" x-show="!isFiltering">
            <div class="promo-slider-inner">
                <div class="promo-slider-header">
                    <div class="promo-slider-title">
                        <i class="fa-solid fa-bullhorn" aria-hidden="true"></i>
                        <span>Promo Spesial</span>
                    </div>
                    @if($banners->count() > 1)
                        <div class="promo-slider-dots" id="promo-dots">
                            @foreach($banners as $i => $b)
                                <button type="button"
                                        class="promo-dot {{ $i === 0 ? 'active' : '' }}"
                                        onclick="gotoSlide({{ $i }})"
                                        aria-label="Slide {{ $i + 1 }}"></button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="promo-track-wrap" style="position: relative;">
                    <div class="promo-track" id="promo-track">
                        @foreach($banners as $banner)
                            <div class="promo-slide">
                                <div class="promo-slide-bg" style="background: linear-gradient(135deg, {{ $banner->bg_from ?? '#065f46' }} 0%, {{ $banner->bg_to ?? '#047857' }} 100%);"></div>
                                @if($banner->image_path)
                                    <img src="/storage/{{ $banner->image_path }}"
                                         alt="{{ $banner->title }}"
                                         class="promo-slide-img"
                                         loading="lazy">
                                @endif
                                <div class="promo-slide-content">
                                    @if($banner->badge_text)
                                        <div class="promo-slide-badge">
                                            <i class="fa-solid fa-tag" aria-hidden="true"></i>
                                            {{ $banner->badge_text }}
                                        </div>
                                    @endif
                                    <div class="promo-slide-title">{!! nl2br(e($banner->title)) !!}</div>
                                    @if($banner->subtitle)
                                        <div class="promo-slide-subtitle">{{ $banner->subtitle }}</div>
                                    @endif
                                    @if($banner->button_text && $banner->button_url)
                                        <a href="{{ $banner->button_url }}"
                                           class="promo-slide-btn"
                                           style="color: {{ $banner->bg_from ?? '#065f46' }};">
                                            {{ $banner->button_text }}
                                            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($banners->count() > 1)
                        <button type="button" class="promo-nav-btn promo-nav-prev" onclick="prevSlide()" aria-label="Slide sebelumnya">
                            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="promo-nav-btn promo-nav-next" onclick="nextSlide()" aria-label="Slide berikutnya">
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        </button>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- ══════════════════ PRODUK UNGGULAN ══════════════════ --}}
    @if(isset($featuredProducts) && $featuredProducts->isNotEmpty())
        <section class="catalog-section" id="featured-section" x-show="!isFiltering">
            <div class="catalog-section-header">
                <div>
                    <h2 class="catalog-section-title">Pilihan Kurma Unggulan</h2>
                    <p class="catalog-section-meta">Rekomendasi terlaris dengan status ketersediaan gabungan semua cabang.</p>
                </div>
                <div class="featured-nav-group">
                    <button type="button"
                            class="featured-nav-btn"
                            onclick="document.getElementById('featured-slider-track')?.scrollBy({ left: -340, behavior: 'smooth' })"
                            aria-label="Geser produk unggulan ke kiri">
                        <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    </button>
                    <button type="button"
                            class="featured-nav-btn"
                            onclick="document.getElementById('featured-slider-track')?.scrollBy({ left: 340, behavior: 'smooth' })"
                            aria-label="Geser produk unggulan ke kanan">
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div class="featured-slider-track" id="featured-slider-track">
                @foreach($featuredProducts as $product)
                    @include('shop.partials.product_card', ['product' => $product, 'isFeatured' => true])
                @endforeach
            </div>
        </section>
    @endif

    {{-- ══════════════════ KATALOG PRODUK INSTAN ══════════════════ --}}
    <section class="catalog-section catalog-section--main" id="products-grid">
        <div class="catalog-section-header">
            <div>
                <h2 class="catalog-section-title" x-text="activeCategory ? activeCategory : 'Semua Produk'"></h2>
                <p class="catalog-section-meta">
                    Menampilkan <strong x-text="filteredProducts.length"></strong> dari <strong>{{ $totalCatalogCount }}</strong> produk
                </p>
            </div>
            <button type="button"
                    class="reset-filter-btn"
                    x-show="isFiltering"
                    @click="resetFilters()"
                    style="display: none;"
                    id="clear-filter-btn">
                <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                <span>Reset Filter</span>
            </button>
        </div>

        <div class="catalog-empty-state" x-show="filteredProducts.length === 0" style="display: none;">
            <i class="fa-solid fa-box-open" aria-hidden="true"></i>
            <h3>Produk belum ditemukan</h3>
            <p>Coba gunakan kata kunci lain atau tampilkan semua kategori yang tersedia.</p>
            <button type="button" class="catalog-btn catalog-btn--cart-primary" @click="resetFilters()">
                Tampilkan Semua Produk
            </button>
        </div>

        <div class="catalog-grid" x-show="filteredProducts.length > 0">
            <template x-for="product in filteredProducts" :key="product.id">
                @include('shop.partials.product_card', ['alpineMode' => true])
            </template>
        </div>
    </section>

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('catalogApp', () => {
        let payload = { products: [], branches: {}, whatsapp: '6281234567890', initial: {} };
        const el = document.getElementById('shop-catalog-payload');
        if (el) {
            try {
                payload = JSON.parse(el.textContent || '{}');
            } catch (e) {
                console.error('Failed to parse catalog payload', e);
            }
        }

        const initial = payload.initial || {};

        return {
            allProducts: Array.isArray(payload.products) ? payload.products : [],
            branches: payload.branches || {},
            catalogWhatsapp: payload.whatsapp || '6281234567890',
            searchQuery: initial.q || '',
            activeCategory: initial.category || '',
            sortBy: initial.sort || 'name_asc',
            activeBranch: 'all',
            orderMode: 'delivery',

            init() {
                this.$watch('filteredProducts', () => {
                    this.$nextTick(() => {
                        if (typeof updateAllWishlistButtons === 'function') updateAllWishlistButtons();
                        if (typeof updateAllCompareButtons === 'function') updateAllCompareButtons();
                    });
                });
            },

            get isFiltering() {
                return this.searchQuery.trim() !== '' || this.activeCategory !== '';
            },

            get filteredProducts() {
                let list = this.allProducts;

                if (this.activeCategory) {
                    const targetCat = this.activeCategory.toLowerCase();
                    list = list.filter(p => (p.category || '').toLowerCase() === targetCat);
                }

                const q = this.searchQuery.trim().toLowerCase();
                if (q) {
                    const words = q.split(/\s+/).filter(Boolean);
                    list = list.filter(p => {
                        const haystack = `${p.name || ''} ${p.sku || ''} ${p.category || ''}`.toLowerCase();
                        return words.every(w => haystack.includes(w));
                    });
                }

                const sorted = [...list];
                const getDisplayPrice = (p) => p.price_unit === 'gram' ? this.getGramTotalPrice(p, 500) : (p.selling_price || 0);

                if (this.sortBy === 'price_asc') {
                    sorted.sort((a, b) => getDisplayPrice(a) - getDisplayPrice(b));
                } else if (this.sortBy === 'price_desc') {
                    sorted.sort((a, b) => getDisplayPrice(b) - getDisplayPrice(a));
                } else if (this.sortBy === 'name_desc') {
                    sorted.sort((a, b) => (b.name || '').localeCompare(a.name || '', 'id', { sensitivity: 'base' }));
                } else {
                    sorted.sort((a, b) => (a.name || '').localeCompare(b.name || '', 'id', { sensitivity: 'base' }));
                }

                return sorted;
            },

            resetFilters() {
                this.searchQuery = '';
                this.activeCategory = '';
                this.sortBy = 'name_asc';
            },

            getBranchStatus(branchStatus) {
                if (!branchStatus) return 'empty';
                return branchStatus[this.activeBranch] || 'empty';
            },

            getStockStatusLabel(branchStatus) {
                const status = this.getBranchStatus(branchStatus);
                if (status === 'available') return 'Tersedia';
                if (status === 'low') return 'Stok Menipis';
                return 'Habis';
            },

            formatPrice(num) {
                return new Intl.NumberFormat('id-ID').format(Number(num) || 0);
            },

            getGramLabel(grams) {
                if (grams === 1000) return '1 kg';
                return `${grams}g`;
            },

            getGramTotalPrice(product, grams) {
                if (Array.isArray(product.gram_breakdowns) && product.gram_breakdowns.length > 0) {
                    const found = product.gram_breakdowns.find(b => b.qty === grams);
                    if (found) return found.price;
                }
                return (product.selling_price || 0) * grams;
            },

            formatWholesaleSummary(product) {
                if (!Array.isArray(product.price_tiers) || product.price_tiers.length === 0) return '';
                if (product.price_unit === 'gram') {
                    return product.price_tiers.slice(0, 3).map(t => {
                        const min = Number(t.min_qty || 0);
                        const label = min >= 1000 ? `${(min / 1000).toFixed(min % 1000 === 0 ? 0 : 1)} kg` : `${min}g`;
                        return `Min. ${label}: Rp ${this.formatPrice(t.price)}/g`;
                    }).join(' · ');
                }
                return product.price_tiers.slice(0, 3).map(t => {
                    const min = Number(t.min_qty || 1);
                    return `Min. ${min} ${product.price_unit}: Rp ${this.formatPrice(t.price)}`;
                }).join(' · ');
            },

            buildWhatsappUrl(product, selectedGrams) {
                const qtyText = product.price_unit === 'gram'
                    ? this.getGramLabel(selectedGrams || 500)
                    : `1 ${product.price_unit}`;

                const message = [
                    'Halo Admin Pusat Kurma Cianjur, saya ingin memesan:',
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
                        price_tiers: product.price_tiers || null,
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
            }
        };
    });
});

/* ─── Promo Banner Slider ─── */
(function () {
    const track = document.getElementById('promo-track');
    const dotsWrap = document.getElementById('promo-dots');
    if (!track) return;

    const slides = track.querySelectorAll('.promo-slide');
    const total = slides.length;
    if (total <= 1) return;

    let current = 0;
    let autoTimer = null;

    function updateSlider() {
        track.style.transform = `translateX(-${current * 100}%)`;
        dotsWrap?.querySelectorAll('.promo-dot').forEach((d, i) => {
            d.classList.toggle('active', i === current);
        });
    }

    window.gotoSlide = function(index) {
        current = index;
        updateSlider();
        resetAuto();
    };

    window.nextSlide = function() {
        current = (current + 1) % total;
        updateSlider();
        resetAuto();
    };

    window.prevSlide = function() {
        current = (current - 1 + total) % total;
        updateSlider();
        resetAuto();
    };

    function resetAuto() {
        clearInterval(autoTimer);
        autoTimer = setInterval(() => { current = (current + 1) % total; updateSlider(); }, 5000);
    }

    autoTimer = setInterval(() => { current = (current + 1) % total; updateSlider(); }, 5000);

    let touchStartX = 0;
    track.addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; }, { passive: true });
    track.addEventListener('touchend', e => {
        const diff = touchStartX - e.changedTouches[0].clientX;
        if (Math.abs(diff) > 40) diff > 0 ? window.nextSlide() : window.prevSlide();
    }, { passive: true });

    track.closest('.promo-track-wrap')?.addEventListener('mouseenter', () => clearInterval(autoTimer));
    track.closest('.promo-track-wrap')?.addEventListener('mouseleave', resetAuto);
})();
</script>
@endpush
