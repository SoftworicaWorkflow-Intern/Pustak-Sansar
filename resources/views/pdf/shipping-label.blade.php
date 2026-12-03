<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Shipping Label {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; border: 2px solid #0B3560; padding: 20px; font-size: 12px; }
        .top { border-bottom: 2px dashed #C8302B; padding-bottom: 10px; margin-bottom: 14px; }
        .title { font-size: 18px; font-weight: bold; color: #0B3560; }
        .box { background: #FCF9F0; border: 1px solid #cbd5e1; padding: 12px; margin-bottom: 12px; }
    </style>
</head>
<body>
    <div class="top">
        <div class="title">PUSTAK SANSAR — DISPATCH LABEL</div>
        <div>Order: <strong>{{ $order->order_number }}</strong> | Tracking: {{ $order->tracking_code }}</div>
    </div>
    <div class="box">
        <strong>DELIVER TO:</strong><br>
        {{ $order->customer_name }} ({{ $order->customer_phone }})<br>
        {{ $order->shipping_address['street_address'] ?? '' }}, Ward {{ $order->shipping_address['ward_no'] ?? '-' }}<br>
        {{ $order->shipping_address['municipality'] ?? '' }}, <strong>{{ $order->shipping_address['district'] ?? '' }}</strong>
    </div>
    <div>
        <strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }} |
        <strong>Collect COD:</strong> {{ $order->payment_method === 'cod' && $order->payment_status !== 'paid' ? 'NPR ' . number_format($order->total, 2) : 'PAID' }}
    </div>
</body>
</html>
