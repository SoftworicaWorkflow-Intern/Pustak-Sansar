@extends('layouts.admin')
@section('title', 'Authors')
@section('heading', 'Authors Management')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500 border-b">
                    <tr><th class="px-4 py-3">Author</th><th class="px-4 py-3">Books</th><th class="px-4 py-3">Featured</th><th class="px-4 py-3 text-right">Action</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($authors as $author)
                        <tr>
                            <td class="px-4 py-3 flex items-center gap-3">
                                <img src="{{ $author->photo_url }}" alt="" class="w-9 h-9 rounded-full object-cover">
                                <div>
                                    <div class="font-semibold text-brand-navy">{{ $author->name_ne }}</div>
                                    <div class="text-xs text-slate-500">{{ $author->name_en }}</div>
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $author->books_count }}</td>
                            <td class="px-4 py-3">{{ $author->is_featured ? 'Yes' : 'No' }}</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('admin.authors.destroy', $author) }}" method="POST" onsubmit="return confirm('Delete author?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-brand-red font-semibold hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">{{ $authors->links() }}</div>
        </div>

        <form action="{{ route('admin.authors.store') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3 h-fit">
            @csrf
            <h2 class="font-serif font-bold text-brand-navy">Add Author</h2>
            <input type="text" name="name_ne" placeholder="Name (Nepali) *" required class="w-full rounded-lg border-slate-300 text-sm">
            <input type="text" name="name_en" placeholder="Name (English) *" required class="w-full rounded-lg border-slate-300 text-sm">
            <input type="email" name="email" placeholder="Email" class="w-full rounded-lg border-slate-300 text-sm">
            <textarea name="bio_ne" rows="2" placeholder="Bio (Nepali)" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            <textarea name="bio_en" rows="2" placeholder="Bio (English)" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            <input type="file" name="photo" accept="image/*" class="text-xs w-full">
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="is_featured" value="1"> Featured Author</label>
            <button type="submit" class="btn-primary w-full text-xs">Create Author</button>
        </form>
    </div>
@endsection
