<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $invoice['invoice_number'] }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1a1a2e;
            background: #ffffff;
            padding: 30px;
        }
        .invoice-container {
            max-width: 100%;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            border-bottom: 3px solid #8b5cf6;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }
        .logo-section h1 {
            font-size: 24px;
            font-weight: 900;
            color: #0f0d14;
            letter-spacing: -0.5px;
        }
        .logo-section h1 span {
            color: #8b5cf6;
        }
        .logo-section p {
            font-size: 10px;
            color: #666;
            margin-top: 4px;
        }
        .logo-section .contact-info {
            font-size: 9px;
            color: #888;
            margin-top: 8px;
            line-height: 1.6;
        }
        .invoice-title {
            text-align: right;
        }
        .invoice-title h2 {
            font-size: 32px;
            font-weight: 900;
            color: #8b5cf6;
            letter-spacing: 2px;
        }
        .invoice-title .invoice-num {
            font-size: 13px;
            font-weight: 700;
            color: #0f0d14;
            margin-top: 5px;
        }
        .invoice-title .invoice-date {
            font-size: 10px;
            color: #666;
            margin-top: 5px;
        }

        /* Bill To Section */
        .bill-to {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            gap: 20px;
        }
        .bill-to-box {
            flex: 1;
            background: #f8f7fc;
            border-left: 4px solid #8b5cf6;
            padding: 12px 15px;
        }
        .bill-to-box h3 {
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #8b5cf6;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .bill-to-box .name {
            font-size: 13px;
            font-weight: 700;
            color: #0f0d14;
            margin-bottom: 3px;
        }
        .bill-to-box .detail {
            font-size: 10px;
            color: #555;
            line-height: 1.5;
        }

        /* Items Table */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .items-table thead {
            background: #0f0d14;
            color: #ffffff;
        }
        .items-table th {
            padding: 10px 8px;
            text-align: left;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .items-table th.right {
            text-align: right;
        }
        .items-table th.center {
            text-align: center;
        }
        .items-table tbody tr {
            border-bottom: 1px solid #e5e5eb;
        }
        .items-table tbody tr:nth-child(even) {
            background: #fafafe;
        }
        .items-table td {
            padding: 10px 8px;
            font-size: 10px;
            color: #333;
        }
        .items-table td.right {
            text-align: right;
        }
        .items-table td.center {
            text-align: center;
        }
        .items-table td.product-name {
            font-weight: 700;
            color: #0f0d14;
        }
        .items-table td.product-sku {
            font-size: 8px;
            color: #999;
            font-family: 'Courier New', monospace;
        }
        .items-table td.total {
            font-weight: 700;
            color: #0f0d14;
        }

        /* Totals */
        .totals-section {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 30px;
        }
        .totals-table {
            width: 280px;
        }
        .totals-table tr td {
            padding: 6px 0;
            font-size: 11px;
        }
        .totals-table tr td.label {
            color: #666;
        }
        .totals-table tr td.value {
            text-align: right;
            color: #0f0d14;
            font-weight: 600;
        }
        .totals-table tr.discount td.value {
            color: #dc2626;
        }
        .totals-table tr.grand-total {
            border-top: 2px solid #8b5cf6;
        }
        .totals-table tr.grand-total td {
            padding-top: 10px;
            font-size: 14px;
            font-weight: 900;
        }
        .totals-table tr.grand-total td.value {
            color: #8b5cf6;
        }

        /* Footer */
        .footer {
            border-top: 2px solid #e5e5eb;
            padding-top: 20px;
            margin-top: 20px;
            text-align: center;
        }
        .footer .thank-you {
            font-size: 15px;
            font-weight: 700;
            color: #8b5cf6;
            margin-bottom: 8px;
        }
        .footer .footer-text {
            font-size: 9px;
            color: #888;
            line-height: 1.6;
        }
        .footer .footer-brand {
            font-size: 10px;
            font-weight: 700;
            color: #0f0d14;
            margin-top: 12px;
        }

        /* Watermark / Note */
        .note {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 8px 12px;
            margin-bottom: 15px;
            font-size: 9px;
            color: #92400e;
        }
    </style>
</head>
<body>
    <div class="invoice-container">

        {{-- Header --}}
        <div class="header">
            <div class="logo-section">
                <h1>DIECAST<span>·</span>COLLECTORS</h1>
                <p>{{ $invoice['store']['tagline'] }}</p>
                <div class="contact-info">
                    📞 {{ $invoice['store']['phone'] }}<br>
                    ✉️ {{ $invoice['store']['email'] }}<br>
                    📍 {{ $invoice['store']['address'] }}
                </div>
            </div>
            <div class="invoice-title">
                <h2>INVOICE</h2>
                <div class="invoice-num">#{{ $invoice['invoice_number'] }}</div>
                <div class="invoice-date">{{ $sale->sale_date->format('d M Y') }}</div>
            </div>
        </div>

        {{-- Bill To --}}
        <div class="bill-to">
            <div class="bill-to-box">
                <h3>Bill To</h3>
                <div class="name">{{ $sale->customer_name }}</div>
                @if($sale->customer_phone)
                <div class="detail">📞 {{ $sale->customer_phone }}</div>
                @endif
                @if($sale->customer_address)
                <div class="detail">📍 {{ $sale->customer_address }}</div>
                @endif
            </div>
            <div class="bill-to-box">
                <h3>Invoice Details</h3>
                <div class="detail">
                    <strong>Invoice #:</strong> {{ $invoice['invoice_number'] }}<br>
                    <strong>Date:</strong> {{ $sale->sale_date->format('d M Y') }}<br>
                    <strong>Items:</strong> {{ $sale->items->sum('quantity') }}
                </div>
            </div>
        </div>

        {{-- Items Table --}}
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%;">#</th>
                    <th style="width: 45%;">Product</th>
                    <th class="center" style="width: 10%;">Qty</th>
                    <th class="right" style="width: 15%;">Price</th>
                    <th class="right" style="width: 25%;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($sale->items as $index => $item)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>
                        <div class="product-name">{{ $item->product->name ?? 'Deleted Product' }}</div>
                        @if($item->product && $item->product->sku)
                        <div class="product-sku">SKU: {{ $item->product->sku }}</div>
                        @endif
                    </td>
                    <td class="center">{{ $item->quantity }}</td>
                    <td class="right">Rs {{ number_format($item->selling_price) }}</td>
                    <td class="right total">Rs {{ number_format($item->total) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Totals --}}
        <div class="totals-section">
            <table class="totals-table">
                <tr>
                    <td class="label">Subtotal</td>
                    <td class="value">Rs {{ number_format($sale->total_amount + $sale->discount) }}</td>
                </tr>
                @if($sale->discount > 0)
                <tr class="discount">
                    <td class="label">Discount</td>
                    <td class="value">- Rs {{ number_format($sale->discount) }}</td>
                </tr>
                @endif
                <tr class="grand-total">
                    <td class="label">TOTAL</td>
                    <td class="value">Rs {{ number_format($sale->total_amount) }}</td>
                </tr>
            </table>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <div class="thank-you">💬 Thank you for your purchase!</div>
            <div class="footer-text">
                For inquiries, contact us on WhatsApp: <strong>+{{ $invoice['store']['whatsapp'] }}</strong><br>
                Email: <strong>{{ $invoice['store']['email'] }}</strong>
            </div>
            <div class="footer-brand">
                {{ $invoice['store']['name'] }} · {{ $invoice['store']['website'] }}
            </div>
        </div>

    </div>
</body>
</html>