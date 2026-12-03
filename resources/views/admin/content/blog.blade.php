@extends('layouts.admin')
@section('title', 'Blog Posts')
@section('heading', 'Literary Blog Management')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500 border-b">
                    <tr><th class="px-4 py-3">Title</th><th class="px-4 py-3">Category</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Action</th></tr>
                </thead>
                <tbody class="divide-y">
                    @foreach($posts as $post)
                        <tr>
                            <td class="px-4 py-3 font-medium text-brand-navy">{{ $post->title_ne }}<div class="text-xs text-slate-500">{{ $post->title_en }}</div></td>
                            <td class="px-4 py-3 text-xs">{{ $post->category }}</td>
                            <td class="px-4 py-3 text-xs capitalize">{{ $post->status }}</td>
                            <td class="px-4 py-3 text-right">
                                <form action="{{ route('admin.blog.destroy', $post) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-brand-red hover:underline">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">{{ $posts->links() }}</div>
        </div>

        <form action="{{ route('admin.blog.store') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3 h-fit">
            @csrf
            <h2 class="font-serif font-bold text-brand-navy">Publish New Article</h2>
            <input type="text" name="title_ne" placeholder="Title (NE) *" required class="w-full rounded-lg border-slate-300 text-sm">
            <input type="text" name="title_en" placeholder="Title (EN) *" required class="w-full rounded-lg border-slate-300 text-sm">
            <input type="text" name="category" value="Literary Essay" required class="w-full rounded-lg border-slate-300 text-sm">
            <textarea name="excerpt_ne" rows="2" placeholder="Excerpt (NE)" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            <textarea name="excerpt_en" rows="2" placeholder="Excerpt (EN)" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            <textarea name="content_ne" rows="3" placeholder="Content (NE)" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            <textarea name="content_en" rows="3" placeholder="Content (EN)" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            <select name="status" class="w-full rounded-lg border-slate-300 text-sm"><option value="published">Published</option><option value="draft">Draft</option></select>
            <button type="submit" class="btn-primary w-full text-xs">Publish Post</button>
        </form>
    </div>
@endsection
