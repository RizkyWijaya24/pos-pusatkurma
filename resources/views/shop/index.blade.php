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

    /* Physical Store Identity Card inside Hero */
    .hero-store-panel {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(251, 191, 36, 0.3);
        border-radius: 18px;
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .hero-store-status {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 700;
        color: var(--cat-gold-400);
    }
    .hero-store-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #34d399;
        flex-shrink: 0;
    }
    .hero-store-branches {
        font-size: 13.5px;
        line-height: 1.5;
        color: rgba(255, 255, 255, 0.9);
    }
    .hero-store-hours {
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.74);
        display: flex;
        align-items: center;
        gap: 7px;
    }
    .hero-store-actions {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
        padding-top: 10px;
        border-top: 1px solid rgba(255, 255, 255, 0.14);
    }
    .hero-store-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 9px 12px;
        border-radius: 10px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: var(--transition);
    }
    .hero-store-link--gold {
        background: var(--cat-gold-600);
        color: #ffffff;
    }
    .hero-store-link--gold:hover {
        background: var(--cat-gold-700);
    }
    .hero-store-link--outline {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.24);
        color: #ffffff;
    }
    .hero-store-link--outline:hover {
        background: rgba(255, 255, 255, 0.18);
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

    /* Sticky Search inside Control Bar */
    .sticky-search-row {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f5f7f5;
        border: 1px solid var(--cat-border);
        border-radius: 10px;
        padding: 4px 8px 4px 12px;
    }
    .sticky-search-row:focus-within {
        border-color: var(--cat-emerald-600);
        background: #ffffff;
    }
    .sticky-search-input {
        flex: 1;
        min-width: 0;
        border: none;
        background: transparent;
        font-family: inherit;
        font-size: 13.5px;
        font-weight: 500;
        color: var(--cat-ink);
        outline: none;
        padding: 5px 0;
    }
    .sticky-search-clear {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        border: none;
        background: #e2ebe6;
        color: var(--cat-emerald-950);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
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
    .cat-chip-btn--promo {
        border-color: rgba(225, 29, 72, 0.35);
        background: #fff1f2;
        color: #be123c;
        gap: 6px;
    }
    .cat-chip-btn--promo:hover {
        border-color: #be123c;
        color: #9f1239;
    }
    .cat-chip-btn--promo.is-active {
        background: #be123c;
        border-color: #be123c;
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(190, 18, 60, 0.24);
    }
    .cat-chip-btn--grosir {
        border-color: rgba(217, 119, 6, 0.4);
        background: var(--cat-gold-50);
        color: #92400e;
        gap: 6px;
    }
    .cat-chip-btn--grosir:hover {
        border-color: var(--cat-gold-700);
        color: #78350f;
    }
    .cat-chip-btn--grosir.is-active {
        background: var(--cat-gold-700);
        border-color: var(--cat-gold-700);
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(180, 83, 9, 0.24);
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

    /* ─── 3. Banner Kampanye Slider (Mode Editorial Split & Full Poster Tajam) ─── */
    .promo-slider-section {
        max-width: 1280px;
        margin: 18px auto 0;
        padding: 0 16px;
    }
    .promo-slider-inner {
        position: relative;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0 10px 28px rgba(2, 44, 34, 0.08);
        border: 1px solid rgba(6, 95, 70, 0.12);
        background: #fff;
    }
    .promo-dots-float {
        position: absolute;
        bottom: 12px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 12;
        display: flex;
        gap: 6px;
        align-items: center;
        padding: 5px 10px;
        border-radius: 99px;
        background: rgba(2, 44, 34, 0.45);
    }
    .promo-dot {
        width: 8px; height: 8px; border-radius: 50%;
        background: rgba(255, 255, 255, .45); cursor: pointer; transition: var(--transition); border: none; padding: 0;
    }
    .promo-dot.active { width: 22px; border-radius: 4px; background: var(--cat-gold-400); }
    .promo-track-wrap { overflow: hidden; position: relative; }
    .promo-track { display: flex; transition: transform .5s cubic-bezier(.4,0,.2,1); }
    .promo-slide {
        min-width: 100%;
        position: relative;
        display: flex;
        align-items: stretch;
        overflow: hidden;
    }
    .promo-slide--poster {
        display: block;
        width: 100%;
        aspect-ratio: 16 / 6;
        background: #f1f5f2;
    }
    .promo-poster-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .promo-slide--editorial {
        min-height: 230px;
    }
    .promo-slide-bg { position: absolute; inset: 0; }
    .promo-editorial-grid {
        position: relative;
        z-index: 2;
        width: 100%;
        display: grid;
        grid-template-columns: minmax(0, 1.3fr) minmax(0, 0.8fr);
        gap: 28px;
        align-items: center;
        padding: 28px 54px 36px;
        color: #fff;
    }
    .promo-editorial-grid--no-img {
        grid-template-columns: 1fr;
    }
    .promo-editorial-photo {
        border-radius: 14px;
        overflow: hidden;
        aspect-ratio: 16 / 10;
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 12px 26px rgba(2, 44, 34, 0.28);
        background: rgba(255, 255, 255, 0.08);
    }
    .promo-editorial-photo img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .promo-slide-badge {
        display: inline-flex; align-items: center; gap: 5px;
        background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.28);
        border-radius: 99px; padding: 4px 12px; font-size: 11.5px; font-weight: 700; margin-bottom: 10px;
    }
    .promo-slide-title {
        font-family: var(--font-heading); font-size: clamp(20px, 2.7vw, 32px);
        font-weight: 700; line-height: 1.2; margin-bottom: 8px;
    }
    .promo-slide-subtitle { font-size: clamp(13px, 1.4vw, 15px); opacity: .92; margin-bottom: 16px; max-width: 520px; line-height: 1.55; }
    .promo-slide-btn {
        display: inline-flex; align-items: center; gap: 7px; padding: 9px 20px;
        border-radius: 99px; background: #fff; font-size: 13px; font-weight: 700; text-decoration: none;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.14);
        transition: transform 0.2s ease;
    }
    .promo-slide-btn:hover { transform: translateY(-1px); }
    .promo-nav-btn {
        position: absolute; top: 50%; transform: translateY(-50%); width: 36px; height: 36px;
        border-radius: 50%; background: rgba(2, 44, 34, 0.42); border: 1px solid rgba(255,255,255,.35);
        color: #fff; display: flex; align-items: center; justify-content: center; z-index: 10;
        transition: background 0.2s ease;
    }
    .promo-nav-btn:hover { background: rgba(2, 44, 34, 0.7); }
    .promo-nav-prev { left: 12px; }
    .promo-nav-next { right: 12px; }
    .promo-counter-pill {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 12;
        padding: 4px 10px;
        border-radius: 99px;
        background: rgba(2, 44, 34, 0.52);
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        pointer-events: none;
    }

    /* ─── 3b. AOV Booster Strip (2 Kartu Kontekstual Hampers & Grosir) ─── */
    .aov-strip-section {
        max-width: 1280px;
        margin: 18px auto 0;
        padding: 0 16px;
    }
    .aov-strip-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    .aov-card {
        border-radius: 18px;
        padding: 24px 26px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 16px;
        position: relative;
        overflow: hidden;
    }
    .aov-card--hampers {
        background: linear-gradient(135deg, var(--cat-emerald-950) 0%, var(--cat-emerald-800) 100%);
        color: #ffffff;
        border: 1px solid rgba(251, 191, 36, 0.35);
    }
    .aov-card--grosir {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        color: var(--cat-ink);
        border: 1px solid rgba(217, 119, 6, 0.35);
    }
    .aov-card-tag {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        padding: 4px 11px;
        border-radius: 99px;
        width: fit-content;
        margin-bottom: 8px;
    }
    .aov-card--hampers .aov-card-tag {
        background: rgba(251, 191, 36, 0.16);
        color: var(--cat-gold-400);
        border: 1px solid rgba(251, 191, 36, 0.3);
    }
    .aov-card--grosir .aov-card-tag {
        background: rgba(180, 83, 9, 0.12);
        color: #92400e;
        border: 1px solid rgba(180, 83, 9, 0.2);
    }
    .aov-card-title {
        font-family: var(--font-heading);
        font-size: clamp(19px, 2vw, 24px);
        font-weight: 700;
        line-height: 1.25;
        margin-bottom: 6px;
    }
    .aov-card-desc {
        font-size: 13.5px;
        line-height: 1.55;
        opacity: 0.88;
        max-width: 48ch;
    }
    .aov-card-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .aov-btn {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 10px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        border: 1px solid transparent;
        transition: var(--transition);
    }
    .aov-btn--gold {
        background: var(--cat-gold-600);
        color: #ffffff;
    }
    .aov-btn--gold:hover { background: var(--cat-gold-700); }
    .aov-btn--emerald {
        background: var(--cat-emerald-800);
        color: #ffffff;
    }
    .aov-btn--emerald:hover { background: var(--cat-emerald-950); }
    .aov-btn--wa-outline {
        background: #ffffff;
        color: #15803d;
        border-color: rgba(22, 163, 74, 0.35);
    }
    .aov-btn--wa-outline:hover { background: #ecfdf5; }

    /* Promo Spotlight Section Accent */
    .promo-spotlight-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 99px;
        background: #fff1f2;
        color: #be123c;
        border: 1px solid rgba(225, 29, 72, 0.25);
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 6px;
    }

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
            grid-auto-columns: 64%;
            gap: 10px;
            align-items: start;
        }
        .featured-slider-track .catalog-card-media {
            aspect-ratio: 4 / 3;
        }
        .featured-slider-track .catalog-card-body {
            flex: 0 1 auto;
            padding: 8px 10px 6px;
            gap: 3px;
        }
        .featured-slider-track .catalog-card-title {
            min-height: 0;
            margin-bottom: 2px;
        }
        .featured-slider-track .catalog-card-footer {
            padding: 6px 10px 10px;
            gap: 5px;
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
    .catalog-pill-badge--promo {
        background: linear-gradient(135deg, #e11d48, #be123c);
        color: #fff;
    }
    .catalog-price-strike {
        font-size: 12px;
        color: #94a3b8;
        text-decoration: line-through;
        font-variant-numeric: tabular-nums;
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
        text-transform: capitalize;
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

    /* Empty State & Pagination */
    .catalog-pagination {
        margin-top: 28px;
        padding-top: 18px;
        border-top: 1px solid var(--cat-border);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }
    .catalog-pagination-info {
        font-size: 13px;
        color: var(--cat-muted);
        font-variant-numeric: tabular-nums;
    }
    .catalog-pagination-info strong {
        color: var(--cat-emerald-900);
    }
    .catalog-pagination-nav {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .page-btn {
        min-width: 38px;
        height: 38px;
        padding: 0 12px;
        border-radius: 10px;
        border: 1px solid var(--cat-border);
        background: #ffffff;
        color: var(--cat-ink);
        font-size: 13px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-variant-numeric: tabular-nums;
        transition: var(--transition);
        cursor: pointer;
    }
    .page-btn:hover:not(:disabled) {
        border-color: var(--cat-emerald-600);
        color: var(--cat-emerald-800);
        background: var(--cat-emerald-50);
    }
    .page-btn.is-active {
        background: var(--cat-emerald-800);
        border-color: var(--cat-emerald-800);
        color: #ffffff;
        box-shadow: 0 3px 10px rgba(6, 95, 70, 0.22);
    }
    .page-btn:disabled {
        opacity: 0.42;
        cursor: not-allowed;
        background: #f5f7f6;
    }
    .page-ellipsis {
        min-width: 28px;
        text-align: center;
        font-size: 13px;
        font-weight: 700;
        color: var(--cat-muted);
        user-select: none;
    }
    @media (max-width: 640px) {
        .page-btn-label {
            display: none;
        }
        .page-btn {
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            font-size: 12.5px;
        }
    }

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
    @media (max-width: 768px) {
        .aov-strip-grid {
            grid-template-columns: 1fr;
            gap: 12px;
        }
        .aov-card {
            padding: 18px;
        }
        .promo-editorial-grid {
            grid-template-columns: 1fr;
            padding: 20px 18px 36px;
            gap: 14px;
        }
        .promo-editorial-photo {
            aspect-ratio: 16 / 9;
            max-height: 180px;
        }
    }
    @media (max-width: 640px) {
        .catalog-hero {
            padding: 24px 14px 26px;
        }
        .hero-store-panel {
            padding: 14px 15px;
            gap: 10px;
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
        .promo-slider-section {
            padding: 0 12px;
            margin-top: 14px;
        }
        .promo-slide--poster { aspect-ratio: 16 / 8; }
        .promo-nav-btn { width: 30px; height: 30px; font-size: 12px; }
        .aov-strip-section { padding: 0 12px; }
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

    /* ─── 6. Trust Strip, Quick Use-Cases, Panduan Kurma, Cabang & FAQ ─── */
    .trust-strip {
        max-width: 1280px;
        margin: 18px auto 0;
        padding: 0 16px;
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
    }
    .trust-card {
        background: #ffffff;
        border: 1px solid var(--cat-border);
        border-radius: 14px;
        padding: 13px 14px;
        display: flex;
        align-items: flex-start;
        gap: 11px;
    }
    .trust-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        background: var(--cat-emerald-50);
        color: var(--cat-emerald-800);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }
    .trust-title { font-size: 13px; font-weight: 700; color: var(--cat-ink); line-height: 1.25; }
    .trust-desc { font-size: 11.5px; color: var(--cat-muted); margin-top: 2px; line-height: 1.4; }

    .usecase-strip {
        max-width: 1280px;
        margin: 14px auto 0;
        padding: 0 16px;
        display: flex;
        align-items: center;
        gap: 8px;
        overflow-x: auto;
        scrollbar-width: none;
    }
    .usecase-strip::-webkit-scrollbar { display: none; }
    .usecase-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 8px 14px;
        border-radius: 99px;
        border: 1px solid rgba(217, 119, 6, 0.35);
        background: var(--cat-gold-50);
        color: var(--cat-gold-700);
        font-size: 12.5px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
        text-decoration: none;
        transition: var(--transition);
    }
    .usecase-pill:hover {
        background: var(--cat-gold-600);
        border-color: var(--cat-gold-600);
        color: #ffffff;
    }

    .guide-tabs-bar {
        display: flex;
        gap: 8px;
        overflow-x: auto;
        scrollbar-width: none;
        margin-bottom: 14px;
    }
    .guide-tabs-bar::-webkit-scrollbar { display: none; }
    .guide-tab-btn {
        padding: 8px 16px;
        border-radius: 99px;
        border: 1px solid var(--cat-border);
        background: #ffffff;
        color: var(--cat-muted);
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
        transition: var(--transition);
    }
    .guide-tab-btn.is-active {
        background: var(--cat-emerald-800);
        border-color: var(--cat-emerald-800);
        color: #ffffff;
    }
    .guide-panel {
        background: #ffffff;
        border: 1px solid var(--cat-border);
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        flex-wrap: wrap;
    }
    .guide-panel h3 {
        font-family: var(--font-heading);
        font-size: 20px;
        color: var(--cat-emerald-950);
        margin-bottom: 6px;
    }
    .guide-panel p {
        font-size: 13.5px;
        color: var(--cat-muted);
        line-height: 1.6;
        max-width: 680px;
    }

    .branch-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    .branch-card {
        background: #ffffff;
        border: 1px solid var(--cat-border);
        border-radius: 16px;
        padding: 18px;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .branch-card h3 {
        font-size: 16px;
        font-weight: 800;
        color: var(--cat-emerald-950);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .branch-card p { font-size: 13px; color: var(--cat-muted); line-height: 1.5; }

    .faq-list { display: flex; flex-direction: column; gap: 10px; }
    .faq-item {
        background: #ffffff;
        border: 1px solid var(--cat-border);
        border-radius: 14px;
        overflow: hidden;
    }
    .faq-trigger {
        width: 100%;
        padding: 14px 18px;
        background: transparent;
        border: none;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        text-align: left;
        font-size: 14px;
        font-weight: 700;
        color: var(--cat-ink);
    }
    .faq-body {
        padding: 0 18px 14px;
        font-size: 13.5px;
        color: var(--cat-muted);
        line-height: 1.6;
    }

    @media (max-width: 900px) {
        .trust-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
        .trust-strip { gap: 8px; padding: 0 12px; }
        .trust-card { padding: 10px; gap: 8px; }
        .trust-icon { width: 30px; height: 30px; font-size: 13px; }
        .branch-grid { grid-template-columns: 1fr; }
    }
    @media (prefers-reduced-motion: reduce) {
        .promo-track,
        .catalog-card,
        .catalog-card-img {
            transition: none !important;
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

            <div class="hero-store-panel" aria-label="Informasi toko fisik Pusat Kurma Cianjur">
                <div class="hero-store-status">
                    <span class="hero-store-dot" aria-hidden="true"></span>
                    <span>Toko Fisik &amp; Pengiriman Harian</span>
                </div>
                <div class="hero-store-branches">
                    Melayani ambil langsung di <strong>Cianjur Kota Muka</strong> &amp; <strong>Ciranjang</strong>, serta kirim ke seluruh Indonesia.
                </div>
                <div class="hero-store-hours">
                    <i class="fa-regular fa-clock" aria-hidden="true"></i>
                    <span>{{ $shop_settings['shop_operational_hours'] ?? 'Senin–Sabtu: 08.00–17.00' }}</span>
                </div>
                <div class="hero-store-actions">
                    <a href="{{ route('shop.hampers') }}" class="hero-store-link hero-store-link--gold">
                        <i class="fa-solid fa-gift" aria-hidden="true"></i>
                        <span>Rakit Hampers</span>
                    </a>
                    <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Halo Admin Pusat Kurma Cianjur, saya ingin konsultasi pesanan grosir / oleh-oleh haji.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="hero-store-link hero-store-link--outline">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        <span>Tanya Grosir</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════ BANNER KAMPANYE SLIDER (LANGSUNG DI BAWAH HERO) ══════════════════ --}}
    @if(isset($banners) && $banners->isNotEmpty())
        <section class="promo-slider-section" id="promo-slider-section" x-show="!isFiltering" aria-label="Banner kampanye promo">
            <div class="promo-slider-inner">
                <div class="promo-track-wrap">
                    <div class="promo-track" id="promo-track">
                        @foreach($banners as $banner)
                            @php
                                $isPosterMode = ($banner->bg_from === 'poster' && !empty($banner->image_path));
                                $targetUrl = $banner->button_url ?: '/shop';
                            @endphp

                            @if($isPosterMode)
                                <div class="promo-slide">
                                    <a href="{{ $targetUrl }}" class="promo-slide--poster" aria-label="{{ $banner->title }}">
                                        <img src="/storage/{{ $banner->image_path }}"
                                             alt="{{ $banner->title }}"
                                             class="promo-poster-img"
                                             loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                    </a>
                                </div>
                            @else
                                <div class="promo-slide promo-slide--editorial">
                                    <div class="promo-slide-bg" style="background: linear-gradient(135deg, {{ ($banner->bg_from && $banner->bg_from !== 'poster') ? $banner->bg_from : '#065f46' }} 0%, {{ ($banner->bg_to && $banner->bg_to !== 'poster') ? $banner->bg_to : '#047857' }} 100%);"></div>
                                    <div class="promo-editorial-grid {{ $banner->image_path ? '' : 'promo-editorial-grid--no-img' }}">
                                        <div>
                                            @if($banner->badge_text)
                                                <div class="promo-slide-badge">
                                                    <i class="fa-solid fa-tag" aria-hidden="true"></i>
                                                    <span>{{ $banner->badge_text }}</span>
                                                </div>
                                            @endif
                                            <div class="promo-slide-title">{!! nl2br(e($banner->title)) !!}</div>
                                            @if($banner->subtitle)
                                                <div class="promo-slide-subtitle">{{ $banner->subtitle }}</div>
                                            @endif
                                            @if($banner->button_text && $targetUrl)
                                                <a href="{{ $targetUrl }}"
                                                   class="promo-slide-btn"
                                                   style="color: {{ ($banner->bg_from && $banner->bg_from !== 'poster') ? $banner->bg_from : '#065f46' }};">
                                                    <span>{{ $banner->button_text }}</span>
                                                    <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                                </a>
                                            @endif
                                        </div>
                                        @if($banner->image_path)
                                            <div class="promo-editorial-photo">
                                                <img src="/storage/{{ $banner->image_path }}"
                                                     alt="{{ $banner->title }}"
                                                     loading="{{ $loop->first ? 'eager' : 'lazy' }}">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    @if($banners->count() > 1)
                        <div class="promo-counter-pill" id="promo-slide-counter" aria-live="polite">1 / {{ $banners->count() }}</div>
                        <button type="button" class="promo-nav-btn promo-nav-prev" onclick="prevSlide()" aria-label="Slide sebelumnya">
                            <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="promo-nav-btn promo-nav-next" onclick="nextSlide()" aria-label="Slide berikutnya">
                            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                        </button>
                        <div class="promo-dots-float" id="promo-dots">
                            @foreach($banners as $i => $b)
                                <button type="button"
                                        class="promo-dot {{ $i === 0 ? 'active' : '' }}"
                                        onclick="gotoSlide({{ $i }})"
                                        aria-label="Slide {{ $i + 1 }}"></button>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- ══════════════════ TRUST & VALUE STRIP ══════════════════ --}}
    @php
        $showTrustStrip = ($shop_settings['shop_show_trust_strip'] ?? '1') !== '0';
        $defaultTrustItems = [
            ['icon' => 'fa-solid fa-certificate', 'title' => 'Kurma Segar & Asli', 'desc' => 'Kualitas terjaga dengan penyimpanan dingin.'],
            ['icon' => 'fa-solid fa-tags', 'title' => 'Harga Ecer & Grosir', 'desc' => 'Tersedia porsi 250g hingga harga dus/partai.'],
            ['icon' => 'fa-solid fa-store', 'title' => '2 Cabang Cianjur', 'desc' => 'Bisa ambil di Kota Muka atau Ciranjang.'],
            ['icon' => 'fa-brands fa-whatsapp', 'title' => 'Konfirmasi Cepat WA', 'desc' => 'Admin bantu cek stok & ongkir termurah.'],
        ];
        $savedTrustItems = json_decode($shop_settings['shop_trust_items'] ?? '[]', true);
        $trustItems = is_array($savedTrustItems) && count($savedTrustItems) === 4 ? $savedTrustItems : $defaultTrustItems;

        $showQuickUseCases = ($shop_settings['shop_show_quick_usecases'] ?? '1') !== '0';
        $defaultUseCases = [
            ['icon' => 'fa-solid fa-star', 'label' => 'Kurma Sukari Favorit', 'query' => 'sukari'],
            ['icon' => 'fa-solid fa-heart', 'label' => 'Kurma Ajwa Sunnah', 'query' => 'ajwa'],
            ['icon' => 'fa-solid fa-droplet', 'label' => 'Madu & Herbal', 'query' => 'madu'],
        ];
        $savedUseCases = json_decode($shop_settings['shop_quick_usecases'] ?? '[]', true);
        $quickUseCases = is_array($savedUseCases) && count($savedUseCases) === 3 ? $savedUseCases : $defaultUseCases;
    @endphp

    @if($showTrustStrip)
        <section class="trust-strip" aria-label="Keunggulan Pusat Kurma">
            @foreach($trustItems as $idx => $tItem)
                <div class="trust-card">
                    <div class="trust-icon"><i class="{{ $defaultTrustItems[$idx]['icon'] ?? 'fa-solid fa-check' }}" aria-hidden="true"></i></div>
                    <div>
                        <div class="trust-title">{{ $tItem['title'] ?? $defaultTrustItems[$idx]['title'] }}</div>
                        <div class="trust-desc">{{ $tItem['desc'] ?? $defaultTrustItems[$idx]['desc'] }}</div>
                    </div>
                </div>
            @endforeach
        </section>
    @endif

    {{-- ══════════════════ QUICK USE-CASES ══════════════════ --}}
    @if($showQuickUseCases)
        <div class="usecase-strip" aria-label="Pintasan kebutuhan belanja">
            @foreach($quickUseCases as $idx => $uc)
                @if(!empty($uc['label']))
                    <button type="button" class="usecase-pill" @click="searchQuery = {{ json_encode($uc['query'] ?? '') }}; document.getElementById('products-grid')?.scrollIntoView({ behavior: 'smooth' })">
                        <i class="{{ $defaultUseCases[$idx]['icon'] ?? 'fa-solid fa-magnifying-glass' }}" aria-hidden="true"></i> {{ $uc['label'] }}
                    </button>
                @endif
            @endforeach
            <a href="{{ route('shop.hampers') }}" class="usecase-pill">
                <i class="fa-solid fa-gift" aria-hidden="true"></i> Rangkai Paket Hampers
            </a>
        </div>
    @endif

    {{-- ══════════════════ STICKY CONTROL BAR (CABANG + MODE + FILTER + SORT) ══════════════════ --}}
    <section class="catalog-controls-bar" id="shop-control-bar" aria-label="Kontrol cabang, mode layanan, dan filter produk">
        <div class="catalog-controls-inner">

            <div class="controls-context-note">
                <i class="fa-solid fa-circle-info" style="color: var(--cat-emerald-600);" aria-hidden="true"></i>
                <span>Status stok adalah gabungan semua cabang. Pilihan ambil di toko atau kirim kurir diisi saat checkout.</span>
            </div>

            <div class="sticky-search-row" x-show="showStickySearch" x-transition.opacity.duration.150ms style="display: none;">
                <i class="fa-solid fa-magnifying-glass" style="color: var(--cat-emerald-800); font-size: 13px;" aria-hidden="true"></i>
                <input type="search"
                       class="sticky-search-input"
                       placeholder="Cari produk atau kategori..."
                       x-model.debounce.120ms="searchQuery"
                       aria-label="Cari produk (sticky)">
                <button type="button"
                        class="sticky-search-clear"
                        x-show="searchQuery.trim().length > 0"
                        @click="searchQuery = ''"
                        aria-label="Hapus pencarian"
                        style="display: none;">
                    <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                </button>
            </div>

            {{-- Row 2: Horizontal Category Chips + Smart Filters + Sort Pills --}}
            <div class="controls-filter-row">
                <div class="filter-scroll-track" role="tablist" aria-label="Filter kategori">
                    <button type="button"
                            class="cat-chip-btn"
                            :class="activeCategory === '' && specialFilter === '' ? 'is-active' : ''"
                            @click="activeCategory = ''; specialFilter = ''"
                            id="filter-all">
                        Semua ({{ $totalCatalogCount }})
                    </button>
                    <button type="button"
                            class="cat-chip-btn cat-chip-btn--promo"
                            x-show="promoProducts.length > 0"
                            :class="specialFilter === 'promo' ? 'is-active' : ''"
                            @click="specialFilter = specialFilter === 'promo' ? '' : 'promo'; activeCategory = ''"
                            style="display: none;"
                            id="filter-special-promo">
                        <i class="fa-solid fa-tag" aria-hidden="true"></i>
                        <span>Sedang Promo (<span x-text="promoProducts.length"></span>)</span>
                    </button>
                    <button type="button"
                            class="cat-chip-btn cat-chip-btn--grosir"
                            x-show="wholesaleProductsCount > 0"
                            :class="specialFilter === 'grosir' ? 'is-active' : ''"
                            @click="specialFilter = specialFilter === 'grosir' ? '' : 'grosir'; activeCategory = ''"
                            style="display: none;"
                            id="filter-special-grosir">
                        <i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i>
                        <span>Harga Grosir</span>
                    </button>
                    @foreach($categories as $cat)
                        <button type="button"
                                class="cat-chip-btn"
                                :class="activeCategory === {{ json_encode($cat) }} && specialFilter === '' ? 'is-active' : ''"
                                @click="activeCategory = {{ json_encode($cat) }}; specialFilter = ''"
                                id="filter-cat-{{ Str::slug($cat) }}">
                            {{ \Illuminate\Support\Str::title($cat) }}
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

    {{-- ══════════════════ JALUR KHUSUS: SEDANG PROMO HARI INI ══════════════════ --}}
    <section class="catalog-section" id="promo-deals-section" x-show="!isFiltering && promoProducts.length > 0" style="display: none;">
        <div class="catalog-section-header">
            <div>
                <div class="promo-spotlight-badge">
                    <i class="fa-solid fa-tag" aria-hidden="true"></i>
                    <span>Promo Aktif</span>
                </div>
                <h2 class="catalog-section-title">Sedang Promo Hari Ini</h2>
                <p class="catalog-section-meta">Potongan harga &amp; penawaran spesial otomatis dari sistem kasir dan toko online.</p>
            </div>
            <div class="featured-nav-group">
                <button type="button"
                        class="reset-filter-btn"
                        @click="activateSpecialFilter('promo')">
                    <span>Lihat Semua (<span x-text="promoProducts.length"></span>)</span>
                </button>
                <button type="button"
                        class="featured-nav-btn"
                        onclick="document.getElementById('promo-slider-track')?.scrollBy({ left: -340, behavior: 'smooth' })"
                        aria-label="Geser produk promo ke kiri">
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                </button>
                <button type="button"
                        class="featured-nav-btn"
                        onclick="document.getElementById('promo-slider-track')?.scrollBy({ left: 340, behavior: 'smooth' })"
                        aria-label="Geser produk promo ke kanan">
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </button>
            </div>
        </div>
        <div class="featured-slider-track" id="promo-slider-track">
            <template x-for="product in promoProducts.slice(0, 8)" :key="'promo-' + product.id">
                @include('shop.partials.product_card', ['alpineMode' => true, 'cardIdPrefix' => 'promo-'])
            </template>
        </div>
    </section>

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

    {{-- ══════════════════ AOV BOOSTER STRIP (HAMPERS & GROSIR) ══════════════════ --}}
    <section class="aov-strip-section" x-show="!isFiltering" aria-label="Layanan paket hampers dan belanja grosir">
        <div class="aov-strip-grid">
            <div class="aov-card aov-card--hampers">
                <div>
                    <div class="aov-card-tag">
                        <i class="fa-solid fa-gift" aria-hidden="true"></i>
                        <span>Oleh-Oleh &amp; Hadiah</span>
                    </div>
                    <h2 class="aov-card-title">Paket Oleh-Oleh Haji &amp; Hampers Custom</h2>
                    <p class="aov-card-desc">Susun isi kurma, kacang arab, cokelat, dan air zamzam sesuai anggaran Anda dengan kemasan rapi siap kirim.</p>
                </div>
                <div class="aov-card-actions">
                    <a href="{{ route('shop.hampers') }}" class="aov-btn aov-btn--gold">
                        <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                        <span>Rakit Paket Hampers</span>
                    </a>
                </div>
            </div>

            <div class="aov-card aov-card--grosir">
                <div>
                    <div class="aov-card-tag">
                        <i class="fa-solid fa-boxes-stacked" aria-hidden="true"></i>
                        <span>Reseller &amp; Acara</span>
                    </div>
                    <h2 class="aov-card-title">Belanja Grosir &amp; Per Dus Lebih Hemat</h2>
                    <p class="aov-card-desc">Harga grosir otomatis turun di keranjang saat mencapai jumlah minimal. Cocok untuk reseller, pengajian, dan stok keluarga.</p>
                </div>
                <div class="aov-card-actions">
                    <button type="button" class="aov-btn aov-btn--emerald" @click="activateSpecialFilter('grosir')">
                        <i class="fa-solid fa-tags" aria-hidden="true"></i>
                        <span>Lihat Produk Grosir</span>
                    </button>
                    <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Halo Admin Pusat Kurma Cianjur, saya ingin menanyakan daftar harga grosir / pembelian per dus.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="aov-btn aov-btn--wa-outline">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        <span>Tanya Harga Partai</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ══════════════════ KATALOG PRODUK INSTAN ══════════════════ --}}
    <section class="catalog-section catalog-section--main" id="products-grid">
        <div class="catalog-section-header">
            <div>
                <h2 class="catalog-section-title" x-text="catalogSectionTitle"></h2>
                <p class="catalog-section-meta" x-show="filteredProducts.length > 0">
                    Menampilkan <strong x-text="pageRangeStart"></strong>–<strong x-text="pageRangeEnd"></strong> dari <strong x-text="filteredProducts.length"></strong> produk
                    <span x-show="totalPages > 1" style="display: none;">
                        (Halaman <strong x-text="currentPage"></strong> dari <strong x-text="totalPages"></strong>)
                    </span>
                </p>
                <p class="catalog-section-meta" x-show="filteredProducts.length === 0" style="display: none;">
                    Menampilkan <strong>0</strong> dari <strong>{{ $totalCatalogCount }}</strong> produk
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
            <template x-for="product in paginatedProducts" :key="product.id">
                @include('shop.partials.product_card', ['alpineMode' => true])
            </template>
        </div>

        {{-- Pagination Bar (Client-side Instant Pagination, 0 Extra DB Queries) --}}
        <div class="catalog-pagination" x-show="totalPages > 1" style="display: none;" aria-label="Navigasi halaman katalog">
            <div class="catalog-pagination-info">
                Halaman <strong x-text="currentPage"></strong> dari <strong x-text="totalPages"></strong>
                — menampilkan <strong x-text="pageRangeStart"></strong>–<strong x-text="pageRangeEnd"></strong> dari <strong x-text="filteredProducts.length"></strong> produk
            </div>
            <nav class="catalog-pagination-nav">
                <button type="button"
                        class="page-btn"
                        :disabled="currentPage <= 1"
                        @click="goToPage(currentPage - 1)"
                        aria-label="Halaman sebelumnya">
                    <i class="fa-solid fa-chevron-left" aria-hidden="true"></i>
                    <span class="page-btn-label">Sebelumnya</span>
                </button>

                <template x-for="(page, idx) in visiblePages" :key="'pg-' + idx + '-' + page">
                    <span>
                        <template x-if="page === '...'">
                            <span class="page-ellipsis" aria-hidden="true">&hellip;</span>
                        </template>
                        <template x-if="page !== '...'">
                            <button type="button"
                                    class="page-btn"
                                    :class="currentPage === page ? 'is-active' : ''"
                                    :aria-current="currentPage === page ? 'page' : null"
                                    @click="goToPage(page)"
                                    x-text="page"></button>
                        </template>
                    </span>
                </template>

                <button type="button"
                        class="page-btn"
                        :disabled="currentPage >= totalPages"
                        @click="goToPage(currentPage + 1)"
                        aria-label="Halaman berikutnya">
                    <span class="page-btn-label">Berikutnya</span>
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </button>
            </nav>
        </div>
    </section>

    {{-- ══════════════════ PANDUAN MEMILIH KURMA ══════════════════ --}}
    <section class="catalog-section" x-data="{ guideTab: 'sukari' }">
        <div class="catalog-section-header">
            <div>
                <h2 class="catalog-section-title">Panduan Memilih Kurma</h2>
                <p class="catalog-section-meta">Kenali karakter rasa dan tekstur sebelum memesan.</p>
            </div>
        </div>
        <div class="guide-tabs-bar" role="tablist" aria-label="Jenis kurma populer">
            <button type="button" class="guide-tab-btn" :class="guideTab === 'sukari' ? 'is-active' : ''" @click="guideTab = 'sukari'">Kurma Sukari</button>
            <button type="button" class="guide-tab-btn" :class="guideTab === 'ajwa' ? 'is-active' : ''" @click="guideTab = 'ajwa'">Kurma Ajwa</button>
            <button type="button" class="guide-tab-btn" :class="guideTab === 'medjool' ? 'is-active' : ''" @click="guideTab = 'medjool'">Kurma Medjool</button>
            <button type="button" class="guide-tab-btn" :class="guideTab === 'tunisia' ? 'is-active' : ''" @click="guideTab = 'tunisia'">Tunisia Tangkai</button>
        </div>

        <div class="guide-panel" x-show="guideTab === 'sukari'">
            <div>
                <h3>Kurma Sukari (Raja Kurma)</h3>
                <p>Memiliki rasa manis legit alami dengan daging buah yang lembut dan basah. Sangat cocok untuk konsumsi harian keluarga, camilan sehat anak, serta campuran susu atau smoothie.</p>
            </div>
            <button type="button" class="catalog-btn catalog-btn--cart-primary" @click="searchQuery = 'sukari'; document.getElementById('products-grid')?.scrollIntoView({ behavior: 'smooth' })">
                Cari Kurma Sukari
            </button>
        </div>
        <div class="guide-panel" x-show="guideTab === 'ajwa'" style="display:none;">
            <div>
                <h3>Kurma Ajwa (Kurma Nabi)</h3>
                <p>Kurma khas Madinah berwarna hitam pekat dengan tekstur lebih padat dan rasa manis yang tidak berlebihan. Banyak dipilih untuk konsumsi sunnah, ibu hamil, dan menjaga stamina.</p>
            </div>
            <button type="button" class="catalog-btn catalog-btn--cart-primary" @click="searchQuery = 'ajwa'; document.getElementById('products-grid')?.scrollIntoView({ behavior: 'smooth' })">
                Cari Kurma Ajwa
            </button>
        </div>
        <div class="guide-panel" x-show="guideTab === 'medjool'" style="display:none;">
            <div>
                <h3>Kurma Medjool (Ukuran Jumbo)</h3>
                <p>Dikenal dengan ukurannya yang besar, daging tebal, dan rasa mirip karamel. Cocok untuk jamuan tamu spesial, hadiah, dan isi paket hampers premium.</p>
            </div>
            <button type="button" class="catalog-btn catalog-btn--cart-primary" @click="searchQuery = 'medjool'; document.getElementById('products-grid')?.scrollIntoView({ behavior: 'smooth' })">
                Cari Kurma Medjool
            </button>
        </div>
        <div class="guide-panel" x-show="guideTab === 'tunisia'" style="display:none;">
            <div>
                <h3>Kurma Tunisia Tangkai</h3>
                <p>Memiliki tekstur agak renyah (tidak benyek) dengan rasa manis ringan dan masih bertangkai. Favorit untuk oleh-oleh haji/umroh dan suguhan di ruang tamu.</p>
            </div>
            <button type="button" class="catalog-btn catalog-btn--cart-primary" @click="searchQuery = 'tunisia'; document.getElementById('products-grid')?.scrollIntoView({ behavior: 'smooth' })">
                Cari Kurma Tunisia
            </button>
        </div>
    </section>

    {{-- ══════════════════ LOKASI CABANG ══════════════════ --}}
    <section class="catalog-section">
        <div class="catalog-section-header">
            <div>
                <h2 class="catalog-section-title">Lokasi Cabang Kami</h2>
                <p class="catalog-section-meta">Bisa datang langsung ke toko (Takeaway) atau kirim kurir.</p>
            </div>
        </div>
        <div class="branch-grid">
            <div class="branch-card">
                <h3><i class="fa-solid fa-location-dot" style="color:var(--cat-emerald-600);" aria-hidden="true"></i> Cabang Cianjur Kota Muka</h3>
                <p>{{ $shop_settings['shop_address'] ?? 'Jl. Dr. Muwardi No.48, Muka, Kec. Cianjur, Kab. Cianjur, Jawa Barat 43215' }}</p>
                <p><strong>Jam Buka:</strong> {{ $shop_settings['shop_operational_hours'] ?? 'Senin–Sabtu: 08.00–17.00' }}</p>
            </div>
            <div class="branch-card">
                <h3><i class="fa-solid fa-location-dot" style="color:var(--cat-gold-600);" aria-hidden="true"></i> Cabang Ciranjang</h3>
                <p>Jl. Raya Cianjur–Bandung, Ciranjang, Kab. Cianjur, Jawa Barat 43282</p>
                <p><strong>Jam Buka:</strong> {{ $shop_settings['shop_operational_hours'] ?? 'Senin–Sabtu: 08.00–17.00' }}</p>
            </div>
        </div>
    </section>

    {{-- ══════════════════ FAQ INTERAKTIF ══════════════════ --}}
    <section class="catalog-section catalog-section--main" x-data="{ openFaq: 1 }">
        <div class="catalog-section-header">
            <div>
                <h2 class="catalog-section-title">Pertanyaan Umum</h2>
                <p class="catalog-section-meta">Informasi seputar pemesanan, pengambilan di toko, dan penyimpanan kurma.</p>
            </div>
        </div>
        <div class="faq-list">
            <div class="faq-item">
                <button type="button" class="faq-trigger" @click="openFaq = openFaq === 1 ? 0 : 1">
                    <span>Bagaimana cara memesan dan cek ongkos kirim?</span>
                    <i class="fa-solid" :class="openFaq === 1 ? 'fa-chevron-up' : 'fa-chevron-down'" aria-hidden="true"></i>
                </button>
                <div class="faq-body" x-show="openFaq === 1">
                    Pilih produk ke keranjang, buka keranjang lalu klik <strong>Lanjut ke Form Pengiriman</strong>. Setelah mengisi alamat dan menekan <strong>Konfirmasi &amp; Cek Ongkir via WhatsApp</strong>, pesanan Anda otomatis tercatat dan diarahkan ke WhatsApp admin untuk info ongkir termurah.
                </div>
            </div>
            <div class="faq-item">
                <button type="button" class="faq-trigger" @click="openFaq = openFaq === 2 ? 0 : 2">
                    <span>Apakah bisa ambil langsung di toko (Takeaway)?</span>
                    <i class="fa-solid" :class="openFaq === 2 ? 'fa-chevron-up' : 'fa-chevron-down'" aria-hidden="true"></i>
                </button>
                <div class="faq-body" x-show="openFaq === 2" style="display:none;">
                    Bisa. Pada Form Pengiriman, pilih <strong>Ambil di toko</strong> lalu pilih cabang tujuan (<strong>Cianjur Kota Muka</strong> atau <strong>Ciranjang</strong>) agar pesanan disiapkan terlebih dahulu.
                </div>
            </div>
            <div class="faq-item">
                <button type="button" class="faq-trigger" @click="openFaq = openFaq === 3 ? 0 : 3">
                    <span>Apakah tersedia harga grosir atau pembelian per dus?</span>
                    <i class="fa-solid" :class="openFaq === 3 ? 'fa-chevron-up' : 'fa-chevron-down'" aria-hidden="true"></i>
                </button>
                <div class="faq-body" x-show="openFaq === 3" style="display:none;">
                    Ya, produk dengan harga grosir otomatis menampilkan badge <strong>Harga Grosir</strong> di kartu produk. Saat jumlah pembelian mencapai batas minimum, harga di keranjang otomatis menyesuaikan ke harga grosir.
                </div>
            </div>
            <div class="faq-item">
                <button type="button" class="faq-trigger" @click="openFaq = openFaq === 4 ? 0 : 4">
                    <span>Bagaimana cara menyimpan kurma agar tetap segar?</span>
                    <i class="fa-solid" :class="openFaq === 4 ? 'fa-chevron-up' : 'fa-chevron-down'" aria-hidden="true"></i>
                </button>
                <div class="faq-body" x-show="openFaq === 4" style="display:none;">
                    Simpan di wadah tertutup rapat di dalam kulkas (chiller) agar kelembapan dan rasa manisnya terjaga lebih lama, terutama untuk kurma basah seperti Sukari.
                </div>
            </div>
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
            specialFilter: initial.filter || '',
            sortBy: initial.sort || 'name_asc',
            activeBranch: 'all',
            orderMode: 'delivery',
            showStickySearch: false,
            currentPage: 1,
            perPage: 24,

            init() {
                this.$watch('searchQuery', () => { this.currentPage = 1; });
                this.$watch('activeCategory', () => { this.currentPage = 1; });
                this.$watch('specialFilter', () => { this.currentPage = 1; });
                this.$watch('sortBy', () => { this.currentPage = 1; });

                this.$watch('paginatedProducts', () => {
                    this.$nextTick(() => {
                        if (typeof updateAllWishlistButtons === 'function') updateAllWishlistButtons();
                        if (typeof updateAllCompareButtons === 'function') updateAllCompareButtons();
                    });
                });

                const heroSearch = document.getElementById('hero-instant-search');
                if (heroSearch && 'IntersectionObserver' in window) {
                    const observer = new IntersectionObserver(
                        (entries) => {
                            const entry = entries[0];
                            this.showStickySearch = !entry.isIntersecting;
                        },
                        { threshold: 0, rootMargin: '-72px 0px 0px 0px' }
                    );
                    observer.observe(heroSearch);
                } else {
                    this.showStickySearch = true;
                }

                if (this.specialFilter) {
                    this.$nextTick(() => {
                        document.getElementById('products-grid')?.scrollIntoView({ behavior: 'smooth' });
                    });
                }
            },

            get promoProducts() {
                return this.allProducts.filter(p => Boolean(p.promo));
            },

            get wholesaleProductsCount() {
                return this.allProducts.filter(p => p.has_wholesale || (p.price_unit || '').toLowerCase() === 'dus').length;
            },

            get isFiltering() {
                return this.searchQuery.trim() !== '' || this.activeCategory !== '' || this.specialFilter !== '';
            },

            get catalogSectionTitle() {
                if (this.specialFilter === 'promo') return 'Sedang Promo Hari Ini';
                if (this.specialFilter === 'grosir') return 'Katalog Harga Grosir & Per Dus';
                if (this.activeCategory) return this.formatCategoryTitle(this.activeCategory);
                return 'Semua Produk';
            },

            formatCategoryTitle(str) {
                return String(str || '').replace(/\b\w/g, c => c.toUpperCase());
            },

            activateSpecialFilter(type) {
                this.activeCategory = '';
                this.searchQuery = '';
                this.specialFilter = type;
                this.$nextTick(() => {
                    document.getElementById('products-grid')?.scrollIntoView({ behavior: 'smooth' });
                });
            },

            get filteredProducts() {
                let list = this.allProducts;

                if (this.specialFilter === 'promo') {
                    list = list.filter(p => Boolean(p.promo));
                } else if (this.specialFilter === 'grosir') {
                    list = list.filter(p => p.has_wholesale || (p.price_unit || '').toLowerCase() === 'dus');
                }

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

            get totalPages() {
                return Math.max(1, Math.ceil(this.filteredProducts.length / this.perPage));
            },

            get paginatedProducts() {
                const safePage = Math.min(this.currentPage, this.totalPages);
                const start = (safePage - 1) * this.perPage;
                return this.filteredProducts.slice(start, start + this.perPage);
            },

            get pageRangeStart() {
                if (this.filteredProducts.length === 0) return 0;
                const safePage = Math.min(this.currentPage, this.totalPages);
                return ((safePage - 1) * this.perPage) + 1;
            },

            get pageRangeEnd() {
                const safePage = Math.min(this.currentPage, this.totalPages);
                return Math.min(safePage * this.perPage, this.filteredProducts.length);
            },

            get visiblePages() {
                const total = this.totalPages;
                const current = Math.min(this.currentPage, total);
                if (total <= 7) {
                    return Array.from({ length: total }, (_, i) => i + 1);
                }
                const pages = [1];
                if (current > 3) pages.push('...');
                const start = Math.max(2, current - 1);
                const end = Math.min(total - 1, current + 1);
                for (let p = start; p <= end; p++) pages.push(p);
                if (current < total - 2) pages.push('...');
                pages.push(total);
                return pages;
            },

            goToPage(page) {
                const target = Math.max(1, Math.min(this.totalPages, Number(page) || 1));
                if (target === this.currentPage) return;
                this.currentPage = target;
                this.$nextTick(() => {
                    if (typeof updateAllWishlistButtons === 'function') updateAllWishlistButtons();
                    if (typeof updateAllCompareButtons === 'function') updateAllCompareButtons();
                    const el = document.getElementById('products-grid');
                    if (el) {
                        const top = el.getBoundingClientRect().top + window.scrollY - 120;
                        window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
                    }
                });
            },

            resetFilters() {
                this.searchQuery = '';
                this.activeCategory = '';
                this.specialFilter = '';
                this.sortBy = 'name_asc';
                this.currentPage = 1;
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
            }
        };
    });
});

/* ─── Promo Banner Slider ─── */
(function () {
    const track = document.getElementById('promo-track');
    const dotsWrap = document.getElementById('promo-dots');
    const counterEl = document.getElementById('promo-slide-counter');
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
        if (counterEl) {
            counterEl.textContent = `${current + 1} / ${total}`;
        }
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
