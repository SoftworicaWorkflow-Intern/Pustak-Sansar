@extends('layouts.storefront')
@section('title', __('Checkout') . ' — Pustak Sansar')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
         x-data="{
            district: '{{ old('district', $addresses->first()?->district ?? 'Kathmandu') }}',
            shippingFormatted: '{{ $summary['shipping'] > 0 ? npr($summary['shipping']) : __('Free') }}',
            totalFormatted: '{{ npr($summary['total']) }}',
            zoneName: '{{ $summary['zone']?->localized('name') ?? __('Kathmandu Valley') }}',
            eta: '{{ $summary['zone']?->estimated_days ?? '1-2 days' }}',
            async updateShipping() {
                const res = await fetch('{{ route('checkout.shipping') }}?district=' + encodeURIComponent(this.district));
                const data = await res.json();
                this.shippingFormatted = data.shipping_formatted;
                this.totalFormatted = data.total_formatted;
                this.zoneName = data.zone_name;
                this.eta = data.estimated_days;
            }
         }">
        <x-section-heading :title="__('Checkout & Delivery in Nepal')" />

        <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            @csrf
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm space-y-4">
                    <h2 class="font-serif text-lg font-bold text-brand-navy">{{ __('1. Delivery Details') }}</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Full Name') }} *</label>
                            <input type="text" name="full_name" value="{{ old('full_name', auth()->user()?->name) }}" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Email') }} *</label>
                            <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Mobile Phone') }} *</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone ?? $addresses->first()?->phone) }}" placeholder="98XXXXXXXX" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('District') }} *</label>
                            <select name="district" x-model="district" @change="updateShipping()" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                                @foreach($districts as $dist)
                                    <option value="{{ $dist }}">{{ $dist }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Province') }}</label>
                            <select name="province" class="w-full rounded-lg border-brand-navy/20 text-sm">
                                @foreach(['Bagmati', 'Gandaki', 'Koshi', 'Madhesh', 'Lumbini', 'Karnali', 'Sudurpashchim'] as $prov)
                                    <option value="{{ $prov }}" @selected(old('province', $addresses->first()?->province) === $prov)>{{ $prov }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Municipality / VDC') }} *</label>
                            <input type="text" name="municipality" value="{{ old('municipality', $addresses->first()?->municipality ?? 'Kathmandu Metropolitan City') }}" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Ward No.') }}</label>
                            <input type="text" name="ward_no" value="{{ old('ward_no', $addresses->first()?->ward_no) }}" class="w-full rounded-lg border-brand-navy/20 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Tole / Street Address') }} *</label>
                            <input type="text" name="street_address" value="{{ old('street_address', $addresses->first()?->street_address) }}" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Delivery Note (optional)') }}</label>
                        <textarea name="notes" rows="2" class="w-full rounded-lg border-brand-navy/20 text-sm" placeholder="Landmark or preferred delivery time...">{{ old('notes') }}</textarea>
                    </div>

                    @auth
                        <label class="inline-flex items-center gap-2 text-xs text-brand-navy">
                            <input type="checkbox" name="save_address" value="1" class="rounded text-brand-red">
                            {{ __('Save this address to my account') }}
                        </label>
                    @endauth
                </div>

                <!-- Payment Method -->
                <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm space-y-3">
                    <h2 class="font-serif text-lg font-bold text-brand-navy">{{ __('2. Payment Method') }}</h2>

                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-brand-navy/15 cursor-pointer hover:border-brand-navy">
                        <input type="radio" name="payment_method" value="cod" checked class="mt-1 text-brand-red">
                        <div>
                            <span class="font-semibold text-brand-navy block text-sm">{{ __('Cash on Delivery') }}</span>
                            <span class="text-xs text-brand-ink/65">Pay in cash upon delivery at your doorstep.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-brand-navy/15 cursor-pointer hover:border-emerald-600">
                        <input type="radio" name="payment_method" value="esewa" class="mt-1 text-emerald-600">
                        <div>
                            <span class="font-semibold text-emerald-700 block text-sm">{{ __('eSewa') }}</span>
                            <span class="text-xs text-brand-ink/65">Instant wallet checkout via eSewa (Sandbox Ready).</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-brand-navy/15 cursor-pointer hover:border-purple-600">
                        <input type="radio" name="payment_method" value="khalti" class="mt-1 text-purple-700">
                        <div>
                            <span class="font-semibold text-purple-700 block text-sm">{{ __('Khalti') }}</span>
                            <span class="text-xs text-brand-ink/65">Pay with Khalti Wallet, eBanking, or SCT Card.</span>
                        </div>
                    </label>

                    <label class="flex items-start gap-3 p-3.5 rounded-xl border border-brand-navy/15 cursor-pointer hover:border-brand-red">
                        <input type="radio" name="payment_method" value="bank_transfer" class="mt-1 text-brand-red">
                        <div>
                            <span class="font-semibold text-brand-red block text-sm">{{ __('Bank Transfer / Fonepay QR') }}</span>
                            <span class="text-xs text-brand-ink/65">Scan Fonepay QR or transfer to NIMB account & upload voucher.</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm space-y-4 sticky top-24">
                    <h2 class="font-serif text-lg font-bold text-brand-navy">{{ __('Order Summary') }}</h2>

                    <div class="divide-y divide-brand-navy/10 max-h-64 overflow-y-auto">
                        @foreach($summary['items'] as $item)
                            <div class="py-2.5 flex justify-between gap-3 text-sm">
                                <div>
                                    <p class="font-medium text-brand-navy">{{ $item->book->localized('title') }}</p>
                                    <p class="text-xs text-brand-ink/60 uppercase">{{ $item->format->format }} × {{ ne_num($item->quantity) }}</p>
                                </div>
                                <span class="font-semibold shrink-0">{{ npr($item->line_total) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="rounded-lg bg-brand-cream p-3 text-xs text-brand-navy">
                        <strong>{{ __('Zone') }}:</strong> <span x-text="zoneName"></span> • <strong>ETA:</strong> <span x-text="eta"></span>
                    </div>

                    <div class="space-y-2 text-sm border-t border-brand-navy/10 pt-3">
                        <div class="flex justify-between"><span>{{ __('Subtotal') }}</span><strong>{{ npr($summary['subtotal']) }}</strong></div>
                        @if($summary['discount'] > 0)
                            <div class="flex justify-between text-emerald-700"><span>{{ __('Discount') }}</span><strong>-{{ npr($summary['discount']) }}</strong></div>
                        @endif
                        <div class="flex justify-between"><span>{{ __('Shipping') }}</span><strong x-text="shippingFormatted"></strong></div>
                        <div class="flex justify-between text-lg font-bold text-brand-navy pt-2 border-t border-brand-navy/10">
                            <span>{{ __('Total') }}</span><span x-text="totalFormatted"></span>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary w-full py-3 text-base">{{ __('Place Order') }}</button>
                </div>
            </div>
        </form>
    </div>
@endsection
