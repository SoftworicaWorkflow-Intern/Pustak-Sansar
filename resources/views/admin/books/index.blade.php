@extends('layouts.admin')

@section('title', 'Books Catalog')
@section('heading', 'Books & Formats')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <form action="{{ route('admin.books.index') }}" method="GET" class="flex gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search title, author, ISBN..." class="rounded-lg border-slate-300 text-sm w-64">
            <button type="submit" class="btn-navy text-xs py-2">Filter</button>
        </form>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.books.export') }}" class="btn-outline text-xs py-2">Export CSV</a>
            <form action="{{ route('admin.books.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-1.5 bg-white border border-slate-200 rounded-lg px-2 py-1">
                @csrf
                <input type="file" name="csv_file" accept=".csv,.txt" required class="text-xs w-44">
                <button type="submit" class="rounded bg-brand-navy text-white text-xs px-2.5 py-1.5 font-semibold">Import CSV</button>
            </form>
            <a href="{{ route('admin.books.create') }}" class="btn-primary text-xs py-2">+ Add New Book</a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500 border-b">
                <tr>
                    <th class="px-4 py-3">Book</th>
                    <th class="px-4 py-3">ISBN / Lang</th>
                    <th class="px-4 py-3">Formats & Stock</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($books as $book)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <img src="{{ $book->thumb_url }}" alt="" class="w-10 h-14 object-cover rounded border">
                                <div>
                                    <p class="font-semibold text-brand-navy">{{ $book->title_ne }}</p>
                                    <p class="text-xs text-slate-500">{{ $book->title_en }} • {{ $book->authors->pluck('name_en')->implode(', ') }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-600">
                            <div>{{ $book->isbn ?: '—' }}</div>
                            <div class="font-medium">{{ $book->language }}</div>
                        </td>
                        <td class="px-4 py-3 text-xs space-y-1">
                            @foreach($book->formats as $fmt)
                                <div>
                                    <span class="uppercase font-semibold">{{ $fmt->format }}:</span>
                                    {{ npr($fmt->effective_price, false) }}
                                    <span class="text-slate-500">({{ $fmt->format === 'ebook' ? 'Digital' : $fmt->stock . ' stock' }})</span>
                                </div>
                            @endforeach
                        </td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold capitalize {{ $book->status === 'published' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                {{ $book->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-2">
                            <a href="{{ route('admin.books.edit', $book) }}" class="text-xs font-semibold text-brand-navy hover:underline">Edit</a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Archive this book?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs font-semibold text-brand-red hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $books->links() }}</div>
@endsection
