<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function show(Book $book)
    {
        $book->load([
            'authors',
            'translators',
            'categories',
            'publisher',
            'series',
            'activeFormats',
            'approvedReviews.user',
        ]);

        $relatedBooks = Book::with(['authors', 'categories', 'formats'])
            ->published()
            ->where('id', '!=', $book->id)
            ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $book->categories->pluck('id')))
            ->take(4)
            ->get();

        $authorIds = $book->authors->pluck('id');
        $moreByAuthor = $authorIds->isNotEmpty()
            ? Book::with(['authors', 'formats'])
                ->published()
                ->where('id', '!=', $book->id)
                ->whereHas('authors', fn ($q) => $q->whereIn('authors.id', $authorIds))
                ->take(4)
                ->get()
            : collect();

        $inWishlist = auth()->check()
            ? Wishlist::where('user_id', auth()->id())->where('book_id', $book->id)->exists()
            : false;

        return view('books.show', compact('book', 'relatedBooks', 'moreByAuthor', 'inWishlist'));
    }

    public function storeReview(Request $request, Book $book): RedirectResponse
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:150'],
            'comment' => ['required', 'string', 'min:5', 'max:1500'],
        ]);

        $verified = OrderItem::where('book_id', $book->id)
            ->whereHas('order', fn ($q) => $q->where('user_id', auth()->id())->where('payment_status', 'paid'))
            ->exists();

        Review::updateOrCreate(
            ['book_id' => $book->id, 'user_id' => auth()->id()],
            [
                'rating' => $data['rating'],
                'title' => $data['title'] ?? null,
                'comment' => strip_tags($data['comment']),
                'is_verified_purchase' => $verified,
                'status' => 'approved',
            ]
        );

        $book->recalculateRating();

        return back()->with('success', __('Thank you! Your review has been published.'));
    }

    public function toggleWishlist(Book $book): RedirectResponse
    {
        $existing = Wishlist::where('user_id', auth()->id())->where('book_id', $book->id)->first();
        if ($existing) {
            $existing->forceDelete();

            return back()->with('success', __('Removed from wishlist.'));
        }

        Wishlist::create(['user_id' => auth()->id(), 'book_id' => $book->id]);

        return back()->with('success', __('Added to your wishlist!'));
    }
}
