<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Penawaran Paket Sesuai Budget — {{ $shopProfile['name'] }}</title>
    <style>
        @page { margin: 14mm 14mm 16mm 14mm; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9pt;
            color: #1f2937;
            line-height: 1.4;
        }
        .divider {
            border: none;
            border-top: 2px solid #065f46;
            margin: 6px 0 12px 0;
        }
        .meta-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }
        .meta-box td {
            padding: 6px 10px;
            font-size: 8.5pt;
            vertical-align: top;
        }
        .meta-label {
            color: #065f46;
            font-weight: bold;
            font-size: 7.5pt;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .meta-val {
            color: #111827;
            font-weight: bold;
            font-size: 9.5pt;
            margin-top: 1px;
        }
        .option-card {
            border: 1px solid #d1d5db;
            border-radius: 6px;
            margin-bottom: 14px;
            page-break-inside: avoid;
        }
        .option-head {
            background: #064e3b;
            color: #ffffff;
            padding: 7px 11px;
        }
        .option-head-title {
            font-size: 10pt;
            font-weight: bold;
        }
        .option-head-sub {
            font-size: 7.8pt;
            color: #d1fae5;
            margin-top: 1px;
        }
        table.items {
            width: 100%;
            border-collapse: collapse;
        }
        table.items th {
            background: #f8fafc;
            color: #475569;
            font-size: 7.5pt;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            padding: 6px 8px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
        }
        table.items td {
            padding: 5.5px 8px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 8.4pt;
            vertical-align: middle;
        }
        table.items tr:last-child td {
            border-bottom: none;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .option-foot {
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 7px 10px;
        }
        .foot-table {
            width: 100%;
            border-collapse: collapse;
        }
        .foot-table td {
            padding: 1px 0;
            font-size: 8.5pt;
        }
        .grand-total {
            font-size: 10.5pt;
            font-weight: bold;
            color: #065f46;
        }
        .notes-box {
            margin-top: 10px;
            padding: 8px 10px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            font-size: 8.2pt;
            color: #78350f;
        }
        .footer-note {
            margin-top: 14px;
            padding-top: 8px;
            border-top: 1px dashed #cbd5e1;
            font-size: 7.6pt;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    {!! \App\Models\Setting::renderPdfReportHeader('PENAWARAN PAKET BUDGET', 'Rekomendasi Pilihan Produk Resmi') !!}
    <hr class="divider">

    <table class="meta-box">
        <tr>
            <td style="width: 34%;">
                <div class="meta-label">Kepada / Customer</div>
                <div class="meta-val">{{ $customerName !== '' ? $customerName : 'Pelanggan Yang Terhormat' }}</div>
                @if($customerPhone !== '')
                    <div style="font-size:7.8pt;color:#475569;">WA: {{ $customerPhone }}</div>
                @endif
            </td>
            <td style="width: 33%;">
                <div class="meta-label">Target Budget &amp; Tema</div>
                <div class="meta-val">Rp {{ number_format($budget, 0, ',', '.') }}</div>
                <div style="font-size:7.8pt;color:#065f46;">
                    {{ $occasionLabel }}
                    @if($packageCount > 1)
                        · {{ $packageCount }} Paket (Rp {{ number_format((int) floor($budget / $packageCount), 0, ',', '.') }}/paket)
                    @endif
                </div>
            </td>
            <td style="width: 33%; text-align: right;">
                <div class="meta-label">Tanggal Penawaran</div>
                <div class="meta-val">{{ $generatedAt }}</div>
                <div style="font-size:7.8pt;color:#475569;">Stok: {{ $branchLabel }}</div>
            </td>
        </tr>
    </table>

    @foreach($options as $opt)
        <div class="option-card">
            <div class="option-head">
                <div class="option-head-title">{{ $opt['title'] }}</div>
                @if(!empty($opt['subtitle']))
                    <div class="option-head-sub">{{ $opt['subtitle'] }}</div>
                @endif
            </div>

            <table class="items">
                <thead>
                    <tr>
                        <th style="width: 5%;" class="text-center">No</th>
                        <th style="width: 43%;">Nama Produk</th>
                        <th style="width: 17%;" class="text-center">
                            {{ $packageCount > 1 ? 'Isi / Paket' : 'Qty' }}
                        </th>
                        @if($packageCount > 1)
                            <th style="width: 13%;" class="text-center">Total Qty ({{ $packageCount }} pkt)</th>
                        @endif
                        <th style="width: {{ $packageCount > 1 ? '11%' : '17%' }};" class="text-right">Harga Satuan</th>
                        <th style="width: {{ $packageCount > 1 ? '11%' : '18%' }};" class="text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($opt['items'] as $idx => $it)
                        @php
                            $fmtQty = function ($q, $unit) {
                                if (strtolower($unit) === 'gram') {
                                    if ($q >= 1000) {
                                        $kg = rtrim(rtrim(number_format($q / 1000, 2, ',', '.'), '0'), ',');
                                        return $kg . ' kg (' . number_format($q, 0, ',', '.') . 'g)';
                                    }
                                    return number_format($q, 0, ',', '.') . ' gram';
                                }
                                $clean = fmod($q, 1) == 0 ? number_format($q, 0, ',', '.') : number_format($q, 2, ',', '.');
                                return $clean . ' ' . $unit;
                            };
                        @endphp
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td>
                                <strong>{{ $it['name'] }}</strong>
                                @if(!empty($it['category']))
                                    <span style="font-size:7.2pt;color:#64748b;"> ({{ $it['category'] }})</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $fmtQty($it['qty_per_package'], $it['price_unit']) }}</td>
                            @if($packageCount > 1)
                                <td class="text-center">{{ $fmtQty($it['total_qty'], $it['price_unit']) }}</td>
                            @endif
                            <td class="text-right">Rp {{ number_format($it['unit_price'], 0, ',', '.') }}</td>
                            <td class="text-right"><strong>Rp {{ number_format($it['subtotal_total'], 0, ',', '.') }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="option-foot">
                <table class="foot-table">
                    <tr>
                        <td style="color:#475569;">
                            @if($packageCount > 1)
                                Harga per paket: <strong>Rp {{ number_format($opt['total_per_package'], 0, ',', '.') }}</strong> × {{ $packageCount }} paket
                            @else
                                {{ count($opt['items']) }} jenis produk pilihan
                            @endif
                        </td>
                        <td class="text-right">
                            <span style="color:#475569;">Total Estimasi: </span>
                            <span class="grand-total">Rp {{ number_format($opt['total_all'], 0, ',', '.') }}</span>
                            @if($budget > 0)
                                <span style="font-size:7.8pt;color:{{ $opt['remaining_budget'] >= 0 ? '#059669' : '#b45309' }};">
                                    ({{ $opt['remaining_budget'] >= 0 ? 'Sisa budget Rp ' . number_format($opt['remaining_budget'], 0, ',', '.') : 'Lebih Rp ' . number_format(abs($opt['remaining_budget']), 0, ',', '.') }})
                                </span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    @endforeach

    @if($notes !== '')
        <div class="notes-box">
            <strong>Catatan Tambahan:</strong> {{ $notes }}
        </div>
    @endif

    <div class="footer-note">
        Isi paket di atas bersifat fleksibel dan masih dapat ditukar/disesuaikan dengan selera Anda.
        Harga &amp; ketersediaan stok mengacu pada kondisi saat penawaran dicetak ({{ $generatedAt }}).
        @if(!empty($shopWhatsapp))
            <br>Info &amp; pemesanan WhatsApp: <strong>{{ $shopWhatsapp }}</strong>
        @endif
    </div>
</body>
</html>
