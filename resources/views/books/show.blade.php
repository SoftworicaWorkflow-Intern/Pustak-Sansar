@extends('layouts.storefront')

@section('title', $book->meta_title ?: ($book->localized('title') . ' — Pustak Sansar'))
@section('meta_description', $book->meta_description ?: Str::limit(strip_tags($book->localized('description')), 155))
@section('og_type', 'book')
@section('og_image', $book->cover_url)

@push('schema')
@php
    $defaultFmt = $book->default_format;
    $schemaData = [
        '@context' => 'https://schema.org',
        '@type' => ['Book', 'Product'],
        'name' => $book->localized('title'),
        'isbn' => $book->isbn,
        'inLanguage' => $book->language,
        'numberOfPages' => $book->pages,
        'image' => $book->cover_url,
        'author' => $book->authors->map(fn ($a) => ['@type' => 'Person', 'name' => $a->localized('name')])->values()->all(),
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => $book->rating_avg,
            'reviewCount' => max(1, $book->rating_count),
        ],
    ];
    if ($defaultFmt) {
        $schemaData['offers'] = [
            '@type' => 'Offer',
            'priceCurrency' => 'NPR',
            'price' => $defaultFmt->effective_price,
            'availability' => $defaultFmt->is_in_stock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
            'url' => route('books.show', $book),
        ];
    }
@endphp
<script type="application/ld+json">{!! json_encode($schemaData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>
@endpush

@section('content')
    @php
        $formatsPayload = $book->activeFormats->map(fn ($f) => [
            'id' => $f->id,
            'format' => $f->format,
            'label' => $f->format_label,
            'price' => $f->price,
            'sale_price' => $f->sale_price,
            'effective_price' => $f->effective_price,
            'price_formatted' => npr($f->effective_price),
            'original_formatted' => npr($f->price),
            'discount' => $f->discount_percent,
            'in_stock' => $f->is_in_stock,
            'stock' => $f->stock,
        ])->values();
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
         x-data="{
            formats: {{ Js::from($formatsPayload) }},
            selectedId: {{ $book->default_format?->id ?? 0 }},
            qty: 1,
            sampleModal: false,
            get current() { return this.formats.find(f => f.id === this.selectedId) || this.formats[0] || null; }
         }">
        <!-- Breadcrumb -->
        <nav class="text-xs text-brand-ink/60 mb-6 flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="hover:text-brand-navy">{{ __('Home') }}</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-brand-navy">{{ __('Shop') }}</a>
            @if($book->categories->first())
                <span>/</span>
                <a href="{{ route('categories.show', $book->categories->first()) }}" class="hover:text-brand-navy">{{ $book->categories->first()->localized('name') }}</a>
            @endif
            <span>/</span>
            <span class="text-brand-navy font-semibold">{{ $book->localized('title') }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-8 shadow-sm">
            <!-- Cover & Sample -->
            <div class="lg:col-span-4 space-y-4">
                <div class="aspect-[2/3] rounded-xl overflow-hidden shadow-book bg-brand-cream border border-brand-navy/10">
                    <img src="{{ $book->cover_url }}" alt="{{ $book->localized('title') }}" class="w-full h-full object-cover">
                </div>

                @if($book->sample_pdf)
                    <button type="button" @click="sampleModal = true" class="btn-outline w-full">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        <span>{{ __('Read a Sample') }} (PDF)</span>
                    </button>
                @endif
            </div>

            <!-- Book Details & Actions -->
            <div class="lg:col-span-8 space-y-5">
                <div class="flex flex-wrap gap-2">
                    @if($book->is_pustak_sansar_original)
                        <span class="rounded-full bg-brand-navy px-3 py-0.5 text-xs font-semibold text-white">{{ __('Pustak Sansar Originals') }}</span>
                    @endif
                    @if($book->is_bestseller)
                        <span class="rounded-full bg-brand-gold px-3 py-0.5 text-xs font-semibold text-white">{{ __('Bestseller') }}</span>
                    @endif
                    @if($book->is_upcoming)
                        <span class="rounded-full bg-amber-600 px-3 py-0.5 text-xs font-semibold text-white">{{ __('Pre-Order') }}</span>
                    @endif
                </div>

                <div>
                    <h1 class="font-serif text-2xl sm:text-4xl font-bold text-brand-navy">{{ $book->localized('title') }}</h1>
                    @if($book->localized('subtitle'))
                        <p class="mt-1 text-base text-brand-ink/70">{{ $book->localized('subtitle') }}</p>
                    @endif
                    <p class="mt-2 text-sm text-brand-ink/80">
                        {{ __('By') }}:
                        @foreach($book->authors as $a)
                            <a href="{{ route('authors.show', $a) }}" class="font-semibold text-brand-red hover:underline">{{ $a->localized('name') }}</a>@if(!$loop->last), @endif
                        @endforeach
                        @if($book->translators->isNotEmpty())
                            • {{ __('Translator') }}: <span class="font-medium">{{ $book->translators->map(fn ($t) => $t->localized('name'))->implode(', ') }}</span>
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <x-rating-stars :rating="$book->rating_avg" :count="$book->rating_count" size="md" />
                    <span class="text-xs text-brand-ink/60">{{ ne_num($book->sales_count) }} {{ __('readers') }}</span>
                </div>

                <!-- Format Selector -->
                <div class="space-y-2">
                    <span class="block text-xs font-semibold uppercase tracking-wider text-brand-ink/60">{{ __('Select Format') }}</span>
                    <div class="flex flex-wrap gap-2.5">
                        <template x-for="fmt in formats" :key="fmt.id">
                            <button type="button" @click="selectedId = fmt.id"
                                    :class="selectedId === fmt.id ? 'border-brand-navy bg-brand-navy text-white' : 'border-brand-navy/20 bg-brand-cream text-brand-navy hover:border-brand-navy'"
                                    class="rounded-xl border px-4 py-2 text-xs sm:text-sm font-semibold transition">
                                <span x-text="fmt.label"></span> — <span x-text="fmt.price_formatted"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Active Price & Stock -->
                <div class="flex flex-wrap items-center gap-4 pt-1" x-show="current">
                    <span class="text-3xl font-bold text-brand-red" x-text="current?.price_formatted"></span>
                    <template x-if="current && current.discount > 0">
                        <div class="flex items-center gap-2">
                            <span class="text-base text-brand-ink/45 line-through" x-text="current.original_formatted"></span>
                            <span class="rounded bg-brand-red/10 text-brand-red px-2 py-0.5 text-xs font-bold" x-text="'-' + current.discount + '%'"></span>
                        </div>
                    </template>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full"
                          :class="current?.in_stock ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-brand-red'"
                          x-text="current?.in_stock ? '{{ __('In Stock') }}' : '{{ __('Out of Stock') }}'"></span>
                </div>

                <!-- Cart / Buy / Wishlist Forms -->
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <form action="{{ route('cart.add') }}" method="POST" class="flex flex-wrap items-center gap-3">
                        @csrf
                        <input type="hidden" name="book_format_id" :value="selectedId">
                        <input type="number" name="quantity" x-model="qty" min="1" max="50" class="w-20 rounded-lg border-brand-navy/25 text-center text-sm font-semibold">
                        <button type="submit" class="btn-navy px-6 py-3">
                            {{ $book->is_upcoming ? __('Pre-Order Now') : __('Add to Cart') }}
                        </button>
                        <button type="submit" name="buy_now" value="1" class="btn-primary px-6 py-3">
                            {{ __('Buy Now') }}
                        </button>
                    </form>

                    @auth
                        <form action="{{ route('wishlist.toggle', $book) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-outline py-3">
                                {{ $inWishlist ? '♥ ' . __('Saved in Wishlist') : '♡ ' . __('Wishlist') }}
                            </button>
                        </form>
                    @endauth
                </div>

                <!-- Metadata Table -->
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 pt-4 border-t border-brand-navy/10 text-xs">
                    <div><span class="text-brand-ink/55 block">{{ __('ISBN') }}</span><strong class="text-brand-navy">{{ $book->isbn ?: '—' }}</strong></div>
                    <div><span class="text-brand-ink/55 block">{{ __('Publisher') }}</span>
                        @if($book->publisher)
                            <a href="{{ route('publishers.show', $book->publisher) }}" class="font-bold text-brand-navy hover:underline">{{ $book->publisher->localized('name') }}</a>
                        @else — @endif
                    </div>
                    <div><span class="text-brand-ink/55 block">{{ __('Language') }}</span><strong class="text-brand-navy">{{ $book->language }}</strong></div>
                    <div><span class="text-brand-ink/55 block">{{ __('Pages') }}</span><strong class="text-brand-navy">{{ $book->pages ? ne_num($book->pages) : '—' }}</strong></div>
                    <div><span class="text-brand-ink/55 block">{{ __('Edition') }}</span><strong class="text-brand-navy">{{ $book->edition ?: '1st Edition' }}</strong></div>
                    <div><span class="text-brand-ink/55 block">{{ __('Publication Year') }}</span>
                        <strong class="text-brand-navy">
                            @if($book->publication_year_bs) {{ ne_num($book->publication_year_bs) }} BS @endif
                            @if($book->publication_year_ad) ({{ $book->publication_year_ad }} AD) @endif
                        </strong>
                    </div>
                    @if($book->series)
                        <div class="col-span-2"><span class="text-brand-ink/55 block">{{ __('Series') }}</span>
                            <a href="{{ route('series.show', $book->series) }}" class="font-bold text-brand-red hover:underline">{{ $book->series->localized('name') }} #{{ $book->series_number }}</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Description, Table of Contents, Author Bio -->
        <div class="mt-10 grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm">
                    <h2 class="heading-accent font-serif text-xl font-bold text-brand-navy mb-4">{{ __('About This Book') }}</h2>
                    <div class="prose max-w-none text-brand-ink/85 leading-relaxed">
                        {!! nl2br(e($book->localized('description'))) !!}
                    </div>
                </div>

                @if($book->localized('toc'))
                    <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm">
                        <h2 class="heading-accent font-serif text-xl font-bold text-brand-navy mb-4">{{ __('Table of Contents') }}</h2>
                        <div class="text-sm text-brand-ink/80 whitespace-pre-line leading-relaxed">{{ $book->localized('toc') }}</div>
                    </div>
                @endif

                <!-- Reviews & Ratings -->
                <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm space-y-5">
                    <h2 class="heading-accent font-serif text-xl font-bold text-brand-navy">{{ __('Reviews & Ratings') }}</h2>

                    @auth
                        <form action="{{ route('books.reviews.store', $book) }}" method="POST" class="bg-brand-cream rounded-xl p-4 space-y-3 border border-brand-navy/10">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Your Rating') }}</label>
                                    <select name="rating" class="w-full rounded-lg border-brand-navy/20 text-sm">
                                        <option value="5">★★★★★ (5)</option>
                                        <option value="4">★★★★☆ (4)</option>
                                        <option value="3">★★★☆☆ (3)</option>
                                        <option value="2">★★☆☆☆ (2)</option>
                                        <option value="1">★☆☆☆☆ (1)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Headline') }}</label>
                                    <input type="text" name="title" placeholder="Short summary..." class="w-full rounded-lg border-brand-navy/20 text-sm">
                                </div>
                            </div>
                            <textarea name="comment" rows="3" required placeholder="{{ __('Share your thoughts with fellow readers...') }}" class="w-full rounded-lg border-brand-navy/20 text-sm"></textarea>
                            <button type="submit" class="btn-navy text-xs">{{ __('Submit Review') }}</button>
                        </form>
                    @else
                        <p class="text-sm text-brand-ink/70"><a href="{{ route('login') }}" class="text-brand-red font-semibold hover:underline">{{ __('Login') }}</a> {{ __('to write a review for this book.') }}</p>
                    @endauth

                    <div class="divide-y divide-brand-navy/10">
                        @forelse($book->approvedReviews as $review)
                            <div class="py-4">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="font-semibold text-sm text-brand-navy">
                                        {{ $review->user?->name }}
                                        @if($review->is_verified_purchase)
                                            <span class="ml-1.5 rounded bg-emerald-50 text-emerald-700 px-2 py-0.5 text-[11px]">{{ __('Verified Purchase') }}</span>
                                        @endif
                                    </div>
                                    <x-rating-stars :rating="$review->rating" />
                                </div>
                                @if($review->title)<p class="mt-1 font-semibold text-sm">{{ $review->title }}</p>@endif
                                <p class="mt-1 text-sm text-brand-ink/80">{{ $review->comment }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-brand-ink/60 py-2">{{ __('No reviews yet. Be the first to review!') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Author Bio Sidebar -->
            <div class="space-y-6">
                @foreach($book->authors as $author)
                    <div class="bg-white rounded-2xl border border-brand-navy/10 p-6 shadow-sm">
                        <h3 class="font-serif text-lg font-bold text-brand-navy mb-4">{{ __('About the Author') }}</h3>
                        <div class="flex items-center gap-3 mb-3">
                            <img src="{{ $author->photo_url }}" alt="{{ $author->localized('name') }}" class="w-16 h-16 rounded-full object-cover ring-2 ring-brand-gold/40">
                            <div>
                                <a href="{{ route('authors.show', $author) }}" class="font-bold text-brand-navy hover:text-brand-red">{{ $author->localized('name') }}</a>
                            </div>
                        </div>
                        <p class="text-sm text-brand-ink/80 leading-relaxed">{{ $author->localized('bio') }}</p>
                        <a href="{{ route('authors.show', $author) }}" class="mt-3 inline-block text-xs font-semibold text-brand-red hover:underline">{{ __('View Author Profile') }} →</a>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- More by This Author -->
        @if($moreByAuthor->isNotEmpty())
            <section class="mt-12">
                <x-section-heading :title="__('More by This Author')" />
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
                    @foreach($moreByAuthor as $item)
                        <x-book-card :book="$item" />
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Related Books -->
        @if($relatedBooks->isNotEmpty())
            <section class="mt-12">
                <x-section-heading :title="__('Related Books')" />
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">
                    @foreach($relatedBooks as $item)
                        <x-book-card :book="$item" />
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Sample Chapter PDF Modal -->
        @if($book->sample_pdf)
            <div x-show="sampleModal" x-cloak class="fixed inset-0 z-50 bg-black/70 flex items-center justify-center p-4" @keydown.escape.window="sampleModal = false">
                <div class="bg-white rounded-2xl max-w-4xl w-full h-[85vh] flex flex-col overflow-hidden shadow-2xl">
                    <div class="px-5 py-3 bg-brand-navy text-white flex items-center justify-between">
                        <span class="font-serif font-bold">{{ $book->localized('title') }} — {{ __('Read a Sample') }}</span>
                        <button type="button" @click="sampleModal = false" class="text-white/80 hover:text-white text-xl leading-none">✕</button>
                    </div>
                    <iframe src="{{ asset('storage/' . ltrim($book->sample_pdf, '/')) }}" class="flex-1 w-full border-0" title="Sample Chapter PDF"></iframe>
                </div>
            </div>
        @endif
    </div>
@endsection
