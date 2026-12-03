@extends('layouts.storefront')
@section('title', 'eSewa Sandbox Simulator')

@section('content')
    <div class="max-w-lg mx-auto px-4 py-14">
        <div class="bg-white rounded-2xl border-2 border-emerald-500 p-8 shadow-lg space-y-5 text-center">
            <div class="inline-flex items-center rounded-full bg-emerald-100 text-emerald-800 px-3 py-1 text-xs font-bold">eSewa ePay v2 Sandbox</div>
            <h1 class="font-serif text-2xl font-bold text-brand-navy">Pustak Sansar Payment</h1>
            <p class="text-sm text-brand-ink/75">Order: <strong>{{ $order->order_number }}</strong></p>
            <p class="text-3xl font-bold text-emerald-700">{{ npr($order->total) }}</p>

            <div class="flex flex-col gap-3 pt-2">
                <form action="{{ route('payment.esewa.callback', $order) }}" method="POST">
                    @csrf
                    <input type="hidden" name="simulated" value="1">
                    <input type="hidden" name="transaction_code" value="ESEWA-SANDBOX-{{ strtoupper(substr(md5($order->order_number), 0, 6)) }}">
                    <button type="submit" class="w-full rounded-lg bg-emerald-600 py-3 text-sm font-bold text-white hover:bg-emerald-700 transition">
                        Authorize eSewa Sandbox Payment
                    </button>
                </form>

                <a href="{{ route('payment.esewa.failure', $order) }}" class="btn-outline w-full">Cancel & Return</a>
            </div>
        </div>
    </div>
@endsection
