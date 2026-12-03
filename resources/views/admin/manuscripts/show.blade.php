@extends('layouts.admin')
@section('title', 'Review Manuscript ' . $manuscript->tracking_code)
@section('heading', 'Manuscript Review: ' . $manuscript->tracking_code)

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm space-y-3">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="font-serif text-xl font-bold text-brand-navy">{{ $manuscript->title_en }}</h2>
                        @if($manuscript->title_ne)<p class="text-sm text-slate-600">{{ $manuscript->title_ne }}</p>@endif
                    </div>
                    <a href="{{ route('admin.manuscripts.sample', $manuscript) }}" class="btn-navy text-xs py-1.5">Download Sample ({{ $manuscript->sample_file_name }})</a>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs bg-slate-50 p-3 rounded-lg">
                    <div><strong>Author:</strong> {{ $manuscript->author_name }}</div>
                    <div><strong>Genre:</strong> {{ $manuscript->genre }}</div>
                    <div><strong>Language:</strong> {{ $manuscript->language }}</div>
                    <div><strong>Words:</strong> {{ number_format($manuscript->estimated_words ?? 0) }}</div>
                </div>
                <div>
                    <h3 class="text-xs font-bold uppercase text-slate-500 mb-1">Synopsis</h3>
                    <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line">{{ $manuscript->synopsis }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
                <h3 class="font-serif font-bold text-brand-navy mb-3">Editorial Notes History</h3>
                <div class="space-y-3">
                    @forelse($manuscript->notes as $note)
                        <div class="p-3 rounded-lg border text-sm {{ $note->is_visible_to_author ? 'bg-emerald-50/50 border-emerald-200' : 'bg-slate-50 border-slate-200' }}">
                            <div class="flex justify-between text-xs text-slate-500 mb-1">
                                <span>{{ $note->author?->name ?? 'Editor' }}</span>
                                <span>{{ $note->is_visible_to_author ? 'Shared with author' : 'Internal only' }} • {{ $note->created_at?->diffForHumans() }}</span>
                            </div>
                            <p>{{ $note->note }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">No editorial notes yet.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <form action="{{ route('admin.manuscripts.update', $manuscript) }}" method="POST"
              x-data="{
                note: '',
                applyTemplate(tpl) {
                    const templates = {
                        under_review: 'Thank you for submitting to Pustak Sansar. Your manuscript has advanced to our editorial reading panel.',
                        revision: 'Our editors enjoyed the premise of your work and would like to invite a revised draft focusing on pacing in the opening chapters.',
                        accepted: 'Congratulations! Pustak Sansar Editorial Board is delighted to offer a publishing evaluation for your manuscript.'
                    };
                    this.note = templates[tpl] || '';
                }
              }"
              class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-4 h-fit">
            @csrf @method('PATCH')
            <h3 class="font-serif font-bold text-brand-navy">Editorial Decision</h3>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                <select name="status" class="w-full rounded-lg border-slate-300 text-sm">
                    @foreach(\App\Models\Manuscript::STATUSES as $st)
                        <option value="{{ $st }}" @selected($manuscript->status === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Assigned Editor</label>
                <select name="assigned_editor_id" class="w-full rounded-lg border-slate-300 text-sm">
                    <option value="">Unassigned</option>
                    @foreach($editors as $ed)
                        <option value="{{ $ed->id }}" @selected($manuscript->assigned_editor_id === $ed->id)>{{ $ed->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="text-xs font-semibold text-slate-600">Editorial Note</label>
                    <div class="flex gap-1 text-[11px]">
                        <button type="button" @click="applyTemplate('under_review')" class="px-1.5 py-0.5 rounded bg-slate-100 hover:bg-slate-200">Review</button>
                        <button type="button" @click="applyTemplate('revision')" class="px-1.5 py-0.5 rounded bg-amber-100 hover:bg-amber-200">Revision</button>
                        <button type="button" @click="applyTemplate('accepted')" class="px-1.5 py-0.5 rounded bg-emerald-100 hover:bg-emerald-200">Accept</button>
                    </div>
                </div>
                <textarea name="note" x-model="note" rows="4" class="w-full rounded-lg border-slate-300 text-sm" placeholder="Add internal or author-facing feedback..."></textarea>
            </div>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="is_visible_to_author" value="1"> Visible on author tracker</label>
            <label class="flex items-center gap-2 text-xs"><input type="checkbox" name="send_email" value="1"> Send email & SMS update</label>
            <button type="submit" class="btn-primary w-full text-xs">Update Manuscript</button>
        </form>
    </div>
@endsection
