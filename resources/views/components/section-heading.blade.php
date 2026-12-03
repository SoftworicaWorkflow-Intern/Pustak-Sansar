@props([
    'title',
    'subtitle' => null,
    'href' => null,
    'linkLabel' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8']) }}>
    <div>
        <h2 class="heading-accent font-serif text-2xl sm:text-3xl font-bold text-brand-navy tracking-tight">
            {{ $title }}
        </h2>
        @if($subtitle)
            <p class="mt-2 text-sm sm:text-base text-brand-ink/70 max-w-2xl">{{ $subtitle }}</p>
        @endif
    </div>
    @if($href)
        <a href="{{ $href }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-red hover:text-brand-navy transition whitespace-nowrap">
            <span>{{ $linkLabel ?? __('View All') }}</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        </a>
    @endif
</div>
