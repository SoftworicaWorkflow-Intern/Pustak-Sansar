@extends('layouts.storefront')
@section('title', $post->meta_title ?: ($post->localized('title') . ' — Pustak Sansar'))
@section('meta_description', $post->meta_description ?: Str::limit($post->localized('excerpt'), 155))

@section('content')
    <article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="space-y-3 mb-8">
            <span class="inline-block rounded-full bg-brand-red/10 text-brand-red px-3 py-1 text-xs font-bold">{{ $post->category }}</span>
            <h1 class="font-serif text-3xl sm:text-4xl font-bold text-brand-navy leading-tight">{{ $post->localized('title') }}</h1>
            <div class="text-xs text-brand-ink/65 flex items-center gap-3">
                <span>{{ __('By') }}: <strong class="text-brand-navy">{{ $post->author?->localized('name') ?? 'Pustak Sansar Editorial' }}</strong></span>
                <span>•</span>
                <span>{{ bs_date($post->published_at) }}</span>
                <span>•</span>
                <span>{{ ne_num($post->reading_time_minutes) }} {{ __('min read') }}</span>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-10 shadow-sm prose prose-lg max-w-none text-brand-ink">
            {!! $post->localized('content') !!}
        </div>

        @if($related->isNotEmpty())
            <section class="mt-12">
                <x-section-heading :title="__('More from the Journal')" />
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($related as $r)
                        <a href="{{ route('blog.show', $r) }}" class="bg-white rounded-xl border border-brand-navy/10 p-4 hover:shadow-md transition">
                            <span class="text-[11px] font-bold text-brand-red">{{ $r->category }}</span>
                            <h3 class="mt-1 font-serif font-bold text-brand-navy text-sm">{{ $r->localized('title') }}</h3>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
