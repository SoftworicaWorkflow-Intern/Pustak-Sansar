<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessBookCoverJob;
use App\Models\Author;
use App\Models\Book;
use App\Models\BookFormat;
use App\Models\Category;
use App\Models\Publisher;
use App\Models\Series;
use App\Models\Translator;
use App\Services\ActivityLogger;
use App\Services\ImageOptimizationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with(['authors', 'categories', 'formats', 'publisher'])->orderByDesc('id');

        if ($q = $request->query('q')) {
            $query->search($q);
        }

        $books = $query->paginate(20)->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.form', [
            'book' => new Book(),
            'authors' => Author::orderBy('name_en')->get(),
            'categories' => Category::orderBy('sort_order')->get(),
            'publishers' => Publisher::orderBy('name_en')->get(),
            'seriesList' => Series::orderBy('name_en')->get(),
            'translators' => Translator::orderBy('name_en')->get(),
        ]);
    }

    public function store(Request $request, ImageOptimizationService $imageService): RedirectResponse
    {
        $data = $this->validateBook($request);
        $data['slug'] = $data['slug'] ?: (Str::slug($data['title_en']) . '-' . strtolower(Str::random(4)));

        if ($request->hasFile('cover_image')) {
            $coverData = $imageService->processCoverUpload($request->file('cover_image'));
            $data = array_merge($data, $coverData);
        }

        if ($request->hasFile('sample_pdf')) {
            $data['sample_pdf'] = $request->file('sample_pdf')->store('books/samples', 'public');
        }

        $book = Book::create($data);
        $this->syncRelationsAndFormats($book, $request);
        ProcessBookCoverJob::dispatch($book);

        Cache::flush();
        ActivityLogger::log('book.created', "Created book {$book->title_en}", $book);

        return redirect()->route('admin.books.index')->with('success', 'Book created successfully.');
    }

    public function edit(Book $book)
    {
        $book->load(['authors', 'categories', 'formats', 'translators']);

        return view('admin.books.form', [
            'book' => $book,
            'authors' => Author::orderBy('name_en')->get(),
            'categories' => Category::orderBy('sort_order')->get(),
            'publishers' => Publisher::orderBy('name_en')->get(),
            'seriesList' => Series::orderBy('name_en')->get(),
            'translators' => Translator::orderBy('name_en')->get(),
        ]);
    }

    public function update(Request $request, Book $book, ImageOptimizationService $imageService): RedirectResponse
    {
        $data = $this->validateBook($request, $book->id);

        if ($request->hasFile('cover_image')) {
            $coverData = $imageService->processCoverUpload($request->file('cover_image'));
            $data = array_merge($data, $coverData);
        }

        if ($request->hasFile('sample_pdf')) {
            $data['sample_pdf'] = $request->file('sample_pdf')->store('books/samples', 'public');
        }

        $book->update($data);
        $this->syncRelationsAndFormats($book, $request);

        Cache::flush();
        ActivityLogger::log('book.updated', "Updated book {$book->title_en}", $book);

        return redirect()->route('admin.books.index')->with('success', 'Book updated successfully.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        $book->delete();
        Cache::flush();
        ActivityLogger::log('book.deleted', "Deleted book {$book->title_en}", $book);

        return back()->with('success', 'Book archived.');
    }

    public function exportCsv(): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="pustak-sansar-books-' . now()->format('Ymd') . '.csv"',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Title (NE)', 'Title (EN)', 'ISBN', 'Language', 'Status', 'Paperback Price', 'Stock', 'Sales']);

            Book::with('formats')->chunk(100, function ($books) use ($handle) {
                foreach ($books as $book) {
                    $pb = $book->formats->firstWhere('format', 'paperback') ?? $book->formats->first();
                    fputcsv($handle, [
                        $book->id,
                        $book->title_ne,
                        $book->title_en,
                        $book->isbn,
                        $book->language,
                        $book->status,
                        $pb?->price ?? 0,
                        $pb?->stock ?? 0,
                        $book->sales_count,
                    ]);
                }
            });

            fclose($handle);
        }, 200, $headers);
    }

    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $count = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 4) {
                continue;
            }
            [$titleNe, $titleEn, $isbn, $price] = array_pad($row, 6, null);
            $language = $row[4] ?? 'Nepali';
            $stock = (int) ($row[5] ?? 10);

            if (! $titleEn) {
                continue;
            }

            $book = Book::updateOrCreate(
                ['isbn' => $isbn ?: null],
                [
                    'title_ne' => $titleNe ?: $titleEn,
                    'title_en' => $titleEn,
                    'slug' => Str::slug($titleEn) . '-' . strtolower(Str::random(4)),
                    'language' => $language,
                    'status' => 'published',
                    'published_at' => now(),
                ]
            );

            BookFormat::updateOrCreate(
                ['book_id' => $book->id, 'format' => 'paperback'],
                [
                    'sku' => 'PS-IMP-' . $book->id,
                    'price' => (float) ($price ?: 450),
                    'stock' => $stock,
                    'is_active' => true,
                ]
            );

            $count++;
        }

        fclose($handle);
        Cache::flush();
        ActivityLogger::log('book.imported', "Imported {$count} books via CSV");

        return back()->with('success', "Imported {$count} books successfully.");
    }

    private function validateBook(Request $request, ?int $bookId = null): array
    {
        $validated = $request->validate([
            'title_ne' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:books,slug,' . $bookId],
            'subtitle_ne' => ['nullable', 'string', 'max:255'],
            'subtitle_en' => ['nullable', 'string', 'max:255'],
            'description_ne' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'toc_ne' => ['nullable', 'string'],
            'toc_en' => ['nullable', 'string'],
            'isbn' => ['nullable', 'string', 'max:32', 'unique:books,isbn,' . $bookId],
            'publisher_id' => ['nullable', 'exists:publishers,id'],
            'series_id' => ['nullable', 'exists:series,id'],
            'series_number' => ['nullable', 'integer', 'min:1'],
            'language' => ['required', 'string', 'max:40'],
            'pages' => ['nullable', 'integer', 'min:1'],
            'edition' => ['nullable', 'string', 'max:60'],
            'publication_year_bs' => ['nullable', 'integer'],
            'publication_year_ad' => ['nullable', 'integer'],
            'status' => ['required', 'in:draft,published,upcoming,out_of_print'],
            'preorder_release_date' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'sample_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $validated['is_pustak_sansar_original'] = $request->boolean('is_pustak_sansar_original');
        $validated['is_bestseller'] = $request->boolean('is_bestseller');
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_book_of_month'] = $request->boolean('is_book_of_month');
        $validated['is_upcoming'] = $request->boolean('is_upcoming') || $validated['status'] === 'upcoming';
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;

        return $validated;
    }

    private function syncRelationsAndFormats(Book $book, Request $request): void
    {
        if ($request->filled('author_ids')) {
            $sync = [];
            foreach ((array) $request->input('author_ids', []) as $i => $id) {
                $sync[$id] = ['role' => 'author', 'sort_order' => $i];
            }
            $book->authors()->sync($sync);
        }

        if ($request->has('category_ids')) {
            $book->categories()->sync((array) $request->input('category_ids', []));
        }

        if ($request->has('translator_ids')) {
            $book->translators()->sync((array) $request->input('translator_ids', []));
        }

        foreach (['paperback', 'hardcover', 'ebook'] as $formatType) {
            $price = $request->input("formats.{$formatType}.price");
            if ($price === null || $price === '') {
                continue;
            }

            $ebookPath = null;
            if ($formatType === 'ebook' && $request->hasFile('ebook_file')) {
                $ebookPath = $request->file('ebook_file')->store('ebooks', 'local');
            }

            $existing = $book->formats()->where('format', $formatType)->first();

            BookFormat::updateOrCreate(
                ['book_id' => $book->id, 'format' => $formatType],
                [
                    'sku' => $request->input("formats.{$formatType}.sku") ?: ('PS-' . strtoupper(substr($formatType, 0, 2)) . '-' . $book->id),
                    'price' => (float) $price,
                    'sale_price' => $request->input("formats.{$formatType}.sale_price") ?: null,
                    'stock' => (int) ($request->input("formats.{$formatType}.stock") ?? ($formatType === 'ebook' ? 9999 : 20)),
                    'ebook_file' => $ebookPath ?: $existing?->ebook_file,
                    'is_active' => $request->boolean("formats.{$formatType}.is_active", true),
                ]
            );
        }
    }
}
