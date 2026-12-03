@extends('layouts.storefront')
@section('title', __('Contact') . ' — Pustak Sansar')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <form action="{{ route('contact.send') }}" method="POST" class="lg:col-span-7 bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-8 shadow-sm space-y-4">
            @csrf
            <h1 class="heading-accent font-serif text-2xl font-bold text-brand-navy mb-2">{{ __('Contact Pustak Sansar') }}</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Full Name') }} *</label>
                    <input type="text" name="name" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Email') }} *</label>
                    <input type="email" name="email" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Phone') }}</label>
                    <input type="text" name="phone" class="w-full rounded-lg border-brand-navy/20 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Inquiry Type') }}</label>
                    <select name="inquiry_type" class="w-full rounded-lg border-brand-navy/20 text-sm">
                        <option value="general">General Inquiry</option>
                        <option value="wholesale">Wholesale / Bulk Order</option>
                        <option value="publishing">Publishing & Editing</option>
                        <option value="order">Order Support</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Subject') }} *</label>
                <input type="text" name="subject" required class="w-full rounded-lg border-brand-navy/20 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Message') }} *</label>
                <textarea name="message" rows="4" required class="w-full rounded-lg border-brand-navy/20 text-sm"></textarea>
            </div>
            <button type="submit" class="btn-primary">{{ __('Send Message') }}</button>
        </form>

        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm space-y-2 text-sm">
                <h2 class="font-serif text-lg font-bold text-brand-navy">{{ __('Kathmandu Editorial & Bookstore') }}</h2>
                <p>{{ site_setting('contact_address', 'Bagbazar-28, Kathmandu, Nepal') }}</p>
                <p><strong>Phone:</strong> {{ site_setting('contact_phone', '+977-01-5342100') }}</p>
                <p><strong>Email:</strong> {{ site_setting('contact_email', 'namaste@pustaksansar.com.np') }}</p>
                <p class="text-xs text-brand-ink/60 pt-1">Sun–Fri: 9:30 AM – 6:30 PM NST</p>
                <div class="pt-3 border-t border-brand-navy/10">
                    <p class="text-xs font-semibold text-brand-navy mb-2">{{ __('Follow Pustak Sansar') }}</p>
                    <x-social-links variant="light" />
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-brand-navy/10 overflow-hidden shadow-sm">
                <iframe
                    title="Pustak Sansar Kathmandu Location"
                    src="https://www.openstreetmap.org/export/embed.html?bbox=85.313%2C27.700%2C85.325%2C27.710&layer=mapnik&marker=27.705%2C85.319"
                    class="w-full h-64 border-0"
                    loading="lazy"></iframe>
            </div>
        </div>
    </div>
@endsection
