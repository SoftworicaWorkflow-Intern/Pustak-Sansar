@extends('layouts.admin')
@section('title', 'Series & Translators')
@section('heading', 'Series & Translators')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-4">
            <h2 class="font-serif font-bold text-brand-navy">Book Series</h2>
            <ul class="divide-y divide-slate-100 text-sm">
                @foreach($seriesList as $s)
                    <li class="py-2 flex justify-between"><span>{{ $s->name_ne }} ({{ $s->name_en }})</span><span class="text-xs text-slate-500">{{ $s->books_count }} books</span></li>
                @endforeach
            </ul>
            <form action="{{ route('admin.series.store') }}" method="POST" class="space-y-2 pt-3 border-t">
                @csrf
                <input type="text" name="name_ne" placeholder="Series Name (NE)" required class="w-full rounded-lg border-slate-300 text-sm">
                <input type="text" name="name_en" placeholder="Series Name (EN)" required class="w-full rounded-lg border-slate-300 text-sm">
                <button type="submit" class="btn-navy text-xs">Save Series</button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-4">
            <h2 class="font-serif font-bold text-brand-navy">Translators</h2>
            <ul class="divide-y divide-slate-100 text-sm">
                @foreach($translators as $t)
                    <li class="py-2 flex justify-between"><span>{{ $t->name_ne }} ({{ $t->name_en }})</span><span class="text-xs text-slate-500">{{ $t->books_count }} books</span></li>
                @endforeach
            </ul>
            <form action="{{ route('admin.translators.store') }}" method="POST" class="space-y-2 pt-3 border-t">
                @csrf
                <input type="text" name="name_ne" placeholder="Translator Name (NE)" required class="w-full rounded-lg border-slate-300 text-sm">
                <input type="text" name="name_en" placeholder="Translator Name (EN)" required class="w-full rounded-lg border-slate-300 text-sm">
                <button type="submit" class="btn-navy text-xs">Save Translator</button>
            </form>
        </div>
    </div>
@endsection
