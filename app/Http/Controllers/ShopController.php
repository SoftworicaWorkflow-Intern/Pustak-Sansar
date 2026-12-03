<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['authors', 'categories', 'formats', 'publisher'])
            ->published();

        if ($q = $request->query('q')) {
            $query->search($q);
        }

        if ($categorySlug = $request->query('category')) {
            $query->whereHas('categories', fn (Builder $b) => $b->where('slug', $categorySlug));
        }

        if ($authorSlug = $request->query('author')) {
            $query->whereHas('authors', fn (Builder $b) => $b->where('slug', $authorSlug));
        }

        if ($language = $request->query('language')) {
            $query->where('language', $language);
        }

        if ($format = $request->query('format')) {
            $query->whereHas('formats', fn (Builder $b) => $b->where('format', $format)->where('is_active', true));
        }

        if ($request->boolean('original')) {
            $query->where('is_pustak_sansar_original', true);
        }

        if ($request->boolean('upcoming')) {
            $query->where('is_upcoming', true);
        }

        if ($availability = $request->query('availability')) {
            if ($availability === 'in_stock') {
                $query->whereHas('formats', fn (Builder $b) => $b->where('is_active', true)->where(fn ($q) => $q->where('stock', '>', 0)->orWhere('format', 'ebook')));
            } elseif ($availability === 'preorder') {
                $query->where('is_upcoming', true);
            }
        }

        if ($minPrice = $request->query('min_price')) {
            $query->whereHas('formats', fn (Builder $b) => $b->whereRaw('COALESCE(NULLIF(sale_price, 0), price) >= ?', [(float) $minPrice]));
        }

        if ($maxPrice = $request->query('max_price')) {
            $query->whereHas('formats', fn (Builder $b) => $b->whereRaw('COALESCE(NULLIF(sale_price, 0), price) <= ?', [(float) $maxPrice]));
        }

        if ($minRating = $request->query('rating')) {
            $query->where('rating_avg', '>=', (float) $minRating);
        }

        $sort = $request->query('sort', 'newest');
        match ($sort) {
            'bestselling' => $query->orderByDesc('sales_count'),
            'price_asc' => $query->orderBy(
                \App\Models\BookFormat::selectRaw('MIN(COALESCE(NULLIF(sale_price, 0), price))')
                    ->whereColumn('book_id', 'books.id')
            ),
            'price_desc' => $query->orderByDesc(
                \App\Models\BookFormat::selectRaw('MIN(COALESCE(NULLIF(sale_price, 0), price))')
                    ->whereColumn('book_id', 'books.id')
            ),
            'rating' => $query->orderByDesc('rating_avg'),
            default => $query->orderByDesc('published_at'),
        };

        $books = $query->paginate(16)->withQueryString();
        $categories = Category::orderBy('sort_order')->get();
        $authors = Author::orderBy('name_en')->get();
        $languages = Book::published()->distinct()->pluck('language')->filter()->values();

        return view('shop.index', compact('books', 'categories', 'authors', 'languages', 'sort'));
    }
}
