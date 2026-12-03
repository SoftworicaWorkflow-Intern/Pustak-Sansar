@extends('layouts.admin')
@section('title', 'Categories')
@section('heading', 'Book Categories')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500 border-b">
                    <tr><th class="px-4 py-3">Order</th><th class="px-4 py-3">Nepali</th><th class="px-4 py-3">English</th><th class="px-4 py-3">Books</th><th class="px-4 py-3 text-right">Action</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($categories as $cat)
                        <tr>
                            <td class="px-4 py-3">{{ $cat->sort_order }}</td>
                            <td class="px-4 py-3 font-semibold text-brand-navy">{{ $cat->name_ne }}</td>
                            <td class="px-4 py-3">{{ $cat->name_en }}</td>
                            <td class="px-4 py-3">{{ $cat->books_count }}</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-brand-red font-semibold hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3 h-fit">
            @csrf
            <h2 class="font-serif font-bold text-brand-navy">Add / Update Category</h2>
            <input type="text" name="name_ne" placeholder="Name (Nepali) *" required class="w-full rounded-lg border-slate-300 text-sm">
            <input type="text" name="name_en" placeholder="Name (English) *" required class="w-full rounded-lg border-slate-300 text-sm">
            <input type="number" name="sort_order" value="12" placeholder="Sort Order" class="w-full rounded-lg border-slate-300 text-sm">
            <button type="submit" class="btn-primary w-full text-xs">Save Category</button>
        </form>
    </div>
@endsection
