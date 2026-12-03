<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventRsvp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $upcoming = Event::withCount('rsvps')
            ->where('status', 'upcoming')
            ->orderBy('starts_at')
            ->paginate(9);

        $past = Event::where('status', 'completed')
            ->orderByDesc('starts_at')
            ->take(6)
            ->get();

        return view('events.index', compact('upcoming', 'past'));
    }

    public function show(Event $event)
    {
        $event->loadCount('rsvps');

        return view('events.show', compact('event'));
    }

    public function rsvp(Request $request, Event $event): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:25'],
            'guests_count' => ['required', 'integer', 'min:1', 'max:5'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        EventRsvp::updateOrCreate(
            ['event_id' => $event->id, 'email' => $data['email']],
            [
                'user_id' => auth()->id(),
                'name' => strip_tags($data['name']),
                'phone' => strip_tags($data['phone'] ?? ''),
                'guests_count' => $data['guests_count'],
                'notes' => strip_tags($data['notes'] ?? ''),
                'status' => 'confirmed',
            ]
        );

        return back()->with('success', __('Your RSVP has been confirmed! We look forward to seeing you.'));
    }
}
