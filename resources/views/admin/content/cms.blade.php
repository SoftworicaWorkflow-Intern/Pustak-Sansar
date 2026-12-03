@extends('layouts.admin')
@section('title', 'CMS & Inbox')
@section('heading', 'Pages, Banners, Testimonials & Inbox')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3">
            <h2 class="font-serif font-bold text-brand-navy">Static Pages ({{ $pages->count() }})</h2>
            <div class="flex flex-wrap gap-2 text-xs">
                @foreach($pages as $p)
                    <a href="{{ route('pages.show', $p->slug) }}" target="_blank" class="rounded bg-slate-100 px-2.5 py-1 hover:bg-brand-navy hover:text-white">{{ $p->title_en }}</a>
                @endforeach
            </div>
            <form action="{{ route('admin.cms.pages.store') }}" method="POST" class="space-y-2 pt-3 border-t">
                @csrf
                <input type="text" name="slug" placeholder="Slug (e.g. about-us)" required class="w-full rounded-lg border-slate-300 text-sm">
                <input type="text" name="title_ne" placeholder="Title (NE)" required class="w-full rounded-lg border-slate-300 text-sm">
                <input type="text" name="title_en" placeholder="Title (EN)" required class="w-full rounded-lg border-slate-300 text-sm">
                <textarea name="content_ne" rows="2" placeholder="HTML Content (NE)" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                <textarea name="content_en" rows="2" placeholder="HTML Content (EN)" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
                <button type="submit" class="btn-navy text-xs">Save Page</button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3">
            <h2 class="font-serif font-bold text-brand-navy">Hero Banners ({{ $banners->count() }})</h2>
            <ul class="text-xs space-y-1">
                @foreach($banners as $b)
                    <li class="p-2 bg-slate-50 rounded">{{ $b->title_en }} — <span class="text-slate-500">{{ $b->cta_url }}</span></li>
                @endforeach
            </ul>
            <form action="{{ route('admin.cms.banners.store') }}" method="POST" class="space-y-2 pt-3 border-t">
                @csrf
                <input type="text" name="title_ne" placeholder="Title (NE)" required class="w-full rounded-lg border-slate-300 text-sm">
                <input type="text" name="title_en" placeholder="Title (EN)" required class="w-full rounded-lg border-slate-300 text-sm">
                <input type="text" name="subtitle_en" placeholder="Subtitle (EN)" class="w-full rounded-lg border-slate-300 text-sm">
                <div class="grid grid-cols-2 gap-2">
                    <input type="text" name="cta_text_en" placeholder="CTA Label" class="rounded-lg border-slate-300 text-sm">
                    <input type="text" name="cta_url" placeholder="/shop" class="rounded-lg border-slate-300 text-sm">
                </div>
                <button type="submit" class="btn-navy text-xs">Add Banner</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3">
            <h2 class="font-serif font-bold text-brand-navy">Contact & Wholesale Inquiries</h2>
            @foreach($messages as $m)
                <div class="p-3 rounded-lg border text-xs space-y-1">
                    <div class="flex justify-between font-semibold text-brand-navy">
                        <span>{{ $m->subject }} ({{ ucfirst($m->inquiry_type) }})</span>
                        <span>{{ $m->created_at?->diffForHumans() }}</span>
                    </div>
                    <p class="text-slate-600">{{ $m->name }} • {{ $m->email }} • {{ $m->phone }}</p>
                    <p>{{ $m->message }}</p>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3">
            <h2 class="font-serif font-bold text-brand-navy">Newsletter Subscribers ({{ $subscribers->count() }})</h2>
            <div class="divide-y text-xs">
                @foreach($subscribers as $sub)
                    <div class="py-1.5 flex justify-between"><span>{{ $sub->email }}</span><span class="uppercase text-slate-500">{{ $sub->locale }}</span></div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
