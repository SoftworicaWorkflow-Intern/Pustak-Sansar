@extends('layouts.storefront')
@section('title', __('Bank Transfer / Fonepay QR'))

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-10">
        <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-8 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-8 items-center">
            <div class="text-center space-y-3">
                <span class="inline-block rounded-full bg-brand-red/10 text-brand-red px-3 py-1 text-xs font-bold">Fonepay / ConnectIPS QR</span>
                <div class="mx-auto w-48 h-48 rounded-xl border-2 border-brand-navy/15 bg-brand-cream flex items-center justify-center p-4">
                    <svg viewBox="0 0 120 120" class="w-full h-full text-brand-navy" fill="currentColor">
                        <rect x="8" y="8" width="32" height="32" fill="none" stroke="currentColor" stroke-width="6"/>
                        <rect x="18" y="18" width="12" height="12"/>
                        <rect x="80" y="8" width="32" height="32" fill="none" stroke="currentColor" stroke-width="6"/>
                        <rect x="90" y="18" width="12" height="12"/>
                        <rect x="8" y="80" width="32" height="32" fill="none" stroke="currentColor" stroke-width="6"/>
                        <rect x="18" y="90" width="12" height="12"/>
                        <rect x="52" y="18" width="14" height="14"/>
                        <rect x="52" y="52" width="18" height="18" fill="#C8302B"/>
                        <rect x="80" y="54" width="12" height="12"/>
                        <rect x="52" y="84" width="16" height="16"/>
                        <rect x="82" y="84" width="24" height="16"/>
                    </svg>
                </div>
                <p class="text-xs text-brand-ink/70">Merchant ID: <strong>{{ $bank['fonepay_id'] }}</strong></p>
                <p class="text-lg font-bold text-brand-red">{{ npr($order->total) }}</p>
            </div>

            <div class="space-y-4">
                <h1 class="font-serif text-xl font-bold text-brand-navy">{{ __('Complete Bank / QR Transfer') }}</h1>
                <div class="text-xs bg-brand-cream p-3.5 rounded-xl space-y-1">
                    <div><strong>Bank:</strong> {{ $bank['bank_name'] }}</div>
                    <div><strong>Account Name:</strong> {{ $bank['account_name'] }}</div>
                    <div><strong>Account No.:</strong> {{ $bank['account_number'] }}</div>
                    <div><strong>Branch:</strong> {{ $bank['branch'] }}</div>
                    <div><strong>Remarks:</strong> {{ $order->order_number }}</div>
                </div>

                <form action="{{ route('payment.bank.submit', $order) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Transaction / Reference ID') }} *</label>
                        <input type="text" name="reference_id" required placeholder="e.g. FP-98412233" class="w-full rounded-lg border-brand-navy/20 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Upload Receipt Screenshot (optional)') }}</label>
                        <input type="file" name="proof_image" accept="image/*" class="text-xs w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Notes') }}</label>
                        <input type="text" name="bank_note" placeholder="Sender bank name..." class="w-full rounded-lg border-brand-navy/20 text-sm">
                    </div>
                    <button type="submit" class="btn-primary w-full text-sm">{{ __('Submit Payment Proof') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection
