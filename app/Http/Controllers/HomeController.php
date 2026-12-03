<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Models\Author;
use App\Models\Banner;
use App\Models\BlogPost;
use App\Models\Book;
use App\Models\Category;
use App\Models\Event;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class HomeController extends Controller
{
    public function index()
    {
        $data = Cache::remember('home_page_data_' . app()->getLocale(), 300, function () {
            $banners = Banner::where('position', 'hero')->where('is_active', true)->orderBy('sort_order')->get();
            $categories = Category::whereNull('parent_id')->orderBy('sort_order')->get();

            $newReleases = Book::with(['authors', 'categories', 'formats'])
                ->where('status', 'published')
                ->latest('published_at')
                ->take(8)
                ->get();

            $bestsellers = Book::with(['authors', 'categories', 'formats'])
                ->where('status', 'published')
                ->where('is_bestseller', true)
                ->orderByDesc('sales_count')
                ->take(8)
                ->get();

            $originals = Book::with(['authors', 'categories', 'formats'])
                ->where('status', 'published')
                ->where('is_pustak_sansar_original', true)
                ->latest('published_at')
                ->take(8)
                ->get();

            $upcomingBooks = Book::with(['authors', 'categories', 'formats'])
                ->where('is_upcoming', true)
                ->orderBy('preorder_release_date')
                ->take(4)
                ->get();

            $bookOfMonth = Book::with(['authors', 'categories', 'formats', 'publisher'])
                ->where('is_book_of_month', true)
                ->first() ?? $bestsellers->first();

            $featuredAuthors = Author::withCount('books')
                ->where('is_featured', true)
                ->take(6)
                ->get();

            $latestPosts = BlogPost::with('author')
                ->where('status', 'published')
                ->latest('published_at')
                ->take(3)
                ->get();

            $upcomingEvents = Event::where('status', 'upcoming')
                ->orderBy('starts_at')
                ->take(3)
                ->get();

            $testimonials = Testimonial::where('is_featured', true)
                ->orderBy('sort_order')
                ->take(3)
                ->get();

            return compact(
                'banners',
                'categories',
                'newReleases',
                'bestsellers',
                'originals',
                'upcomingBooks',
                'bookOfMonth',
                'featuredAuthors',
                'latestPosts',
                'upcomingEvents',
                'testimonials'
            );
        });

        return view('home', $data);
    }

    public function switchLocale(string $locale): RedirectResponse
    {
        if (! in_array($locale, config('pustaksansar.supported_locales', ['ne', 'en']), true)) {
            $locale = 'ne';
        }

        session(['locale' => $locale, 'numeral_mode' => $locale]);

        if (auth()->check()) {
            auth()->user()->update([
                'preferred_locale' => $locale,
                'preferred_numerals' => $locale,
            ]);
        }

        return back()->withCookie(cookie('ps_locale', $locale, 60 * 24 * 365))
            ->withCookie(cookie('ps_numerals', $locale, 60 * 24 * 365));
    }

    public function switchNumerals(string $mode): RedirectResponse
    {
        $mode = in_array($mode, ['ne', 'en'], true) ? $mode : 'ne';
        session(['numeral_mode' => $mode]);

        if (auth()->check()) {
            auth()->user()->update(['preferred_numerals' => $mode]);
        }

        return back()->withCookie(cookie('ps_numerals', $mode, 60 * 24 * 365));
    }

    public function searchSuggestions(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        $books = Book::with(['authors', 'formats'])
            ->published()
            ->search($q)
            ->take(7)
            ->get();

        return response()->json(BookResource::collection($books)->resolve());
    }

    public function sitemap(): Response
    {
        $xml = Cache::remember('xml_sitemap', 1800, function () {
            $sitemap = Sitemap::create()
                ->add(Url::create(route('home'))->setPriority(1.0))
                ->add(Url::create(route('shop.index'))->setPriority(0.9))
                ->add(Url::create(route('authors.index'))->setPriority(0.8))
                ->add(Url::create(route('blog.index'))->setPriority(0.8))
                ->add(Url::create(route('events.index'))->setPriority(0.8))
                ->add(Url::create(route('manuscripts.create'))->setPriority(0.7));

            Book::published()->select(['slug', 'updated_at'])->chunk(100, function ($books) use ($sitemap) {
                foreach ($books as $book) {
                    $sitemap->add(Url::create(route('books.show', $book->slug))->setLastModificationDate($book->updated_at));
                }
            });

            Category::select(['slug', 'updated_at'])->get()->each(function ($cat) use ($sitemap) {
                $sitemap->add(Url::create(route('categories.show', $cat->slug))->setLastModificationDate($cat->updated_at));
            });

            Author::select(['slug', 'updated_at'])->get()->each(function ($author) use ($sitemap) {
                $sitemap->add(Url::create(route('authors.show', $author->slug))->setLastModificationDate($author->updated_at));
            });

            BlogPost::where('status', 'published')->select(['slug', 'updated_at'])->get()->each(function ($post) use ($sitemap) {
                $sitemap->add(Url::create(route('blog.show', $post->slug))->setLastModificationDate($post->updated_at));
            });

            return $sitemap->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
