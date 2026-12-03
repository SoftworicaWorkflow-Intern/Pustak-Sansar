<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\Subscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('pages.show', compact('page'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['nullable', 'string', 'max:25'],
            'subject' => ['required', 'string', 'max:180'],
            'inquiry_type' => ['required', 'in:general,wholesale,publishing,order'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        ContactMessage::create([
            'name' => strip_tags($data['name']),
            'email' => $data['email'],
            'phone' => strip_tags($data['phone'] ?? ''),
            'subject' => strip_tags($data['subject']),
            'inquiry_type' => $data['inquiry_type'],
            'message' => strip_tags($data['message']),
            'status' => 'new',
        ]);

        return back()->with('success', __('Thank you for reaching out! Our Kathmandu desk will reply within 1 business day.'));
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:120'],
            'name' => ['nullable', 'string', 'max:100'],
        ]);

        Subscriber::updateOrCreate(
            ['email' => $data['email']],
            [
                'name' => strip_tags($data['name'] ?? ''),
                'locale' => app()->getLocale(),
                'is_active' => true,
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
            ]
        );

        return back()->with('success', __('Subscribed to Pustak Sansar literary dispatches!'));
    }
}
