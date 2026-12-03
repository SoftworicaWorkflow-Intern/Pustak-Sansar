@extends('layouts.storefront')
@section('title', $author->localized('name') . ' — Pustak Sansar')
@section('meta_description', Str::limit($author->localized('bio'), 155))
@section('og_image', $author->photo_url)

@push('schema')
@php
    $personSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Person',
        'name' => $author->localized('name'),
        'description' => $author->localized('bio'),
        'image' => $author->photo_url,
        'url' => route('authors.show', $author),
        'sameAs' => array_values(array_filter($author->social_links ?? [])),
    ];
@endphp
<script type="application/ld+json">{!! json_encode($personSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-10">
        <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-8 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-3 flex justify-center">
                <img src="{{ $author->photo_url }}" alt="{{ $author->localized('name') }}" class="w-40 h-40 rounded-full object-cover ring-4 ring-brand-gold/40 shadow-lg">
            </div>
            <div class="md:col-span-9 space-y-3">
                <h1 class="font-serif text-3xl font-bold text-brand-navy">{{ $author->localized('name') }}</h1>
                <p class="text-sm text-brand-ink/80 leading-relaxed">{{ $author->localized('bio') }}</p>
                @if($author->social_links)
                    <div class="flex flex-wrap gap-3 pt-2 text-xs font-semibold">
                        @foreach($author->social_links as $platform => $url)
                            @if($url)
                                <a href="{{ $url }}" target="_blank" rel="noopener" class="rounded-full bg-brand-cream px-3 py-1 text-brand-navy hover:bg-brand-navy hover:text-white transition capitalize">{{ $platform }}</a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        @if($author->localized('interview'))
            <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-8 shadow-sm">
                <h2 class="heading-accent font-serif text-xl font-bold text-brand-navy mb-4">{{ __('Author Interview') }}</h2>
                <div class="text-sm text-brand-ink/85 whitespace-pre-line leading-relaxed">{{ $author->localized('interview') }}</div>
            </div>
        @endif

        <section>
            <x-section-heading :title="__('Books by') . ' ' . $author->localized('name')" />
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach($books as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
            <div class="mt-8">{{ $books->links() }}</div>
        </section>
    </div>
@endsection
