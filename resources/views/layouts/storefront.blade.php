<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ne' ? 'ne' : 'en' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', site_setting('seo_default_title', 'Pustak Sansar (पुस्तक संसार) — Nepali Books • Better Tomorrows'))</title>
    <meta name="description" content="@yield('meta_description', site_setting('seo_default_description', 'Nepali Books • Better Tomorrows. Shop Nepali novels, poetry, history, and Pustak Sansar Originals.'))">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

    <!-- Open Graph / Twitter -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'Pustak Sansar — Nepali Books • Better Tomorrows')">
    <meta property="og:description" content="@yield('meta_description', site_setting('seo_default_description'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="@yield('og_image', asset('images/logo.png'))">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Mukta:wght@400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('schema')
    @stack('head')
</head>
<body class="min-h-screen flex flex-col bg-brand-cream text-brand-ink">
    @php
        $cartCount = app(\App\Services\CartService::class)->count();
        $isNepali = app()->getLocale() === 'ne';
        $numMode = session('numeral_mode', app()->getLocale());
    @endphp

    <!-- Top Utility Bar -->
    <div class="bg-brand-navy text-white text-[11px]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-1 flex flex-wrap items-center justify-between gap-2">
            <p class="flex items-center gap-1.5 text-brand-cream/90 font-medium truncate">
                <span class="inline-block w-1.5 h-1.5 rounded-full bg-brand-red shrink-0"></span>
                <span class="truncate">{{ $isNepali ? site_setting('free_shipping_notice_ne', __('Free delivery above NPR 1,500 inside Kathmandu Valley')) : site_setting('free_shipping_notice_en', __('Free delivery above NPR 1,500 inside Kathmandu Valley')) }}</span>
            </p>

            <div class="flex items-center gap-2.5 sm:gap-3 ml-auto shrink-0">
                <!-- Language Switcher -->
                <div class="inline-flex items-center rounded bg-white/10 p-0.5">
                    <a href="{{ route('locale.switch', 'ne') }}"
                       class="px-1.5 py-0.5 rounded text-[10px] font-semibold transition {{ $isNepali ? 'bg-brand-red text-white' : 'text-white/80 hover:text-white' }}">
                        नेपाली
                    </a>
                    <a href="{{ route('locale.switch', 'en') }}"
                       class="px-1.5 py-0.5 rounded text-[10px] font-semibold transition {{ !$isNepali ? 'bg-brand-red text-white' : 'text-white/80 hover:text-white' }}">
                        English
                    </a>
                </div>

                <!-- Numeral Switcher -->
                <a href="{{ route('numerals.switch', $numMode === 'ne' ? 'en' : 'ne') }}"
                   title="Toggle Nepali/English Numerals"
                   class="hidden sm:inline-flex items-center px-1.5 py-0.5 rounded bg-white/10 hover:bg-white/20 text-[10px] font-medium transition">
                    {{ $numMode === 'ne' ? '१२३' : '123' }}
                </a>

                @auth
                    @if(auth()->user()->hasAnyRole(['Admin', 'Editor']))
                        <a href="{{ route('admin.dashboard') }}" class="text-brand-gold font-semibold hover:underline">
                            {{ __('Admin Panel') }}
                        </a>
                    @endif
                    <a href="{{ route('customer.dashboard') }}" class="hover:text-brand-gold transition font-medium">
                        {{ auth()->user()->name }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-white/80 hover:text-white transition">{{ __('Logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-brand-gold transition">{{ __('Login') }}</a>
                    <a href="{{ route('register') }}" class="rounded bg-white/15 px-2 py-0.5 hover:bg-brand-red transition">{{ __('Register') }}</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Sticky Compact Header -->
    <header x-data="{ mobileOpen: false, megaOpen: false }" class="sticky top-0 z-40 bg-brand-cream/95 backdrop-blur border-b border-brand-navy/10 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4 h-16">
                <!-- Brand Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0 py-1">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="Pustak Sansar" class="h-11 w-11 rounded-md object-contain sm:hidden">
                    <img src="{{ asset('images/logo.png') }}" alt="पुस्तक संसार • Pustak Sansar" class="hidden sm:block h-14 w-auto object-contain rounded">
                    <div class="sm:hidden leading-tight">
                        <span class="block font-bold text-brand-navy text-sm">पुस्तक संसार</span>
                        <span class="block text-[9px] tracking-widest uppercase text-brand-ink/70">Pustak Sansar</span>
                    </div>
                </a>

                <!-- Minimal Live Search Bar -->
                <div class="hidden md:block flex-1 max-w-md relative"
                     x-data="{
                        query: '{{ request('q') }}',
                        results: [],
                        open: false,
                        loading: false,
                        async search() {
                            if (this.query.trim().length < 2) { this.results = []; this.open = false; return; }
                            this.loading = true;
                            try {
                                const res = await fetch('{{ route('api.search.suggestions') }}?q=' + encodeURIComponent(this.query));
                                this.results = await res.json();
                                this.open = true;
                            } catch (e) { this.results = []; }
                            this.loading = false;
                        }
                     }"
                     @click.outside="open = false">
                    <form action="{{ route('shop.index') }}" method="GET" class="relative">
                        <input
                            type="search"
                            name="q"
                            x-model="query"
                            @input.debounce.250ms="search()"
                            @focus="if (results.length) open = true"
                            placeholder="{{ __('Search books, authors, ISBN...') }}"
                            class="w-full rounded-full border-brand-navy/15 bg-white/95 pl-4 pr-10 py-1.5 text-xs sm:text-sm text-brand-ink placeholder:text-brand-ink/45 focus:border-brand-navy focus:ring-1 focus:ring-brand-navy"
                        >
                        <button type="submit" aria-label="Search" class="absolute right-1.5 top-1/2 -translate-y-1/2 rounded-full p-1 text-brand-navy hover:text-brand-red transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </button>
                    </form>

                    <!-- Live Search Suggestions Dropdown -->
                    <div x-show="open" x-cloak class="absolute left-0 right-0 mt-1.5 bg-white rounded-xl shadow-xl border border-brand-navy/10 overflow-hidden z-50">
                        <template x-if="results.length === 0 && !loading">
                            <div class="px-4 py-3 text-sm text-brand-ink/60">{{ __('No matching books found.') }}</div>
                        </template>
                        <template x-for="item in results" :key="item.url">
                            <a :href="item.url" class="flex items-center gap-3 px-4 py-2 hover:bg-brand-cream transition border-b border-brand-navy/5 last:border-none">
                                <img :src="item.thumb" :alt="item.title" class="w-8 h-11 object-cover rounded shadow-sm bg-brand-cream">
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-brand-navy truncate" x-text="item.title"></p>
                                    <p class="text-xs text-brand-ink/60 truncate" x-text="item.author + (item.isbn ? ' • ' + item.isbn : '')"></p>
                                </div>
                                <span class="text-xs font-bold text-brand-red shrink-0" x-text="item.price"></span>
                            </a>
                        </template>
                    </div>
                </div>

                <!-- Right Controls -->
                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <a href="{{ route('orders.track') }}" class="hidden lg:inline-flex items-center gap-1.5 text-xs font-medium text-brand-navy hover:text-brand-red transition px-2 py-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/></svg>
                        <span>{{ __('Order Tracking') }}</span>
                    </a>

                    <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-1.5 rounded-full bg-brand-navy px-3 py-1.5 text-xs font-semibold text-white hover:bg-brand-red transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span class="hidden sm:inline">{{ __('Cart') }}</span>
                        <span class="inline-flex items-center justify-center min-w-[18px] h-4 px-1 rounded-full bg-brand-red text-white text-[10px] font-bold">
                            {{ ne_num($cartCount) }}
                        </span>
                    </a>

                    <button @click="mobileOpen = !mobileOpen" type="button" aria-label="Menu" class="md:hidden p-1.5 rounded-lg text-brand-navy hover:bg-brand-navy/10">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>

            <!-- Compact Navigation Bar -->
            <nav class="hidden md:flex items-center justify-between border-t border-brand-navy/5 h-9 text-[13px] font-medium">
                <div class="flex items-center gap-5">
                    <div class="relative" @mouseenter="megaOpen = true" @mouseleave="megaOpen = false">
                        <button @click="megaOpen = !megaOpen" type="button" class="inline-flex items-center gap-1 text-brand-navy hover:text-brand-red font-semibold py-1">
                            <span>{{ __('Categories') }}</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <!-- Mega Menu Dropdown -->
                        <div x-show="megaOpen" x-cloak x-transition class="absolute left-0 top-full w-[620px] bg-white rounded-xl shadow-2xl border border-brand-navy/10 p-5 z-50">
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                                @foreach($navCategories ?? [] as $cat)
                                    <a href="{{ route('categories.show', $cat) }}" class="flex flex-col rounded-lg p-2.5 hover:bg-brand-cream transition">
                                        <span class="font-semibold text-brand-navy text-sm">{{ $cat->name_ne }}</span>
                                        <span class="text-xs text-brand-ink/60">{{ $cat->name_en }}</span>
                                    </a>
                                @endforeach
                            </div>
                            <div class="mt-4 pt-3 border-t border-brand-navy/10 flex items-center justify-between text-xs">
                                <a href="{{ route('shop.index', ['original' => 1]) }}" class="font-semibold text-brand-red hover:underline">{{ __('Pustak Sansar Originals') }} →</a>
                                <a href="{{ route('shop.index') }}" class="font-semibold text-brand-navy hover:underline">{{ __('View All') }} →</a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('shop.index') }}" class="hover:text-brand-red transition {{ request()->routeIs('shop.*') ? 'text-brand-red font-semibold' : 'text-brand-navy/85' }}">{{ __('Shop') }}</a>
                    <a href="{{ route('authors.index') }}" class="hover:text-brand-red transition {{ request()->routeIs('authors.*') ? 'text-brand-red font-semibold' : 'text-brand-navy/85' }}">{{ __('Authors') }}</a>
                    <a href="{{ route('blog.index') }}" class="hover:text-brand-red transition {{ request()->routeIs('blog.*') ? 'text-brand-red font-semibold' : 'text-brand-navy/85' }}">{{ __('Blog') }}</a>
                    <a href="{{ route('events.index') }}" class="hover:text-brand-red transition {{ request()->routeIs('events.*') ? 'text-brand-red font-semibold' : 'text-brand-navy/85' }}">{{ __('Events') }}</a>
                    <a href="{{ route('manuscripts.create') }}" class="hover:text-brand-red transition {{ request()->routeIs('manuscripts.*') ? 'text-brand-red font-semibold' : 'text-brand-navy/85' }}">{{ __('Submit Manuscript') }}</a>
                    <a href="{{ route('contact.show') }}" class="hover:text-brand-red transition {{ request()->routeIs('contact.*') ? 'text-brand-red font-semibold' : 'text-brand-navy/85' }}">{{ __('Contact') }}</a>
                </div>
                <span class="text-[11px] text-brand-gold font-medium hidden lg:inline">
                    {{ __('Nepali Books • Better Tomorrows') }}
                </span>
            </nav>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-brand-navy/10 bg-white px-4 py-4 space-y-3">
            <form action="{{ route('shop.index') }}" method="GET" class="flex gap-2">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Search books, authors, ISBN...') }}" class="w-full rounded-lg border-brand-navy/20 text-sm">
                <button type="submit" class="btn-navy px-3 py-2 text-xs">{{ __('Go') }}</button>
            </form>
            <div class="grid grid-cols-2 gap-2 text-sm font-medium">
                <a href="{{ route('shop.index') }}" class="py-1.5 text-brand-navy">{{ __('Shop') }}</a>
                <a href="{{ route('authors.index') }}" class="py-1.5 text-brand-navy">{{ __('Authors') }}</a>
                <a href="{{ route('blog.index') }}" class="py-1.5 text-brand-navy">{{ __('Blog') }}</a>
                <a href="{{ route('events.index') }}" class="py-1.5 text-brand-navy">{{ __('Events') }}</a>
                <a href="{{ route('manuscripts.create') }}" class="py-1.5 text-brand-red font-semibold">{{ __('Submit Manuscript') }}</a>
                <a href="{{ route('orders.track') }}" class="py-1.5 text-brand-navy">{{ __('Order Tracking') }}</a>
                <a href="{{ route('pages.show', 'about-us') }}" class="py-1.5 text-brand-navy">{{ __('About Us') }}</a>
                <a href="{{ route('contact.show') }}" class="py-1.5 text-brand-navy">{{ __('Contact') }}</a>
            </div>
        </div>
    </header>

    <!-- Flash Alerts -->
    @if(session('success') || session('error') || $errors->any())
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 mt-4">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc pl-5 space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <!-- Page Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-16 bg-brand-navy text-white border-t-4 border-brand-red">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <img src="{{ asset('images/logo.png') }}" alt="Pustak Sansar" class="h-24 w-auto rounded-lg bg-brand-cream p-1.5 mb-3">
                    <p class="text-sm font-semibold text-brand-gold">{{ __('Nepali Books • Better Tomorrows') }}</p>
                    <p class="mt-2 text-xs text-white/75 leading-relaxed">
                        {{ $isNepali ? 'नेपाली साहित्य, ज्ञान र पठन संस्कृतिको संवर्द्धनमा समर्पित काठमाडौंस्थित प्रकाशन गृह तथा अनलाइन पुस्तक पसल।' : 'Kathmandu-based independent Nepali publisher and online bookstore delivering across all 77 districts of Nepal.' }}
                    </p>
                    <x-social-links class="mt-4" />
                </div>

                <div>
                    <h3 class="font-serif font-bold text-base text-white mb-3">{{ __('Explore') }}</h3>
                    <ul class="space-y-2 text-xs text-white/80">
                        <li><a href="{{ route('shop.index') }}" class="hover:text-brand-gold transition">{{ __('Shop') }}</a></li>
                        <li><a href="{{ route('authors.index') }}" class="hover:text-brand-gold transition">{{ __('Authors') }}</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-brand-gold transition">{{ __('Journal') }}</a></li>
                        <li><a href="{{ route('events.index') }}" class="hover:text-brand-gold transition">{{ __('Events') }}</a></li>
                        <li><a href="{{ route('manuscripts.create') }}" class="hover:text-brand-gold transition">{{ __('Submit Manuscript') }}</a></li>
                        <li><a href="{{ route('manuscripts.track') }}" class="hover:text-brand-gold transition">{{ __('Track Manuscript') }}</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-serif font-bold text-base text-white mb-3">{{ __('Publishing & Help') }}</h3>
                    <ul class="space-y-2 text-xs text-white/80">
                        <li><a href="{{ route('pages.show', 'about-us') }}" class="hover:text-brand-gold transition">{{ __('About Us') }}</a></li>
                        <li><a href="{{ route('pages.show', 'our-story') }}" class="hover:text-brand-gold transition">{{ __('Our Story') }}</a></li>
                        <li><a href="{{ route('pages.show', 'wholesale') }}" class="hover:text-brand-gold transition">{{ __('Wholesale & Bulk Orders') }}</a></li>
                        <li><a href="{{ route('pages.show', 'shipping-returns') }}" class="hover:text-brand-gold transition">{{ __('Shipping & Returns') }}</a></li>
                        <li><a href="{{ route('pages.show', 'faq') }}" class="hover:text-brand-gold transition">{{ __('FAQ') }}</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-serif font-bold text-base text-white mb-3">{{ __('Contact & Payments') }}</h3>
                    <ul class="space-y-1.5 text-xs text-white/80">
                        <li>{{ site_setting('contact_address', 'Bagbazar-28, Kathmandu, Nepal') }}</li>
                        <li>{{ site_setting('contact_phone', '+977-01-5342100') }}</li>
                        <li>{{ site_setting('contact_email', 'namaste@pustaksansar.com.np') }}</li>
                    </ul>
                    <div class="mt-4">
                        <p class="text-[11px] uppercase tracking-wider text-white/60 mb-2">{{ __('Accepted Payments in Nepal') }}</p>
                        <div class="flex flex-wrap gap-1.5 text-[11px] font-semibold">
                            <span class="rounded bg-emerald-600/90 px-2.5 py-1">eSewa</span>
                            <span class="rounded bg-purple-700/90 px-2.5 py-1">Khalti</span>
                            <span class="rounded bg-red-600/90 px-2.5 py-1">Fonepay QR</span>
                            <span class="rounded bg-white/15 px-2.5 py-1">COD</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/70">
                <p>© {{ date('Y') }} Pustak Sansar (पुस्तक संसार). {{ __('All rights reserved.') }}</p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('pages.show', 'privacy-policy') }}" class="hover:text-white">{{ __('Privacy Policy') }}</a>
                    <a href="{{ route('pages.show', 'terms') }}" class="hover:text-white">{{ __('Terms & Conditions') }}</a>
                    <a href="{{ url('/sitemap.xml') }}" class="hover:text-white">Sitemap</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
