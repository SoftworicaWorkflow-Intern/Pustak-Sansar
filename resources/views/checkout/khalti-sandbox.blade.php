@extends('layouts.storefront')
@section('title', 'Khalti Sandbox Simulator')

@section('content')
    <div class="max-w-lg mx-auto px-4 py-14">
        <div class="bg-white rounded-2xl border-2 border-purple-600 p-8 shadow-lg space-y-5 text-center">
            <div class="inline-flex items-center rounded-full bg-purple-100 text-purple-800 px-3 py-1 text-xs font-bold">Khalti ePayment v2 Sandbox</div>
            <h1 class="font-serif text-2xl font-bold text-brand-navy">Pustak Sansar Checkout</h1>
            <p class="text-sm text-brand-ink/75">Order: <strong>{{ $order->order_number }}</strong> • PIDX: <code>{{ $pidx }}</code></p>
            <p class="text-3xl font-bold text-purple-700">{{ npr($order->total) }}</p>

            <div class="flex flex-col gap-3 pt-2">
                <form action="{{ route('payment.khalti.callback', $order) }}" method="POST">
                    @csrf
                    <input type="hidden" name="simulated" value="1">
                    <input type="hidden" name="pidx" value="{{ $pidx }}">
                    <input type="hidden" name="transaction_id" value="KHL-{{ strtoupper(substr(md5($pidx), 0, 8)) }}">
                    <button type="submit" class="w-full rounded-lg bg-purple-700 py-3 text-sm font-bold text-white hover:bg-purple-800 transition">
                        Confirm Khalti Sandbox Payment
                    </button>
                </form>
                <a href="{{ route('orders.confirmation', $order) }}" class="btn-outline w-full">Cancel Payment</a>
            </div>
        </div>
    </div>
@endsection
