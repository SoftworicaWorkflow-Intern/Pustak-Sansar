@props([
    'price' => 0,
    'salePrice' => null,
    'size' => 'md',
])

@php
    $hasDiscount = $salePrice !== null && (float) $salePrice > 0 && (float) $salePrice < (float) $price;
    $sizeClasses = match ($size) {
        'lg' => 'text-2xl font-bold',
        'sm' => 'text-sm font-semibold',
        default => 'text-base font-bold',
    };
@endphp

<div {{ $attributes->merge(['class' => 'inline-flex items-baseline gap-2 flex-wrap']) }}>
    @if($hasDiscount)
        <span class="{{ $sizeClasses }} text-brand-red">{{ npr($salePrice) }}</span>
        <span class="text-xs sm:text-sm text-brand-ink/50 line-through">{{ npr($price) }}</span>
    @else
        <span class="{{ $sizeClasses }} text-brand-navy">{{ npr($price) }}</span>
    @endif
</div>
