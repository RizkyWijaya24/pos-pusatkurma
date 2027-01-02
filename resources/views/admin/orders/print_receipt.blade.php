<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Resi {{ $order->order_code }}</title>

    {{-- PDF.js UMD via CDN untuk render PDF Resi Everpro client-side (0 beban server) --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>

    {{-- Dynamic @page CSS diperbarui otomatis sesuai mode layout & status upload PDF Everpro --}}
    <style id="dynamic-print-page">
        @page { size: A4 portrait; margin: 12mm; }
    </style>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, 'Helvetica Neue', Arial, sans-serif;
            font-size: 9.5pt;
            color: #1e293b;
            background: #e2e8f0;
            line-height: 1.4;
            padding: 14px 14px 48px;
        }

        /* ═══════════════════════════════════════════
           TOOLBAR ADMIN (Screen Only — .no-print)
        ═══════════════════════════════════════════ */
        .print-toolbar {
            position: sticky;
            top: 10px;
            z-index: 100;
            max-width: 1180px;
            margin: 0 auto 16px;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(8px);
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            padding: 12px 16px;
            box-shadow: 0 8px 24px -4px rgba(15, 23, 42, 0.12);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .tb-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .tb-left,
        .tb-right {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }

        .tb-order-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .tb-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 13px;
            font-weight: 800;
            color: #065f46;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            padding: 3px 9px;
            border-radius: 7px;
        }

        .tb-badge-reseller {
            font-size: 11px;
            font-weight: 800;
            color: #92400e;
            background: #fef3c7;
            border: 1px solid #fcd34d;
            padding: 3px 8px;
            border-radius: 99px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 7px 13px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            white-space: nowrap;
            background: #f1f5f9;
            color: #334155;
        }

        .btn:hover { background: #e2e8f0; }

        .btn-back {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #334155;
        }
        .btn-back:hover { background: #e2e8f0; }

        .btn-primary {
            background: #065f46;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(6, 95, 70, 0.25);
        }
        .btn-primary:hover { background: #047857; }

        .btn-pdf-dl {
            background: #ffffff;
            border-color: #065f46;
            color: #065f46;
        }
        .btn-pdf-dl:hover { background: #ecfdf5; }

        .btn-upload {
            background: #fffbeb;
            border-color: #f59e0b;
            color: #92400e;
        }
        .btn-upload:hover { background: #fef3c7; }

        .btn-danger-soft {
            background: #fff1f2;
            border-color: #fecdd3;
            color: #be123c;
        }
        .btn-danger-soft:hover { background: #ffe4e6; }

        .btn-sm {
            padding: 5px 9px;
            font-size: 11px;
            border-radius: 6px;
        }

        .tb-controls-bar {
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .layout-switcher {
            display: inline-flex;
            flex-wrap: wrap;
            background: #f1f5f9;
            padding: 3px;
            border-radius: 9px;
            border: 1px solid #cbd5e1;
            gap: 3px;
        }

        .layout-btn {
            border: none;
            background: transparent;
            color: #475569;
            font-size: 11.5px;
            font-weight: 700;
            padding: 6px 11px;
            border-radius: 7px;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
            white-space: nowrap;
        }
        .layout-btn:hover { color: #0f172a; }
        .layout-btn.active {
            background: #065f46;
            color: #ffffff;
            box-shadow: 0 1px 4px rgba(6, 95, 70, 0.25);
        }

        .tb-toggle {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            cursor: pointer;
            user-select: none;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 6px 10px;
            border-radius: 8px;
        }
        .tb-toggle input {
            width: 14px;
            height: 14px;
            accent-color: #065f46;
            cursor: pointer;
        }

        .everpro-status-wrap {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 6px;
            font-size: 11.5px;
            font-weight: 600;
            color: #475569;
        }
        .everpro-status-wrap.is-ready { color: #065f46; }
        .everpro-status-wrap.is-error { color: #be123c; }

        .page-pager {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            padding: 2px 4px;
        }
        .page-pager-label {
            font-size: 11px;
            font-weight: 700;
            color: #334155;
            padding: 0 4px;
        }

        .tb-hint {
            font-size: 11px;
            color: #64748b;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 6px 10px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* ═══════════════════════════════════════════
           PRINT PREVIEW CONTAINER (Screen)
        ═══════════════════════════════════════════ */
        .print-stage {
            display: flex;
            justify-content: center;
            width: 100%;
        }

        #print-sheet {
            background: #ffffff;
            box-shadow: 0 12px 32px -6px rgba(15, 23, 42, 0.16);
            border-radius: 4px;
            position: relative;
        }

        /* Preview sizing per mode */
        .layout-a4-horizontal.has-everpro #print-sheet {
            width: 297mm;
            max-width: 100%;
            min-height: 196mm;
            padding: 7mm;
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
            align-items: start;
            gap: 0;
        }

        .layout-a4-horizontal.no-everpro #print-sheet {
            width: 210mm;
            max-width: 100%;
            padding: 12mm;
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr);
            align-items: start;
            gap: 10px;
        }

        .layout-a4-vertical #print-sheet {
            width: 210mm;
            max-width: 100%;
            min-height: 270mm;
            padding: 8mm;
            display: flex;
            flex-direction: column;
        }

        .layout-thermal-a6 #print-sheet {
            width: 100mm;
            background: transparent;
            box-shadow: none;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .layout-thermal-a6 .everpro-panel,
        .layout-thermal-a6 .packing-list-panel {
            background: #ffffff;
            box-shadow: 0 10px 24px -6px rgba(15, 23, 42, 0.18);
            border-radius: 4px;
        }

        /* ═══════════════════════════════════════════
           EVERPRO LABEL PANEL
        ═══════════════════════════════════════════ */
        .everpro-panel {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .everpro-dropzone {
            width: 100%;
            min-height: 220px;
            border: 2px dashed #94a3b8;
            border-radius: 12px;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 24px 18px;
            gap: 8px;
            color: #475569;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .everpro-dropzone:hover,
        .everpro-dropzone.is-dragover {
            border-color: #065f46;
            background: #ecfdf5;
            color: #065f46;
        }
        .everpro-dropzone-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #e2e8f0;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .everpro-dropzone:hover .everpro-dropzone-icon,
        .everpro-dropzone.is-dragover .everpro-dropzone-icon {
            background: #d1fae5;
            color: #065f46;
        }
        .everpro-dropzone-title {
            font-size: 13px;
            font-weight: 800;
            color: #0f172a;
        }
        .everpro-dropzone-desc {
            font-size: 11.5px;
            color: #64748b;
            max-width: 280px;
            line-height: 1.45;
        }

        .everpro-img {
            display: block;
            max-width: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
            background: #ffffff;
        }

        .layout-a4-horizontal.has-everpro .everpro-panel {
            padding-right: 4mm;
            align-items: flex-start;
        }
        .layout-a4-horizontal.has-everpro .everpro-img {
            max-height: 188mm;
        }

        .layout-a4-vertical.has-everpro .everpro-panel {
            padding-bottom: 3mm;
        }
        .layout-a4-vertical.has-everpro .everpro-img {
            max-height: 132mm;
        }

        .layout-thermal-a6.has-everpro .everpro-panel {
            width: 100mm;
            height: 148mm;
            padding: 1mm;
            overflow: hidden;
        }
        .layout-thermal-a6.has-everpro .everpro-img {
            max-width: 98mm;
            max-height: 146mm;
        }
        .layout-thermal-a6.no-everpro .everpro-dropzone {
            min-height: 140px;
        }

        /* ═══════════════════════════════════════════
           GARIS POTONG (Cut Divider)
        ═══════════════════════════════════════════ */
        .cut-divider {
            display: none;
        }

        .layout-a4-horizontal.has-everpro .cut-divider {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            align-self: stretch;
            border-left: 1px dashed #64748b;
            margin: 0 3.5mm;
            position: relative;
        }
        .layout-a4-horizontal.has-everpro .cut-divider-label {
            display: none;
        }

        .layout-a4-vertical.has-everpro .cut-divider {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin: 2mm 0 4mm;
            width: 100%;
        }
        .layout-a4-vertical.has-everpro .cut-divider::before,
        .layout-a4-vertical.has-everpro .cut-divider::after {
            content: '';
            flex: 1;
            border-top: 1px dashed #64748b;
        }
        .layout-a4-vertical.has-everpro .cut-divider-label {
            font-size: 7pt;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            font-weight: 700;
            white-space: nowrap;
        }

        /* ═══════════════════════════════════════════
           PACKING LIST / RESI TOKO
        ═══════════════════════════════════════════ */
        .packing-list-panel {
            width: 100%;
            min-width: 0;
        }

        .pl-header {
            border-bottom: 2px solid #065f46;
            padding-bottom: 8px;
            margin-bottom: 10px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 10px;
        }

        .pl-sender-kicker {
            font-size: 7pt;
            font-weight: 800;
            color: #065f46;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 1px;
        }
        .pl-shop-name {
            font-size: 12.5pt;
            font-weight: 800;
            color: #022c22;
            line-height: 1.2;
        }
        .pl-shop-sub {
            font-size: 7.5pt;
            color: #475569;
            margin-top: 2px;
        }

        .pl-doc-meta {
            text-align: right;
            flex-shrink: 0;
        }
        .pl-doc-tag {
            display: inline-block;
            background: #065f46;
            color: #ffffff;
            font-size: 7pt;
            font-weight: 800;
            padding: 3px 7px;
            border-radius: 4px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .pl-order-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 9.5pt;
            font-weight: 800;
            color: #065f46;
            margin-top: 4px;
        }
        .pl-order-date {
            font-size: 7.2pt;
            color: #64748b;
            margin-top: 1px;
        }

        .pl-info-grid {
            display: grid;
            grid-template-columns: 1.55fr 1fr;
            gap: 8px;
            margin-bottom: 10px;
        }

        .pl-info-box {
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            padding: 7px 9px;
            background: #f8fafc;
        }
        .pl-info-title {
            font-size: 6.8pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #065f46;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 3px;
            margin-bottom: 4px;
        }
        .pl-customer-name {
            font-size: 10pt;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 2px;
        }
        .pl-info-line {
            font-size: 8pt;
            color: #334155;
            margin-top: 2px;
            word-break: break-word;
        }

        .pl-status-pill {
            display: inline-block;
            font-size: 7pt;
            font-weight: 800;
            padding: 2px 6px;
            border-radius: 4px;
            text-transform: uppercase;
            border: 1px solid #94a3b8;
            color: #0f172a;
        }
        .pl-status-pill.is-paid { background: #dcfce7; border-color: #16a34a; color: #14532d; }
        .pl-status-pill.is-pending { background: #fef3c7; border-color: #d97706; color: #78350f; }
        .pl-status-pill.is-failed { background: #ffe4e6; border-color: #e11d48; color: #881337; }

        .pl-items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        .pl-items-table th {
            background: #065f46;
            color: #ffffff;
            font-size: 7.4pt;
            font-weight: 800;
            text-align: left;
            padding: 5px 6px;
            border: 1px solid #065f46;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .pl-items-table td {
            font-size: 8pt;
            padding: 5px 6px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        .pl-items-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        .pl-items-table th.center, .pl-items-table td.center { text-align: center; }
        .pl-items-table th.num, .pl-items-table td.num { text-align: right; white-space: nowrap; }

        .check-box {
            display: inline-block;
            width: 11px;
            height: 11px;
            border: 1.5px solid #334155;
            border-radius: 2px;
            vertical-align: middle;
        }

        .item-name {
            font-weight: 700;
            color: #0f172a;
            display: block;
            word-break: break-word;
        }
        .item-sku {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 6.8pt;
            color: #64748b;
            display: block;
            margin-top: 1px;
        }
        .item-gift-badge {
            display: inline-block;
            font-size: 6.5pt;
            font-weight: 800;
            color: #065f46;
            border: 1px solid #065f46;
            background: #ecfdf5;
            border-radius: 3px;
            padding: 0 4px;
            margin-top: 2px;
            text-transform: uppercase;
        }
        .item-qty {
            font-size: 8.8pt;
            font-weight: 800;
            color: #0f172a;
            white-space: nowrap;
        }

        .pl-total-items-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 7.5pt;
            font-weight: 700;
            color: #334155;
            padding: 4px 2px 6px;
        }

        .pl-summary-table {
            width: 58%;
            min-width: 185px;
            margin-left: auto;
            border-collapse: collapse;
            margin-top: 2px;
        }
        .pl-summary-table td {
            padding: 3.5px 6px;
            font-size: 8pt;
            border-bottom: 1px solid #e2e8f0;
        }
        .pl-summary-table td.val {
            text-align: right;
            font-weight: 700;
            white-space: nowrap;
        }
        .pl-summary-table tr.grand td {
            font-size: 9.5pt;
            font-weight: 800;
            color: #065f46;
            border-top: 2px solid #065f46;
            border-bottom: 2px solid #065f46;
            background: #ecfdf5;
        }

        .pl-notes-box {
            margin-top: 8px;
            padding: 6px 9px;
            border: 1.5px dashed #d97706;
            background: #fffbeb;
            font-size: 7.8pt;
            color: #78350f;
            border-radius: 4px;
        }

        .pl-footer {
            margin-top: 10px;
            padding-top: 5px;
            border-top: 1px solid #cbd5e1;
            font-size: 6.8pt;
            color: #64748b;
            text-align: center;
        }

        /* Hide price, product names, or customer address dynamically */
        .hide-prices .price-col,
        .hide-prices .price-summary,
        .hide-product-names .product-list-block,
        .hide-customer-address .customer-address-block {
            display: none !important;
        }

        /* Compact tuning for A4 horizontal 2-column */
        .layout-a4-horizontal.has-everpro .pl-shop-name { font-size: 11pt; }
        .layout-a4-horizontal.has-everpro .pl-info-grid { grid-template-columns: 1fr; gap: 5px; }
        .layout-a4-horizontal.has-everpro .pl-items-table th,
        .layout-a4-horizontal.has-everpro .pl-items-table td { padding: 4px 5px; font-size: 7.5pt; }
        .layout-a4-horizontal.has-everpro .item-qty { font-size: 8.2pt; }
        .layout-a4-horizontal.has-everpro .pl-summary-table { width: 70%; min-width: 165px; }

        /* ═══════════════════════════════════════════
           THERMAL A6 HIGH-CONTRAST B&W STYLING
        ═══════════════════════════════════════════ */
        .layout-thermal-a6 .packing-list-panel {
            width: 100mm;
            min-height: 140mm;
            padding: 3.5mm;
            color: #000000 !important;
            background: #ffffff !important;
            font-size: 8pt;
            line-height: 1.3;
        }
        .layout-thermal-a6 .pl-header {
            border-bottom: 2px solid #000000;
            padding-bottom: 5px;
            margin-bottom: 6px;
        }
        .layout-thermal-a6 .pl-sender-kicker,
        .layout-thermal-a6 .pl-shop-name,
        .layout-thermal-a6 .pl-shop-sub,
        .layout-thermal-a6 .pl-order-code,
        .layout-thermal-a6 .pl-order-date,
        .layout-thermal-a6 .pl-info-title,
        .layout-thermal-a6 .pl-customer-name,
        .layout-thermal-a6 .pl-info-line,
        .layout-thermal-a6 .item-name,
        .layout-thermal-a6 .item-sku,
        .layout-thermal-a6 .item-qty,
        .layout-thermal-a6 .pl-total-items-bar,
        .layout-thermal-a6 .pl-footer {
            color: #000000 !important;
        }
        .layout-thermal-a6 .pl-shop-name { font-size: 10.5pt; }
        .layout-thermal-a6 .pl-doc-tag {
            background: #ffffff;
            color: #000000;
            border: 1.5px solid #000000;
            padding: 2px 5px;
            font-size: 6.5pt;
        }
        .layout-thermal-a6 .pl-order-code { font-size: 8.5pt; }
        .layout-thermal-a6 .pl-info-grid {
            grid-template-columns: 1fr;
            gap: 5px;
            margin-bottom: 6px;
        }
        .layout-thermal-a6 .pl-info-box {
            border: 1.5px solid #000000;
            background: #ffffff !important;
            border-radius: 0;
            padding: 4px 6px;
        }
        .layout-thermal-a6 .pl-info-title {
            border-bottom: 1px solid #000000;
            margin-bottom: 3px;
            padding-bottom: 2px;
        }
        .layout-thermal-a6 .pl-customer-name {
            font-size: 9.5pt;
            font-weight: 900;
        }
        .layout-thermal-a6 .pl-status-pill {
            background: #ffffff !important;
            border: 1.5px solid #000000 !important;
            color: #000000 !important;
            border-radius: 0;
        }
        .layout-thermal-a6 .pl-items-table th {
            background: #ffffff !important;
            color: #000000 !important;
            border: 1px solid #000000;
            border-bottom: 2px solid #000000;
            font-size: 7pt;
            padding: 3.5px 4px;
        }
        .layout-thermal-a6 .pl-items-table td {
            background: #ffffff !important;
            color: #000000 !important;
            border: 1px solid #000000;
            font-size: 7.6pt;
            padding: 4px 4px;
        }
        .layout-thermal-a6 .pl-items-table tbody tr:nth-child(even) {
            background: #ffffff !important;
        }
        .layout-thermal-a6 .check-box {
            border: 1.5px solid #000000;
            border-radius: 0;
            width: 10px;
            height: 10px;
        }
        .layout-thermal-a6 .item-qty {
            font-size: 9.2pt;
            font-weight: 900;
        }
        .layout-thermal-a6 .item-gift-badge {
            background: #ffffff !important;
            color: #000000 !important;
            border: 1px solid #000000;
            border-radius: 0;
        }
        .layout-thermal-a6 .pl-summary-table {
            width: 100%;
            min-width: 0;
        }
        .layout-thermal-a6 .pl-summary-table td {
            border-bottom: 1px solid #000000;
            color: #000000 !important;
            font-size: 7.8pt;
            padding: 3px 4px;
        }
        .layout-thermal-a6 .pl-summary-table tr.grand td {
            background: #ffffff !important;
            color: #000000 !important;
            border-top: 2px solid #000000;
            border-bottom: 2px solid #000000;
            font-size: 9pt;
        }
        .layout-thermal-a6 .pl-notes-box {
            background: #ffffff !important;
            color: #000000 !important;
            border: 1.5px solid #000000;
            border-radius: 0;
            padding: 4px 6px;
        }
        .layout-thermal-a6 .pl-footer {
            border-top: 1px solid #000000;
            margin-top: 7px;
            padding-top: 4px;
        }

        /* ═══════════════════════════════════════════
           PRINT MEDIA RULES
        ═══════════════════════════════════════════ */
        @media print {
            .no-print {
                display: none !important;
            }

            html,
            body {
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-stage {
                display: block !important;
                width: 100% !important;
            }

            #print-sheet {
                box-shadow: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
                max-width: none !important;
            }

            /* Backward compatible: tanpa PDF Everpro sembunyikan panel label & garis potong */
            .no-everpro #everpro-panel,
            .no-everpro .cut-divider {
                display: none !important;
            }

            .no-everpro.layout-a4-horizontal #print-sheet,
            .no-everpro.layout-a4-vertical #print-sheet {
                display: block !important;
                width: 100% !important;
                min-height: 0 !important;
                padding: 0 !important;
            }

            /* A4 Horizontal + PDF Everpro */
            .has-everpro.layout-a4-horizontal #print-sheet {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr) !important;
                align-items: start !important;
                width: 100% !important;
                min-height: 0 !important;
                padding: 0 !important;
            }
            .has-everpro.layout-a4-horizontal #everpro-panel {
                display: flex !important;
                align-items: flex-start !important;
                justify-content: center !important;
                padding-right: 3mm !important;
            }
            .has-everpro.layout-a4-horizontal #everpro-label-img {
                max-width: 100% !important;
                max-height: 192mm !important;
                width: auto !important;
                height: auto !important;
            }

            /* A4 Vertikal + PDF Everpro */
            .has-everpro.layout-a4-vertical #print-sheet {
                display: flex !important;
                flex-direction: column !important;
                width: 100% !important;
                min-height: 0 !important;
                padding: 0 !important;
            }
            .has-everpro.layout-a4-vertical #everpro-panel {
                display: flex !important;
                justify-content: center !important;
                padding-bottom: 3mm !important;
            }
            .has-everpro.layout-a4-vertical #everpro-label-img {
                max-width: 100% !important;
                max-height: 132mm !important;
                width: auto !important;
                height: auto !important;
            }

            /* Thermal A6 (100x150 mm) */
            .layout-thermal-a6 #print-sheet {
                display: block !important;
                width: 100mm !important;
                gap: 0 !important;
                padding: 0 !important;
            }
            .layout-thermal-a6 .everpro-panel,
            .layout-thermal-a6 .packing-list-panel {
                box-shadow: none !important;
                border-radius: 0 !important;
                margin: 0 !important;
            }
            .has-everpro.layout-thermal-a6 #everpro-panel {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                width: 100mm !important;
                height: 148mm !important;
                padding: 1mm !important;
                overflow: hidden !important;
                page-break-after: always !important;
                break-after: page !important;
            }
            .has-everpro.layout-thermal-a6 #everpro-label-img {
                max-width: 98mm !important;
                max-height: 146mm !important;
                width: auto !important;
                height: auto !important;
            }
            .layout-thermal-a6 #packing-list-panel {
                width: 100mm !important;
                min-height: 0 !important;
                padding: 3.5mm !important;
                page-break-inside: auto;
            }
            .pl-items-table tr {
                page-break-inside: avoid;
                break-inside: avoid;
            }
        }

        /* Screen responsiveness */
        @media screen and (max-width: 820px) {
            body { padding: 8px 8px 36px; }
            .layout-a4-horizontal.has-everpro #print-sheet {
                grid-template-columns: 1fr;
                gap: 14px;
            }
            .layout-a4-horizontal.has-everpro .cut-divider {
                border-left: none;
                border-top: 1px dashed #64748b;
                margin: 0;
                height: 1px;
                width: 100%;
            }
            .layout-a4-horizontal.has-everpro .everpro-panel {
                padding-right: 0;
            }
            .pl-info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
@php
    $opts = array_merge([
        'show_shop_name'        => true,
        'show_shop_address'     => true,
        'show_shop_phone'       => true,
        'show_prices'           => true,
        'show_product_names'    => true,
        'show_customer_phone'   => true,
        'show_customer_address' => true,
        'sender_name'           => '',
        'sender_phone'          => '',
    ], is_array($options ?? null) ? $options : []);

    $hasCustomSender = $opts['sender_name'] !== '' || $opts['sender_phone'] !== '';
    $isResellerMode = !$opts['show_shop_name'] && !$opts['show_shop_address'] && !$opts['show_shop_phone'] && !$opts['show_prices'];
    $pdfDiscount = (int) ($order->coupon_discount ?? 0) + (int) ($order->referral_discount ?? 0);

    $payStatusClass = $order->payment_status === 'paid'
        ? 'is-paid'
        : ($order->payment_status === 'pending' ? 'is-pending' : 'is-failed');
    $payStatusLabel = $order->payment_status === 'paid'
        ? 'LUNAS'
        : ($order->payment_status === 'pending' ? 'PENDING' : strtoupper($order->payment_status));

    $totalQtyCount = 0;
    foreach ($order->orderItems as $it) {
        $unit = $it->product->price_unit ?? 'pcs';
        $totalQtyCount += ($unit === 'gram') ? 1 : (float) $it->qty;
    }

    $basePdfParams = [
        'show_shop_name'        => $opts['show_shop_name'] ? '1' : '0',
        'show_shop_address'     => $opts['show_shop_address'] ? '1' : '0',
        'show_shop_phone'       => $opts['show_shop_phone'] ? '1' : '0',
        'show_prices'           => $opts['show_prices'] ? '1' : '0',
        'show_product_names'    => $opts['show_product_names'] ? '1' : '0',
        'show_customer_phone'   => $opts['show_customer_phone'] ? '1' : '0',
        'show_customer_address' => $opts['show_customer_address'] ? '1' : '0',
    ];
    if ($opts['sender_name'] !== '') $basePdfParams['sender_name'] = $opts['sender_name'];
    if ($opts['sender_phone'] !== '') $basePdfParams['sender_phone'] = $opts['sender_phone'];
@endphp
<body>

    {{-- ═══════════════════════════════════════════
         TOOLBAR ADMIN (Tersembunyi saat cetak)
    ═══════════════════════════════════════════ --}}
    <header class="print-toolbar no-print" id="print-toolbar">
        <div class="tb-row">
            <div class="tb-left">
                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-back">
                    &larr; Kembali
                </a>
                <div class="tb-order-meta">
                    <span class="tb-code">{{ $order->order_code }}</span>
                    @if($isResellerMode || $hasCustomSender)
                        <span class="tb-badge-reseller">Mode Reseller / Dropship</span>
                    @endif
                </div>
            </div>
            <div class="tb-right">
                <a id="btn-download-dompdf"
                   href="{{ route('admin.orders.receipt-pdf', $order) . '?' . http_build_query($basePdfParams) }}"
                   target="_blank"
                   rel="noopener"
                   class="btn btn-pdf-dl">
                    Unduh PDF (DomPDF)
                </a>
                <button type="button" id="btn-print-now" class="btn btn-primary" onclick="window.print()">
                    Cetak Sekarang
                </button>
            </div>
        </div>

        <div class="tb-controls-bar">
            <div class="tb-left">
                <label for="everpro-pdf-input" class="btn btn-upload" id="btn-upload-label">
                    Upload PDF Resi Everpro
                </label>
                <input type="file" id="everpro-pdf-input" accept="application/pdf,.pdf" hidden>

                <button type="button" id="btn-remove-everpro" class="btn btn-danger-soft btn-sm" style="display:none;">
                    Hapus PDF
                </button>

                <div class="page-pager" id="pdf-pager" style="display:none;">
                    <button type="button" id="btn-pdf-prev" class="btn btn-sm">&lsaquo;</button>
                    <span class="page-pager-label" id="pdf-page-indicator">Hal 1 / 1</span>
                    <button type="button" id="btn-pdf-next" class="btn btn-sm">&rsaquo;</button>
                </div>

                <span class="everpro-status-wrap" id="everpro-status">
                    Belum ada PDF Everpro (opsional)
                </span>
            </div>

            <div class="tb-right">
                <div class="layout-switcher" role="group" aria-label="Pilih mode layout cetak">
                    <button type="button"
                            class="layout-btn {{ $defaultLayout === 'a4-horizontal' ? 'active' : '' }}"
                            data-layout="a4-horizontal">
                        A4 Horizontal (Kiri–Kanan)
                    </button>
                    <button type="button"
                            class="layout-btn {{ $defaultLayout === 'a4-vertical' ? 'active' : '' }}"
                            data-layout="a4-vertical">
                        A4 Vertikal (Atas–Bawah)
                    </button>
                    <button type="button"
                            class="layout-btn {{ $defaultLayout === 'thermal-a6' ? 'active' : '' }}"
                            data-layout="thermal-a6">
                        Thermal A6 (2 Lembar)
                    </button>
                </div>

                <label class="tb-toggle" for="toggle-show-prices">
                    <input type="checkbox" id="toggle-show-prices" {{ $opts['show_prices'] ? 'checked' : '' }}>
                    <span>Harga</span>
                </label>

                <label class="tb-toggle" for="toggle-show-products">
                    <input type="checkbox" id="toggle-show-products" {{ $opts['show_product_names'] ? 'checked' : '' }}>
                    <span>Nama Produk</span>
                </label>

                <label class="tb-toggle" for="toggle-show-address">
                    <input type="checkbox" id="toggle-show-address" {{ $opts['show_customer_address'] ? 'checked' : '' }}>
                    <span>Alamat</span>
                </label>
            </div>
        </div>

        <div class="tb-hint" id="tb-layout-hint">
            <strong id="tb-hint-title">Mode A4 Horizontal:</strong>
            <span id="tb-hint-text">Label Everpro di sisi kiri dan Packing List toko di sisi kanan pada 1 lembar A4 Landscape.</span>
        </div>
    </header>

    {{-- ═══════════════════════════════════════════
         AREA PRATINJAU & CETAK
    ═══════════════════════════════════════════ --}}
    <main id="print-root" class="layout-{{ $defaultLayout }} no-everpro {{ $opts['show_prices'] ? '' : 'hide-prices' }} {{ $opts['show_product_names'] ? '' : 'hide-product-names' }} {{ $opts['show_customer_address'] ? '' : 'hide-customer-address' }}">
        <div class="print-stage">
            <div id="print-sheet">

                {{-- PANEL 1: Label Asli Everpro (Render Client-Side via PDF.js scale:3) --}}
                <section id="everpro-panel" class="everpro-panel no-print" aria-label="Label Resi Everpro">
                    <label for="everpro-pdf-input" id="everpro-dropzone" class="everpro-dropzone no-print">
                        <span class="everpro-dropzone-icon" aria-hidden="true">
                            <svg width="22" height="22" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" />
                            </svg>
                        </span>
                        <span class="everpro-dropzone-title">Upload atau Seret PDF Resi Everpro</span>
                        <span class="everpro-dropzone-desc">
                            File diproses lokal di browser (tidak disimpan di server) dengan ketajaman tinggi agar barcode &amp; QR code terbaca scanner. Kosongkan jika hanya ingin mencetak Packing List toko.
                        </span>
                    </label>
                    <img id="everpro-label-img" alt="Label Resi Everpro" class="everpro-img" style="display:none;">
                </section>

                {{-- Garis Potong (Hanya tampil pada mode A4 Horizontal/Vertikal saat PDF Everpro dimuat) --}}
                <div class="cut-divider" aria-hidden="true">
                    <span class="cut-divider-label">potong di sini</span>
                </div>

                {{-- PANEL 2: Packing List / Resi Toko --}}
                <section id="packing-list-panel" class="packing-list-panel" aria-label="Packing List Toko">
                    <div class="pl-header">
                        <div>
                            @if($hasCustomSender)
                                <div class="pl-sender-kicker">Pengirim</div>
                                @if($opts['sender_name'] !== '')
                                    <div class="pl-shop-name">{{ $opts['sender_name'] }}</div>
                                @endif
                                @if($opts['sender_phone'] !== '')
                                    <div class="pl-shop-sub">{{ $opts['sender_phone'] }}</div>
                                @endif
                            @endif

                            @if($opts['show_shop_name'])
                                <div class="pl-shop-name">{{ $profile['name'] }}</div>
                            @endif
                            @if($opts['show_shop_address'] && !empty($profile['address']))
                                <div class="pl-shop-sub">{{ $profile['address'] }}</div>
                            @endif
                            @if($opts['show_shop_phone'] && !empty($profile['contact_line']))
                                <div class="pl-shop-sub">{{ $profile['contact_line'] }}</div>
                            @endif
                        </div>

                        <div class="pl-doc-meta">
                            <span class="pl-doc-tag">Packing List</span>
                            <div class="pl-order-code">{{ $order->order_code }}</div>
                            <div class="pl-order-date">{{ $order->created_at->format('d M Y, H:i') }} WIB</div>
                        </div>
                    </div>

                    <div class="pl-info-grid">
                        <div class="pl-info-box">
                            <div class="pl-info-title">Penerima</div>
                            <div class="pl-customer-name">{{ $order->customer_name }}</div>
                            @if($opts['show_customer_phone'])
                                <div class="pl-info-line"><strong>HP/WA:</strong> {{ $order->customer_phone }}</div>
                            @endif
                            <div class="customer-address-block">
                                <div class="pl-info-line"><strong>Alamat:</strong> {{ $order->shipping_address ?: '-' }}</div>
                                @if($order->destination_city_name)
                                    <div class="pl-info-line"><strong>Tujuan:</strong> {{ $order->destination_city_name }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="pl-info-box">
                            <div class="pl-info-title">Status Pesanan</div>
                            <div class="pl-info-line">
                                <strong>Bayar:</strong>
                                <span class="pl-status-pill {{ $payStatusClass }}">{{ $payStatusLabel }}</span>
                            </div>
                            <div class="pl-info-line">
                                <strong>Status:</strong> {{ strtoupper($order->status) }}
                            </div>
                            <div class="pl-info-line product-list-block">
                                <strong>Jumlah SKU:</strong> {{ $order->orderItems->count() }} item
                            </div>
                        </div>
                    </div>

                    <table class="pl-items-table product-list-block">
                        <thead>
                            <tr>
                                <th class="center" style="width: 22px;">&#10003;</th>
                                <th class="center" style="width: 24px;">No</th>
                                <th>Produk &amp; SKU</th>
                                <th class="center" style="width: 60px;">Qty</th>
                                <th class="num price-col" style="width: 72px;">Harga</th>
                                <th class="num price-col" style="width: 80px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $i => $item)
                                @php
                                    $unit = $item->product->price_unit ?? 'pcs';
                                    $qtyText = $unit === 'gram'
                                        ? ($item->qty >= 1000 ? ($item->qty / 1000) . ' kg' : $item->qty . ' g')
                                        : ($item->qty . ' ' . $unit);
                                    $isFreeGift = (int) $item->price === 0;
                                @endphp
                                <tr>
                                    <td class="center"><span class="check-box"></span></td>
                                    <td class="center">{{ $i + 1 }}</td>
                                    <td>
                                        <span class="item-name">{{ $item->product->name ?? 'Produk #' . $item->product_id }}</span>
                                        @if(!empty($item->product->sku))
                                            <span class="item-sku">SKU: {{ $item->product->sku }}</span>
                                        @endif
                                        @if($isFreeGift)
                                            <span class="item-gift-badge">GRATIS PROMO</span>
                                        @endif
                                    </td>
                                    <td class="center"><span class="item-qty">{{ $qtyText }}</span></td>
                                    <td class="num price-col">
                                        {{ $isFreeGift ? 'Rp 0' : 'Rp ' . number_format($item->price, 0, ',', '.') }}
                                    </td>
                                    <td class="num price-col">
                                        <strong>{{ $isFreeGift ? 'Rp 0' : 'Rp ' . number_format($item->subtotal, 0, ',', '.') }}</strong>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="pl-total-items-bar product-list-block">
                        <span>Total: {{ $order->orderItems->count() }} jenis produk</span>
                        <span>Diperiksa: ____________</span>
                    </div>

                    <table class="pl-summary-table price-summary">
                        <tr>
                            <td>Subtotal Barang</td>
                            <td class="val">Rp {{ number_format($order->subtotal_amount, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td>Ongkos Kirim</td>
                            <td class="val">
                                {{ $order->shipping_cost > 0 ? 'Rp ' . number_format($order->shipping_cost, 0, ',', '.') : 'Konfirmasi Admin' }}
                            </td>
                        </tr>
                        @if($pdfDiscount > 0)
                            <tr>
                                <td>Diskon</td>
                                <td class="val" style="color:#be123c;">- Rp {{ number_format($pdfDiscount, 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        <tr class="grand">
                            <td>Total</td>
                            <td class="val">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        </tr>
                    </table>

                    @if(!empty($order->shipping_notes))
                        <div class="pl-notes-box">
                            <strong>Catatan Pembeli:</strong> {{ $order->shipping_notes }}
                        </div>
                    @endif

                    <div class="pl-footer">
                        @if($opts['sender_name'] !== '')
                            Pengirim: {{ $opts['sender_name'] }} &mdash; Dicetak {{ now()->format('d/m/Y H:i') }} WIB.
                        @elseif($opts['show_shop_name'])
                            {{ $profile['name'] }} &mdash; Dicetak {{ now()->format('d/m/Y H:i') }} WIB.
                        @else
                            Dicetak {{ now()->format('d/m/Y H:i') }} WIB.
                        @endif
                    </div>
                </section>

            </div>
        </div>
    </main>

    <script>
        (function () {
            const LAYOUT_STORAGE_KEY = 'pk_receipt_print_layout';
            const VALID_LAYOUTS = ['a4-horizontal', 'a4-vertical', 'thermal-a6'];
            const PDF_RENDER_SCALE = 3; // Resolusi tinggi (~216-300 DPI) agar barcode & QR tetap tajam

            const initialConfig = {
                defaultLayout: @js($defaultLayout),
                hasExplicitLayout: @js($hasExplicitLayout),
                basePdfUrl: @js(route('admin.orders.receipt-pdf', $order)),
                basePdfParams: @js($basePdfParams),
            };

            const rootEl = document.getElementById('print-root');
            const dynamicPageStyleEl = document.getElementById('dynamic-print-page');
            const everproPanel = document.getElementById('everpro-panel');
            const everproDropzone = document.getElementById('everpro-dropzone');
            const everproImg = document.getElementById('everpro-label-img');
            const fileInput = document.getElementById('everpro-pdf-input');
            const uploadLabel = document.getElementById('btn-upload-label');
            const removeBtn = document.getElementById('btn-remove-everpro');
            const statusEl = document.getElementById('everpro-status');
            const pagerEl = document.getElementById('pdf-pager');
            const prevPageBtn = document.getElementById('btn-pdf-prev');
            const nextPageBtn = document.getElementById('btn-pdf-next');
            const pageIndicator = document.getElementById('pdf-page-indicator');
            const priceToggle = document.getElementById('toggle-show-prices');
            const productsToggle = document.getElementById('toggle-show-products');
            const addressToggle = document.getElementById('toggle-show-address');
            const domPdfLink = document.getElementById('btn-download-dompdf');
            const hintTitle = document.getElementById('tb-hint-title');
            const hintText = document.getElementById('tb-hint-text');

            let currentLayout = initialConfig.defaultLayout;
            let hasEverproPdf = false;
            let loadedPdfDoc = null;
            let currentPdfPage = 1;
            let totalPdfPages = 1;
            let currentFileName = '';

            // Pulihkan pilihan layout terakhir jika tidak dipaksa lewat URL ?layout=...
            if (!initialConfig.hasExplicitLayout) {
                try {
                    const saved = localStorage.getItem(LAYOUT_STORAGE_KEY);
                    if (saved && VALID_LAYOUTS.includes(saved)) {
                        currentLayout = saved;
                    }
                } catch (e) {}
            }

            if (typeof pdfjsLib !== 'undefined' && pdfjsLib.GlobalWorkerOptions) {
                pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
            }

            function buildDynamicPageCss(layout, hasPdf) {
                if (layout === 'thermal-a6') {
                    return '@page { size: 100mm 150mm; margin: 0; }';
                }
                if (!hasPdf) {
                    return '@page { size: A4 portrait; margin: 12mm; }';
                }
                if (layout === 'a4-horizontal') {
                    return '@page { size: A4 landscape; margin: 7mm; }';
                }
                return '@page { size: A4 portrait; margin: 7mm; }';
            }

            function updateHint() {
                if (currentLayout === 'a4-horizontal') {
                    hintTitle.textContent = 'Mode A4 Horizontal (Kiri–Kanan):';
                    hintText.textContent = hasEverproPdf
                        ? 'Label Everpro di sisi kiri & Packing List toko di sisi kanan pada 1 lembar A4 Landscape. Pastikan orientasi printer Landscape.'
                        : 'Belum ada PDF Everpro — saat dicetak akan keluar 1 lembar A4 Portrait Packing List penuh.';
                } else if (currentLayout === 'a4-vertical') {
                    hintTitle.textContent = 'Mode A4 Vertikal (Atas–Bawah):';
                    hintText.textContent = hasEverproPdf
                        ? 'Label Everpro di atas & Packing List toko di bawah dengan garis potong horizontal pada 1 lembar A4 Portrait.'
                        : 'Belum ada PDF Everpro — saat dicetak akan keluar 1 lembar A4 Portrait Packing List penuh.';
                } else {
                    hintTitle.textContent = 'Mode Thermal A6 (100×150 mm):';
                    hintText.textContent = hasEverproPdf
                        ? 'Lembar 1 khusus label asli Everpro utuh, Lembar 2 khusus Packing List kontras hitam-putih. Setel ukuran kertas printer ke 100×150 mm & margin None.'
                        : 'Belum ada PDF Everpro — saat dicetak hanya keluar 1 lembar Thermal A6 Packing List (tanpa halaman kosong).';
                }
            }

            function applyLayout(layout, savePref) {
                if (!VALID_LAYOUTS.includes(layout)) layout = 'a4-horizontal';
                currentLayout = layout;

                VALID_LAYOUTS.forEach(l => rootEl.classList.remove('layout-' + l));
                rootEl.classList.add('layout-' + layout);

                document.querySelectorAll('.layout-btn').forEach(btn => {
                    btn.classList.toggle('active', btn.getAttribute('data-layout') === layout);
                });

                dynamicPageStyleEl.textContent = buildDynamicPageCss(currentLayout, hasEverproPdf);
                updateHint();

                if (savePref) {
                    try { localStorage.setItem(LAYOUT_STORAGE_KEY, layout); } catch (e) {}
                }
            }

            function setStatus(text, type) {
                statusEl.textContent = text;
                statusEl.classList.remove('is-ready', 'is-error');
                if (type === 'ready') statusEl.classList.add('is-ready');
                if (type === 'error') statusEl.classList.add('is-error');
            }

            function syncEverproState(loaded) {
                hasEverproPdf = loaded;
                rootEl.classList.toggle('has-everpro', loaded);
                rootEl.classList.toggle('no-everpro', !loaded);
                everproPanel.classList.toggle('no-print', !loaded);
                everproDropzone.style.display = loaded ? 'none' : 'flex';
                everproImg.style.display = loaded ? 'block' : 'none';
                removeBtn.style.display = loaded ? 'inline-flex' : 'none';
                uploadLabel.textContent = loaded ? 'Ganti PDF Everpro' : 'Upload PDF Resi Everpro';
                pagerEl.style.display = (loaded && totalPdfPages > 1) ? 'inline-flex' : 'none';
                dynamicPageStyleEl.textContent = buildDynamicPageCss(currentLayout, hasEverproPdf);
                updateHint();
            }

            async function renderPdfPage(pageNum) {
                if (!loadedPdfDoc) return;
                const safePage = Math.max(1, Math.min(totalPdfPages, pageNum));
                currentPdfPage = safePage;
                pageIndicator.textContent = 'Hal ' + currentPdfPage + ' / ' + totalPdfPages;
                prevPageBtn.disabled = currentPdfPage <= 1;
                nextPageBtn.disabled = currentPdfPage >= totalPdfPages;

                setStatus('Merender ' + currentFileName + ' (Hal ' + currentPdfPage + ')...', '');
                const page = await loadedPdfDoc.getPage(currentPdfPage);
                const viewport = page.getViewport({ scale: PDF_RENDER_SCALE });

                const canvas = document.createElement('canvas');
                const ctx = canvas.getContext('2d');
                canvas.width = Math.floor(viewport.width);
                canvas.height = Math.floor(viewport.height);

                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, canvas.width, canvas.height);

                await page.render({ canvasContext: ctx, viewport: viewport }).promise;
                everproImg.src = canvas.toDataURL('image/png');
                syncEverproState(true);
                setStatus('Siap cetak: ' + currentFileName + ' (scale ' + PDF_RENDER_SCALE + 'x)', 'ready');
            }

            /**
             * Fungsi modular untuk merender PDF Everpro dari ArrayBuffer.
             * Mudah diperluas jika di masa depan file PDF juga disimpan di server.
             */
            async function renderPdfFromArrayBuffer(arrayBuffer, fileName) {
                if (typeof pdfjsLib === 'undefined') {
                    setStatus('PDF.js gagal dimuat (cek koneksi internet). Cetak Packing List tetap tersedia.', 'error');
                    return;
                }
                currentFileName = fileName || 'resi-everpro.pdf';
                setStatus('Membaca ' + currentFileName + '...', '');

                try {
                    const loadingTask = pdfjsLib.getDocument({ data: arrayBuffer });
                    loadedPdfDoc = await loadingTask.promise;
                    totalPdfPages = loadedPdfDoc.numPages || 1;
                    currentPdfPage = 1;
                    await renderPdfPage(1);
                } catch (err) {
                    loadedPdfDoc = null;
                    totalPdfPages = 1;
                    everproImg.removeAttribute('src');
                    syncEverproState(false);
                    setStatus('File PDF tidak valid atau gagal dirender: ' + (err && err.message ? err.message : 'Error'), 'error');
                }
            }

            function handleFile(file) {
                if (!file) return;
                const isPdf = file.type === 'application/pdf' || /\.pdf$/i.test(file.name || '');
                if (!isPdf) {
                    setStatus('Pilih file berformat .pdf dari dashboard Everpro.', 'error');
                    return;
                }
                const reader = new FileReader();
                reader.onload = function (ev) {
                    if (ev.target && ev.target.result) {
                        renderPdfFromArrayBuffer(new Uint8Array(ev.target.result), file.name);
                    }
                };
                reader.onerror = function () {
                    setStatus('Gagal membaca file lokal di browser.', 'error');
                };
                reader.readAsArrayBuffer(file);
            }

            function clearEverproPdf() {
                loadedPdfDoc = null;
                totalPdfPages = 1;
                currentPdfPage = 1;
                currentFileName = '';
                fileInput.value = '';
                everproImg.removeAttribute('src');
                syncEverproState(false);
                setStatus('Belum ada PDF Everpro (opsional)', '');
            }

            function syncDomPdfLink() {
                const params = new URLSearchParams(initialConfig.basePdfParams);
                params.set('show_prices', priceToggle.checked ? '1' : '0');
                params.set('show_product_names', productsToggle.checked ? '1' : '0');
                params.set('show_customer_address', addressToggle.checked ? '1' : '0');
                domPdfLink.href = initialConfig.basePdfUrl + '?' + params.toString();
            }

            // Events
            fileInput.addEventListener('change', function (e) {
                handleFile(e.target.files && e.target.files[0]);
            });

            removeBtn.addEventListener('click', clearEverproPdf);

            prevPageBtn.addEventListener('click', function () {
                if (currentPdfPage > 1) renderPdfPage(currentPdfPage - 1);
            });

            nextPageBtn.addEventListener('click', function () {
                if (currentPdfPage < totalPdfPages) renderPdfPage(currentPdfPage + 1);
            });

            document.querySelectorAll('.layout-btn').forEach(btn => {
                btn.addEventListener('click', function () {
                    applyLayout(this.getAttribute('data-layout'), true);
                });
            });

            priceToggle.addEventListener('change', function () {
                rootEl.classList.toggle('hide-prices', !this.checked);
                syncDomPdfLink();
            });

            productsToggle.addEventListener('change', function () {
                rootEl.classList.toggle('hide-product-names', !this.checked);
                syncDomPdfLink();
            });

            addressToggle.addEventListener('change', function () {
                rootEl.classList.toggle('hide-customer-address', !this.checked);
                syncDomPdfLink();
            });

            // Drag & Drop pada dropzone
            ['dragenter', 'dragover'].forEach(evName => {
                everproDropzone.addEventListener(evName, function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    everproDropzone.classList.add('is-dragover');
                });
            });
            ['dragleave', 'drop'].forEach(evName => {
                everproDropzone.addEventListener(evName, function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    everproDropzone.classList.remove('is-dragover');
                });
            });
            everproDropzone.addEventListener('drop', function (e) {
                const dt = e.dataTransfer;
                if (dt && dt.files && dt.files[0]) {
                    handleFile(dt.files[0]);
                }
            });

            // Init
            applyLayout(currentLayout, false);
            syncDomPdfLink();

            // Expose helper untuk pengujian otomatis & ekstensi masa depan
            window.__everproPrint = {
                buildDynamicPageCss,
                applyLayout,
                syncEverproState,
                renderPdfFromArrayBuffer,
                clearEverproPdf,
                getState: () => ({ currentLayout, hasEverproPdf, currentPdfPage, totalPdfPages }),
            };
        })();
    </script>
</body>
</html>
