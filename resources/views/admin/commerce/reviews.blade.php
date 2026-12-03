@extends('layouts.admin')
@section('title', 'Reviews Moderation')
@section('heading', 'Reader Reviews Moderation')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">Book</th><th class="px-4 py-3">Reader</th><th class="px-4 py-3">Rating</th><th class="px-4 py-3">Comment</th><th class="px-4 py-3">Status</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($reviews as $rev)
                    <tr>
                        <td class="px-4 py-3 font-medium text-brand-navy">{{ $rev->book?->title_en }}</td>
                        <td class="px-4 py-3 text-xs">{{ $rev->user?->name }}</td>
                        <td class="px-4 py-3">{{ $rev->rating }} / 5</td>
                        <td class="px-4 py-3 text-xs max-w-md">{{ $rev->comment }}</td>
                        <td class="px-4 py-3">
                            <form action="{{ route('admin.reviews.update', $rev) }}" method="POST" class="flex gap-1.5">
                                @csrf @method('PATCH')
                                <select name="status" class="rounded border-slate-300 text-xs">
                                    @foreach(['approved', 'pending', 'rejected'] as $st)
                                        <option value="{{ $st }}" @selected($rev->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="rounded bg-brand-navy text-white px-2.5 py-1 text-xs">Save</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $reviews->links() }}</div>
@endsection
