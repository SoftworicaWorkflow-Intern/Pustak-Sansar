@extends('layouts.admin')
@section('title', 'Manuscripts Queue')
@section('heading', 'Manuscript Submissions')

@section('content')
    <div class="flex flex-wrap gap-2 mb-5">
        <a href="{{ route('admin.manuscripts.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ !request('status') ? 'bg-brand-navy text-white' : 'bg-white border' }}">All</a>
        @foreach(\App\Models\Manuscript::STATUSES as $st)
            <a href="{{ route('admin.manuscripts.index', ['status' => $st]) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold capitalize {{ request('status') === $st ? 'bg-brand-navy text-white' : 'bg-white border' }}">
                {{ str_replace('_', ' ', $st) }}
            </a>
        @endforeach
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">Code</th><th class="px-4 py-3">Title</th><th class="px-4 py-3">Author</th><th class="px-4 py-3">Genre / Lang</th><th class="px-4 py-3">Status</th><th class="px-4 py-3 text-right">Action</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($manuscripts as $ms)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-bold text-brand-navy">{{ $ms->tracking_code }}</td>
                        <td class="px-4 py-3 font-medium">{{ $ms->title_en }} @if($ms->title_ne)<span class="text-xs text-slate-500">({{ $ms->title_ne }})</span>@endif</td>
                        <td class="px-4 py-3 text-xs">{{ $ms->author_name }} • {{ $ms->email }}</td>
                        <td class="px-4 py-3 text-xs">{{ $ms->genre }} / {{ $ms->language }}</td>
                        <td class="px-4 py-3"><span class="rounded-full bg-amber-50 text-amber-800 px-2.5 py-0.5 text-xs font-semibold capitalize">{{ str_replace('_', ' ', $ms->status) }}</span></td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.manuscripts.show', $ms) }}" class="text-xs font-semibold text-brand-red hover:underline">Review →</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $manuscripts->links() }}</div>
@endsection
