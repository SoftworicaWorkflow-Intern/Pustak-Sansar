@extends('layouts.storefront')
@section('title', __('Dashboard') . ' — Pustak Sansar')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10" x-data="{ tab: 'orders' }">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="heading-accent font-serif text-3xl font-bold text-brand-navy">{{ __('Welcome') }}, {{ auth()->user()->name }}</h1>
                <p class="mt-2 text-sm text-brand-ink/70">{{ __('Manage your book orders, e-book downloads, saved addresses, and wishlist.') }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" @click="tab = 'orders'" :class="tab === 'orders' ? 'bg-brand-navy text-white' : 'bg-white text-brand-navy border'" class="px-4 py-2 rounded-lg text-xs font-semibold">{{ __('My Orders') }}</button>
                <button type="button" @click="tab = 'ebooks'" :class="tab === 'ebooks' ? 'bg-brand-navy text-white' : 'bg-white text-brand-navy border'" class="px-4 py-2 rounded-lg text-xs font-semibold">{{ __('My E-Books') }}</button>
                <button type="button" @click="tab = 'wishlist'" :class="tab === 'wishlist' ? 'bg-brand-navy text-white' : 'bg-white text-brand-navy border'" class="px-4 py-2 rounded-lg text-xs font-semibold">{{ __('Wishlist') }}</button>
                <button type="button" @click="tab = 'addresses'" :class="tab === 'addresses' ? 'bg-brand-navy text-white' : 'bg-white text-brand-navy border'" class="px-4 py-2 rounded-lg text-xs font-semibold">{{ __('My Addresses') }}</button>
            </div>
        </div>

        <!-- Orders Tab -->
        <div x-show="tab === 'orders'" class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm overflow-x-auto">
            <h2 class="font-serif text-xl font-bold text-brand-navy mb-4">{{ __('My Orders') }}</h2>
            <table class="w-full text-sm">
                <thead class="text-left text-xs uppercase text-brand-ink/60 border-b">
                    <tr><th class="py-2">Order #</th><th class="py-2">Date</th><th class="py-2">Total</th><th class="py-2">Payment</th><th class="py-2">Status</th><th class="py-2 text-right">Actions</th></tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($orders as $order)
                        <tr>
                            <td class="py-3 font-semibold text-brand-navy">{{ $order->order_number }}</td>
                            <td class="py-3 text-xs">{{ bs_date($order->created_at) }}</td>
                            <td class="py-3 font-semibold">{{ npr($order->total) }}</td>
                            <td class="py-3 text-xs uppercase">{{ $order->payment_method }} ({{ $order->payment_status }})</td>
                            <td class="py-3 capitalize text-xs font-semibold">{{ $order->status }}</td>
                            <td class="py-3 text-right space-x-2 text-xs">
                                <a href="{{ route('orders.confirmation', $order) }}" class="text-brand-navy font-semibold hover:underline">View</a>
                                <a href="{{ route('orders.invoice', $order) }}" class="text-brand-red font-semibold hover:underline">Invoice</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-6 text-center text-brand-ink/60">{{ __('You have not placed any orders yet.') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $orders->links() }}</div>
        </div>

        <!-- E-Books Tab -->
        <div x-show="tab === 'ebooks'" x-cloak class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm">
            <h2 class="font-serif text-xl font-bold text-brand-navy mb-4">{{ __('My Purchased E-Books (Expiring Signed Links)') }}</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($ebookItems as $item)
                    <div class="border border-brand-navy/10 rounded-xl p-4 flex items-center justify-between gap-4">
                        <div>
                            <h3 class="font-semibold text-brand-navy">{{ $item->title_snapshot }}</h3>
                            <p class="text-xs text-brand-ink/60">Order {{ $item->order?->order_number }} • Downloads: {{ $item->ebook_downloads_count }}</p>
                        </div>
                        <a href="{{ $item->signed_download_url }}" class="btn-primary text-xs">Download PDF</a>
                    </div>
                @empty
                    <p class="text-sm text-brand-ink/60">{{ __('No paid e-books available yet.') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Wishlist Tab -->
        <div x-show="tab === 'wishlist'" x-cloak>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                @forelse($wishlists as $wl)
                    @if($wl->book) <x-book-card :book="$wl->book" /> @endif
                @empty
                    <p class="col-span-full text-sm text-brand-ink/60 bg-white rounded-xl p-6 border">{{ __('Your wishlist is empty.') }}</p>
                @endforelse
            </div>
        </div>

        <!-- Addresses Tab -->
        <div x-show="tab === 'addresses'" x-cloak class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="space-y-3">
                @foreach($addresses as $addr)
                    <div class="bg-white rounded-xl border p-4 flex justify-between items-start text-sm">
                        <div>
                            <span class="rounded bg-brand-cream px-2 py-0.5 text-xs font-bold text-brand-navy">{{ $addr->label }}</span>
                            <p class="font-semibold mt-1">{{ $addr->full_name }} ({{ $addr->phone }})</p>
                            <p class="text-xs text-brand-ink/70">{{ $addr->street_address }}, {{ $addr->municipality }}, {{ $addr->district }}</p>
                        </div>
                        <form action="{{ route('customer.addresses.destroy', $addr) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-brand-red hover:underline">Remove</button>
                        </form>
                    </div>
                @endforeach
            </div>

            <form action="{{ route('customer.addresses.store') }}" method="POST" class="bg-white rounded-xl border p-5 space-y-3">
                @csrf
                <h3 class="font-serif font-bold text-brand-navy">Add Delivery Address</h3>
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="label" value="Home" required class="rounded-lg border-brand-navy/20 text-sm">
                    <input type="text" name="full_name" value="{{ auth()->user()->name }}" required class="rounded-lg border-brand-navy/20 text-sm">
                    <input type="text" name="phone" placeholder="98XXXXXXXX" required class="rounded-lg border-brand-navy/20 text-sm">
                    <input type="text" name="district" placeholder="District (e.g. Kathmandu)" required class="rounded-lg border-brand-navy/20 text-sm">
                    <input type="text" name="municipality" placeholder="Municipality" required class="rounded-lg border-brand-navy/20 text-sm">
                    <input type="text" name="ward_no" placeholder="Ward No." class="rounded-lg border-brand-navy/20 text-sm">
                </div>
                <input type="text" name="street_address" placeholder="Street / Tole" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                <button type="submit" class="btn-navy text-xs">Save Address</button>
            </form>
        </div>
    </div>
@endsection
