<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1A1F2B; font-size: 12px; }
        .header { border-bottom: 3px solid #C8302B; padding-bottom: 12px; margin-bottom: 20px; }
        .brand { font-size: 20px; font-weight: bold; color: #0B3560; }
        .tagline { font-size: 10px; color: #B8893B; letter-spacing: 1px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #0B3560; color: #fff; text-align: left; padding: 8px; font-size: 11px; }
        td { border-bottom: 1px solid #e2e8f0; padding: 8px; }
        .totals { margin-top: 18px; width: 260px; margin-left: auto; }
        .totals td { border: none; padding: 4px 6px; }
        .grand { font-size: 14px; font-weight: bold; color: #0B3560; border-top: 2px solid #0B3560 !important; }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">PUSTAK SANSAR</div>
        <div class="tagline">NEPALI BOOKS • BETTER TOMORROWS | Bagbazar-28, Kathmandu</div>
    </div>

    <table style="border:none; margin-top:0;">
        <tr>
            <td style="border:none; padding:0;">
                <strong>Billed To:</strong><br>
                {{ $order->customer_name }}<br>
                {{ $order->customer_phone }} | {{ $order->customer_email }}<br>
                {{ $order->shipping_address['street_address'] ?? '' }}, {{ $order->shipping_address['municipality'] ?? '' }}, {{ $order->shipping_address['district'] ?? '' }}
            </td>
            <td style="border:none; padding:0; text-align:right;">
                <strong>Invoice #:</strong> {{ $order->order_number }}<br>
                <strong>Date:</strong> {{ $order->created_at?->format('Y-m-d') }}<br>
                <strong>Payment:</strong> {{ strtoupper($order->payment_method) }} ({{ strtoupper($order->payment_status) }})<br>
                <strong>Status:</strong> {{ strtoupper($order->status) }}
            </td>
        </tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Format</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th style="text-align:right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->title_snapshot }}</td>
                    <td style="text-transform:uppercase;">{{ $item->format_snapshot }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>NPR {{ number_format($item->unit_price, 2) }}</td>
                    <td style="text-align:right;">NPR {{ number_format($item->total_price, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="totals">
        <tr><td>Subtotal</td><td style="text-align:right;">NPR {{ number_format($order->subtotal, 2) }}</td></tr>
        @if($order->discount_amount > 0)
            <tr><td>Discount</td><td style="text-align:right;">-NPR {{ number_format($order->discount_amount, 2) }}</td></tr>
        @endif
        <tr><td>Shipping</td><td style="text-align:right;">NPR {{ number_format($order->shipping_cost, 2) }}</td></tr>
        <tr><td class="grand">Grand Total</td><td class="grand" style="text-align:right;">NPR {{ number_format($order->total, 2) }}</td></tr>
    </table>
</body>
</html>
