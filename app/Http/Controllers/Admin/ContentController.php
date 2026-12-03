<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\ContactMessage;
use App\Models\Event;
use App\Models\Page;
use App\Models\Subscriber;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ContentController extends Controller
{
    public function blog()
    {
        $posts = BlogPost::latest()->paginate(15);

        return view('admin.content.blog', compact('posts'));
    }

    public function storeBlog(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title_ne' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80'],
            'excerpt_ne' => ['nullable', 'string'],
            'excerpt_en' => ['nullable', 'string'],
            'content_ne' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
            'reading_time_minutes' => ['nullable', 'integer', 'min:1'],
            'status' => ['required', 'in:draft,published'],
        ]);

        $data['slug'] = Str::slug($data['title_en']) . '-' . strtolower(Str::random(4));
        $data['user_id'] = auth()->id();
        $data['published_at'] = $data['status'] === 'published' ? now() : null;
        $data['reading_time_minutes'] = $data['reading_time_minutes'] ?? 4;

        BlogPost::create($data);
        Cache::flush();

        return back()->with('success', 'Blog post saved.');
    }

    public function destroyBlog(BlogPost $post): RedirectResponse
    {
        $post->delete();
        Cache::flush();

        return back()->with('success', 'Blog post deleted.');
    }

    public function events()
    {
        $events = Event::withCount('rsvps')->with('rsvps')->latest('starts_at')->paginate(15);

        return view('admin.content.events', compact('events'));
    }

    public function storeEvent(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title_ne' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'event_type' => ['required', 'in:launch,signing,reading,workshop'],
            'venue_ne' => ['required', 'string', 'max:255'],
            'venue_en' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:80'],
            'starts_at' => ['required', 'date'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'description_en' => ['nullable', 'string'],
        ]);

        $data['slug'] = Str::slug($data['title_en']) . '-' . strtolower(Str::random(4));
        $data['status'] = 'upcoming';

        Event::create($data);
        Cache::flush();

        return back()->with('success', 'Event created.');
    }

    public function cms()
    {
        $pages = Page::orderBy('title_en')->get();
        $banners = Banner::orderBy('sort_order')->get();
        $testimonials = Testimonial::orderBy('sort_order')->get();
        $messages = ContactMessage::latest()->take(20)->get();
        $subscribers = Subscriber::latest()->take(30)->get();

        return view('admin.content.cms', compact('pages', 'banners', 'testimonials', 'messages', 'subscribers'));
    }

    public function storePage(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'slug' => ['required', 'string', 'max:120'],
            'title_ne' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'content_ne' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
        ]);

        Page::updateOrCreate(['slug' => Str::slug($data['slug'])], array_merge($data, ['is_published' => true]));

        return back()->with('success', 'Page saved.');
    }

    public function storeBanner(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title_ne' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'subtitle_en' => ['nullable', 'string'],
            'cta_text_en' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        Banner::create(array_merge($data, [
            'position' => 'hero',
            'is_active' => true,
            'sort_order' => $data['sort_order'] ?? 0,
        ]));
        Cache::flush();

        return back()->with('success', 'Hero banner added.');
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_ne' => ['required', 'string', 'max:120'],
            'name_en' => ['required', 'string', 'max:120'],
            'role_en' => ['nullable', 'string', 'max:120'],
            'quote_ne' => ['required', 'string'],
            'quote_en' => ['required', 'string'],
        ]);

        Testimonial::create(array_merge($data, ['rating' => 5, 'is_featured' => true]));
        Cache::flush();

        return back()->with('success', 'Testimonial added.');
    }
}
