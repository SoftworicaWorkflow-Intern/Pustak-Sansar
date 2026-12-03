@extends('layouts.storefront')
@section('title', __('Authors') . ' — Pustak Sansar')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-section-heading :title="__('Our Authors & Writers')" :subtitle="__('Meet the novelists, poets, historians, and thinkers published and featured by Pustak Sansar.')" />
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
            @foreach($authors as $author)
                <x-author-card :author="$author" />
            @endforeach
        </div>
        <div class="mt-8">{{ $authors->links() }}</div>
    </div>
@endsection
