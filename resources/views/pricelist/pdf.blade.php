<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        @page { margin: 13mm 14mm 15mm 14mm; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 8.8pt;
            color: #1f2937;
            line-height: 1.38;
            margin: 0;
        }
        .header-wrap {
            border-bottom: 2.5px solid #065f46;
            padding-bottom: 10px;
            margin-bottom: 12px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .shop-name {
            font-size: 14.5pt;
            font-weight: bold;
            color: #022c22;
            margin: 0 0 2px 0;
        }
        .shop-meta {
            font-size: 7.8pt;
            color: #475569;
            margin: 1px 0;
        }
        .doc-right {
            text-align: right;
            vertical-align: top;
            width: 44%;
        }
        .doc-badge {
            display: inline-block;
            background: #065f46;
            color: #ffffff;
            font-size: 7.2pt;
            font-weight: bold;
            padding: 3px 9px;
            border-radius: 3px;
            letter-spacing: 0.4px;
            margin-bottom: 4px;
        }
        .doc-title {
            font-size: 11.2pt;
            font-weight: bold;
            color: #065f46;
            margin: 2px 0;
        }
        .doc-meta {
            font-size: 7.8pt;
            color: #64748b;
            margin: 1px 0;
        }
        .cat-block {
            margin-bottom: 12px;
        }
        .price-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 0;
        }
        .price-table thead {
            display: table-header-group;
        }
        .cat-banner td {
            background: #065f46;
            color: #ffffff;
            font-weight: bold;
            font-size: 9pt;
            padding: 5px 9px;
            border: 1px solid #065f46;
        }
        .cat-count {
            font-size: 7.5pt;
            font-weight: normal;
            color: #d1fae5;
        }
        .price-table th {
            background: #ecfdf5;
            color: #065f46;
            font-size: 7.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 5px 8px;
            border: 1px solid #cbd5e1;
            text-align: left;
        }
        .price-table th.center,
        .price-table td.center {
            text-align: center;
        }
        .price-table th.right,
        .price-table td.right {
            text-align: right;
        }
        .price-table tr {
            page-break-inside: avoid;
        }
        .price-table td {
            padding: 5.5px 8px;
            border: 1px solid #e2e8f0;
            vertical-align: middle;
            font-size: 8.4pt;
        }
        .price-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }
        .prod-name {
            font-weight: bold;
            color: #0f172a;
        }
        .prod-sku {
            font-size: 7pt;
            color: #64748b;
            margin-top: 1px;
        }
        .price-main {
            font-weight: bold;
            color: #065f46;
            font-size: 9pt;
            white-space: nowrap;
        }
        .price-sub {
            font-size: 7pt;
            color: #475569;
            margin-top: 1px;
            white-space: nowrap;
        }
        .status-ready {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            font-size: 7pt;
            font-weight: bold;
            padding: 2px 7px;
            border-radius: 3px;
        }
        .status-out {
            display: inline-block;
            background: #fee2e2;
            color: #991b1b;
            font-size: 7pt;
            font-weight: bold;
            padding: 2px 7px;
            border-radius: 3px;
        }
        .notes-box {
            margin-top: 12px;
            padding: 8px 11px;
            background: #fffbeb;
            border: 1px dashed #d97706;
            font-size: 8pt;
            color: #78350f;
            page-break-inside: avoid;
        }
        .footer-box {
            margin-top: 14px;
            padding-top: 7px;
            border-top: 1px solid #cbd5e1;
            font-size: 7.4pt;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header-wrap">
        <table class="header-table">
            <tr>
                <td style="vertical-align: top;">
                    <p class="shop-name">{{ $profile['name'] }}</p>
                    @if(!empty($profile['address']))
                        <p class="shop-meta">{{ $profile['address'] }}</p>
                    @endif
                    @if(!empty($profile['contact_line']))
                        <p class="shop-meta">{{ $profile['contact_line'] }}</p>
                    @endif
                </td>
                <td class="doc-right">
                    <span class="doc-badge">DAFTAR HARGA RESMI</span>
                    <div class="doc-title">{{ $title }}</div>
                    <div class="doc-meta">Diperbarui: {{ $printedAt }} &bull; {{ $totalProducts }} Produk</div>
                </td>
            </tr>
        </table>
    </div>

    @foreach($grouped as $categoryName => $items)
        <div class="cat-block">
            <table class="price-table">
                <thead>
                    <tr class="cat-banner">
                        <td colspan="{{ $showStock ? 5 : 4 }}">
                            {{ $categoryName }}
                            <span class="cat-count">({{ count($items) }} produk)</span>
                        </td>
                    </tr>
                    <tr>
                        <th class="center" style="width: 30px;">No</th>
                        <th>Nama Produk</th>
                        @if($showStock)
                            <th class="center" style="width: 64px;">Status</th>
                        @endif
                        <th class="center" style="width: 62px;">Satuan</th>
                        <th class="right" style="width: 148px;">Harga Ecer</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $idx => $p)
                        <tr>
                            <td class="center">{{ $idx + 1 }}</td>
                            <td>
                                <span class="prod-name">{{ $p['name'] }}</span>
                                @if(!empty($p['sku']))
                                    <div class="prod-sku">SKU: {{ $p['sku'] }}</div>
                                @endif
                            </td>
                            @if($showStock)
                                <td class="center">
                                    @if(!empty($p['is_ready']))
                                        <span class="status-ready">Ready</span>
                                    @else
                                        <span class="status-out">Habis</span>
                                    @endif
                                </td>
                            @endif
                            <td class="center">{{ $p['display_unit'] }}</td>
                            <td class="right">
                                <div class="price-main">Rp {{ number_format((int) $p['display_price'], 0, ',', '.') }}</div>
                                @if(!empty($p['gram_breakdown']))
                                    <div class="price-sub">
                                        250g: Rp {{ number_format((int) $p['gram_breakdown']['p250'], 0, ',', '.') }}
                                        &middot;
                                        1kg: Rp {{ number_format((int) $p['gram_breakdown']['p1000'], 0, ',', '.') }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endforeach

    @if(!empty($notes))
        <div class="notes-box">
            <strong>Catatan:</strong> {{ $notes }}
        </div>
    @endif

    <div class="footer-box">
        Daftar harga online terbaru: {{ $publicUrl }}<br>
        Dicetak oleh {{ $profile['name'] }} pada {{ now()->format('d/m/Y H:i') }} WIB.
    </div>
</body>
</html>
