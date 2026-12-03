<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ne' ? 'ne' : 'en' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') — Pustak Sansar</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Mukta:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-brand-ink flex"
      x-data="{
          sidebarCollapsed: false,
          mobileSidebarOpen: false,
          isMobile: window.innerWidth < 1024,
          isFullscreen: false,
          nowText: '',
          init() {
              const updateTime = () => {
                  try {
                      this.nowText = new Intl.DateTimeFormat('en-US', {
                          timeZone: 'Asia/Kathmandu',
                          month: 'short',
                          day: '2-digit',
                          year: 'numeric',
                          hour: '2-digit',
                          minute: '2-digit',
                          second: '2-digit',
                          hour12: true
                      }).format(new Date());
                  } catch (e) {
                      this.nowText = new Date().toLocaleString();
                  }
              };
              updateTime();
              setInterval(updateTime, 1000);
              document.addEventListener('fullscreenchange', () => {
                  this.isFullscreen = !!document.fullscreenElement;
              });
              window.addEventListener('resize', () => {
                  this.isMobile = window.innerWidth < 1024;
                  if (!this.isMobile) this.mobileSidebarOpen = false;
              });
          },
          toggleSidebar() {
              if (this.isMobile) {
                  this.mobileSidebarOpen = !this.mobileSidebarOpen;
              } else {
                  this.sidebarCollapsed = !this.sidebarCollapsed;
              }
          },
          toggleFullscreen() {
              if (!document.fullscreenElement) {
                  document.documentElement.requestFullscreen?.();
              } else {
                  document.exitFullscreen?.();
              }
          }
      }">

    <!-- Mobile Backdrop -->
    <div x-show="mobileSidebarOpen && isMobile" x-cloak @click="mobileSidebarOpen = false"
         class="fixed inset-0 z-30 bg-brand-ink/50 backdrop-blur-xs lg:hidden"></div>

    <!-- Admin Sidebar (Desktop collapsible rail, Mobile slide-over) -->
    <aside :class="[
               isMobile ? (mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full') : 'translate-x-0',
               (!isMobile && sidebarCollapsed) ? 'w-20' : 'w-64'
           ]"
           class="fixed inset-y-0 left-0 z-40 lg:static bg-brand-navy text-white shrink-0 flex flex-col transition-all duration-200 shadow-xl lg:shadow-none">

        <div class="p-4 border-b border-white/10 flex items-center justify-between gap-3" :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : ''">
            <div class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo-icon.png') }}" alt="Pustak Sansar" class="w-12 h-12 rounded bg-brand-cream p-0.5 shrink-0">
                <div x-show="isMobile || !sidebarCollapsed" x-cloak class="truncate">
                    <div class="font-bold text-sm leading-tight">पुस्तक संसार</div>
                    <div class="text-[11px] text-brand-gold font-semibold">Admin & Editorial</div>
                </div>
            </div>
            <button type="button" @click="mobileSidebarOpen = false" class="lg:hidden text-white/75 hover:text-white p-1" aria-label="Close sidebar">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 p-2.5 space-y-1 text-sm overflow-y-auto">
            @php
                $linkClass = fn (string $pattern) => request()->routeIs($pattern)
                    ? 'bg-brand-red text-white font-semibold'
                    : 'text-white/80 hover:bg-white/10';
            @endphp

            <a href="{{ route('admin.dashboard') }}" title="Dashboard"
               :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
               class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.dashboard') }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span x-show="isMobile || !sidebarCollapsed" class="truncate">Dashboard</span>
            </a>

            <div x-show="isMobile || !sidebarCollapsed" class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider text-white/45 font-semibold">Catalog</div>
            <div x-show="!isMobile && sidebarCollapsed" x-cloak class="my-2 border-t border-white/10"></div>

            <a href="{{ route('admin.books.index') }}" title="Books & Formats"
               :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
               class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.books.*') }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span x-show="isMobile || !sidebarCollapsed" class="truncate">Books & Formats</span>
            </a>

            <a href="{{ route('admin.authors.index') }}" title="Authors"
               :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
               class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.authors.*') }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span x-show="isMobile || !sidebarCollapsed" class="truncate">Authors</span>
            </a>

            <a href="{{ route('admin.categories.index') }}" title="Categories"
               :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
               class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.categories.*') }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                <span x-show="isMobile || !sidebarCollapsed" class="truncate">Categories</span>
            </a>

            <a href="{{ route('admin.series.index') }}" title="Series & Translators"
               :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
               class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.series.*') }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                <span x-show="isMobile || !sidebarCollapsed" class="truncate">Series & Translators</span>
            </a>

            <div x-show="isMobile || !sidebarCollapsed" class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider text-white/45 font-semibold">Sales & Orders</div>
            <div x-show="!isMobile && sidebarCollapsed" x-cloak class="my-2 border-t border-white/10"></div>

            <a href="{{ route('admin.orders.index') }}" title="Orders & Invoices"
               :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
               class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.orders.*') }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                <span x-show="isMobile || !sidebarCollapsed" class="truncate">Orders & Invoices</span>
            </a>

            <a href="{{ route('admin.coupons.index') }}" title="Coupons & Shipping"
               :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
               class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.coupons.*') }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"/></svg>
                <span x-show="isMobile || !sidebarCollapsed" class="truncate">Coupons & Shipping</span>
            </a>

            <a href="{{ route('admin.reviews.index') }}" title="Reviews Moderation"
               :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
               class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.reviews.*') }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                <span x-show="isMobile || !sidebarCollapsed" class="truncate">Reviews Moderation</span>
            </a>

            <div x-show="isMobile || !sidebarCollapsed" class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider text-white/45 font-semibold">Publishing & CMS</div>
            <div x-show="!isMobile && sidebarCollapsed" x-cloak class="my-2 border-t border-white/10"></div>

            <a href="{{ route('admin.manuscripts.index') }}" title="Manuscripts Queue"
               :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
               class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.manuscripts.*') }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span x-show="isMobile || !sidebarCollapsed" class="truncate">Manuscripts Queue</span>
            </a>

            <a href="{{ route('admin.blog.index') }}" title="Blog Posts"
               :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
               class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.blog.*') }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                <span x-show="isMobile || !sidebarCollapsed" class="truncate">Blog Posts</span>
            </a>

            <a href="{{ route('admin.events.index') }}" title="Events & RSVPs"
               :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
               class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.events.*') }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span x-show="isMobile || !sidebarCollapsed" class="truncate">Events & RSVPs</span>
            </a>

            <a href="{{ route('admin.cms.index') }}" title="Pages, Banners & Inbox"
               :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
               class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.cms.*') }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"/></svg>
                <span x-show="isMobile || !sidebarCollapsed" class="truncate">Pages, Banners & Inbox</span>
            </a>

            @role('Admin')
                <div x-show="isMobile || !sidebarCollapsed" class="pt-3 pb-1 px-3 text-[11px] uppercase tracking-wider text-white/45 font-semibold">System</div>
                <div x-show="!isMobile && sidebarCollapsed" x-cloak class="my-2 border-t border-white/10"></div>

                <a href="{{ route('admin.users.index') }}" title="Users & Roles"
                   :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
                   class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.users.*') }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <span x-show="isMobile || !sidebarCollapsed" class="truncate">Users & Roles</span>
                </a>

                <a href="{{ route('admin.settings.index') }}" title="Settings & Logs"
                   :class="(!isMobile && sidebarCollapsed) ? 'justify-center px-2' : 'px-3'"
                   class="flex items-center gap-3 py-2 rounded-lg transition {{ $linkClass('admin.settings.*') }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span x-show="isMobile || !sidebarCollapsed" class="truncate">Settings & Logs</span>
                </a>
            @endrole
        </nav>

        <div class="p-3 border-t border-white/10 text-xs">
            <a href="{{ route('home') }}" title="Back to Storefront"
               class="flex items-center justify-center gap-2 px-3 py-2 rounded-lg bg-white/10 hover:bg-white/20 font-semibold">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span x-show="isMobile || !sidebarCollapsed">Back to Storefront</span>
            </a>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="sticky top-0 z-20 bg-white border-b border-slate-200 px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <!-- Hamburger Sidebar Minimize/Expand Toggle -->
                <button type="button" @click="toggleSidebar()"
                        aria-label="Minimize or expand sidebar"
                        title="Minimize / Expand Sidebar"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-brand-navy hover:bg-slate-100 transition shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="font-serif text-lg sm:text-xl font-bold text-brand-navy truncate">@yield('heading', 'Admin Dashboard')</h1>
            </div>

            <div class="flex items-center gap-3 sm:gap-4 text-sm shrink-0" x-data="{ logoutConfirm: false }" @keydown.escape.window="logoutConfirm = false">
                <!-- Real-Time Nepal Clock -->
                <div class="hidden md:inline-flex items-center gap-2 rounded-lg bg-brand-cream border border-brand-navy/10 px-3 py-1.5 text-xs font-medium text-brand-navy" title="Nepal Standard Time (Asia/Kathmandu)">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span x-text="nowText" class="tabular-nums"></span>
                    <span class="text-[10px] font-bold text-brand-gold">NST</span>
                </div>

                <!-- Toggle Fullscreen Button -->
                <button type="button" @click="toggleFullscreen()"
                        :title="isFullscreen ? 'Exit Fullscreen' : 'Toggle Fullscreen'"
                        aria-label="Toggle Fullscreen"
                        class="inline-flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 text-brand-navy hover:bg-slate-100 transition">
                    <svg x-show="!isFullscreen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 4h-4m4 0l-5-5"/>
                    </svg>
                    <svg x-show="isFullscreen" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 9V4m0 5H4m5 0L3 3m12 6V4m0 5h5m-5 0l6-6M9 15v5m0-5H4m5 0l-6 6m12-6v5m0-5h5m-5 0l6 6"/>
                    </svg>
                </button>

                <a href="{{ route('home') }}" class="hidden sm:inline text-xs font-semibold text-brand-navy hover:underline">Storefront</a>
                <span class="hidden xl:inline text-slate-600 text-xs">{{ auth()->user()?->name }}</span>

                <button type="button" @click="logoutConfirm = true" class="text-xs font-semibold text-brand-red hover:underline">
                    Logout
                </button>

                <!-- Logout Confirmation Popup -->
                <div x-show="logoutConfirm" x-cloak
                     class="fixed inset-0 z-50 flex items-center justify-center bg-brand-ink/60 backdrop-blur-xs p-4">
                    <div @click.outside="logoutConfirm = false"
                         class="w-full max-w-sm rounded-2xl bg-white border border-brand-navy/15 p-6 shadow-2xl space-y-4">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/logo-icon.png') }}" alt="Pustak Sansar" class="w-10 h-10 rounded-lg bg-brand-cream p-1">
                            <div>
                                <h2 class="font-serif text-lg font-bold text-brand-navy">Confirm Logout</h2>
                                <p class="text-xs text-slate-500">Pustak Sansar Admin Panel</p>
                            </div>
                        </div>
                        <p class="text-sm text-slate-700">Are you sure you want to log out of your admin session?</p>
                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button type="button" @click="logoutConfirm = false" class="btn-outline px-4 py-2 text-xs">
                                Cancel
                            </button>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-primary px-4 py-2 text-xs">
                                    OK
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <main class="p-6 flex-1 overflow-x-auto">
            @if(session('success'))
                <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
