@props(['book'])

@php
    $format = $book->default_format;
    $author = $book->authors->first();
    $discount = $format?->discount_percent ?? 0;
@endphp

<article class="book-card-3d group flex flex-col bg-white rounded-xl border border-brand-navy/10 p-3.5 shadow-sm hover:shadow-book transition duration-300">
    <div class="relative mb-3.5">
        <a href="{{ route('books.show', $book) }}" class="block aspect-[2/3] overflow-hidden rounded-lg bg-brand-cream book-cover-tilt"
           @if($book->cover_blur) style="background-image: url('{{ $book->cover_blur }}'); background-size: cover;" @endif>
            <img
                src="{{ $book->thumb_url }}"
                alt="{{ $book->localized('title') }}"
                loading="lazy"
                width="300"
                height="450"
                class="w-full h-full object-cover transition duration-500 group-hover:scale-[1.03]"
            >
        </a>

        <div class="absolute top-2 left-2 flex flex-col gap-1">
            @if($discount > 0)
                <span class="inline-flex items-center rounded-md bg-brand-red px-2 py-0.5 text-[11px] font-bold text-white shadow-sm">
                    -{{ ne_num($discount) }}%
                </span>
            @endif
            @if($book->is_bestseller)
                <span class="inline-flex items-center rounded-md bg-brand-gold px-2 py-0.5 text-[11px] font-bold text-white shadow-sm">
                    {{ __('Bestseller') }}
                </span>
            @endif
            @if($book->is_pustak_sansar_original)
                <span class="inline-flex items-center rounded-md bg-brand-navy px-2 py-0.5 text-[11px] font-semibold text-white shadow-sm">
                    {{ __('Original') }}
                </span>
            @endif
            @if($book->is_upcoming)
                <span class="inline-flex items-center rounded-md bg-amber-600 px-2 py-0.5 text-[11px] font-semibold text-white shadow-sm">
                    {{ __('Pre-Order') }}
                </span>
            @endif
        </div>

        @auth
            <form action="{{ route('wishlist.toggle', $book) }}" method="POST" class="absolute top-2 right-2">
                @csrf
                <button type="submit" title="{{ __('Wishlist') }}"
                        class="w-8 h-8 rounded-full bg-white/90 backdrop-blur flex items-center justify-center text-brand-navy hover:text-brand-red shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                </button>
            </form>
        @endauth
    </div>

    <div class="flex-1 flex flex-col">
        @if($book->categories->first())
            <a href="{{ route('categories.show', $book->categories->first()) }}" class="text-[11px] font-semibold uppercase tracking-wider text-brand-red/90 hover:underline">
                {{ $book->categories->first()->localized('name') }}
            </a>
        @endif

        <h3 class="mt-1 font-semibold text-brand-navy leading-snug line-clamp-2 text-sm sm:text-base">
            <a href="{{ route('books.show', $book) }}" class="hover:text-brand-red transition">
                {{ $book->localized('title') }}
            </a>
        </h3>

        @if($author)
            <p class="mt-0.5 text-xs text-brand-ink/70 truncate">
                <a href="{{ route('authors.show', $author) }}" class="hover:text-brand-navy">{{ $author->localized('name') }}</a>
            </p>
        @endif

        <div class="mt-2">
            <x-rating-stars :rating="$book->rating_avg" :count="$book->rating_count" />
        </div>

        <div class="mt-auto pt-3 flex items-center justify-between gap-2 border-t border-brand-navy/5">
            @if($format)
                <x-price :price="$format->price" :sale-price="$format->sale_price" size="sm" />
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf
                    <input type="hidden" name="book_format_id" value="{{ $format->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit"
                            class="inline-flex items-center gap-1 rounded-lg bg-brand-navy px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-brand-red transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>{{ $book->is_upcoming ? __('Pre-Order') : __('Add') }}</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
</article>
