@extends('layouts.admin')

@section('title', $book->exists ? 'Edit Book' : 'Add Book')
@section('heading', $book->exists ? 'Edit Book: ' . $book->title_en : 'Add New Book')

@section('content')
    <form action="{{ $book->exists ? route('admin.books.update', $book) : route('admin.books.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-6 max-w-5xl">
        @csrf
        @if($book->exists) @method('PUT') @endif

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Title (Nepali) *</label>
                <input type="text" name="title_ne" value="{{ old('title_ne', $book->title_ne) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Title (English) *</label>
                <input type="text" name="title_en" value="{{ old('title_en', $book->title_en) }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Slug (optional)</label>
                <input type="text" name="slug" value="{{ old('slug', $book->slug) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">ISBN</label>
                <input type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Description (Nepali)</label>
                <textarea name="description_ne" rows="4" class="w-full rounded-lg border-slate-300 text-sm">{{ old('description_ne', $book->description_ne) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Description (English)</label>
                <textarea name="description_en" rows="4" class="w-full rounded-lg border-slate-300 text-sm">{{ old('description_en', $book->description_en) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Table of Contents (Nepali)</label>
                <textarea name="toc_ne" rows="3" class="w-full rounded-lg border-slate-300 text-sm">{{ old('toc_ne', $book->toc_ne) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Table of Contents (English)</label>
                <textarea name="toc_en" rows="3" class="w-full rounded-lg border-slate-300 text-sm">{{ old('toc_en', $book->toc_en) }}</textarea>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Authors</label>
                <select name="author_ids[]" multiple class="w-full rounded-lg border-slate-300 text-sm h-28">
                    @php $selAuthors = $book->authors->pluck('id')->all(); @endphp
                    @foreach($authors as $a)
                        <option value="{{ $a->id }}" @selected(in_array($a->id, old('author_ids', $selAuthors)))>{{ $a->name_ne }} ({{ $a->name_en }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Categories</label>
                <select name="category_ids[]" multiple class="w-full rounded-lg border-slate-300 text-sm h-28">
                    @php $selCats = $book->categories->pluck('id')->all(); @endphp
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected(in_array($c->id, old('category_ids', $selCats)))>{{ $c->name_ne }} / {{ $c->name_en }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Publisher</label>
                    <select name="publisher_id" class="w-full rounded-lg border-slate-300 text-sm">
                        <option value="">-- Select --</option>
                        @foreach($publishers as $p)
                            <option value="{{ $p->id }}" @selected(old('publisher_id', $book->publisher_id) == $p->id)>{{ $p->name_en }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Language</label>
                    <select name="language" class="w-full rounded-lg border-slate-300 text-sm">
                        @foreach(['Nepali', 'English', 'Maithili', 'Newari'] as $lang)
                            <option value="{{ $lang }}" @selected(old('language', $book->language ?: 'Nepali') === $lang)>{{ $lang }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Pages</label>
                <input type="number" name="pages" value="{{ old('pages', $book->pages) }}" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Year (BS / AD)</label>
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" name="publication_year_bs" placeholder="2083" value="{{ old('publication_year_bs', $book->publication_year_bs) }}" class="w-full rounded-lg border-slate-300 text-sm">
                    <input type="number" name="publication_year_ad" placeholder="2026" value="{{ old('publication_year_ad', $book->publication_year_ad) }}" class="w-full rounded-lg border-slate-300 text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border-slate-300 text-sm">
                    @foreach(['published', 'upcoming', 'draft', 'out_of_print'] as $st)
                        <option value="{{ $st }}" @selected(old('status', $book->status ?: 'published') === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Formats & Pricing -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h2 class="font-serif text-base font-bold text-brand-navy">Editions, Pricing (NPR) & Stock</h2>
            @foreach(['paperback', 'hardcover', 'ebook'] as $fmtType)
                @php $existingFmt = $book->formats->firstWhere('format', $fmtType); @endphp
                <div class="grid grid-cols-2 md:grid-cols-5 gap-3 items-end border-b border-slate-100 pb-3 last:border-none">
                    <div class="font-semibold text-sm capitalize text-brand-navy">{{ $fmtType }}</div>
                    <div>
                        <label class="block text-[11px] text-slate-500">SKU</label>
                        <input type="text" name="formats[{{ $fmtType }}][sku]" value="{{ old("formats.{$fmtType}.sku", $existingFmt?->sku) }}" class="w-full rounded border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-500">Price (NPR)</label>
                        <input type="number" step="0.01" name="formats[{{ $fmtType }}][price]" value="{{ old("formats.{$fmtType}.price", $existingFmt?->price) }}" class="w-full rounded border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-500">Sale Price</label>
                        <input type="number" step="0.01" name="formats[{{ $fmtType }}][sale_price]" value="{{ old("formats.{$fmtType}.sale_price", $existingFmt?->sale_price) }}" class="w-full rounded border-slate-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-[11px] text-slate-500">Stock</label>
                        <input type="number" name="formats[{{ $fmtType }}][stock]" value="{{ old("formats.{$fmtType}.stock", $existingFmt?->stock ?? ($fmtType === 'ebook' ? 9999 : 20)) }}" class="w-full rounded border-slate-300 text-xs">
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Files & Flags -->
        <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Cover Image (WebP optimized)</label>
                <input type="file" name="cover_image" accept="image/*" class="text-xs w-full">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Sample Chapter PDF</label>
                <input type="file" name="sample_pdf" accept=".pdf" class="text-xs w-full">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">E-Book File (PDF/EPUB)</label>
                <input type="file" name="ebook_file" accept=".pdf,.epub" class="text-xs w-full">
            </div>

            <div class="md:col-span-3 flex flex-wrap gap-6 pt-2 text-sm">
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_pustak_sansar_original" value="1" @checked(old('is_pustak_sansar_original', $book->is_pustak_sansar_original))> Pustak Sansar Original</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_bestseller" value="1" @checked(old('is_bestseller', $book->is_bestseller))> Bestseller</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $book->is_featured))> Featured</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_book_of_month" value="1" @checked(old('is_book_of_month', $book->is_book_of_month))> Book of the Month</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_upcoming" value="1" @checked(old('is_upcoming', $book->is_upcoming))> Upcoming (Pre-Order)</label>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">Save Book</button>
            <a href="{{ route('admin.books.index') }}" class="btn-outline">Cancel</a>
        </div>
    </form>
@endsection
