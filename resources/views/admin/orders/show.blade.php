@extends('layouts.admin')
@section('title', 'Order ' . $order->order_number)
@section('heading', 'Order ' . $order->order_number)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-serif font-bold text-brand-navy">Line Items</h2>
                    <div class="flex gap-2">
                        <a href="{{ route('orders.invoice', $order) }}" class="btn-outline text-xs py-1.5">Download Invoice PDF</a>
                        <a href="{{ route('admin.orders.label', $order) }}" target="_blank" class="btn-navy text-xs py-1.5">Shipping Label PDF</a>
                    </div>
                </div>
                <table class="w-full text-sm">
                    <thead class="text-left text-xs uppercase text-slate-500 border-b">
                        <tr><th class="py-2">Title</th><th class="py-2">Format</th><th class="py-2">Qty</th><th class="py-2 text-right">Total</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="py-2.5 font-medium">{{ $item->title_snapshot }}</td>
                                <td class="py-2.5 uppercase text-xs">{{ $item->format_snapshot }}</td>
                                <td class="py-2.5">{{ $item->quantity }}</td>
                                <td class="py-2.5 text-right font-semibold">{{ npr($item->total_price, false) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4 pt-3 border-t text-sm space-y-1 text-right">
                    <div>Subtotal: {{ npr($order->subtotal, false) }}</div>
                    <div>Discount: -{{ npr($order->discount_amount, false) }}</div>
                    <div>Shipping: {{ npr($order->shipping_cost, false) }}</div>
                    <div class="text-base font-bold text-brand-navy">Total: {{ npr($order->total, false) }}</div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <h2 class="font-serif font-bold text-brand-navy mb-2">Delivery Address</h2>
                <p class="text-sm text-slate-700">
                    {{ $order->customer_name }} • {{ $order->customer_phone }} • {{ $order->customer_email }}<br>
                    {{ $order->shipping_address['street_address'] ?? '' }}, Ward {{ $order->shipping_address['ward_no'] ?? '-' }},
                    {{ $order->shipping_address['municipality'] ?? '' }}, {{ $order->shipping_address['district'] ?? '' }}
                </p>
            </div>
        </div>

        <form action="{{ route('admin.orders.status', $order) }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-4 h-fit">
            @csrf @method('PATCH')
            <h2 class="font-serif font-bold text-brand-navy">Update Workflow & Payment</h2>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Order Status</label>
                <select name="status" class="w-full rounded-lg border-slate-300 text-sm">
                    @foreach(\App\Models\Order::STATUSES as $st)
                        <option value="{{ $st }}" @selected($order->status === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Payment Status ({{ strtoupper($order->payment_method) }})</label>
                <select name="payment_status" class="w-full rounded-lg border-slate-300 text-sm">
                    @foreach(['pending', 'paid', 'failed', 'refunded'] as $ps)
                        <option value="{{ $ps }}" @selected($order->payment_status === $ps)>{{ ucfirst($ps) }}</option>
                    @endforeach
                </select>
            </div>
            @if($order->latestPayment?->reference_id)
                <div class="text-xs bg-slate-50 p-2.5 rounded">
                    <strong>Reference:</strong> {{ $order->latestPayment->reference_id }}
                </div>
            @endif
            @if($order->latestPayment?->proof_image)
                <a href="{{ asset('storage/' . $order->latestPayment->proof_image) }}" target="_blank" class="block text-xs text-brand-red underline">View Bank Transfer Receipt</a>
            @endif
            <button type="submit" class="btn-primary w-full text-xs">Save Update & Notify Customer</button>
        </form>
    </div>
@endsection
