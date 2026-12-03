@extends('layouts.storefront')
@section('title', __('Track Manuscript') . ' — Pustak Sansar')

@section('content')
    <div class="max-w-3xl mx-auto px-4 py-12 space-y-8">
        <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-8 shadow-sm text-center space-y-4">
            <h1 class="font-serif text-3xl font-bold text-brand-navy">{{ __('Manuscript Status Tracker') }}</h1>
            <form action="{{ route('manuscripts.track') }}" method="GET" class="flex flex-col sm:flex-row gap-3 max-w-md mx-auto">
                <input type="text" name="code" value="{{ $code }}" placeholder="MS-2026-1001" required class="flex-1 rounded-lg border-brand-navy/20 text-sm uppercase">
                <button type="submit" class="btn-primary">{{ __('Check Status') }}</button>
            </form>
        </div>

        @if($code !== '')
            @if($manuscript)
                @php
                    $stages = ['received', 'under_review', 'revision_requested', 'accepted', 'rejected'];
                @endphp
                <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-8 shadow-sm space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="font-mono text-xs font-bold text-brand-red">{{ $manuscript->tracking_code }}</span>
                            <h2 class="font-serif text-2xl font-bold text-brand-navy">{{ $manuscript->title_en }}</h2>
                            <p class="text-xs text-brand-ink/60">{{ $manuscript->author_name }} • {{ $manuscript->genre }} • {{ bs_date($manuscript->submitted_at) }}</p>
                        </div>
                        <span class="rounded-full bg-brand-navy text-white px-3.5 py-1 text-xs font-bold capitalize">{{ str_replace('_', ' ', $manuscript->status) }}</span>
                    </div>

                    <div class="border-t border-brand-navy/10 pt-4 space-y-3">
                        <h3 class="text-sm font-bold text-brand-navy">{{ __('Editorial Feedback') }}</h3>
                        @forelse($manuscript->notes as $note)
                            <div class="p-3 rounded-lg bg-brand-cream text-sm border border-brand-navy/10">
                                <p>{{ $note->note }}</p>
                                <span class="text-[11px] text-brand-ink/55">{{ bs_date($note->created_at) }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-brand-ink/60">{{ __('Your manuscript is in our editorial queue. Updates will appear here.') }}</p>
                        @endforelse
                    </div>
                </div>
            @else
                <div class="bg-white rounded-xl border border-red-200 p-6 text-center text-sm text-brand-red">
                    {{ __('No manuscript found with tracking code') }} "{{ $code }}".
                </div>
            @endif
        @endif
    </div>
@endsection
