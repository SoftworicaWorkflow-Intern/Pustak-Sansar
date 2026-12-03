@extends('layouts.storefront')
@section('title', __('Order Confirmed') . ' ' . $order->order_number)

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-12">
        <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-8 shadow-sm space-y-6">
            <div class="text-center space-y-2">
                <span class="inline-flex items-center rounded-full bg-emerald-100 text-emerald-800 px-3 py-1 text-xs font-bold uppercase">
                    {{ ucfirst($order->status) }} • {{ ucfirst($order->payment_status) }}
                </span>
                <h1 class="font-serif text-3xl font-bold text-brand-navy">{{ __('Thank You for Your Order!') }}</h1>
                <p class="text-sm text-brand-ink/70">{{ __('Order Number') }}: <strong class="text-brand-red">{{ $order->order_number }}</strong> • {{ bs_date($order->created_at) }}</p>
            </div>

            <div class="border-y border-brand-navy/10 py-4 space-y-2 text-sm">
                @foreach($order->items as $item)
                    <div class="flex justify-between">
                        <span>{{ $item->title_snapshot }} <span class="text-xs uppercase text-brand-ink/60">({{ $item->format_snapshot }} × {{ ne_num($item->quantity) }})</span></span>
                        <strong>{{ npr($item->total_price) }}</strong>
                    </div>
                @endforeach
            </div>

            <div class="space-y-1 text-sm text-right">
                <div>{{ __('Subtotal') }}: {{ npr($order->subtotal) }}</div>
                @if($order->discount_amount > 0)
                    <div class="text-emerald-700">{{ __('Discount') }}: -{{ npr($order->discount_amount) }}</div>
                @endif
                <div>{{ __('Shipping') }}: {{ $order->shipping_cost > 0 ? npr($order->shipping_cost) : __('Free') }}</div>
                <div class="text-lg font-bold text-brand-navy">{{ __('Total') }}: {{ npr($order->total) }}</div>
            </div>

            <div class="flex flex-wrap justify-center gap-3 pt-2">
                <a href="{{ route('orders.invoice', $order) }}" class="btn-navy">{{ __('Download Invoice (PDF)') }}</a>
                <a href="{{ route('orders.track', ['order_number' => $order->order_number]) }}" class="btn-outline">{{ __('Track Order') }}</a>
                <a href="{{ route('shop.index') }}" class="btn-primary">{{ __('Continue Shopping') }}</a>
            </div>
        </div>
    </div>
@endsection
