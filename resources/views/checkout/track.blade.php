@extends('layouts.storefront')
@section('title', __('Order Tracking') . ' — Pustak Sansar')

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-12 space-y-8">
        <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-8 shadow-sm text-center space-y-4">
            <h1 class="font-serif text-3xl font-bold text-brand-navy">{{ __('Track Your Order') }}</h1>
            <form action="{{ route('orders.track') }}" method="GET" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                <input type="text" name="order_number" value="{{ request('order_number') }}" placeholder="PS-20261201-A101" required class="flex-1 rounded-lg border-brand-navy/20 text-sm uppercase">
                <button type="submit" class="btn-primary">{{ __('Track') }}</button>
            </form>
        </div>

        @if(request()->filled('order_number'))
            @if($order)
                @php
                    $steps = ['pending', 'confirmed', 'packed', 'shipped', 'delivered'];
                    $currentIdx = array_search($order->status, $steps, true);
                @endphp
                <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="font-serif text-xl font-bold text-brand-navy">{{ $order->order_number }}</h2>
                            <p class="text-xs text-brand-ink/60">{{ bs_date($order->created_at) }} • {{ strtoupper($order->payment_method) }} ({{ $order->payment_status }})</p>
                        </div>
                        <span class="rounded-full bg-brand-navy text-white px-3 py-1 text-xs font-bold uppercase">{{ $order->status }}</span>
                    </div>

                    @if($currentIdx !== false)
                        <div class="grid grid-cols-5 gap-2 text-center text-xs">
                            @foreach($steps as $i => $st)
                                <div class="p-2 rounded-lg {{ $i <= $currentIdx ? 'bg-brand-navy text-white font-semibold' : 'bg-brand-cream text-brand-ink/50' }} capitalize">
                                    {{ $st }}
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="text-sm text-brand-ink/80">
                        <strong>{{ __('Destination') }}:</strong> {{ $order->shipping_address['municipality'] ?? '' }}, {{ $order->shipping_address['district'] ?? '' }}
                    </div>
                </div>
            @else
                <div class="bg-white rounded-xl border border-red-200 p-6 text-center text-sm text-brand-red">
                    {{ __('No order found with that order number.') }}
                </div>
            @endif
        @endif
    </div>
@endsection
