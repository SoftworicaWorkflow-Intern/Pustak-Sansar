@extends('layouts.storefront')
@section('title', __('Events') . ' — Pustak Sansar')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">
        <section>
            <x-section-heading :title="__('Upcoming Book Launches & Readings')" :subtitle="__('Join Pustak Sansar authors for signings, talks, and literary evenings across Nepal.')" />
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($upcoming as $event)
                    <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm flex flex-col justify-between space-y-4">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="rounded bg-brand-navy/10 text-brand-navy px-2.5 py-0.5 font-bold uppercase">{{ $event->event_type }}</span>
                                <span class="font-semibold text-brand-red">{{ bs_date($event->starts_at) }}</span>
                            </div>
                            <h2 class="font-serif text-xl font-bold text-brand-navy">
                                <a href="{{ route('events.show', $event) }}" class="hover:text-brand-red transition">{{ $event->localized('title') }}</a>
                            </h2>
                            <p class="text-xs text-brand-ink/70">{{ $event->localized('venue') }} • {{ $event->city }}</p>
                            <p class="text-sm text-brand-ink/80 line-clamp-3">{{ $event->localized('description') }}</p>
                        </div>
                        <div class="pt-3 border-t border-brand-navy/10 flex items-center justify-between">
                            <span class="text-xs text-brand-ink/60">{{ ne_num($event->rsvps_count) }} {{ __('attending') }}</span>
                            <a href="{{ route('events.show', $event) }}" class="btn-primary text-xs py-1.5 px-3.5">{{ __('RSVP Now') }}</a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-8">{{ $upcoming->links() }}</div>
        </section>
    </div>
@endsection
