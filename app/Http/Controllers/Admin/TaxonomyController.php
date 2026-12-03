<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Category;
use App\Models\Series;
use App\Models\Translator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class TaxonomyController extends Controller
{
    public function authors()
    {
        $authors = Author::withCount('books')->latest()->paginate(20);

        return view('admin.taxonomy.authors', compact('authors'));
    }

    public function storeAuthor(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_ne' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'bio_ne' => ['nullable', 'string'],
            'bio_en' => ['nullable', 'string'],
            'email' => ['nullable', 'email'],
            'photo' => ['nullable', 'image', 'max:3072'],
        ]);

        $data['slug'] = Str::slug($data['name_en']) . '-' . strtolower(Str::random(4));
        $data['is_featured'] = $request->boolean('is_featured');
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('authors', 'public');
        }

        Author::create($data);

        return back()->with('success', 'Author created.');
    }

    public function destroyAuthor(Author $author): RedirectResponse
    {
        $author->delete();

        return back()->with('success', 'Author deleted.');
    }

    public function categories()
    {
        $categories = Category::withCount('books')->orderBy('sort_order')->get();

        return view('admin.taxonomy.categories', compact('categories'));
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_ne' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $data['slug'] = Str::slug($data['name_en']);
        $data['sort_order'] = $data['sort_order'] ?? 0;
        Category::updateOrCreate(['slug' => $data['slug']], $data);
        Cache::forget('nav_categories');

        return back()->with('success', 'Category saved.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        $category->delete();
        Cache::forget('nav_categories');

        return back()->with('success', 'Category deleted.');
    }

    public function series()
    {
        $seriesList = Series::withCount('books')->latest()->get();
        $translators = Translator::withCount('books')->latest()->get();

        return view('admin.taxonomy.series', compact('seriesList', 'translators'));
    }

    public function storeSeries(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_ne' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'description_en' => ['nullable', 'string'],
        ]);
        $data['slug'] = Str::slug($data['name_en']);
        Series::updateOrCreate(['slug' => $data['slug']], $data);

        return back()->with('success', 'Series saved.');
    }

    public function storeTranslator(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name_ne' => ['required', 'string', 'max:255'],
            'name_en' => ['required', 'string', 'max:255'],
            'bio_en' => ['nullable', 'string'],
        ]);
        $data['slug'] = Str::slug($data['name_en']);
        Translator::updateOrCreate(['slug' => $data['slug']], $data);

        return back()->with('success', 'Translator saved.');
    }
}
