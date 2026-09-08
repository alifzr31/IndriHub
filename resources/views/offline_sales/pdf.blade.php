<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        @page {
            margin: 40px;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }

        .top-bar {
            position: fixed;
            top: -40px;
            left: -40px;
            right: -40px;
            height: 25px;
            background-color: #1a4991;
        }

        .header {
            width: 100%;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .header td {
            vertical-align: top;
        }

        .logo {
            width: 100px;
        }

        .invoice-title {
            color: #1a4991;
            /* Biru Prima Perabot */
            font-size: 28px;
            font-weight: bold;
            text-align: right;
            margin: 0 0 10px 0;
        }

        .invoice-meta {
            text-align: right;
            color: #555;
            font-size: 12px;
            line-height: 1.5;
        }

        .divider {
            border-bottom: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .customer-info {
            margin-bottom: 30px;
            line-height: 1.5;
        }

        .customer-info .label {
            color: #777;
            font-size: 11px;
        }

        .customer-info .name {
            font-weight: bold;
            font-size: 14px;
            margin: 5px 0;
            text-transform: uppercase;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table.items th {
            background-color: #f2f4f8;
            color: #333;
            padding: 10px;
            text-align: left;
            font-size: 11px;
            border-bottom: 1px solid #ddd;
        }

        table.items td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        table.items th.right,
        table.items td.right {
            text-align: right;
        }

        table.items th.center,
        table.items td.center {
            text-align: center;
        }

        .summary-box {
            float: right;
            width: 300px;
            background-color: #f9fbfd;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 30px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }

        .summary-table td {
            padding: 5px 0;
        }

        .summary-table td.right {
            text-align: right;
        }

        .summary-total {
            font-weight: bold;
            color: #1a4991;
            font-size: 14px;
        }

        .clearfix {
            clear: both;
        }

        .payment-info {
            margin-top: 30px;
            font-size: 11px;
            line-height: 1.6;
        }

        .payment-title {
            font-weight: bold;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .payment-table {
            margin-top: 5px;
            border-collapse: collapse;
        }

        .payment-table td {
            padding: 2px 15px 2px 0;
        }

        .payment-table td:first-child {
            width: 70px;
        }

        .payment-table td:nth-child(2) {
            font-weight: bold;
        }

        .payment-note {
            margin-top: 5px;
            font-style: italic;
            color: #555;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            color: #777;
            font-style: italic;
            font-size: 11px;
        }
    </style>
</head>

<body>

    <div class="top-bar"></div>

    <table class="header">
        <tr>
            <td style="width: 50%;">
                <img src="{{ public_path('assets/images/prima_perabot_logo.png') }}" class="logo" alt="Logo">
            </td>
            <td style="width: 50%;">
                <h1 class="invoice-title">INVOICE</h1>
                <div class="invoice-meta">
                    No. Invoice: {{ $invoice->invoice_number }}<br>
                    Tanggal: {{ $offlineSale->translated_transaction_date }}
                </div>
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <div class="customer-info">
        <div class="label">DITAGIHKAN KEPADA:</div>
        <div class="name">{{ $offlineSale->customer_name }}</div>
        <div>
            @if ($offlineSale->customer_address)
                {{ $offlineSale->customer_address }}<br>
            @endif
            @if ($offlineSale->customer_phone_number)
                No HP: {{ $offlineSale->customer_phone_number }}
            @endif
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Deskripsi Produk</th>
                <th class="right">Harga</th>
                <th class="right">Diskon</th>
                <th class="center">Qty</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($offlineSale->offlineSaleItems as $item)
                <tr>
                    <td>{{ $item->product ? $item->product->name : 'Produk Tidak Ditemukan' }}</td>
                    <td class="right">{{ $item->formatted_price }}</td>
                    <td class="right">
                        @if ($item->discount_percent > 0)
                            {{ $item->discount_percent }}%<br>
                            <small style="color: #777;">({{ $item->formatted_discount_amount }})</small>
                        @else
                            Rp 0
                        @endif
                    </td>
                    <td class="center">{{ $item->qty }}</td>
                    <td class="right" style="font-weight: bold;">{{ $item->formatted_subtotal }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary-box">
        <table class="summary-table">
            <tr>
                <td>Subtotal</td>
                <td class="right">{{ $offlineSale->formatted_grand_total }}</td>
            </tr>
            <tr>
                <td class="summary-total">GRAND TOTAL</td>
                <td class="right summary-total">{{ $offlineSale->formatted_grand_total }}</td>
            </tr>
            @if (
                $invoice->invoice_type === \App\Enums\InvoiceType::DOWN_PAYMENT ||
                    $invoice->invoice_type === \App\Enums\InvoiceType::SETTLEMENT)
                <tr>
                    <td style="padding-top: 10px; font-size: 11px;">Telah Dibayar Sebelumnya</td>
                    <td class="right" style="padding-top: 10px; font-size: 11px;">
                        {{ $invoice->formatted_previous_paid_amount }}</td>
                </tr>
                <tr>
                    <td class="summary-total" style="font-size: 12px; color: #333;">DIBAYAR PADA INVOICE INI</td>
                    <td class="right summary-total" style="font-size: 12px; color: #333;">
                        {{ $invoice->formatted_current_paid_amount }}</td>
                </tr>
                <tr>
                    <td style="font-size: 11px; color: #d9534f;">Sisa Tagihan</td>
                    <td class="right" style="font-size: 11px; color: #d9534f;">{{ $invoice->formatted_balance_due }}
                    </td>
                </tr>
            @endif
        </table>
    </div>

    <div class="clearfix"></div>

    <div class="payment-info">
        <div class="payment-title">Informasi Pembayaran</div>
        <div>Silakan transfer ke salah satu rekening berikut:</div>
        <table class="payment-table">
            <tr>
                <td>BCA</td>
                <td>0089775533</td>
            </tr>
            <tr>
                <td>MANDIRI</td>
                <td>1300013980571</td>
            </tr>
            <tr>
                <td>BRI</td>
                <td>000501099107506</td>
            </tr>
        </table>
        <div class="payment-note">a.n Setiawan Budi Santoso</div>
    </div>

    <div class="footer">
        Terima kasih atas pesanan dan kepercayaan Anda.
    </div>

</body>

</html>
