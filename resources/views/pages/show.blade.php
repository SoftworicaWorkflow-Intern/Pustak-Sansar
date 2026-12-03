@extends('layouts.storefront')
@section('title', $page->meta_title ?: ($page->localized('title') . ' — Pustak Sansar'))
@section('meta_description', $page->meta_description ?: site_setting('seo_default_description'))

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-10 shadow-sm">
            <h1 class="heading-accent font-serif text-3xl font-bold text-brand-navy mb-6">{{ $page->localized('title') }}</h1>
            <div class="prose prose-lg max-w-none text-brand-ink">
                {!! $page->localized('content') !!}
            </div>
        </div>
    </div>
@endsection
