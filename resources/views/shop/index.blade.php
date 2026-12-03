@extends('layouts.storefront')

@section('title', __('Shop') . ' — ' . __('Pustak Sansar'))

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <h1 class="heading-accent font-serif text-3xl font-bold text-brand-navy">{{ __('Nepali Book Catalog') }}</h1>
                <p class="mt-2 text-sm text-brand-ink/70">{{ ne_num($books->total()) }} {{ __('books found') }}</p>
            </div>
            <form action="{{ route('shop.index') }}" method="GET" class="flex items-center gap-2">
                @foreach(request()->except(['sort', 'page']) as $k => $v)
                    @if(is_scalar($v)) <input type="hidden" name="{{ $k }}" value="{{ $v }}"> @endif
                @endforeach
                <label class="text-xs font-semibold text-brand-navy">{{ __('Sort') }}:</label>
                <select name="sort" onchange="this.form.submit()" class="rounded-lg border-brand-navy/20 text-sm bg-white">
                    <option value="newest" @selected($sort === 'newest')>{{ __('Newest') }}</option>
                    <option value="bestselling" @selected($sort === 'bestselling')>{{ __('Bestselling') }}</option>
                    <option value="price_asc" @selected($sort === 'price_asc')>{{ __('Price: Low to High') }}</option>
                    <option value="price_desc" @selected($sort === 'price_desc')>{{ __('Price: High to Low') }}</option>
                    <option value="rating" @selected($sort === 'rating')>{{ __('Highest Rated') }}</option>
                </select>
            </form>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Filters Sidebar -->
            <aside class="lg:col-span-3">
                <form action="{{ route('shop.index') }}" method="GET" class="bg-white rounded-xl border border-brand-navy/10 p-5 shadow-sm space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-serif font-bold text-brand-navy">{{ __('Filters') }}</h2>
                        <a href="{{ route('shop.index') }}" class="text-xs text-brand-red hover:underline">{{ __('Reset') }}</a>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Search') }}</label>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Title, author, ISBN...') }}" class="w-full rounded-lg border-brand-navy/20 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Categories') }}</label>
                        <select name="category" class="w-full rounded-lg border-brand-navy/20 text-sm">
                            <option value="">{{ __('All Categories') }}</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->name_ne }} ({{ $cat->name_en }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Authors') }}</label>
                        <select name="author" class="w-full rounded-lg border-brand-navy/20 text-sm">
                            <option value="">{{ __('All Authors') }}</option>
                            @foreach($authors as $author)
                                <option value="{{ $author->slug }}" @selected(request('author') === $author->slug)>{{ $author->localized('name') }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Language') }}</label>
                        <select name="language" class="w-full rounded-lg border-brand-navy/20 text-sm">
                            <option value="">{{ __('All Languages') }}</option>
                            @foreach($languages as $lang)
                                <option value="{{ $lang }}" @selected(request('language') === $lang)>{{ $lang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Format') }}</label>
                        <select name="format" class="w-full rounded-lg border-brand-navy/20 text-sm">
                            <option value="">{{ __('All Formats') }}</option>
                            <option value="paperback" @selected(request('format') === 'paperback')>{{ __('Paperback') }}</option>
                            <option value="hardcover" @selected(request('format') === 'hardcover')>{{ __('Hardcover') }}</option>
                            <option value="ebook" @selected(request('format') === 'ebook')>{{ __('E-Book (PDF/EPUB)') }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Price Range (NPR)') }}</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="rounded-lg border-brand-navy/20 text-sm">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="rounded-lg border-brand-navy/20 text-sm">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Availability') }}</label>
                        <select name="availability" class="w-full rounded-lg border-brand-navy/20 text-sm">
                            <option value="">{{ __('All') }}</option>
                            <option value="in_stock" @selected(request('availability') === 'in_stock')>{{ __('In Stock') }}</option>
                            <option value="preorder" @selected(request('availability') === 'preorder')>{{ __('Pre-Order') }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-brand-navy mb-1">{{ __('Minimum Rating') }}</label>
                        <select name="rating" class="w-full rounded-lg border-brand-navy/20 text-sm">
                            <option value="">{{ __('Any') }}</option>
                            <option value="4" @selected(request('rating') === '4')>4★ & up</option>
                            <option value="4.5" @selected(request('rating') === '4.5')>4.5★ & up</option>
                        </select>
                    </div>

                    <label class="flex items-center gap-2 text-xs font-medium text-brand-navy">
                        <input type="checkbox" name="original" value="1" @checked(request()->boolean('original')) class="rounded text-brand-red">
                        {{ __('Pustak Sansar Originals only') }}
                    </label>

                    <button type="submit" class="btn-primary w-full text-xs">{{ __('Apply Filters') }}</button>
                </form>
            </aside>

            <!-- Results Grid -->
            <div class="lg:col-span-9">
                @if($books->isEmpty())
                    <div class="bg-white rounded-xl border border-brand-navy/10 p-10 text-center">
                        <p class="text-brand-navy font-semibold">{{ __('No books matched your filters.') }}</p>
                        <a href="{{ route('shop.index') }}" class="btn-navy mt-4 text-xs">{{ __('Browse All Books') }}</a>
                    </div>
                @else
                    <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-5">
                        @foreach($books as $book)
                            <x-book-card :book="$book" />
                        @endforeach
                    </div>

                    <div class="mt-8">{{ $books->links() }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
