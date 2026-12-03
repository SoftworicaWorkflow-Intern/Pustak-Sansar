@extends('layouts.storefront')
@section('title', $event->localized('title') . ' — Pustak Sansar')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-8 shadow-sm space-y-4">
            <span class="inline-block rounded bg-brand-red/10 text-brand-red px-3 py-1 text-xs font-bold uppercase">{{ $event->event_type }}</span>
            <h1 class="font-serif text-3xl font-bold text-brand-navy">{{ $event->localized('title') }}</h1>
            <div class="text-sm text-brand-ink/75 space-y-1 bg-brand-cream p-4 rounded-xl">
                <div><strong>{{ __('Date') }}:</strong> {{ bs_date($event->starts_at) }} ({{ $event->starts_at?->format('M d, Y g:i A') }})</div>
                <div><strong>{{ __('Venue') }}:</strong> {{ $event->localized('venue') }}, {{ $event->city }}</div>
                <div><strong>{{ __('Registered Guests') }}:</strong> {{ ne_num($event->rsvps_count) }} @if($event->capacity) / {{ ne_num($event->capacity) }} @endif</div>
            </div>
            <div class="prose max-w-none text-brand-ink/85 leading-relaxed">
                {!! nl2br(e($event->localized('description'))) !!}
            </div>
        </div>

        <form action="{{ route('events.rsvp', $event) }}" method="POST" class="lg:col-span-5 bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm space-y-4 h-fit">
            @csrf
            <h2 class="font-serif text-xl font-bold text-brand-navy">{{ __('Reserve Your Seat (RSVP)') }}</h2>
            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Full Name') }} *</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()?->name) }}" required class="w-full rounded-lg border-brand-navy/20 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Email') }} *</label>
                <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="w-full rounded-lg border-brand-navy/20 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Phone') }}</label>
                <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" class="w-full rounded-lg border-brand-navy/20 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Number of Guests') }}</label>
                <select name="guests_count" class="w-full rounded-lg border-brand-navy/20 text-sm">
                    @for($i = 1; $i <= 5; $i++) <option value="{{ $i }}">{{ ne_num($i) }}</option> @endfor
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Question for the Author (optional)') }}</label>
                <textarea name="notes" rows="2" class="w-full rounded-lg border-brand-navy/20 text-sm"></textarea>
            </div>
            <button type="submit" class="btn-primary w-full">{{ __('Confirm RSVP') }}</button>
        </form>
    </div>
@endsection
