@extends('layouts.storefront')
@section('title', __('Journal') . ' — Pustak Sansar')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-section-heading :title="__('Pustak Sansar Literary Journal')" :subtitle="__('Essays, author interviews, book culture, and craft notes from Nepal.')" />

        <div class="flex flex-wrap gap-2 mb-8">
            <a href="{{ route('blog.index') }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ !request('category') ? 'bg-brand-navy text-white' : 'bg-white border text-brand-navy' }}">{{ __('All') }}</a>
            @foreach($categories as $cat)
                <a href="{{ route('blog.index', ['category' => $cat]) }}" class="px-3.5 py-1.5 rounded-full text-xs font-semibold {{ request('category') === $cat ? 'bg-brand-navy text-white' : 'bg-white border text-brand-navy' }}">{{ $cat }}</a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($posts as $post)
                <article class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm hover:shadow-book transition flex flex-col">
                    <div class="flex items-center gap-2 text-xs text-brand-ink/60 mb-2">
                        <span class="font-semibold text-brand-red">{{ $post->category }}</span>
                        <span>•</span>
                        <span>{{ ne_num($post->reading_time_minutes) }} {{ __('min read') }}</span>
                    </div>
                    <h2 class="font-serif text-xl font-bold text-brand-navy hover:text-brand-red transition">
                        <a href="{{ route('blog.show', $post) }}">{{ $post->localized('title') }}</a>
                    </h2>
                    <p class="mt-2 text-sm text-brand-ink/75 line-clamp-3 flex-1">{{ $post->localized('excerpt') }}</p>
                    <div class="mt-4 pt-3 border-t border-brand-navy/10 flex items-center justify-between text-xs text-brand-ink/60">
                        <span>{{ $post->author?->localized('name') ?? 'Editorial Desk' }}</span>
                        <span>{{ bs_date($post->published_at) }}</span>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">{{ $posts->links() }}</div>
    </div>
@endsection
