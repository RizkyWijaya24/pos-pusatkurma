<x-app-layout>
    <x-slot name="header">
        <div class="bp-page-head">
            <div class="bp-page-icon" aria-hidden="true">
                <svg width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 11.25v8.25a1.5 1.5 0 01-1.5 1.5H5.25a1.5 1.5 0 01-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 109.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1114.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125z" />
                </svg>
            </div>
            <div>
                <h2 class="bp-page-title">Simulasi Paket Sesuai Budget</h2>
                <p class="bp-page-sub">Racik 3 pilihan contoh paket dari stok ready untuk menjawab pertanyaan budget customer lewat WhatsApp atau PDF penawaran.</p>
            </div>
        </div>
    </x-slot>

    <style>
        /* ── Scoped Design System (100% self-contained, tanpa perlu npm run build) ── */
        .bp-page-head { display: flex; align-items: center; gap: 12px; }
        .bp-page-icon {
            width: 38px; height: 38px; border-radius: 12px; flex-shrink: 0;
            background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;
            display: flex; align-items: center; justify-content: center;
        }
        .bp-page-title { font-size: 19px; font-weight: 800; color: #0f172a; line-height: 1.2; margin: 0; }
        .bp-page-sub { font-size: 12.5px; color: #64748b; margin: 2px 0 0; }

        .bp-wrap {
            max-width: 1460px; margin: 0 auto; padding: 20px 18px 56px;
            font-variant-numeric: tabular-nums;
        }

        /* Surface Cards */
        .bp-panel {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 6px 20px rgba(15, 23, 42, 0.03);
        }

        /* 1. Control Console */
        .bp-console { padding: 20px 22px; margin-bottom: 16px; }
        .bp-console-grid {
            display: grid;
            grid-template-columns: minmax(280px, 2.2fr) minmax(130px, 0.9fr) minmax(175px, 1.2fr) minmax(165px, 1.1fr) auto;
            gap: 14px;
            align-items: start;
        }
        @media (max-width: 1180px) {
            .bp-console-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .bp-field-budget { grid-column: 1 / -1; }
            .bp-field-cta { grid-column: 1 / -1; }
        }
        @media (max-width: 640px) {
            .bp-console { padding: 16px; }
            .bp-console-grid { grid-template-columns: 1fr; }
        }

        .bp-label {
            display: block; font-size: 12px; font-weight: 700; color: #334155;
            margin-bottom: 6px; line-height: 1.2;
        }
        .bp-req { color: #e11d48; }
        .bp-hint { font-size: 11px; color: #64748b; margin-top: 6px; font-weight: 500; }
        .bp-hint--ok { color: #047857; font-weight: 700; }

        /* Currency Input Group (Zero Overlap!) */
        .bp-currency-group {
            display: flex; align-items: stretch; height: 44px;
            background: #ffffff; border: 1.5px solid #cbd5e1; border-radius: 12px;
            overflow: hidden; transition: border-color 0.15s, box-shadow 0.15s;
        }
        .bp-currency-group:focus-within {
            border-color: #059669; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14);
        }
        .bp-currency-prefix {
            display: flex; align-items: center; justify-content: center;
            padding: 0 13px; background: #ecfdf5; color: #065f46;
            font-size: 13.5px; font-weight: 800; border-right: 1px solid #d1fae5;
            flex-shrink: 0; user-select: none;
        }
        .bp-currency-input {
            flex: 1; min-width: 0; border: none !important; outline: none !important;
            box-shadow: none !important; background: transparent !important;
            padding: 0 12px !important; font-size: 16px !important; font-weight: 800 !important;
            color: #0f172a !important;
        }
        .bp-currency-preview {
            display: flex; align-items: center; padding: 0 12px 0 4px;
            font-size: 11.5px; font-weight: 700; color: #64748b; white-space: nowrap;
            user-select: none;
        }

        /* Standard Controls */
        .bp-input, .bp-select {
            width: 100%; height: 44px; border: 1.5px solid #cbd5e1 !important;
            border-radius: 12px !important; background: #ffffff !important;
            padding: 0 12px !important; font-size: 13px !important; font-weight: 700 !important;
            color: #0f172a !important; transition: border-color 0.15s, box-shadow 0.15s;
        }
        .bp-input:focus, .bp-select:focus {
            border-color: #059669 !important; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.14) !important;
            outline: none !important;
        }
        .bp-input--center { text-align: center; }
        .bp-input--sm { height: 38px; font-size: 12.5px !important; font-weight: 600 !important; border-color: #e2e8f0 !important; }

        /* Preset Chips */
        .bp-presets { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
        .bp-chip {
            padding: 4px 10px; border-radius: 8px; font-size: 11.5px; font-weight: 700;
            border: 1px solid #e2e8f0; background: #f8fafc; color: #475569;
            cursor: pointer; transition: all 0.14s;
        }
        .bp-chip:hover { border-color: #6ee7b7; background: #ecfdf5; color: #065f46; }
        .bp-chip.is-active { background: #065f46; border-color: #065f46; color: #ffffff; }

        /* Primary CTA */
        .bp-cta-wrap { padding-top: 20px; }
        @media (max-width: 1180px) { .bp-cta-wrap { padding-top: 0; } }
        .bp-btn-primary {
            height: 44px; padding: 0 20px; border-radius: 12px; border: none;
            background: linear-gradient(135deg, #065f46 0%, #047857 100%);
            color: #ffffff; font-size: 13.5px; font-weight: 800; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            box-shadow: 0 4px 12px rgba(6, 95, 70, 0.22); transition: transform 0.12s, filter 0.15s;
            white-space: nowrap; width: 100%;
        }
        .bp-btn-primary:hover { filter: brightness(1.06); }
        .bp-btn-primary:active { transform: scale(0.98); }
        .bp-btn-primary:disabled { opacity: 0.6; cursor: wait; }

        /* Console Bottom Row (Tema + Toggles) */
        .bp-console-bar {
            margin-top: 16px; padding-top: 14px; border-top: 1px solid #f1f5f9;
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;
        }
        .bp-themes { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .bp-themes-label { font-size: 11.5px; font-weight: 700; color: #64748b; margin-right: 4px; }
        .bp-theme-pill {
            padding: 6px 12px; border-radius: 10px; font-size: 12px; font-weight: 700;
            border: 1px solid #e2e8f0; background: #ffffff; color: #334155;
            cursor: pointer; transition: all 0.14s;
        }
        .bp-theme-pill:hover { border-color: #6ee7b7; background: #f0fdf4; color: #065f46; }
        .bp-theme-pill.is-active {
            background: #065f46; border-color: #065f46; color: #ffffff;
            box-shadow: 0 2px 6px rgba(6, 95, 70, 0.2);
        }

        .bp-toggles { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
        .bp-check-label {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: 12px; font-weight: 600; color: #475569; cursor: pointer; user-select: none;
        }
        .bp-check-label input { width: 15px; height: 15px; border-radius: 4px; accent-color: #059669; cursor: pointer; }
        .bp-filter-toggle {
            padding: 6px 12px; border-radius: 9px; font-size: 12px; font-weight: 700;
            border: 1px solid #cbd5e1; background: #f8fafc; color: #334155;
            cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.14s;
        }
        .bp-filter-toggle:hover { background: #f1f5f9; border-color: #94a3b8; }
        .bp-filter-toggle.has-active { background: #ecfdf5; border-color: #34d399; color: #065f46; }

        /* Category Filter Drawer */
        .bp-cat-drawer {
            margin-top: 14px; padding: 14px 16px; border-radius: 14px;
            background: #f8fafc; border: 1px solid #e2e8f0;
        }
        .bp-cat-drawer-head {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: 8px; margin-bottom: 10px;
        }
        .bp-cat-pills { display: flex; flex-wrap: wrap; gap: 7px; }
        .bp-cat-pill {
            display: inline-flex; align-items: center; gap: 6px; padding: 5px 11px;
            border-radius: 9px; border: 1px solid #cbd5e1; background: #ffffff;
            font-size: 12px; font-weight: 600; color: #334155; cursor: pointer; user-select: none;
        }
        .bp-cat-pill.is-checked { background: #ecfdf5; border-color: #10b981; color: #065f46; font-weight: 700; }
        .bp-cat-pill input { width: 14px; height: 14px; accent-color: #059669; }

        /* 2. Customer & Batch Action Toolbar */
        .bp-action-bar {
            padding: 14px 18px; margin-bottom: 18px;
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;
        }
        .bp-cust-inputs {
            display: grid; grid-template-columns: repeat(3, minmax(170px, 1fr));
            gap: 10px; flex: 1; min-width: 280px;
        }
        @media (max-width: 820px) { .bp-cust-inputs { grid-template-columns: 1fr; } }

        .bp-action-btns { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
        .bp-btn {
            height: 38px; padding: 0 13px; border-radius: 10px; font-size: 12px; font-weight: 700;
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            cursor: pointer; text-decoration: none; border: 1px solid transparent;
            transition: all 0.14s; white-space: nowrap;
        }
        .bp-btn:disabled { opacity: 0.45; cursor: not-allowed; }
        .bp-btn--ghost { background: #f8fafc; border-color: #cbd5e1; color: #334155; }
        .bp-btn--ghost:hover:not(:disabled) { background: #f1f5f9; color: #0f172a; }
        .bp-btn--wa-soft { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .bp-btn--wa-soft:hover:not(:disabled) { background: #d1fae5; }
        .bp-btn--wa { background: #16a34a; border-color: #16a34a; color: #ffffff; box-shadow: 0 2px 8px rgba(22, 163, 74, 0.24); }
        .bp-btn--wa:hover:not(:disabled) { background: #15803d; }
        .bp-btn--pdf { background: #fffbeb; border-color: #fcd34d; color: #92400e; }
        .bp-btn--pdf:hover:not(:disabled) { background: #fef3c7; }
        .bp-btn--dark { background: #0f172a; border-color: #0f172a; color: #ffffff; }
        .bp-btn--dark:hover:not(:disabled) { background: #1e293b; }

        /* 3. Option Cards Grid */
        .bp-option-grid {
            display: grid; grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px; align-items: start;
        }
        @media (max-width: 1220px) { .bp-option-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 820px) { .bp-option-grid { grid-template-columns: 1fr; } }

        .bp-opt-card {
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 18px;
            overflow: hidden; display: flex; flex-direction: column;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }

        /* Distinct Option Headers (Explicit CSS — NEVER invisible!) */
        .bp-opt-head {
            padding: 16px 18px; color: #ffffff; position: relative;
        }
        .bp-opt-head--balanced { background: linear-gradient(135deg, #065f46 0%, #047857 100%); }
        .bp-opt-head--premium  { background: linear-gradient(135deg, #92400e 0%, #b45309 100%); }
        .bp-opt-head--value    { background: linear-gradient(135deg, #0c4a6e 0%, #0369a1 100%); }

        .bp-opt-head-top {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            margin-bottom: 6px;
        }
        .bp-opt-badge {
            display: inline-flex; align-items: center; padding: 3px 9px; border-radius: 99px;
            background: rgba(255, 255, 255, 0.2); color: #ffffff;
            font-size: 11px; font-weight: 700; letter-spacing: 0.2px;
        }
        .bp-shuffle-btn {
            width: 30px; height: 30px; border-radius: 9px; border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.12); color: #ffffff;
            display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; transition: background 0.14s; flex-shrink: 0;
        }
        .bp-shuffle-btn:hover { background: rgba(255, 255, 255, 0.24); }
        .bp-shuffle-btn:disabled { opacity: 0.5; cursor: wait; }

        .bp-opt-title-input {
            width: 100%; background: transparent !important; border: 1px solid transparent !important;
            border-radius: 8px !important; padding: 3px 6px !important; margin: 0 -6px !important;
            color: #ffffff !important; font-size: 15.5px !important; font-weight: 800 !important;
            line-height: 1.3 !important; box-shadow: none !important; transition: background 0.14s, border-color 0.14s;
        }
        .bp-opt-title-input:hover { background: rgba(255, 255, 255, 0.1) !important; }
        .bp-opt-title-input:focus {
            background: rgba(255, 255, 255, 0.16) !important;
            border-color: rgba(255, 255, 255, 0.45) !important;
            outline: none !important;
        }
        .bp-opt-sub { font-size: 12px; color: rgba(255, 255, 255, 0.86); margin: 4px 0 0; line-height: 1.35; }

        /* Budget Meter Strip */
        .bp-meter {
            padding: 15px 18px; background: #f8fafc; border-bottom: 1px solid #e2e8f0;
        }
        .bp-meter-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 10px; }
        .bp-meter-label { font-size: 11px; font-weight: 700; color: #64748b; }
        .bp-meter-total { font-size: 22px; font-weight: 800; color: #0f172a; line-height: 1.15; margin-top: 2px; }
        .bp-meter-perpkg { font-size: 11.5px; font-weight: 700; color: #047857; margin-top: 3px; }
        .bp-meter-right { text-align: right; flex-shrink: 0; }
        .bp-delta-pill {
            display: inline-block; padding: 3px 9px; border-radius: 8px;
            font-size: 11.5px; font-weight: 700;
        }
        .bp-delta-pill--ok   { background: #dcfce7; color: #166534; }
        .bp-delta-pill--warn { background: #fef3c7; color: #92400e; }
        .bp-delta-pill--over { background: #ffe4e6; color: #be123c; }
        .bp-meter-pct { font-size: 11px; font-weight: 600; color: #64748b; margin-top: 4px; }

        .bp-bar-track {
            width: 100%; height: 7px; border-radius: 99px; background: #e2e8f0;
            overflow: hidden; margin-top: 10px;
        }
        .bp-bar-fill { height: 100%; border-radius: 99px; transition: width 0.25s ease; }
        .bp-bar-fill--ok   { background: #059669; }
        .bp-bar-fill--warn { background: #d97706; }
        .bp-bar-fill--over { background: #e11d48; }

        .bp-profit-row {
            margin-top: 10px; padding-top: 9px; border-top: 1px dashed #cbd5e1;
            display: flex; align-items: center; justify-content: space-between; font-size: 11.5px;
        }
        .bp-profit-label { color: #64748b; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; }
        .bp-profit-val { font-weight: 800; }
        .bp-profit-val--good { color: #047857; }
        .bp-profit-val--mid  { color: #b45309; }
        .bp-profit-val--low  { color: #be123c; }

        /* Clean Divided Item List (Not cards-inside-cards!) */
        .bp-items { display: flex; flex-direction: column; flex: 1; }
        .bp-item-row {
            padding: 12px 18px; border-bottom: 1px solid #f1f5f9;
            transition: background 0.12s;
        }
        .bp-item-row:hover { background: #fafcff; }
        .bp-item-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
        .bp-item-title-wrap { min-width: 0; flex: 1; }
        .bp-item-name { font-size: 13px; font-weight: 700; color: #0f172a; line-height: 1.3; }
        .bp-item-tags { display: flex; flex-wrap: wrap; align-items: center; gap: 5px; margin-top: 4px; }
        .bp-tag {
            display: inline-flex; align-items: center; padding: 1.5px 7px; border-radius: 6px;
            font-size: 10.5px; font-weight: 700;
        }
        .bp-tag--fam     { background: #f1f5f9; color: #334155; }
        .bp-tag--grosir  { background: #dcfce7; color: #166534; }
        .bp-tag--reseller{ background: #fef3c7; color: #92400e; }
        .bp-unit-price   { font-size: 11px; font-weight: 600; color: #64748b; }

        .bp-remove-btn {
            width: 24px; height: 24px; border-radius: 7px; border: none; background: transparent;
            color: #94a3b8; display: inline-flex; align-items: center; justify-content: center;
            cursor: pointer; flex-shrink: 0; transition: all 0.12s;
        }
        .bp-remove-btn:hover { background: #ffe4e6; color: #e11d48; }

        .bp-item-foot {
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            margin-top: 9px;
        }

        /* Sleek Pill Stepper (No harsh black borders or spinner arrows!) */
        .bp-stepper {
            display: inline-flex; align-items: center; height: 32px;
            background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 9px;
            overflow: hidden;
        }
        .bp-step-btn {
            width: 28px; height: 100%; border: none; background: transparent;
            color: #334155; font-size: 14px; font-weight: 800; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center;
            transition: background 0.12s, color 0.12s;
        }
        .bp-step-btn:hover { background: #e2e8f0; color: #0f172a; }
        .bp-step-btn--plus:hover { background: #d1fae5; color: #065f46; }
        .bp-step-input {
            width: 54px; height: 100%; border: none !important; outline: none !important;
            box-shadow: none !important; background: #ffffff !important;
            border-left: 1px solid #e2e8f0 !important; border-right: 1px solid #e2e8f0 !important;
            text-align: center; font-size: 12px !important; font-weight: 800 !important;
            color: #0f172a !important; padding: 0 2px !important;
            -moz-appearance: textfield;
        }
        .bp-step-input::-webkit-outer-spin-button,
        .bp-step-input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

        .bp-item-sub-wrap { text-align: right; }
        .bp-item-sub { font-size: 13px; font-weight: 800; color: #065f46; line-height: 1.2; }
        .bp-item-qty-meta { font-size: 10.5px; font-weight: 600; color: #64748b; margin-top: 2px; }
        .bp-item-qty-meta.is-low { color: #e11d48; font-weight: 700; }

        /* Manual Add Product Box */
        .bp-add-wrap { padding: 12px 18px 14px; position: relative; }
        .bp-add-input {
            width: 100%; height: 36px; border: 1.5px dashed #cbd5e1 !important;
            border-radius: 10px !important; background: #f8fafc !important;
            padding: 0 12px !important; font-size: 12px !important; font-weight: 600 !important;
            color: #334155 !important; transition: border-color 0.14s, background 0.14s;
        }
        .bp-add-input:focus {
            border-style: solid !important; border-color: #059669 !important;
            background: #ffffff !important; box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.12) !important;
            outline: none !important;
        }
        .bp-add-dropdown {
            position: absolute; left: 18px; right: 18px; bottom: calc(100% - 6px); z-index: 40;
            background: #ffffff; border: 1px solid #cbd5e1; border-radius: 14px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.16); max-height: 230px; overflow-y: auto;
        }
        .bp-add-item {
            width: 100%; text-align: left; padding: 9px 12px; border: none;
            border-bottom: 1px solid #f1f5f9; background: #ffffff; cursor: pointer;
            display: flex; align-items: center; justify-content: space-between; gap: 10px;
            transition: background 0.1s;
        }
        .bp-add-item:last-child { border-bottom: none; }
        .bp-add-item:hover { background: #ecfdf5; }

        /* Option Card Footer Actions */
        .bp-opt-foot {
            padding: 12px 16px 14px; background: #f8fafc; border-top: 1px solid #e2e8f0;
            display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px;
        }
        .bp-opt-foot .bp-btn { height: 34px; font-size: 11.5px; padding: 0 10px; }
        .bp-span-2 { grid-column: 1 / -1; }

        /* Empty / Warning Alert */
        .bp-warn-box {
            margin: 14px 18px; padding: 12px 14px; border-radius: 12px;
            background: #fffbeb; border: 1px solid #fde68a; color: #92400e;
            font-size: 12px; line-height: 1.45;
        }

        /* Toast */
        .bp-toast {
            position: fixed; bottom: 22px; right: 22px; z-index: 90;
            padding: 11px 16px; border-radius: 12px; color: #ffffff;
            font-size: 12.5px; font-weight: 700; box-shadow: 0 10px 25px rgba(15, 23, 42, 0.2);
            max-width: 360px;
        }
        .bp-toast--ok   { background: #065f46; }
        .bp-toast--warn { background: #b45309; }
        .bp-toast--err  { background: #be123c; }

        /* Modal */
        .bp-modal-backdrop {
            position: fixed; inset: 0; z-index: 80; background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(3px); display: flex; align-items: center; justify-content: center;
            padding: 16px;
        }
        .bp-modal {
            width: 100%; max-width: 660px; max-height: 90vh; overflow-y: auto;
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 20px;
            padding: 22px; box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
            display: flex; flex-direction: column; gap: 14px;
        }
        .bp-modal-textarea {
            width: 100%; border: 1.5px solid #cbd5e1 !important; border-radius: 12px !important;
            padding: 12px 14px !important; font-size: 12.5px !important; line-height: 1.55 !important;
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            color: #0f172a !important; background: #f8fafc !important;
        }

        /* 4. Bank Template Section */
        .bp-tpl-section { padding: 16px 18px; margin-bottom: 18px; }
        .bp-tpl-head {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
            gap: 10px;
        }
        .bp-tpl-title-row { display: flex; align-items: center; gap: 9px; }
        .bp-tpl-icon {
            width: 32px; height: 32px; border-radius: 10px; background: #fffbeb;
            border: 1px solid #fde68a; color: #b45309;
            display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .bp-tpl-heading { font-size: 14px; font-weight: 800; color: #0f172a; margin: 0; }
        .bp-tpl-sub { font-size: 11.5px; color: #64748b; margin: 1px 0 0; }
        .bp-tpl-controls { display: flex; flex-wrap: wrap; align-items: center; gap: 7px; }
        .bp-tpl-grid {
            display: grid; grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px; margin-top: 14px;
        }
        @media (max-width: 1180px) { .bp-tpl-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 720px) { .bp-tpl-grid { grid-template-columns: 1fr; } }
        .bp-tpl-card {
            border: 1px solid #e2e8f0; border-radius: 14px; background: #f8fafc;
            padding: 13px 14px; display: flex; flex-direction: column; gap: 9px;
            transition: border-color 0.14s, box-shadow 0.14s;
        }
        .bp-tpl-card:hover { border-color: #cbd5e1; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05); }
        .bp-tpl-card.is-match {
            background: #f0fdf4; border-color: #86efac;
        }
        .bp-tpl-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; }
        .bp-tpl-card-name { font-size: 13px; font-weight: 800; color: #0f172a; line-height: 1.3; }
        .bp-tpl-badges { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 4px; }
        .bp-tpl-pill {
            display: inline-flex; align-items: center; padding: 2px 7px; border-radius: 6px;
            font-size: 10.5px; font-weight: 700;
        }
        .bp-tpl-pill--match { background: #16a34a; color: #ffffff; }
        .bp-tpl-pill--occ   { background: #e2e8f0; color: #334155; }
        .bp-tpl-pill--shop  { background: #e0f2fe; color: #0369a1; }
        .bp-tpl-pill--warn  { background: #fef3c7; color: #92400e; }
        .bp-tpl-price-bar {
            display: flex; align-items: baseline; justify-content: space-between; gap: 8px;
            padding: 7px 10px; border-radius: 10px; background: #ffffff; border: 1px solid #e2e8f0;
        }
        .bp-tpl-live-price { font-size: 14.5px; font-weight: 800; color: #065f46; }
        .bp-tpl-target { font-size: 11px; color: #64748b; font-weight: 600; }
        .bp-tpl-list {
            margin: 0; padding: 0; list-style: none; display: flex; flex-direction: column; gap: 3px;
            font-size: 11.5px; color: #334155;
        }
        .bp-tpl-list li {
            display: flex; justify-content: space-between; gap: 6px;
        }
        .bp-tpl-list-name { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-weight: 600; }
        .bp-tpl-list-qty { color: #64748b; font-weight: 700; flex-shrink: 0; }
        .bp-tpl-actions {
            display: flex; flex-wrap: wrap; align-items: center; gap: 6px;
            margin-top: auto; padding-top: 6px; border-top: 1px solid #e2e8f0;
        }
        .bp-tpl-actions .bp-btn { height: 31px; font-size: 11px; padding: 0 9px; border-radius: 8px; }
        .bp-opt-head-actions { display: inline-flex; align-items: center; gap: 6px; }
        .bp-tpl-empty {
            display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px;
            font-size: 12px; color: #64748b;
        }
        html.dark .bp-tpl-heading, html.dark .bp-tpl-card-name { color: #f8fafc !important; }
        html.dark .bp-tpl-card { background: rgba(15, 10, 42, 0.55) !important; border-color: rgba(124, 58, 237, 0.28) !important; }
        html.dark .bp-tpl-card.is-match { background: rgba(6, 78, 59, 0.25) !important; border-color: rgba(52, 211, 153, 0.45) !important; }
        html.dark .bp-tpl-price-bar { background: #140e34 !important; border-color: rgba(124, 58, 237, 0.25) !important; }
        html.dark .bp-tpl-live-price { color: #34d399 !important; }
        html.dark .bp-tpl-list { color: #cbd5e1 !important; }

        /* Dark Mode Support */
        html.dark .bp-page-title, html.dark .bp-meter-total, html.dark .bp-item-name { color: #f8fafc !important; }
        html.dark .bp-panel, html.dark .bp-opt-card, html.dark .bp-modal {
            background: #1e1545 !important; border-color: rgba(124, 58, 237, 0.28) !important;
        }
        html.dark .bp-meter, html.dark .bp-opt-foot, html.dark .bp-cat-drawer {
            background: rgba(15, 10, 42, 0.55) !important; border-color: rgba(124, 58, 237, 0.22) !important;
        }
        html.dark .bp-item-row { border-color: rgba(124, 58, 237, 0.16) !important; }
        html.dark .bp-item-row:hover { background: rgba(42, 29, 99, 0.35) !important; }
        html.dark .bp-label, html.dark .bp-check-label { color: #cbd5e1 !important; }
        html.dark .bp-currency-group, html.dark .bp-input, html.dark .bp-select, html.dark .bp-add-input, html.dark .bp-stepper, html.dark .bp-step-input {
            background: #140e34 !important; border-color: rgba(124, 58, 237, 0.35) !important; color: #f8fafc !important;
        }
        html.dark .bp-currency-prefix { background: rgba(6, 95, 70, 0.35) !important; color: #6ee7b7 !important; border-color: rgba(16, 185, 129, 0.25) !important; }
        html.dark .bp-currency-input { color: #f8fafc !important; }
        html.dark .bp-theme-pill, html.dark .bp-chip, html.dark .bp-cat-pill, html.dark .bp-filter-toggle {
            background: rgba(20, 14, 52, 0.7) !important; border-color: rgba(124, 58, 237, 0.3) !important; color: #e2e8f0 !important;
        }
        html.dark .bp-theme-pill.is-active, html.dark .bp-chip.is-active { background: #059669 !important; border-color: #059669 !important; color: #ffffff !important; }
        html.dark .bp-add-dropdown, html.dark .bp-add-item { background: #1e1545 !important; border-color: rgba(124, 58, 237, 0.3) !important; color: #f8fafc !important; }
        html.dark .bp-add-item:hover { background: rgba(42, 29, 99, 0.6) !important; }
        html.dark .bp-item-sub { color: #34d399 !important; }
    </style>

    {{-- JSON Data Islands --}}
    <script type="application/json" id="bp-products-data">@json($products)</script>
    <script type="application/json" id="bp-locations-data">@json($locations)</script>
    <script type="application/json" id="bp-categories-data">@json($categories)</script>
    <script type="application/json" id="bp-templates-data">@json($templates)</script>

    <div class="bp-wrap" x-data="budgetPlannerState()" x-init="init()">

        <!-- Toast Notification -->
        <div x-show="toast.show"
             x-transition
             style="display:none;"
             :class="toast.type === 'error' ? 'bp-toast--err' : (toast.type === 'warning' ? 'bp-toast--warn' : 'bp-toast--ok')"
             class="bp-toast">
            <span x-text="toast.message"></span>
        </div>

        <!-- ═══════════════════════════════════════════════════ -->
        <!-- 1. PANEL INPUT BUDGET & FILTER KEBUTUHAN CUSTOMER -->
        <!-- ═══════════════════════════════════════════════════ -->
        <div class="bp-panel bp-console">
            <div class="bp-console-grid">
                <!-- Input Nominal Budget -->
                <div class="bp-field-budget">
                    <label class="bp-label">Budget Customer <span class="bp-req">*</span></label>
                    <div class="bp-currency-group">
                        <span class="bp-currency-prefix">Rp</span>
                        <input type="number"
                               min="10000"
                               step="10000"
                               x-model.number="form.budget"
                               @keydown.enter.prevent="generateAll()"
                               placeholder="1200000"
                               class="bp-currency-input">
                        <span class="bp-currency-preview" x-text="formatRpShort(form.budget)"></span>
                    </div>
                    <div class="bp-presets">
                        <template x-for="preset in budgetPresets" :key="preset.val">
                            <button type="button"
                                    @click="form.budget = preset.val; generateAll()"
                                    :class="{ 'is-active': Number(form.budget) === preset.val }"
                                    class="bp-chip"
                                    x-text="preset.label"></button>
                        </template>
                    </div>
                </div>

                <!-- Jumlah Paket / Penerima -->
                <div>
                    <label class="bp-label">Jumlah Paket / Org</label>
                    <input type="number"
                           min="1"
                           max="500"
                           x-model.number="form.package_count"
                           @keydown.enter.prevent="generateAll()"
                           class="bp-input bp-input--center">
                    <div class="bp-hint" :class="{ 'bp-hint--ok': form.package_count > 1 }">
                        <template x-if="form.package_count > 1">
                            <span x-text="formatRp(Math.floor((form.budget || 0) / Math.max(1, form.package_count))) + ' / paket'"></span>
                        </template>
                        <template x-if="!(form.package_count > 1)">
                            <span>Isi &gt;1 untuk bagi per orang</span>
                        </template>
                    </div>
                </div>

                <!-- Cabang / Sumber Stok -->
                <div>
                    <label class="bp-label">Sumber Stok</label>
                    <select x-model="form.location_id"
                            @change="onBranchOrPriceModeChange()"
                            class="bp-select">
                        <option value="">Gabungan Semua Cabang</option>
                        <template x-for="loc in locations" :key="loc.id">
                            <option :value="String(loc.id)" x-text="loc.name"></option>
                        </template>
                    </select>
                </div>

                <!-- Skema Harga -->
                <div>
                    <label class="bp-label">Skema Harga</label>
                    <select x-model="form.price_mode"
                            @change="onBranchOrPriceModeChange()"
                            class="bp-select">
                        <option value="retail">Retail + Grosir Tier</option>
                        <option value="reseller">Harga Reseller</option>
                    </select>
                </div>

                <!-- Tombol Utama Generate -->
                <div class="bp-field-cta bp-cta-wrap">
                    <button type="button"
                            @click="generateAll()"
                            :disabled="loading"
                            class="bp-btn-primary">
                        <svg x-show="!loading" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z" />
                        </svg>
                        <svg x-show="loading" style="display:none;" class="animate-spin" width="16" height="16" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                        <span x-text="loading ? 'Meracik...' : 'Buat 3 Contoh'"></span>
                    </button>
                </div>
            </div>

            <!-- Baris 2: Tema Paket + Opsi Stok & Filter Kategori -->
            <div class="bp-console-bar">
                <div class="bp-themes">
                    <span class="bp-themes-label">Tema:</span>
                    @foreach($occasions as $key => $label)
                        <button type="button"
                                @click="selectOccasion('{{ $key }}')"
                                :class="{ 'is-active': form.occasion === '{{ $key }}' }"
                                class="bp-theme-pill">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <div class="bp-toggles">
                    <label class="bp-check-label">
                        <input type="checkbox" x-model="form.only_in_stock">
                        <span>Stok ready</span>
                    </label>
                    <label class="bp-check-label">
                        <input type="checkbox" x-model="form.allow_tolerance">
                        <span>Toleransi +5%</span>
                    </label>
                    <button type="button"
                            @click="showCategoryFilter = !showCategoryFilter"
                            :class="{ 'has-active': form.include_categories.length > 0 }"
                            class="bp-filter-toggle">
                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" />
                        </svg>
                        <span x-text="form.include_categories.length > 0 ? ('Kategori (' + form.include_categories.length + ')') : 'Filter Kategori'"></span>
                    </button>
                </div>
            </div>

            <!-- Panel Collapsible: Filter Kategori -->
            <div x-show="showCategoryFilter" x-transition style="display:none;" class="bp-cat-drawer">
                <div class="bp-cat-drawer-head">
                    <span class="bp-label" style="margin:0;">Pilih kategori khusus (pilih 1 kategori saja untuk fokus, mis. hanya Coklat atau hanya Kurma):</span>
                    <div style="display:flex;gap:6px;">
                        <button type="button" @click="form.include_categories = [...categories]; form.occasion = 'custom'" class="bp-chip">Centang Semua</button>
                        <button type="button" @click="form.include_categories = []" class="bp-chip">Reset</button>
                        <button type="button" @click="generateAll()" class="bp-chip is-active">Terapkan</button>
                    </div>
                </div>
                <div class="bp-cat-pills">
                    <template x-for="cat in categories" :key="cat">
                        <label class="bp-cat-pill" :class="{ 'is-checked': form.include_categories.includes(cat) }">
                            <input type="checkbox"
                                   :checked="form.include_categories.includes(cat)"
                                   @change="toggleCategory(cat)">
                            <span x-text="cat"></span>
                        </label>
                    </template>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════ -->
        <!-- 2. BAR PERSONALISASI CUSTOMER & AKSI BANDINGKAN 3 OPSI -->
        <!-- ═══════════════════════════════════════════════════ -->
        <div x-show="options.length > 0" style="display:none;" class="bp-panel bp-action-bar">
            <div class="bp-cust-inputs">
                <input type="text"
                       x-model="customer.name"
                       placeholder="Nama customer (opsional)"
                       class="bp-input bp-input--sm">
                <input type="text"
                       x-model="customer.phone"
                       placeholder="No. WA customer (mis. 0812xxx)"
                       class="bp-input bp-input--sm">
                <input type="text"
                       x-model="customer.notes"
                       placeholder="Catatan tambahan (opsional)"
                       class="bp-input bp-input--sm">
            </div>
            <div class="bp-action-btns">
                <button type="button" @click="openWaPreview(null)" class="bp-btn bp-btn--ghost">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Pratinjau WA</span>
                </button>
                <button type="button" @click="copyWaText(null)" class="bp-btn bp-btn--wa-soft">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.257c0-1.108.806-2.057 1.907-2.185a48.208 48.208 0 011.927-.184" />
                    </svg>
                    <span>Salin 3 Opsi</span>
                </button>
                <a :href="getWaUrl(null)" target="_blank" rel="noopener noreferrer" class="bp-btn bp-btn--wa">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                    </svg>
                    <span>Kirim 3 Opsi ke WA</span>
                </a>
                <button type="button" @click="exportPdf(null)" class="bp-btn bp-btn--pdf">
                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                    </svg>
                    <span>PDF 3 Opsi</span>
                </button>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════ -->
        <!-- 2B. BANK TEMPLATE CONTOH PAKET (HARGA & STOK LIVE) -->
        <!-- ═══════════════════════════════════════════════════ -->
        <div class="bp-panel bp-tpl-section">
            <div class="bp-tpl-head">
                <div class="bp-tpl-title-row">
                    <span class="bp-tpl-icon" aria-hidden="true">
                        <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="bp-tpl-heading">
                            Bank Template Contoh Paket
                            <span style="font-weight:700;color:#64748b;font-size:12px;" x-text="'(' + templates.length + ')'"></span>
                        </h3>
                        <p class="bp-tpl-sub">Simpan racikan terbaik agar lain kali tinggal 1 klik pakai ulang — harga &amp; stok otomatis mengikuti data terbaru.</p>
                    </div>
                </div>

                <div class="bp-tpl-controls" x-show="templates.length > 0" style="display:none;">
                    <button type="button"
                            @click="tplFilter = 'match'"
                            :class="{ 'is-active': tplFilter === 'match' }"
                            class="bp-chip"
                            x-text="'Cocok Budget (' + matchingTemplatesCount + ')'"></button>
                    <button type="button"
                            @click="tplFilter = 'all'"
                            :class="{ 'is-active': tplFilter === 'all' }"
                            class="bp-chip"
                            x-text="'Semua (' + templates.length + ')'"></button>
                    <button type="button"
                            @click="tplExpanded = !tplExpanded"
                            class="bp-chip"
                            x-text="tplExpanded ? 'Sembunyikan' : 'Tampilkan'"></button>
                </div>
            </div>

            <template x-if="!templatesReady">
                <div class="bp-warn-box" style="margin:12px 0 0;">
                    Tabel <strong>budget_package_templates</strong> belum tersedia. Jalankan <code>php artisan migrate</code> agar fitur Bank Template aktif.
                </div>
            </template>

            <template x-if="templatesReady && templates.length === 0">
                <div class="bp-tpl-empty" style="margin-top:10px;padding-top:10px;border-top:1px solid #f1f5f9;">
                    <span>Belum ada template tersimpan. Racik atau edit salah satu opsi di bawah, lalu klik tombol <strong>Simpan Template</strong> (ikon bookmark) di pojok kanan kartu.</span>
                </div>
            </template>

            <div x-show="templatesReady && templates.length > 0 && tplExpanded" style="display:none;">
                <template x-if="visibleTemplates.length === 0">
                    <div class="bp-tpl-empty" style="margin-top:12px;padding:12px;border-radius:12px;background:#f8fafc;border:1px dashed #cbd5e1;">
                        <span>Belum ada template yang cocok dengan budget <strong x-text="formatRp(form.budget)"></strong> (±18%).</span>
                        <button type="button" @click="tplFilter = 'all'" class="bp-chip is-active">Lihat Semua Template</button>
                    </div>
                </template>

                <div class="bp-tpl-grid" x-show="visibleTemplates.length > 0">
                    <template x-for="tpl in visibleTemplates" :key="tpl.id">
                        <div class="bp-tpl-card" :class="{ 'is-match': isTemplateBudgetMatch(tpl) }">
                            <div class="bp-tpl-card-top">
                                <div style="min-width:0;flex:1;">
                                    <div class="bp-tpl-card-name" x-text="tpl.title"></div>
                                    <div class="bp-tpl-badges">
                                        <template x-if="isTemplateBudgetMatch(tpl)">
                                            <span class="bp-tpl-pill bp-tpl-pill--match">Cocok Budget</span>
                                        </template>
                                        <span class="bp-tpl-pill bp-tpl-pill--occ" x-text="tpl.occasion_label"></span>
                                        <template x-if="tpl.package_count > 1">
                                            <span class="bp-tpl-pill bp-tpl-pill--occ" x-text="tpl.package_count + ' paket'"></span>
                                        </template>
                                        <template x-if="tpl.show_in_shop">
                                            <span class="bp-tpl-pill bp-tpl-pill--shop">Tampil /shop</span>
                                        </template>
                                    </div>
                                </div>
                                <template x-if="canDeleteTemplate(tpl)">
                                    <button type="button"
                                            @click="deleteTemplate(tpl)"
                                            class="bp-remove-btn"
                                            title="Hapus template"
                                            aria-label="Hapus template">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                    </button>
                                </template>
                            </div>

                            <div class="bp-tpl-price-bar">
                                <span class="bp-tpl-live-price" x-text="formatRp(tpl.total_all)"></span>
                                <span class="bp-tpl-target" x-text="'Target ' + formatRpShort(tpl.target_budget) + ' · ' + tpl.items.length + ' item'"></span>
                            </div>

                            <template x-if="(tpl.missing_items && tpl.missing_items.length > 0) || (tpl.low_stock_items && tpl.low_stock_items.length > 0)">
                                <div class="bp-tpl-pill bp-tpl-pill--warn" style="width:fit-content;">
                                    <span x-text="((tpl.missing_items ? tpl.missing_items.length : 0) + (tpl.low_stock_items ? tpl.low_stock_items.length : 0)) + ' item stok kurang / nonaktif'"></span>
                                </div>
                            </template>

                            <ul class="bp-tpl-list">
                                <template x-for="it in (tpl.items || []).slice(0, 4)" :key="it.product_id">
                                    <li>
                                        <span class="bp-tpl-list-name" x-text="it.name"></span>
                                        <span class="bp-tpl-list-qty" x-text="formatQty(it.qty_per_package, it.price_unit)"></span>
                                    </li>
                                </template>
                                <template x-if="(tpl.items || []).length > 4">
                                    <li style="color:#64748b;font-style:italic;" x-text="'+ ' + (tpl.items.length - 4) + ' produk lainnya...'"></li>
                                </template>
                            </ul>

                            <div class="bp-tpl-actions">
                                <button type="button" @click="applyTemplateToOption(tpl, 0)" class="bp-btn bp-btn--dark" style="flex:1;">
                                    Pakai ke Opsi A
                                </button>
                                <button type="button" @click="copyTemplateWa(tpl)" class="bp-btn bp-btn--wa-soft">
                                    Salin WA
                                </button>
                                <a :href="getTemplateWaUrl(tpl)" target="_blank" rel="noopener noreferrer" class="bp-btn bp-btn--wa">
                                    WA
                                </a>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════ -->
        <!-- 3. GRID 3 CONTOH OPSI PAKET (LIVE EDITABLE CARDS) -->
        <!-- ═══════════════════════════════════════════════════ -->
        <div class="bp-option-grid">
            <template x-for="(opt, optIdx) in options" :key="opt.strategy">
                <div class="bp-opt-card">
                    <!-- Header dengan warna eksplisit terjamin -->
                    <div class="bp-opt-head"
                         :class="opt.strategy === 'premium' ? 'bp-opt-head--premium' : (opt.strategy === 'value' ? 'bp-opt-head--value' : 'bp-opt-head--balanced')">
                        <div class="bp-opt-head-top">
                            <span class="bp-opt-badge" x-text="opt.badge"></span>
                            <div class="bp-opt-head-actions">
                                <button type="button"
                                        @click="openSaveTemplateModal(optIdx)"
                                        :disabled="!templatesReady || opt.items.length === 0"
                                        title="Simpan racikan ini ke Bank Template"
                                        class="bp-shuffle-btn">
                                    <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z" />
                                    </svg>
                                </button>
                                <button type="button"
                                        @click="shuffleOption(optIdx)"
                                        :disabled="shufflingStrategy === opt.strategy"
                                        title="Acak ulang kombinasi alternatif"
                                        class="bp-shuffle-btn">
                                    <svg :class="shufflingStrategy === opt.strategy ? 'animate-spin' : ''" width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <input type="text"
                               x-model="opt.title"
                               aria-label="Judul opsi paket"
                               class="bp-opt-title-input">
                        <p class="bp-opt-sub" x-text="opt.subtitle"></p>
                    </div>

                    <!-- Budget Utilization Bar -->
                    <div class="bp-meter">
                        <div class="bp-meter-top">
                            <div>
                                <div class="bp-meter-label">Total estimasi paket</div>
                                <div class="bp-meter-total" x-text="formatRp(opt.total_all)"></div>
                                <template x-if="form.package_count > 1">
                                    <div class="bp-meter-perpkg"
                                         x-text="formatRp(opt.total_per_package) + ' / paket × ' + form.package_count + ' paket'"></div>
                                </template>
                            </div>
                            <div class="bp-meter-right">
                                <span class="bp-delta-pill"
                                      :class="opt.remaining_budget >= 0 ? 'bp-delta-pill--ok' : (opt.utilization_pct <= 105 ? 'bp-delta-pill--warn' : 'bp-delta-pill--over')"
                                      x-text="opt.remaining_budget >= 0 ? ('Sisa ' + formatRp(opt.remaining_budget)) : ('Lebih ' + formatRp(Math.abs(opt.remaining_budget)))"></span>
                                <div class="bp-meter-pct" x-text="opt.utilization_pct + '% terpakai'"></div>
                            </div>
                        </div>

                        <div class="bp-bar-track">
                            <div class="bp-bar-fill"
                                 :class="opt.utilization_pct > 105 ? 'bp-bar-fill--over' : (opt.utilization_pct > 100 ? 'bp-bar-fill--warn' : 'bp-bar-fill--ok')"
                                 :style="'width: ' + Math.min(100, Math.max(0, opt.utilization_pct)) + '%'"></div>
                        </div>

                        @if($canSeeProfit)
                            <div class="bp-profit-row">
                                <span class="bp-profit-label">
                                    <svg width="12" height="12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                                    </svg>
                                    <span>Est. Laba (Internal)</span>
                                </span>
                                <span class="bp-profit-val"
                                      :class="(opt.profit_margin_pct || 0) >= 20 ? 'bp-profit-val--good' : ((opt.profit_margin_pct || 0) >= 10 ? 'bp-profit-val--mid' : 'bp-profit-val--low')"
                                      x-text="formatRp(opt.estimated_profit || 0) + ' (' + (opt.profit_margin_pct || 0) + '%)'"></span>
                            </div>
                        @endif
                    </div>

                    <!-- Warning jika kosong -->
                    <template x-if="opt.warning && opt.items.length === 0">
                        <div class="bp-warn-box" x-text="opt.warning"></div>
                    </template>

                    <!-- Daftar Item Bersih -->
                    <div class="bp-items">
                        <template x-if="opt.items.length === 0 && !opt.warning">
                            <div style="padding:32px 18px;text-align:center;font-size:12.5px;color:#94a3b8;font-weight:600;">
                                Belum ada produk di opsi ini. Tambahkan produk di bawah.
                            </div>
                        </template>

                        <template x-for="(item, itemIdx) in opt.items" :key="item.product_id">
                            <div class="bp-item-row">
                                <div class="bp-item-head">
                                    <div class="bp-item-title-wrap">
                                        <div class="bp-item-name" x-text="item.name"></div>
                                        <div class="bp-item-tags">
                                            <span class="bp-tag bp-tag--fam" x-text="familyLabel(item.family, item.category)"></span>
                                            <span class="bp-unit-price" x-text="formatRp(item.unit_price) + '/' + item.price_unit"></span>
                                            <template x-if="item.pricing_mode === 'tier_qty'">
                                                <span class="bp-tag bp-tag--grosir">Grosir</span>
                                            </template>
                                            <template x-if="item.pricing_mode === 'reseller'">
                                                <span class="bp-tag bp-tag--reseller">Reseller</span>
                                            </template>
                                        </div>
                                    </div>
                                    <button type="button"
                                            @click="removeItem(optIdx, itemIdx)"
                                            class="bp-remove-btn"
                                            title="Hapus item ini"
                                            aria-label="Hapus item">
                                        <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="bp-item-foot">
                                    <div class="bp-stepper">
                                        <button type="button" @click="stepItemQty(optIdx, itemIdx, -1)" class="bp-step-btn" aria-label="Kurangi jumlah">−</button>
                                        <input type="number"
                                               :step="item.step || 1"
                                               :min="item.step || 1"
                                               x-model.number="item.qty_per_package"
                                               @change="recalculateOption(optIdx)"
                                               aria-label="Jumlah"
                                               class="bp-step-input">
                                        <button type="button" @click="stepItemQty(optIdx, itemIdx, 1)" class="bp-step-btn bp-step-btn--plus" aria-label="Tambah jumlah">+</button>
                                    </div>

                                    <div class="bp-item-sub-wrap">
                                        <div class="bp-item-sub" x-text="formatRp(item.subtotal_total)"></div>
                                        <div class="bp-item-qty-meta" :class="{ 'is-low': item.total_qty > item.available_stock }">
                                            <span x-text="formatQty(item.qty_per_package, item.price_unit)"></span>
                                            <template x-if="form.package_count > 1">
                                                <span x-text="' × ' + form.package_count + ' = ' + formatQty(item.total_qty, item.price_unit)"></span>
                                            </template>
                                            <template x-if="item.total_qty > item.available_stock">
                                                <span x-text="' (Stok: ' + formatQty(item.available_stock, item.price_unit) + ')'"></span>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- Tambah Produk Manual -->
                        <div class="bp-add-wrap" @click.away="opt._searchOpen = false">
                            <input type="text"
                                   x-model="opt._searchQuery"
                                   @focus="opt._searchOpen = true"
                                   @input="opt._searchOpen = true"
                                   placeholder="+ Tambah atau tukar produk manual..."
                                   class="bp-add-input">
                            <div x-show="opt._searchOpen" style="display:none;" class="bp-add-dropdown">
                                <template x-for="prod in searchCatalog(opt._searchQuery)" :key="prod.id">
                                    <button type="button" @click="addManualProduct(optIdx, prod)" class="bp-add-item">
                                        <div style="min-width:0;flex:1;">
                                            <div style="font-size:12.5px;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" x-text="prod.name"></div>
                                            <div style="font-size:10.5px;color:#64748b;margin-top:1px;"
                                                 x-text="familyLabel(prod.family, prod.category) + ' · Stok ' + formatQty(getProductStock(prod), prod.price_unit)"></div>
                                        </div>
                                        <span style="font-size:11.5px;font-weight:800;color:#047857;flex-shrink:0;"
                                              x-text="formatRp(prod.selling_price * prod.step) + '/' + (prod.price_unit === 'gram' ? prod.step + 'g' : prod.price_unit)"></span>
                                    </button>
                                </template>
                                <template x-if="searchCatalog(opt._searchQuery).length === 0">
                                    <div style="padding:14px;text-align:center;font-size:12px;color:#94a3b8;">Produk tidak ditemukan.</div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Aksi per Opsi -->
                    <div class="bp-opt-foot">
                        <button type="button" @click="copyWaText(optIdx)" :disabled="opt.items.length === 0" class="bp-btn bp-btn--wa-soft">
                            Salin WA
                        </button>
                        <a :href="opt.items.length > 0 ? getWaUrl(optIdx) : '#'"
                           :target="opt.items.length > 0 ? '_blank' : '_self'"
                           rel="noopener noreferrer"
                           @click="if(opt.items.length === 0) $event.preventDefault()"
                           :class="opt.items.length > 0 ? 'bp-btn--wa' : 'bp-btn--ghost'"
                           class="bp-btn">
                            Kirim WA
                        </a>
                        <button type="button" @click="exportPdf(optIdx)" :disabled="opt.items.length === 0" class="bp-btn bp-btn--pdf {{ $canCreateOrder ? '' : 'bp-span-2' }}">
                            Unduh PDF
                        </button>
                        @if($canCreateOrder)
                            <button type="button" @click="convertToOnlineOrder(optIdx)" :disabled="opt.items.length === 0" class="bp-btn bp-btn--dark">
                                Buat Pesanan
                            </button>
                        @endif
                    </div>
                </div>
            </template>
        </div>

        <!-- Hidden Form untuk Download PDF -->
        <form x-ref="pdfForm" method="POST" action="{{ route('budget-planner.export-pdf') }}" style="display:none;">
            @csrf
            <input type="hidden" name="payload" x-ref="pdfPayload">
        </form>

        <!-- ═══════════════════════════════════════════════════ -->
        <!-- MODAL SIMPAN KE BANK TEMPLATE -->
        <!-- ═══════════════════════════════════════════════════ -->
        <div x-show="saveTplModal.show"
             x-transition
             style="display:none;"
             @keydown.escape.window="saveTplModal.show = false"
             class="bp-modal-backdrop">
            <div class="bp-modal" style="max-width:520px;" @click.away="saveTplModal.show = false">
                <div style="display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #f1f5f9;padding-bottom:12px;">
                    <div>
                        <h3 style="font-size:16px;font-weight:800;color:#0f172a;margin:0;">Simpan ke Bank Template</h3>
                        <p style="font-size:12px;color:#64748b;margin:2px 0 0;">Simpan komposisi produk ini agar bisa dipakai ulang kapan saja dengan harga &amp; stok terbaru.</p>
                    </div>
                    <button type="button" @click="saveTplModal.show = false" class="bp-remove-btn" aria-label="Tutup">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div style="display:flex;flex-direction:column;gap:12px;">
                    <div>
                        <label class="bp-label">Nama Template <span class="bp-req">*</span></label>
                        <input type="text"
                               x-model="saveTplModal.title"
                               placeholder="Contoh: Paket Oleh-oleh Umroh Rp 1,2 Juta"
                               class="bp-input">
                    </div>

                    <div class="bp-tpl-price-bar">
                        <div>
                            <div style="font-size:11px;color:#64748b;font-weight:600;">Ringkasan Template</div>
                            <div style="font-size:12.5px;font-weight:700;color:#0f172a;margin-top:2px;"
                                 x-text="saveTplModal.items.length + ' produk · Target ' + formatRp(saveTplModal.target_budget) + (saveTplModal.package_count > 1 ? (' (' + saveTplModal.package_count + ' paket)') : '')"></div>
                        </div>
                        <span class="bp-tpl-live-price" x-text="formatRp(saveTplModal.total_all)"></span>
                    </div>

                    <div>
                        <label class="bp-label">Catatan Template (opsional)</label>
                        <input type="text"
                               x-model="saveTplModal.notes"
                               placeholder="Mis. Cocok untuk rombongan umroh 20 orang"
                               class="bp-input bp-input--sm">
                    </div>

                    @if($canManageAllTemplates)
                        <label class="bp-check-label" style="padding:10px 12px;border-radius:10px;background:#f0f9ff;border:1px solid #bae6fd;">
                            <input type="checkbox" x-model="saveTplModal.show_in_shop">
                            <span>Tampilkan juga sebagai paket inspirasi di toko online (/shop)</span>
                        </label>
                    @endif
                </div>

                <div style="display:flex;align-items:center;justify-content:flex-end;gap:8px;padding-top:10px;border-top:1px solid #f1f5f9;">
                    <button type="button" @click="saveTplModal.show = false" class="bp-btn bp-btn--ghost">Batal</button>
                    <button type="button"
                            @click="submitSaveTemplate()"
                            :disabled="saveTplModal.submitting"
                            class="bp-btn bp-btn--wa">
                        <span x-text="saveTplModal.submitting ? 'Menyimpan...' : 'Simpan Template'"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════ -->
        <!-- MODAL PRATINJAU & EDIT PESAN WHATSAPP -->
        <!-- ═══════════════════════════════════════════════════ -->
        <div x-show="waModal.show"
             x-transition
             style="display:none;"
             @keydown.escape.window="waModal.show = false"
             class="bp-modal-backdrop">
            <div class="bp-modal" @click.away="waModal.show = false">
                <div style="display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #f1f5f9;padding-bottom:12px;">
                    <div>
                        <h3 style="font-size:16px;font-weight:800;color:#0f172a;margin:0;">Pratinjau Pesan WhatsApp</h3>
                        <p style="font-size:12px;color:#64748b;margin:2px 0 0;">Sunting kalimat di bawah sebelum menyalin atau mengirim ke customer.</p>
                    </div>
                    <button type="button" @click="waModal.show = false" class="bp-remove-btn" aria-label="Tutup modal">
                        <svg width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <textarea x-model="waModal.text" rows="14" class="bp-modal-textarea"></textarea>

                <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:flex-end;gap:8px;padding-top:8px;border-top:1px solid #f1f5f9;">
                    <button type="button" @click="waModal.show = false" class="bp-btn bp-btn--ghost">Tutup</button>
                    <button type="button" @click="copyRawText(waModal.text)" class="bp-btn bp-btn--wa-soft">Salin Teks</button>
                    <a :href="buildWaDirectUrl(waModal.text)" target="_blank" rel="noopener noreferrer" class="bp-btn bp-btn--wa">
                        Buka WhatsApp &amp; Kirim
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function budgetPlannerState() {
            const productsData = JSON.parse(document.getElementById('bp-products-data').textContent || '[]');
            const locationsData = JSON.parse(document.getElementById('bp-locations-data').textContent || '[]');
            const categoriesData = JSON.parse(document.getElementById('bp-categories-data').textContent || '[]');
            const templatesData = JSON.parse(document.getElementById('bp-templates-data').textContent || '[]');
            const productsMap = {};
            productsData.forEach(p => { productsMap[p.id] = p; });

            const familyLabels = {
                kurma: 'Kurma',
                zamzam: 'Air Zam-Zam',
                kacang: 'Kacang',
                kismis: 'Kismis & Buah',
                coklat: 'Coklat',
                madu: 'Madu',
                zaitun: 'Zaitun',
                snack_arab: 'Snack Arab',
                minuman_teh: 'Teh & Minuman',
                bahan_masakan: 'Bahan Masakan',
                alat_solat: 'Alat Solat',
                parfum: 'Parfum',
                bukhur: 'Bukhur',
                kosmetik: 'Kosmetik',
                ornamen: 'Ornamen',
                kemasan: 'Kemasan',
            };

            return {
                products: productsData,
                productsMap: productsMap,
                locations: locationsData,
                categories: categoriesData,
                templates: templatesData,
                templatesReady: @json($templatesReady),
                canManageAllTemplates: @json($canManageAllTemplates),
                currentUserId: @json($currentUserId),
                canSeeProfit: @json($canSeeProfit),
                shopName: @js($shopName),
                occasionLabels: @js($occasions),

                tplFilter: 'all',
                tplExpanded: true,
                saveTplModal: {
                    show: false,
                    title: '',
                    target_budget: 1200000,
                    occasion: 'umroh',
                    package_count: 1,
                    price_mode: 'retail',
                    notes: '',
                    show_in_shop: false,
                    total_all: 0,
                    items: [],
                    submitting: false,
                },

                budgetPresets: [
                    { label: '150rb', val: 150000 },
                    { label: '300rb', val: 300000 },
                    { label: '500rb', val: 500000 },
                    { label: '1 Jt',  val: 1000000 },
                    { label: '1,2 Jt', val: 1200000 },
                    { label: '2 Jt',  val: 2000000 },
                    { label: '5 Jt',  val: 5000000 },
                ],

                form: {
                    budget: 1200000,
                    package_count: 1,
                    occasion: 'umroh',
                    price_mode: 'retail',
                    location_id: '',
                    only_in_stock: true,
                    allow_tolerance: false,
                    include_categories: [],
                },

                customer: {
                    name: '',
                    phone: '',
                    notes: '',
                },

                showCategoryFilter: false,
                loading: false,
                shufflingStrategy: null,
                seeds: { balanced: 0, premium: 0, value: 0 },
                options: [],

                waModal: {
                    show: false,
                    text: '',
                },

                toast: {
                    show: false,
                    message: '',
                    type: 'success',
                    timer: null,
                },

                init() {
                    this.generateAll();
                },

                isTemplateBudgetMatch(tpl) {
                    const target = Number(tpl?.target_budget) || 0;
                    const cur = Number(this.form.budget) || 0;
                    if (target <= 0 || cur <= 0) return false;
                    return (Math.abs(target - cur) / cur) <= 0.18;
                },

                get matchingTemplatesCount() {
                    return this.templates.filter(t => this.isTemplateBudgetMatch(t)).length;
                },

                get visibleTemplates() {
                    const list = this.tplFilter === 'match'
                        ? this.templates.filter(t => this.isTemplateBudgetMatch(t))
                        : [...this.templates];
                    const cur = Number(this.form.budget) || 0;
                    return list.sort((a, b) => {
                        const ma = this.isTemplateBudgetMatch(a) ? 1 : 0;
                        const mb = this.isTemplateBudgetMatch(b) ? 1 : 0;
                        if (ma !== mb) return mb - ma;
                        return Math.abs((a.target_budget || 0) - cur) - Math.abs((b.target_budget || 0) - cur);
                    });
                },

                canDeleteTemplate(tpl) {
                    return this.canManageAllTemplates || (Number(tpl.created_by) === Number(this.currentUserId));
                },

                openSaveTemplateModal(optIdx) {
                    const opt = this.options[optIdx];
                    if (!opt || !opt.items || opt.items.length === 0) return;
                    const occLabel = this.occasionLabels[this.form.occasion] || 'Paket';
                    const pkgSuffix = this.form.package_count > 1 ? ` (${this.form.package_count} Paket)` : '';
                    this.saveTplModal = {
                        show: true,
                        title: `${occLabel} ${this.formatRp(this.form.budget)}${pkgSuffix}`,
                        target_budget: Math.max(10000, parseInt(this.form.budget, 10) || 100000),
                        occasion: this.form.occasion,
                        package_count: Math.max(1, parseInt(this.form.package_count, 10) || 1),
                        price_mode: this.form.price_mode,
                        notes: this.customer.notes || '',
                        show_in_shop: false,
                        total_all: opt.total_all || 0,
                        items: opt.items.map(i => ({
                            product_id: i.product_id,
                            qty_per_package: i.qty_per_package,
                            name_snapshot: i.name,
                        })),
                        submitting: false,
                    };
                },

                async submitSaveTemplate() {
                    if (this.saveTplModal.submitting) return;
                    if (!this.saveTplModal.title.trim()) {
                        this.showToast('Nama template wajib diisi.', 'warning');
                        return;
                    }
                    this.saveTplModal.submitting = true;
                    try {
                        const res = await fetch('{{ route("budget-planner.templates.store") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            },
                            body: JSON.stringify({
                                title: this.saveTplModal.title.trim(),
                                target_budget: this.saveTplModal.target_budget,
                                occasion: this.saveTplModal.occasion,
                                package_count: this.saveTplModal.package_count,
                                price_mode: this.saveTplModal.price_mode,
                                notes: this.saveTplModal.notes,
                                show_in_shop: Boolean(this.saveTplModal.show_in_shop),
                                items: this.saveTplModal.items,
                            }),
                        });
                        const data = await res.json();
                        if (res.ok && data.success && data.template) {
                            this.templates.unshift(data.template);
                            this.tplExpanded = true;
                            this.saveTplModal.show = false;
                            this.showToast(data.message, 'success');
                        } else {
                            this.showToast(data.message || 'Gagal menyimpan template.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Terjadi kesalahan jaringan saat menyimpan template.', 'error');
                    } finally {
                        this.saveTplModal.submitting = false;
                    }
                },

                async deleteTemplate(tpl) {
                    if (!tpl || !confirm(`Hapus template "${tpl.title}" dari Bank Template?`)) return;
                    try {
                        const res = await fetch(`/budget-planner/templates/${tpl.id}`, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            },
                        });
                        const data = await res.json();
                        if (res.ok && data.success) {
                            this.templates = this.templates.filter(t => t.id !== tpl.id);
                            this.showToast(data.message, 'success');
                        } else {
                            this.showToast(data.message || 'Gagal menghapus template.', 'error');
                        }
                    } catch (e) {
                        this.showToast('Terjadi kesalahan jaringan.', 'error');
                    }
                },

                applyTemplateToOption(tpl, optIdx = 0) {
                    if (!tpl || !tpl.items || tpl.items.length === 0) {
                        this.showToast('Template ini tidak memiliki item aktif yang tersedia.', 'warning');
                        return;
                    }
                    this.form.budget = tpl.target_budget || this.form.budget;
                    this.form.package_count = tpl.package_count || 1;
                    this.form.price_mode = tpl.price_mode || 'retail';
                    if (tpl.notes && !this.customer.notes) {
                        this.customer.notes = tpl.notes;
                    }

                    if (!this.options[optIdx]) {
                        this.options[optIdx] = {
                            code: 'A',
                            strategy: 'balanced',
                            badge: 'Dari Template',
                            title: tpl.title,
                            subtitle: 'Dimuat dari Bank Template (harga & stok live).',
                            items: [],
                            _searchQuery: '',
                            _searchOpen: false,
                        };
                    } else {
                        this.options[optIdx].title = tpl.title;
                        this.options[optIdx].badge = 'Dari Template';
                        this.options[optIdx].subtitle = 'Dimuat dari Bank Template (harga & stok live).';
                    }

                    this.options[optIdx].items = JSON.parse(JSON.stringify(tpl.items));
                    this.recalculateOption(optIdx);
                    this.showToast(`Template "${tpl.title}" dimuat ke Opsi A.`, 'success');
                },

                buildTemplateWaMessage(tpl) {
                    const pkgCount = Math.max(1, Number(tpl.package_count) || 1);
                    const greetingName = this.customer.name.trim() ? ('Kak ' + this.customer.name.trim()) : 'Kak';
                    const lines = [
                        `Assalamu'alaikum ${greetingName}, terima kasih sudah menghubungi *${this.shopName}* 😊`,
                        `Berikut rekomendasi *${tpl.title}* (${tpl.occasion_label}${pkgCount > 1 ? ` — ${pkgCount} paket` : ''}):`,
                        '',
                    ];
                    (tpl.items || []).forEach((item, idx) => {
                        const qtyText = pkgCount > 1
                            ? `${this.formatQty(item.qty_per_package, item.price_unit)}/pkt (Total ${this.formatQty(item.total_qty, item.price_unit)})`
                            : this.formatQty(item.qty_per_package, item.price_unit);
                        lines.push(`${idx + 1}. ${item.name} — ${qtyText} = *${this.formatRp(item.subtotal_total)}*`);
                    });
                    if (pkgCount > 1) {
                        lines.push(`➤ Harga per paket: *${this.formatRp(tpl.total_per_package)}* × ${pkgCount} paket`);
                    }
                    lines.push(`*Total: ${this.formatRp(tpl.total_all)}*`);
                    if (tpl.notes) {
                        lines.push('');
                        lines.push(`Catatan: ${tpl.notes}`);
                    }
                    lines.push('');
                    lines.push('Isi paket masih bisa ditukar/disesuaikan ya Kak. Jika cocok, langsung kami siapkan 🙏');
                    return lines.join('\n');
                },

                copyTemplateWa(tpl) {
                    this.copyRawText(this.buildTemplateWaMessage(tpl));
                },

                getTemplateWaUrl(tpl) {
                    return this.buildWaDirectUrl(this.buildTemplateWaMessage(tpl));
                },

                familyLabel(fam, fallbackCat) {
                    return familyLabels[fam] || fallbackCat || 'Produk';
                },

                showToast(msg, type = 'success') {
                    this.toast.message = msg;
                    this.toast.type = type;
                    this.toast.show = true;
                    if (this.toast.timer) clearTimeout(this.toast.timer);
                    this.toast.timer = setTimeout(() => { this.toast.show = false; }, 3200);
                },

                selectOccasion(key) {
                    this.form.occasion = key;
                    if (key === 'reseller') {
                        this.form.price_mode = 'reseller';
                        this.form.include_categories = [];
                    } else if (key === 'custom') {
                        this.showCategoryFilter = true;
                        return;
                    } else {
                        this.form.price_mode = 'retail';
                        this.form.include_categories = [];
                    }
                    this.generateAll();
                },

                toggleCategory(cat) {
                    if (this.form.include_categories.includes(cat)) {
                        this.form.include_categories = this.form.include_categories.filter(c => c !== cat);
                    } else {
                        this.form.include_categories = [...this.form.include_categories, cat];
                    }
                    if (this.form.include_categories.length > 0) {
                        this.form.occasion = 'custom';
                    }
                },

                formatRp(num) {
                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(Number(num) || 0));
                },

                formatRpShort(num) {
                    const n = Number(num) || 0;
                    if (n >= 1000000) {
                        const jt = (n / 1000000).toFixed(2).replace(/\.?0+$/, '').replace('.', ',');
                        return jt + ' jt';
                    }
                    if (n >= 1000) {
                        return Math.round(n / 1000) + ' rb';
                    }
                    return '';
                },

                formatQty(qty, unit) {
                    const q = Number(qty) || 0;
                    const u = String(unit || 'pcs').toLowerCase();
                    if (u === 'gram') {
                        if (q >= 1000) {
                            const kg = (q / 1000).toFixed(2).replace(/\.?0+$/, '').replace('.', ',');
                            return kg + ' kg';
                        }
                        return new Intl.NumberFormat('id-ID').format(Math.round(q)) + ' gram';
                    }
                    const formatted = Number.isInteger(q) ? new Intl.NumberFormat('id-ID').format(q) : q.toFixed(2).replace(/\.?0+$/, '');
                    return formatted + ' ' + u;
                },

                getProductStock(prod) {
                    if (!prod) return 0;
                    if (this.form.location_id && prod.stocks_by_loc) {
                        return Number(prod.stocks_by_loc[this.form.location_id] ?? 0);
                    }
                    return Number(prod.total_stock ?? 0);
                },

                resolveItemPrice(prod, totalQty) {
                    if (!prod) return { unit_price: 0, pricing_mode: 'retail' };
                    if (this.form.price_mode === 'reseller' && prod.reseller_price && Number(prod.reseller_price) > 0) {
                        return { unit_price: Number(prod.reseller_price), pricing_mode: 'reseller' };
                    }
                    if (Array.isArray(prod.price_tiers) && prod.price_tiers.length > 0) {
                        for (const tier of prod.price_tiers) {
                            const min = tier.min_qty !== '' && tier.min_qty !== null ? parseFloat(tier.min_qty) : 0;
                            const max = tier.max_qty !== '' && tier.max_qty !== null && tier.max_qty !== undefined ? parseFloat(tier.max_qty) : Infinity;
                            if (totalQty >= min && totalQty <= max) {
                                const tp = parseInt(tier.price, 10) || Number(prod.selling_price);
                                return {
                                    unit_price: tp,
                                    pricing_mode: tp < Number(prod.selling_price) ? 'tier_qty' : 'retail',
                                };
                            }
                        }
                    }
                    return { unit_price: Number(prod.selling_price) || 0, pricing_mode: 'retail' };
                },

                onBranchOrPriceModeChange() {
                    this.options.forEach((_, idx) => this.recalculateOption(idx));
                },

                async generateAll() {
                    const budget = parseInt(this.form.budget, 10) || 0;
                    if (budget < 10000) {
                        this.showToast('Minimal budget Rp 10.000', 'warning');
                        return;
                    }
                    this.loading = true;
                    this.seeds = { balanced: 0, premium: 0, value: 0 };

                    try {
                        const res = await fetch('{{ route("budget-planner.generate") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            },
                            body: JSON.stringify({
                                budget: budget,
                                package_count: Math.max(1, parseInt(this.form.package_count, 10) || 1),
                                occasion: this.form.occasion,
                                price_mode: this.form.price_mode,
                                location_id: this.form.location_id ? parseInt(this.form.location_id, 10) : null,
                                only_in_stock: Boolean(this.form.only_in_stock),
                                allow_tolerance: Boolean(this.form.allow_tolerance),
                                include_categories: this.form.include_categories,
                                seed: 0,
                            }),
                        });

                        const json = await res.json();
                        if (res.ok && json.success && json.data) {
                            this.options = (json.data.options || []).map(opt => ({
                                ...opt,
                                _searchQuery: '',
                                _searchOpen: false,
                            }));
                        } else {
                            this.showToast(json.message || 'Gagal meracik paket budget', 'error');
                        }
                    } catch (e) {
                        console.error(e);
                        this.showToast('Terjadi kesalahan jaringan saat meracik paket.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                async shuffleOption(optIdx) {
                    const opt = this.options[optIdx];
                    if (!opt) return;
                    const strategy = opt.strategy;
                    this.shufflingStrategy = strategy;
                    this.seeds[strategy] = (this.seeds[strategy] || 0) + 1;

                    try {
                        const res = await fetch('{{ route("budget-planner.generate") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            },
                            body: JSON.stringify({
                                budget: Math.max(10000, parseInt(this.form.budget, 10) || 100000),
                                package_count: Math.max(1, parseInt(this.form.package_count, 10) || 1),
                                occasion: this.form.occasion,
                                price_mode: this.form.price_mode,
                                location_id: this.form.location_id ? parseInt(this.form.location_id, 10) : null,
                                only_in_stock: Boolean(this.form.only_in_stock),
                                allow_tolerance: Boolean(this.form.allow_tolerance),
                                include_categories: this.form.include_categories,
                                seed: this.seeds[strategy],
                                strategy: strategy,
                            }),
                        });
                        const json = await res.json();
                        if (res.ok && json.success && json.data && json.data.options && json.data.options[0]) {
                            this.options[optIdx] = {
                                ...json.data.options[0],
                                _searchQuery: '',
                                _searchOpen: false,
                            };
                            this.showToast('Kombinasi baru untuk ' + opt.badge + ' dibuat.', 'success');
                        }
                    } catch (e) {
                        this.showToast('Gagal mengacak ulang opsi.', 'error');
                    } finally {
                        this.shufflingStrategy = null;
                    }
                },

                stepItemQty(optIdx, itemIdx, dir) {
                    const item = this.options[optIdx]?.items[itemIdx];
                    if (!item) return;
                    const step = Number(item.step) || 1;
                    const cur = Number(item.qty_per_package) || step;
                    let next = cur;
                    if (item.price_unit === 'gram') {
                        const ladder = [250, 500, 1000, 1500, 2000, 2500, 3000, 4000, 5000];
                        if (dir > 0) {
                            const found = ladder.find(v => v > cur);
                            next = found || (cur + 500);
                        } else {
                            const below = ladder.filter(v => v < cur);
                            next = below.length > 0 ? below[below.length - 1] : 250;
                        }
                    } else {
                        next = Math.max(step, cur + (dir * step));
                    }
                    item.qty_per_package = next;
                    this.recalculateOption(optIdx);
                },

                removeItem(optIdx, itemIdx) {
                    const opt = this.options[optIdx];
                    if (!opt) return;
                    opt.items.splice(itemIdx, 1);
                    this.recalculateOption(optIdx);
                },

                searchCatalog(query) {
                    const q = (query || '').trim().toLowerCase();
                    let list = this.products;
                    if (this.form.only_in_stock) {
                        list = list.filter(p => this.getProductStock(p) >= p.step);
                    }
                    if (!q) return list.slice(0, 12);
                    return list.filter(p =>
                        (p.name || '').toLowerCase().includes(q)
                        || (p.sku || '').toLowerCase().includes(q)
                        || (p.category || '').toLowerCase().includes(q)
                    ).slice(0, 14);
                },

                addManualProduct(optIdx, prod) {
                    const opt = this.options[optIdx];
                    if (!opt || !prod) return;
                    const existing = opt.items.find(i => Number(i.product_id) === Number(prod.id));
                    if (existing) {
                        const addStep = prod.price_unit === 'gram' ? 500 : prod.step;
                        existing.qty_per_package = (Number(existing.qty_per_package) || addStep) + addStep;
                    } else {
                        const initQty = prod.price_unit === 'gram' ? 500 : prod.step;
                        const pkgCount = Math.max(1, parseInt(this.form.package_count, 10) || 1);
                        const resolved = this.resolveItemPrice(prod, initQty * pkgCount);
                        const newRow = {
                            product_id: prod.id,
                            sku: prod.sku,
                            name: prod.name,
                            category: prod.category,
                            family: prod.family,
                            price_unit: prod.price_unit,
                            step: prod.step,
                            qty_per_package: initQty,
                            total_qty: initQty * pkgCount,
                            unit_price: resolved.unit_price,
                            pricing_mode: resolved.pricing_mode,
                            subtotal_per_package: Math.round(resolved.unit_price * initQty),
                            subtotal_total: Math.round(resolved.unit_price * initQty) * pkgCount,
                            available_stock: this.getProductStock(prod),
                            image_path: prod.image_path,
                        };
                        if (this.canSeeProfit) {
                            newRow.cost_price = Number(prod.cost_price || 0);
                        }
                        opt.items.push(newRow);
                    }
                    opt._searchQuery = '';
                    opt._searchOpen = false;
                    this.recalculateOption(optIdx);
                },

                recalculateOption(optIdx) {
                    const opt = this.options[optIdx];
                    if (!opt) return;
                    const budget = Math.max(1, parseInt(this.form.budget, 10) || 1);
                    const pkgCount = Math.max(1, parseInt(this.form.package_count, 10) || 1);

                    let totalPerPkg = 0;
                    let totalAll = 0;
                    let totalCost = 0;

                    opt.items.forEach(item => {
                        const step = Number(item.step) || 1;
                        let qty = Number(item.qty_per_package) || step;
                        if (qty < step) qty = step;
                        item.qty_per_package = qty;
                        item.total_qty = qty * pkgCount;

                        const prod = this.productsMap[item.product_id];
                        if (prod) {
                            const resolved = this.resolveItemPrice(prod, item.total_qty);
                            item.unit_price = resolved.unit_price;
                            item.pricing_mode = resolved.pricing_mode;
                            item.available_stock = this.getProductStock(prod);
                            if (this.canSeeProfit) {
                                item.cost_price = Number(prod.cost_price || 0);
                            }
                        }

                        item.subtotal_per_package = Math.round(item.unit_price * item.qty_per_package);
                        item.subtotal_total = item.subtotal_per_package * pkgCount;
                        totalPerPkg += item.subtotal_per_package;
                        totalAll += item.subtotal_total;
                        if (this.canSeeProfit) {
                            totalCost += Math.round((Number(item.cost_price) || 0) * item.total_qty);
                        }
                    });

                    opt.total_per_package = totalPerPkg;
                    opt.total_all = totalAll;
                    opt.remaining_budget = budget - totalAll;
                    opt.utilization_pct = Math.round((totalAll / budget) * 1000) / 10;

                    if (this.canSeeProfit) {
                        opt.total_cost = totalCost;
                        opt.estimated_profit = totalAll - totalCost;
                        opt.profit_margin_pct = totalAll > 0 ? Math.round(((totalAll - totalCost) / totalAll) * 1000) / 10 : 0;
                    }
                },

                buildWaMessage(optIdx = null) {
                    const selected = optIdx !== null
                        ? [this.options[optIdx]].filter(Boolean)
                        : this.options.filter(o => o.items && o.items.length > 0);

                    if (selected.length === 0) return 'Belum ada pilihan paket.';

                    const budget = parseInt(this.form.budget, 10) || 0;
                    const pkgCount = Math.max(1, parseInt(this.form.package_count, 10) || 1);
                    const greetingName = this.customer.name.trim() ? ('Kak ' + this.customer.name.trim()) : 'Kak';
                    const occasionText = this.occasionLabels[this.form.occasion] || 'Paket Pilihan';

                    const lines = [
                        `Assalamu'alaikum ${greetingName}, terima kasih sudah menghubungi *${this.shopName}* 😊`,
                        selected.length > 1
                            ? `Berikut *${selected.length} contoh pilihan paket* untuk budget *${this.formatRp(budget)}* (${occasionText}${pkgCount > 1 ? ` — ${pkgCount} paket` : ''}):`
                            : `Berikut rekomendasi paket untuk budget *${this.formatRp(budget)}* (${occasionText}${pkgCount > 1 ? ` — ${pkgCount} paket` : ''}):`,
                        '',
                    ];

                    selected.forEach((opt) => {
                        lines.push(`*${opt.title.toUpperCase()}*`);
                        opt.items.forEach((item, idx) => {
                            const qtyText = pkgCount > 1
                                ? `${this.formatQty(item.qty_per_package, item.price_unit)}/pkt (Total ${this.formatQty(item.total_qty, item.price_unit)})`
                                : this.formatQty(item.qty_per_package, item.price_unit);
                            lines.push(`${idx + 1}. ${item.name} — ${qtyText} = *${this.formatRp(item.subtotal_total)}*`);
                        });
                        if (pkgCount > 1) {
                            lines.push(`➤ Harga per paket: *${this.formatRp(opt.total_per_package)}* × ${pkgCount} paket`);
                        }
                        const sisaInfo = opt.remaining_budget >= 0
                            ? `Sisa budget ${this.formatRp(opt.remaining_budget)}`
                            : `Lebih ${this.formatRp(Math.abs(opt.remaining_budget))}`;
                        lines.push(`*Total: ${this.formatRp(opt.total_all)}* _(${sisaInfo})_`);
                        lines.push('');
                    });

                    if (this.customer.notes.trim()) {
                        lines.push(`Catatan: ${this.customer.notes.trim()}`);
                        lines.push('');
                    }

                    lines.push(
                        selected.length > 1
                            ? 'Semua isi paket masih bisa ditukar/disesuaikan ya Kak. Kira-kira lebih cocok yang mana? 🙏'
                            : 'Isi paket ini masih bisa ditukar/disesuaikan ya Kak. Jika cocok, langsung kami siapkan ya 🙏'
                    );

                    return lines.join('\n');
                },

                buildWaDirectUrl(text) {
                    let phone = String(this.customer.phone || '').replace(/\D+/g, '');
                    if (phone.startsWith('0')) {
                        phone = '62' + phone.slice(1);
                    }
                    const encoded = encodeURIComponent(text);
                    return phone ? `https://wa.me/${phone}?text=${encoded}` : `https://wa.me/?text=${encoded}`;
                },

                getWaUrl(optIdx = null) {
                    return this.buildWaDirectUrl(this.buildWaMessage(optIdx));
                },

                openWaPreview(optIdx = null) {
                    this.waModal.text = this.buildWaMessage(optIdx);
                    this.waModal.show = true;
                },

                copyWaText(optIdx = null) {
                    this.copyRawText(this.buildWaMessage(optIdx));
                },

                async copyRawText(text) {
                    try {
                        await navigator.clipboard.writeText(text);
                        this.showToast('Teks penawaran WA berhasil disalin.', 'success');
                    } catch (e) {
                        this.waModal.text = text;
                        this.waModal.show = true;
                        this.showToast('Silakan salin teks dari kotak pratinjau.', 'warning');
                    }
                },

                exportPdf(optIdx = null) {
                    const selected = optIdx !== null
                        ? [this.options[optIdx]].filter(Boolean)
                        : this.options.filter(o => o.items && o.items.length > 0);

                    if (selected.length === 0) {
                        this.showToast('Tidak ada paket yang siap dicetak PDF.', 'warning');
                        return;
                    }

                    const loc = this.locations.find(l => String(l.id) === String(this.form.location_id));
                    const payload = {
                        budget: parseInt(this.form.budget, 10) || 0,
                        package_count: Math.max(1, parseInt(this.form.package_count, 10) || 1),
                        occasion_label: this.occasionLabels[this.form.occasion] || 'Paket Pilihan',
                        customer_name: this.customer.name,
                        customer_phone: this.customer.phone,
                        notes: this.customer.notes,
                        branch_label: loc ? loc.name : 'Gabungan Semua Cabang',
                        options: selected.map(o => ({
                            title: o.title,
                            badge: o.badge,
                            subtitle: o.subtitle,
                            items: o.items.map(i => ({
                                product_id: i.product_id,
                                name: i.name,
                                category: i.category,
                                price_unit: i.price_unit,
                                qty_per_package: i.qty_per_package,
                                unit_price: i.unit_price,
                            })),
                        })),
                    };

                    this.$refs.pdfPayload.value = JSON.stringify(payload);
                    this.$refs.pdfForm.submit();
                },

                convertToOnlineOrder(optIdx) {
                    const opt = this.options[optIdx];
                    if (!opt || !opt.items || opt.items.length === 0) return;

                    const payload = {
                        customer_name: this.customer.name || '',
                        customer_phone: this.customer.phone || '',
                        notes: (opt.title + (this.customer.notes ? ' — ' + this.customer.notes : '')).trim(),
                        items: opt.items.map(i => ({
                            product_id: i.product_id,
                            qty: i.total_qty,
                        })),
                    };

                    try {
                        sessionStorage.setItem('budget_planner_prefill', JSON.stringify(payload));
                    } catch (e) {
                        console.error(e);
                    }
                    window.location.href = '{{ route("admin.orders.create") }}?from=budget-planner';
                },
            };
        }
    </script>
</x-app-layout>
