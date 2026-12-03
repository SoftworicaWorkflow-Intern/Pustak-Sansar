@extends('layouts.storefront')

@section('title', site_setting('seo_default_title', 'पुस्तक संसार (Pustak Sansar) — Nepali Books • Better Tomorrows'))

@section('content')
    <!-- Hero Slider (Himalayan Sunrise Inspired) -->
    <section
        x-data="{
            active: 0,
            total: {{ max(1, $banners->count()) }},
            next() { this.active = (this.active + 1) % this.total; },
            prev() { this.active = (this.active - 1 + this.total) % this.total; }
        }"
        x-init="if (total > 1) setInterval(() => next(), 6500)"
        class="relative overflow-hidden bg-gradient-to-br from-brand-navy via-[#114275] to-[#1d2e4c] text-white"
    >
        <!-- Decorative Himalayan Peak & Rising Sun SVG -->
        <div class="absolute inset-0 pointer-events-none opacity-15">
            <svg viewBox="0 0 1440 420" class="w-full h-full object-cover" preserveAspectRatio="none">
                <circle cx="1120" cy="120" r="140" fill="#C8302B"/>
                <path d="M0 420 L260 220 L480 340 L760 150 L1020 310 L1240 180 L1440 320 L1440 420 Z" fill="#FCF9F0"/>
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
            @foreach($banners as $idx => $banner)
                <div x-show="active === {{ $idx }}" x-transition:enter="transition ease-out duration-500" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0"
                     class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-7 space-y-5">
                        @if($banner->localized('badge'))
                            <span class="inline-flex items-center gap-2 rounded-full bg-brand-red/90 px-3.5 py-1 text-xs font-bold tracking-wide uppercase shadow">
                                {{ $banner->localized('badge') }}
                            </span>
                        @endif
                        <h1 class="font-serif text-3xl sm:text-5xl font-bold leading-tight text-white">
                            {{ $banner->localized('title') }}
                        </h1>
                        @if($banner->localized('subtitle'))
                            <p class="text-base sm:text-lg text-brand-cream/90 max-w-2xl leading-relaxed">
                                {{ $banner->localized('subtitle') }}
                            </p>
                        @endif
                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <a href="{{ $banner->cta_url ?: route('shop.index') }}" class="btn-primary px-6 py-3 text-base">
                                {{ $banner->localized('cta_text') ?? __('Explore Catalog') }}
                            </a>
                            <a href="{{ route('manuscripts.create') }}" class="inline-flex items-center gap-2 rounded-lg border border-white/35 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">
                                {{ __('Submit Manuscript') }}
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5 hidden lg:flex justify-center">
                        <div class="grid grid-cols-3 gap-3 max-w-md">
                            @foreach($newReleases->take(3) as $heroBook)
                                <a href="{{ route('books.show', $heroBook) }}" class="book-cover-tilt block rounded-xl overflow-hidden shadow-2xl border border-white/20 bg-brand-cream aspect-[2/3]">
                                    <img src="{{ $heroBook->thumb_url }}" alt="{{ $heroBook->localized('title') }}" class="w-full h-full object-cover">
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach

            @if($banners->count() > 1)
                <div class="mt-8 flex items-center justify-between">
                    <div class="flex gap-2">
                        @foreach($banners as $idx => $b)
                            <button type="button" @click="active = {{ $idx }}" aria-label="Slide {{ $idx + 1 }}"
                                    :class="active === {{ $idx }} ? 'w-8 bg-brand-red' : 'w-2.5 bg-white/40'"
                                    class="h-2.5 rounded-full transition-all duration-300"></button>
                        @endforeach
                    </div>
                    <div class="flex gap-2">
                        <button type="button" @click="prev()" aria-label="Previous slide" class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center">‹</button>
                        <button type="button" @click="next()" aria-label="Next slide" class="w-9 h-9 rounded-full bg-white/15 hover:bg-white/25 flex items-center justify-center">›</button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Browse by Category -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <x-section-heading :title="__('Browse by Category')" :href="route('shop.index')" />
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
            @foreach($categories as $cat)
                <a href="{{ route('categories.show', $cat) }}" class="group rounded-xl bg-white border border-brand-navy/10 p-3.5 hover:border-brand-red hover:shadow-md transition">
                    <span class="block font-semibold text-brand-navy group-hover:text-brand-red text-sm">{{ $cat->name_ne }}</span>
                    <span class="block text-xs text-brand-ink/65 mt-0.5">{{ $cat->name_en }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- New Releases -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-section-heading :title="__('New Releases')" :href="route('shop.index', ['sort' => 'newest'])" />
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach($newReleases as $book)
                <x-book-card :book="$book" />
            @endforeach
        </div>
    </section>

    <!-- Book of the Month Spotlight -->
    @if($bookOfMonth)
        <section class="bg-brand-navy text-white my-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                <div class="md:col-span-4 lg:col-span-3 flex justify-center">
                    <a href="{{ route('books.show', $bookOfMonth) }}" class="block w-52 sm:w-60 aspect-[2/3] rounded-xl overflow-hidden shadow-2xl ring-2 ring-brand-gold/60 book-cover-tilt">
                        <img src="{{ $bookOfMonth->cover_url }}" alt="{{ $bookOfMonth->localized('title') }}" loading="lazy" class="w-full h-full object-cover">
                    </a>
                </div>
                <div class="md:col-span-8 lg:col-span-9 space-y-4">
                    <span class="inline-flex items-center rounded-full bg-brand-gold px-3 py-1 text-xs font-bold uppercase tracking-wider text-white">
                        ★ {{ __('Book of the Month') }}
                    </span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-white">
                        <a href="{{ route('books.show', $bookOfMonth) }}" class="hover:text-brand-gold transition">{{ $bookOfMonth->localized('title') }}</a>
                    </h2>
                    <p class="text-sm text-brand-cream/85 font-medium">
                        {{ $bookOfMonth->authors->map(fn ($a) => $a->localized('name'))->implode(', ') }}
                        @if($bookOfMonth->publication_year_bs) • {{ ne_num($bookOfMonth->publication_year_bs) }} BS @endif
                    </p>
                    <p class="text-brand-cream/90 leading-relaxed max-w-2xl">
                        {{ Str::limit($bookOfMonth->localized('description'), 240) }}
                    </p>
                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        @if($bookOfMonth->default_format)
                            <span class="text-2xl font-bold text-brand-gold">{{ npr($bookOfMonth->default_format->effective_price) }}</span>
                        @endif
                        <a href="{{ route('books.show', $bookOfMonth) }}" class="btn-primary">{{ __('View Book Details') }}</a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Bestsellers -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <x-section-heading :title="__('Bestsellers')" :href="route('shop.index', ['sort' => 'bestselling'])" />
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
            @foreach($bestsellers as $book)
                <x-book-card :book="$book" />
            @endforeach
        </div>
    </section>

    <!-- Pustak Sansar Originals -->
    <section class="bg-white/60 border-y border-brand-navy/10 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-section-heading :title="__('Pustak Sansar Originals')" :href="route('shop.index', ['original' => 1])" />
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach($originals as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Authors -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <x-section-heading :title="__('Featured Authors')" :href="route('authors.index')" />
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($featuredAuthors as $author)
                <x-author-card :author="$author" />
            @endforeach
        </div>
    </section>

    <!-- Upcoming Books (Pre-order) -->
    @if($upcomingBooks->isNotEmpty())
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <x-section-heading :title="__('Upcoming Books')" :href="route('shop.index', ['upcoming' => 1])" />
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">
                @foreach($upcomingBooks as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
        </section>
    @endif

    <!-- Latest from the Blog & Upcoming Events -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-7">
            <x-section-heading :title="__('Latest from the Blog')" :href="route('blog.index')" />
            <div class="space-y-4">
                @foreach($latestPosts as $post)
                    <article class="bg-white rounded-xl border border-brand-navy/10 p-5 shadow-sm hover:shadow-book transition">
                        <div class="flex items-center gap-3 text-xs text-brand-ink/60 mb-1.5">
                            <span class="font-semibold text-brand-red">{{ $post->category }}</span>
                            <span>•</span>
                            <span>{{ bs_date($post->published_at) }}</span>
                            <span>•</span>
                            <span>{{ ne_num($post->reading_time_minutes) }} {{ __('min read') }}</span>
                        </div>
                        <h3 class="font-serif text-lg font-bold text-brand-navy hover:text-brand-red transition">
                            <a href="{{ route('blog.show', $post) }}">{{ $post->localized('title') }}</a>
                        </h3>
                        <p class="mt-1.5 text-sm text-brand-ink/75 line-clamp-2">{{ $post->localized('excerpt') }}</p>
                    </article>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-5">
            <x-section-heading :title="__('Upcoming Events')" :href="route('events.index')" />
            <div class="space-y-4">
                @foreach($upcomingEvents as $event)
                    <div class="bg-white rounded-xl border border-brand-navy/10 p-5 shadow-sm flex flex-col gap-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="rounded bg-brand-navy/10 text-brand-navy px-2.5 py-0.5 font-semibold uppercase">{{ $event->event_type }}</span>
                            <span class="font-semibold text-brand-red">{{ bs_date($event->starts_at) }}</span>
                        </div>
                        <h3 class="font-serif font-bold text-brand-navy text-base">
                            <a href="{{ route('events.show', $event) }}" class="hover:text-brand-red transition">{{ $event->localized('title') }}</a>
                        </h3>
                        <p class="text-xs text-brand-ink/70">{{ $event->localized('venue') }} • {{ $event->city }}</p>
                        <a href="{{ route('events.show', $event) }}" class="text-xs font-semibold text-brand-red hover:underline mt-1">{{ __('RSVP Now') }} →</a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    @if($testimonials->isNotEmpty())
        <section class="bg-white/80 border-y border-brand-navy/10 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <x-section-heading :title="__('Reader Testimonials')" />
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach($testimonials as $t)
                        <blockquote class="bg-brand-cream rounded-xl border border-brand-navy/10 p-6 shadow-sm flex flex-col justify-between">
                            <p class="text-sm text-brand-ink/85 italic leading-relaxed">“{{ $t->localized('quote') }}”</p>
                            <footer class="mt-4 pt-3 border-t border-brand-navy/10">
                                <div class="font-bold text-brand-navy text-sm">{{ $t->localized('name') }}</div>
                                <div class="text-xs text-brand-ink/60">{{ $t->localized('role') }}</div>
                            </footer>
                        </blockquote>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Newsletter Signup -->
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
        <div class="rounded-2xl bg-brand-navy text-white p-8 sm:p-10 shadow-xl text-center">
            <h2 class="font-serif text-2xl sm:text-3xl font-bold text-white">{{ __('Join Pustak Sansar Literary Dispatches') }}</h2>
            <p class="mt-2 text-sm text-brand-cream/85 max-w-xl mx-auto">
                {{ app()->getLocale() === 'ne' ? 'नयाँ पुस्तक प्रकाशन, लेखक अन्तर्वार्ता र काठमाडौं–पोखराका साहित्यिक कार्यक्रमहरूको जानकारी सिधै इमेलमा प्राप्त गर्नुहोस्।' : 'Get monthly new releases, author interviews, and Kathmandu & Pokhara book launch invitations straight to your inbox.' }}
            </p>
            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="mt-6 flex flex-col sm:flex-row gap-3 max-w-lg mx-auto">
                @csrf
                <input type="email" name="email" required placeholder="you@example.com" class="flex-1 rounded-lg border-0 text-brand-ink px-4 py-2.5 text-sm">
                <button type="submit" class="btn-primary px-6 py-2.5">{{ __('Subscribe') }}</button>
            </form>
        </div>
    </section>
@endsection
