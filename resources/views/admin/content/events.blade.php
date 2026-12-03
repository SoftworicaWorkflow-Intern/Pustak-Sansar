@extends('layouts.admin')
@section('title', 'Events & RSVPs')
@section('heading', 'Literary Events & RSVPs')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-4">
            @foreach($events as $ev)
                <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                    <div class="flex justify-between items-start gap-4">
                        <div>
                            <span class="text-xs uppercase font-bold text-brand-red">{{ $ev->event_type }} • {{ $ev->city }}</span>
                            <h3 class="font-serif font-bold text-brand-navy text-lg">{{ $ev->title_ne }} ({{ $ev->title_en }})</h3>
                            <p class="text-xs text-slate-500">{{ $ev->starts_at?->format('M d, Y g:i A') }} • {{ $ev->venue_en }}</p>
                        </div>
                        <span class="rounded-full bg-brand-navy/10 text-brand-navy px-3 py-1 text-xs font-bold">{{ $ev->rsvps_count }} RSVPs</span>
                    </div>
                    @if($ev->rsvps->isNotEmpty())
                        <div class="mt-3 pt-3 border-t text-xs text-slate-600 flex flex-wrap gap-2">
                            @foreach($ev->rsvps as $rsvp)
                                <span class="rounded bg-slate-100 px-2 py-1">{{ $rsvp->name }} ({{ $rsvp->guests_count }})</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
            {{ $events->links() }}
        </div>

        <form action="{{ route('admin.events.store') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3 h-fit">
            @csrf
            <h2 class="font-serif font-bold text-brand-navy">Create Event</h2>
            <input type="text" name="title_ne" placeholder="Title (NE) *" required class="w-full rounded-lg border-slate-300 text-sm">
            <input type="text" name="title_en" placeholder="Title (EN) *" required class="w-full rounded-lg border-slate-300 text-sm">
            <select name="event_type" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="launch">Book Launch</option><option value="signing">Book Signing</option><option value="reading">Reading Session</option><option value="workshop">Workshop</option>
            </select>
            <input type="text" name="venue_ne" placeholder="Venue (NE) *" required class="w-full rounded-lg border-slate-300 text-sm">
            <input type="text" name="venue_en" placeholder="Venue (EN) *" required class="w-full rounded-lg border-slate-300 text-sm">
            <input type="text" name="city" value="Kathmandu" required class="w-full rounded-lg border-slate-300 text-sm">
            <input type="datetime-local" name="starts_at" required class="w-full rounded-lg border-slate-300 text-sm">
            <input type="number" name="capacity" placeholder="Capacity (e.g. 120)" class="w-full rounded-lg border-slate-300 text-sm">
            <textarea name="description_en" rows="3" placeholder="Description" class="w-full rounded-lg border-slate-300 text-sm"></textarea>
            <button type="submit" class="btn-primary w-full text-xs">Create Event</button>
        </form>
    </div>
@endsection
