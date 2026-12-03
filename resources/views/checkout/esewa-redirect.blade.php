@extends('layouts.storefront')
@section('title', 'Redirecting to eSewa...')

@section('content')
    <div class="max-w-lg mx-auto px-4 py-16 text-center">
        <div class="bg-white rounded-2xl border p-8 shadow-sm space-y-4">
            <h1 class="font-serif text-2xl font-bold text-emerald-700">eSewa Payment</h1>
            <p class="text-sm text-brand-ink/75">Order <strong>{{ $order->order_number }}</strong> • Amount: <strong>{{ npr($order->total) }}</strong></p>

            @if(config('pustaksansar.payments.sandbox_simulate'))
                <a href="{{ $payload['action_url'] }}" class="btn-primary w-full bg-emerald-600 hover:bg-emerald-700">Continue to eSewa Sandbox</a>
            @else
                <form id="esewa-form" action="{{ $payload['action_url'] }}" method="POST">
                    @foreach($payload['fields'] as $k => $v)
                        <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                    @endforeach
                    <button type="submit" class="btn-primary w-full bg-emerald-600">Proceed to eSewa</button>
                </form>
                <script>document.getElementById('esewa-form').submit();</script>
            @endif
        </div>
    </div>
@endsection
