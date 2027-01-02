<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Resi Pesanan {{ $order->order_code }}</title>
    <style>
        @page { margin: 16mm 16mm 14mm 16mm; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10pt;
            color: #1e293b;
            line-height: 1.45;
            margin: 0;
        }
        .header-box {
            border-bottom: 2px solid #065f46;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header-table { width: 100%; border-collapse: collapse; }
        .shop-title { font-size: 15pt; font-weight: bold; color: #022c22; margin: 0; }
        .shop-sub { font-size: 8.5pt; color: #475569; margin: 2px 0 0 0; }
        .resi-label {
            text-align: right;
            vertical-align: top;
        }
        .resi-tag {
            display: inline-block;
            background: #065f46;
            color: #ffffff;
            font-size: 8.5pt;
            font-weight: bold;
            padding: 4px 10px;
            border-radius: 4px;
            letter-spacing: 0.5px;
        }
        .resi-code {
            font-size: 11pt;
            font-weight: bold;
            color: #065f46;
            margin-top: 5px;
        }
        .resi-date { font-size: 8pt; color: #64748b; }

        .info-grid { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .info-box {
            width: 50%;
            vertical-align: top;
            border: 1px solid #cbd5e1;
            padding: 10px 12px;
            background: #f8fafc;
        }
        .info-title {
            font-size: 8pt;
            font-weight: bold;
            text-transform: uppercase;
            color: #065f46;
            letter-spacing: 0.6px;
            margin: 0 0 6px 0;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 4px;
        }
        .info-name { font-size: 11pt; font-weight: bold; color: #0f172a; margin: 0 0 3px 0; }
        .info-text { font-size: 9pt; color: #334155; margin: 2px 0; }

        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .items-table th {
            background: #065f46;
            color: #ffffff;
            font-size: 8.5pt;
            text-align: left;
            padding: 7px 9px;
            border: 1px solid #065f46;
        }
        .items-table th.num, .items-table td.num { text-align: right; }
        .items-table th.center, .items-table td.center { text-align: center; }
        .items-table td {
            font-size: 9pt;
            padding: 7px 9px;
            border: 1px solid #cbd5e1;
            vertical-align: top;
        }
        .items-table tbody tr:nth-child(even) { background: #f8fafc; }

        .summary-table { width: 46%; margin-left: auto; border-collapse: collapse; }
        .summary-table td {
            padding: 5px 8px;
            font-size: 9.5pt;
            border-bottom: 1px solid #e2e8f0;
        }
        .summary-table td.val { text-align: right; font-weight: bold; }
        .summary-table tr.grand td {
            font-size: 11pt;
            font-weight: bold;
            color: #065f46;
            border-top: 2px solid #065f46;
            border-bottom: 2px solid #065f46;
            background: #ecfdf5;
        }

        .notes-box {
            margin-top: 12px;
            padding: 8px 12px;
            border: 1px dashed #d97706;
            background: #fffbeb;
            font-size: 9pt;
            color: #78350f;
        }
        .footer-note {
            margin-top: 22px;
            padding-top: 8px;
            border-top: 1px solid #cbd5e1;
            font-size: 8pt;
            color: #64748b;
            text-align: center;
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
@endphp
<body>
    <div class="header-box">
        <table class="header-table">
            <tr>
                <td style="vertical-align: top;">
                    @if($hasCustomSender)
                        <p class="shop-sub" style="font-size: 7.5pt; font-weight: bold; color: #065f46; text-transform: uppercase; letter-spacing: 0.5px; margin: 0 0 2px 0;">Pengirim</p>
                        @if($opts['sender_name'] !== '')
                            <p class="shop-title">{{ $opts['sender_name'] }}</p>
                        @endif
                        @if($opts['sender_phone'] !== '')
                            <p class="shop-sub">{{ $opts['sender_phone'] }}</p>
                        @endif
                    @endif

                    @if($opts['show_shop_name'])
                        <p class="shop-title">{{ $profile['name'] }}</p>
                    @endif
                    @if($opts['show_shop_address'] && !empty($profile['address']))
                        <p class="shop-sub">{{ $profile['address'] }}</p>
                    @endif
                    @if($opts['show_shop_phone'] && !empty($profile['contact_line']))
                        <p class="shop-sub">{{ $profile['contact_line'] }}</p>
                    @endif
                </td>
                <td class="resi-label">
                    <span class="resi-tag">{{ $opts['show_prices'] ? 'RESI PESANAN ONLINE' : 'RESI PENGIRIMAN' }}</span>
                    <div class="resi-code">{{ $order->order_code }}</div>
                    <div class="resi-date">{{ $order->created_at->format('d M Y, H:i') }} WIB</div>
                </td>
            </tr>
        </table>
    </div>

    <table class="info-grid">
        <tr>
            <td class="info-box">
                <p class="info-title">{{ $opts['show_customer_address'] ? 'Penerima & Alamat Pengiriman' : 'Penerima' }}</p>
                <p class="info-name">{{ $order->customer_name }}</p>
                @if($opts['show_customer_phone'])
                    <p class="info-text"><strong>WhatsApp / HP:</strong> {{ $order->customer_phone }}</p>
                @endif
                @if($opts['show_customer_address'])
                    <p class="info-text"><strong>Alamat:</strong> {{ $order->shipping_address ?: '-' }}</p>
                    @if($order->destination_city_name)
                        <p class="info-text"><strong>Tujuan / Cabang:</strong> {{ $order->destination_city_name }}</p>
                    @endif
                @endif
            </td>
            <td class="info-box">
                <p class="info-title">Status Pesanan</p>
                <p class="info-text"><strong>Status Bayar:</strong> {{ strtoupper($order->payment_status) }}</p>
                <p class="info-text"><strong>Status Pesanan:</strong> {{ strtoupper($order->status) }}</p>
            </td>
        </tr>
    </table>

    @if($opts['show_product_names'])
    <table class="items-table">
        <thead>
            <tr>
                <th class="center" style="width: 34px;">No</th>
                <th>Nama Produk</th>
                <th class="center" style="width: 95px;">Jumlah</th>
                @if($opts['show_prices'])
                    <th class="num" style="width: 110px;">Harga Satuan</th>
                    <th class="num" style="width: 120px;">Subtotal</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($order->orderItems as $i => $item)
                @php
                    $unit = $item->product->price_unit ?? 'pcs';
                    $qtyText = $unit === 'gram'
                        ? ($item->qty >= 1000 ? ($item->qty / 1000) . ' kg' : $item->qty . ' g')
                        : ($item->qty . ' ' . $unit);
                @endphp
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>
                        <strong>{{ $item->product->name ?? 'Produk #' . $item->product_id }}</strong>
                        @if(!empty($item->product->sku))
                            <br><span style="font-size: 7.5pt; color: #64748b;">SKU: {{ $item->product->sku }}</span>
                        @endif
                    </td>
                    <td class="center">{{ $qtyText }}</td>
                    @if($opts['show_prices'])
                        <td class="num">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="num">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
    @endif

    @if($opts['show_prices'])
        <table class="summary-table">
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
            @php
                $pdfDiscount = (int) ($order->coupon_discount ?? 0) + (int) ($order->referral_discount ?? 0);
            @endphp
            @if($pdfDiscount > 0)
                <tr>
                    <td>Diskon</td>
                    <td class="val" style="color: #be123c;">- Rp {{ number_format($pdfDiscount, 0, ',', '.') }}</td>
                </tr>
            @endif
            <tr class="grand">
                <td>Total</td>
                <td class="val">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
            </tr>
        </table>
    @endif

    @if(!empty($order->shipping_notes))
        <div class="notes-box">
            <strong>Catatan Pembeli:</strong> {{ $order->shipping_notes }}
        </div>
    @endif

    <div class="footer-note">
        @if($opts['sender_name'] !== '')
            Pengirim: {{ $opts['sender_name'] }} &mdash; Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB.
        @elseif($opts['show_shop_name'])
            Dicetak oleh Admin {{ $profile['name'] }} pada {{ now()->format('d/m/Y H:i') }} WIB.
        @else
            Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB.
        @endif
    </div>
</body>
</html>
