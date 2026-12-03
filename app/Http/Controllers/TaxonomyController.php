<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Series;

class TaxonomyController extends Controller
{
    public function authors()
    {
        $authors = Author::withCount('books')->orderByDesc('is_featured')->orderBy('name_en')->paginate(18);

        return view('taxonomy.authors', compact('authors'));
    }

    public function author(Author $author)
    {
        $books = $author->books()->with(['authors', 'categories', 'formats'])->published()->paginate(12);

        return view('taxonomy.author-show', compact('author', 'books'));
    }

    public function category(Category $category)
    {
        $books = $category->books()->with(['authors', 'categories', 'formats'])->published()->paginate(16);

        return view('taxonomy.category-show', compact('category', 'books'));
    }

    public function series(Series $series)
    {
        $books = $series->books()->with(['authors', 'categories', 'formats'])->published()->paginate(16);

        return view('taxonomy.series-show', compact('series', 'books'));
    }

    public function publisher(Publisher $publisher)
    {
        $books = Book::with(['authors', 'categories', 'formats'])
            ->where('publisher_id', $publisher->id)
            ->published()
            ->paginate(16);

        return view('taxonomy.publisher-show', compact('publisher', 'books'));
    }
}
