@props(['variant' => 'dark'])

@php
    $links = [
        [
            'name' => 'Facebook',
            'url' => site_setting('facebook_url', 'https://facebook.com/pustaksansar'),
            'svg' => '<path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/>',
        ],
        [
            'name' => 'Instagram',
            'url' => site_setting('instagram_url', 'https://instagram.com/pustaksansar'),
            'svg' => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
        ],
        [
            'name' => 'YouTube',
            'url' => site_setting('youtube_url', 'https://youtube.com/@pustaksansar'),
            'svg' => '<path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/>',
        ],
        [
            'name' => 'TikTok',
            'url' => site_setting('tiktok_url', 'https://tiktok.com/@pustaksansar'),
            'svg' => '<path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/>',
        ],
        [
            'name' => 'X (Twitter)',
            'url' => site_setting('x_url', 'https://x.com/pustaksansar'),
            'svg' => '<path d="M4 4l16 16m0-16L4 20"/>',
        ],
    ];

    $btnClass = $variant === 'light'
        ? 'w-9 h-9 rounded-full bg-brand-cream border border-brand-navy/15 text-brand-navy hover:bg-brand-red hover:text-white hover:border-brand-red'
        : 'w-9 h-9 rounded-full bg-white/10 text-white/90 hover:bg-brand-red hover:text-white';
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-center gap-2']) }}>
    @foreach($links as $item)
        @if(!empty($item['url']))
            <a href="{{ $item['url'] }}"
               target="_blank"
               rel="noopener noreferrer"
               aria-label="{{ $item['name'] }}"
               title="{{ $item['name'] }}"
               class="{{ $btnClass }} inline-flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    {!! $item['svg'] !!}
                </svg>
            </a>
        @endif
    @endforeach
</div>
