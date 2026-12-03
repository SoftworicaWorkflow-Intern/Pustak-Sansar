@extends('layouts.storefront')
@section('title', __('Submit Manuscript') . ' — Pustak Sansar')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
         x-data="{
            step: 1,
            author_name: '{{ old('author_name', auth()->user()?->name) }}',
            email: '{{ old('email', auth()->user()?->email) }}',
            phone: '{{ old('phone', auth()->user()?->phone) }}',
            title_en: '{{ old('title_en') }}',
            genre: '{{ old('genre', $genres[0] ?? 'Novels') }}'
         }">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
            <x-section-heading :title="__('Submit Your Manuscript')" :subtitle="__('Share your Nepali or English manuscript with Pustak Sansar Editorial Board.')" class="mb-0" />
            <a href="{{ route('manuscripts.track') }}" class="btn-outline text-xs">{{ __('Track Existing Submission') }}</a>
        </div>

        <!-- Step Indicators -->
        <div class="grid grid-cols-3 gap-3 mb-8 text-center text-xs font-semibold">
            <button type="button" @click="step = 1" :class="step === 1 ? 'bg-brand-navy text-white' : 'bg-white text-brand-navy border'" class="py-2.5 rounded-xl transition">1. {{ __('Author Info') }}</button>
            <button type="button" @click="step = 2" :class="step === 2 ? 'bg-brand-navy text-white' : 'bg-white text-brand-navy border'" class="py-2.5 rounded-xl transition">2. {{ __('Book Details') }}</button>
            <button type="button" @click="step = 3" :class="step === 3 ? 'bg-brand-navy text-white' : 'bg-white text-brand-navy border'" class="py-2.5 rounded-xl transition">3. {{ __('Synopsis & Sample') }}</button>
        </div>

        <form action="{{ route('manuscripts.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-brand-navy/10 p-6 sm:p-8 shadow-sm space-y-6">
            @csrf

            <!-- Step 1: Author Info -->
            <div x-show="step === 1" class="space-y-4">
                <h2 class="font-serif text-xl font-bold text-brand-navy">{{ __('Step 1: Author Information') }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Full Name') }} *</label>
                        <input type="text" name="author_name" x-model="author_name" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Email') }} *</label>
                        <input type="email" name="email" x-model="email" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Phone') }} *</label>
                        <input type="text" name="phone" x-model="phone" required placeholder="98XXXXXXXX" class="w-full rounded-lg border-brand-navy/20 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('City / District') }}</label>
                        <input type="text" name="city" value="{{ old('city') }}" placeholder="Kathmandu / Pokhara" class="w-full rounded-lg border-brand-navy/20 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Short Author Bio & Previous Works') }}</label>
                    <textarea name="author_bio" rows="3" class="w-full rounded-lg border-brand-navy/20 text-sm">{{ old('author_bio') }}</textarea>
                </div>
                <div class="flex justify-end">
                    <button type="button" @click="step = 2" class="btn-navy">{{ __('Next: Book Details') }} →</button>
                </div>
            </div>

            <!-- Step 2: Book Details -->
            <div x-show="step === 2" x-cloak class="space-y-4">
                <h2 class="font-serif text-xl font-bold text-brand-navy">{{ __('Step 2: Book Details') }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Working Title (Nepali)') }}</label>
                        <input type="text" name="title_ne" value="{{ old('title_ne') }}" class="w-full rounded-lg border-brand-navy/20 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Working Title (English / Romanized)') }} *</label>
                        <input type="text" name="title_en" x-model="title_en" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Genre / Category') }} *</label>
                        <select name="genre" x-model="genre" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                            @foreach($genres as $g)
                                <option value="{{ $g }}">{{ $g }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Language') }} *</label>
                        <select name="language" required class="w-full rounded-lg border-brand-navy/20 text-sm">
                            @foreach(['Nepali', 'English', 'Maithili', 'Newari', 'Bilingual'] as $lang)
                                <option value="{{ $lang }}" @selected(old('language') === $lang)>{{ $lang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Estimated Word Count') }}</label>
                        <input type="number" name="estimated_words" value="{{ old('estimated_words', 45000) }}" class="w-full rounded-lg border-brand-navy/20 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Expected Target Audience') }}</label>
                        <input type="text" name="target_audience" value="{{ old('target_audience') }}" placeholder="e.g. Literary fiction readers, university students" class="w-full rounded-lg border-brand-navy/20 text-sm">
                    </div>
                </div>
                <div class="flex justify-between">
                    <button type="button" @click="step = 1" class="btn-outline">← {{ __('Back') }}</button>
                    <button type="button" @click="step = 3" class="btn-navy">{{ __('Next: Synopsis & Upload') }} →</button>
                </div>
            </div>

            <!-- Step 3: Synopsis & Sample Chapters -->
            <div x-show="step === 3" x-cloak class="space-y-4">
                <h2 class="font-serif text-xl font-bold text-brand-navy">{{ __('Step 3: Synopsis & Sample Chapters') }}</h2>
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Book Synopsis') }} * (min 30 chars)</label>
                    <textarea name="synopsis" rows="5" required class="w-full rounded-lg border-brand-navy/20 text-sm" placeholder="Summarize the central arc, themes, and uniqueness of your manuscript...">{{ old('synopsis') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Sample Chapters (PDF, DOC, or DOCX, max 15MB)') }} *</label>
                    <input type="file" name="sample_file" accept=".pdf,.doc,.docx" required class="w-full rounded-lg border border-brand-navy/20 p-2 text-sm bg-brand-cream">
                </div>
                <div class="rounded-lg bg-brand-cream p-3 text-xs text-brand-navy">
                    <strong>{{ __('Summary') }}:</strong> <span x-text="author_name || 'Author'"></span> — <em x-text="title_en || 'Untitled Manuscript'"></em> (<span x-text="genre"></span>)
                </div>
                <div class="flex justify-between">
                    <button type="button" @click="step = 2" class="btn-outline">← {{ __('Back') }}</button>
                    <button type="submit" class="btn-primary px-6">{{ __('Submit Manuscript') }}</button>
                </div>
            </div>
        </form>
    </div>
@endsection
