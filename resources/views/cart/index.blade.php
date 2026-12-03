@extends('layouts.storefront')
@section('title', __('Cart') . ' — Pustak Sansar')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-section-heading :title="__('Your Shopping Cart')" />

        @if($summary['items']->isEmpty())
            <div class="bg-white rounded-2xl border border-brand-navy/10 p-10 text-center shadow-sm">
                <p class="text-brand-navy font-semibold text-lg">{{ __('Your cart is currently empty.') }}</p>
                <a href="{{ route('shop.index') }}" class="btn-primary mt-4">{{ __('Browse Nepali Books') }}</a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-8 space-y-4">
                    @foreach($summary['items'] as $item)
                        <div class="bg-white rounded-xl border border-brand-navy/10 p-4 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <img src="{{ $item->book->thumb_url }}" alt="{{ $item->book->localized('title') }}" class="w-16 h-24 object-cover rounded-lg border">
                                <div>
                                    <a href="{{ route('books.show', $item->book) }}" class="font-serif font-bold text-brand-navy hover:text-brand-red">
                                        {{ $item->book->localized('title') }}
                                    </a>
                                    <p class="text-xs text-brand-ink/65 mt-0.5 uppercase">{{ $item->format->format_label }}</p>
                                    <p class="text-sm font-bold text-brand-red mt-1">{{ npr($item->unit_price) }}</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 self-end sm:self-center">
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf @method('PATCH')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="50" class="w-16 rounded-lg border-brand-navy/20 text-center text-sm">
                                    <button type="submit" class="btn-outline px-2.5 py-1.5 text-xs">{{ __('Update') }}</button>
                                </form>

                                <span class="font-bold text-brand-navy text-sm w-24 text-right">{{ npr($item->line_total) }}</span>

                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-brand-red hover:underline">{{ __('Remove') }}</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Summary & Coupon -->
                <div class="lg:col-span-4 space-y-4">
                    <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm space-y-4">
                        <h2 class="font-serif text-lg font-bold text-brand-navy">{{ __('Order Summary') }}</h2>

                        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="code" placeholder="NAMASTE10" value="{{ $summary['coupon']?->code }}" class="flex-1 rounded-lg border-brand-navy/20 text-sm uppercase">
                            <button type="submit" class="btn-navy px-3 py-2 text-xs">{{ __('Apply') }}</button>
                        </form>
                        @if($summary['coupon'])
                            <div class="flex items-center justify-between text-xs bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-lg">
                                <span>Coupon <strong>{{ $summary['coupon']->code }}</strong> applied</span>
                                <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="underline">Remove</button>
                                </form>
                            </div>
                        @endif

                        <div class="space-y-2 text-sm border-t border-brand-navy/10 pt-3">
                            <div class="flex justify-between"><span>{{ __('Subtotal') }}</span><strong>{{ npr($summary['subtotal']) }}</strong></div>
                            @if($summary['discount'] > 0)
                                <div class="flex justify-between text-emerald-700"><span>{{ __('Discount') }}</span><strong>-{{ npr($summary['discount']) }}</strong></div>
                            @endif
                            <div class="flex justify-between"><span>{{ __('Shipping') }}</span><strong>{{ $summary['shipping'] > 0 ? npr($summary['shipping']) : __('Free') }}</strong></div>
                            <div class="flex justify-between text-base font-bold text-brand-navy pt-2 border-t border-brand-navy/10">
                                <span>{{ __('Total') }}</span><span>{{ npr($summary['total']) }}</span>
                            </div>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn-primary w-full py-3">{{ __('Proceed to Checkout') }} →</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
