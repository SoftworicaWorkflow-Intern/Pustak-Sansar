@extends('layouts.storefront')
@section('title', '404 — Page Not Found | Pustak Sansar')

@section('content')
    <div class="max-w-2xl mx-auto px-4 py-16 text-center space-y-5">
        <img src="{{ asset('images/404-illustration.svg') }}" alt="Pustak Sansar 404" class="mx-auto w-72 h-auto">
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-brand-navy">पृष्ठ फेला परेन • Page Not Found</h1>
        <p class="text-sm text-brand-ink/75 max-w-md mx-auto">
            {{ __('The chapter you are looking for may have moved or been archived. Explore our catalog of Nepali books instead.') }}
        </p>
        <div class="flex justify-center gap-3 pt-2">
            <a href="{{ route('home') }}" class="btn-navy">{{ __('Back Home') }}</a>
            <a href="{{ route('shop.index') }}" class="btn-primary">{{ __('Browse Shop') }}</a>
        </div>
    </div>
@endsection
