@props(['author'])

<a href="{{ route('authors.show', $author) }}" class="group flex flex-col items-center text-center bg-white rounded-xl border border-brand-navy/10 p-5 shadow-sm hover:shadow-book hover:-translate-y-1 transition duration-300">
    <div class="w-24 h-24 rounded-full overflow-hidden ring-2 ring-brand-gold/40 group-hover:ring-brand-red transition mb-3.5 bg-brand-cream">
        <img
            src="{{ $author->photo_url }}"
            alt="{{ $author->localized('name') }}"
            loading="lazy"
            width="96"
            height="96"
            class="w-full h-full object-cover"
        >
    </div>
    <h3 class="font-serif font-bold text-brand-navy group-hover:text-brand-red transition text-base line-clamp-1">
        {{ $author->localized('name') }}
    </h3>
    <p class="mt-1 text-xs text-brand-ink/65 line-clamp-2">
        {{ Str::limit($author->localized('bio'), 80) }}
    </p>
    @if(isset($author->books_count))
        <span class="mt-3 inline-flex items-center rounded-full bg-brand-cream px-2.5 py-0.5 text-[11px] font-semibold text-brand-navy">
            {{ ne_num($author->books_count) }} {{ __('Books') }}
        </span>
    @endif
</a>
