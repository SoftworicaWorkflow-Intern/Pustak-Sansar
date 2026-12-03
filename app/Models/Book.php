<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Book extends Model
{
    use HasFactory, HasLocalizedFields, SoftDeletes;

    protected $fillable = [
        'title_ne',
        'title_en',
        'slug',
        'subtitle_ne',
        'subtitle_en',
        'description_ne',
        'description_en',
        'toc_ne',
        'toc_en',
        'isbn',
        'publisher_id',
        'series_id',
        'series_number',
        'language',
        'pages',
        'edition',
        'publication_year_bs',
        'publication_year_ad',
        'published_at',
        'cover_image',
        'cover_thumb',
        'cover_blur',
        'gallery',
        'sample_pdf',
        'is_pustak_sansar_original',
        'is_bestseller',
        'is_featured',
        'is_book_of_month',
        'is_upcoming',
        'preorder_release_date',
        'status',
        'rating_avg',
        'rating_count',
        'sales_count',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'published_at' => 'datetime',
            'preorder_release_date' => 'date',
            'is_pustak_sansar_original' => 'boolean',
            'is_bestseller' => 'boolean',
            'is_featured' => 'boolean',
            'is_book_of_month' => 'boolean',
            'is_upcoming' => 'boolean',
            'rating_avg' => 'float',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function series(): BelongsTo
    {
        return $this->belongsTo(Series::class);
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class, 'author_book')
            ->withPivot(['role', 'sort_order'])
            ->orderByPivot('sort_order');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'book_category');
    }

    public function translators(): BelongsToMany
    {
        return $this->belongsToMany(Translator::class, 'book_translator');
    }

    public function formats(): HasMany
    {
        return $this->hasMany(BookFormat::class);
    }

    public function activeFormats(): HasMany
    {
        return $this->hasMany(BookFormat::class)->where('is_active', true);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('status', 'approved')->latest();
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereIn('status', ['published', 'upcoming']);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            if (DB::getDriverName() === 'mysql' && mb_strlen($term) >= 3) {
                $q->whereRaw(
                    'MATCH(title_ne, title_en, subtitle_ne, subtitle_en, description_ne, description_en) AGAINST(? IN BOOLEAN MODE)',
                    [$term . '*']
                )->orWhere('title_ne', 'like', "%{$term}%")
                  ->orWhere('title_en', 'like', "%{$term}%");
            } else {
                $q->where('title_ne', 'like', "%{$term}%")
                    ->orWhere('title_en', 'like', "%{$term}%")
                    ->orWhere('subtitle_ne', 'like', "%{$term}%")
                    ->orWhere('subtitle_en', 'like', "%{$term}%")
                    ->orWhere('description_ne', 'like', "%{$term}%")
                    ->orWhere('description_en', 'like', "%{$term}%");
            }

            $q->orWhere('isbn', 'like', "%{$term}%")
                ->orWhereHas('authors', function (Builder $aq) use ($term) {
                    $aq->where('name_ne', 'like', "%{$term}%")
                        ->orWhere('name_en', 'like', "%{$term}%");
                });
        });
    }

    public function getDefaultFormatAttribute(): ?BookFormat
    {
        $formats = $this->relationLoaded('formats') ? $this->formats : $this->activeFormats()->get();

        return $formats->firstWhere('format', 'paperback')
            ?? $formats->firstWhere('is_active', true)
            ?? $formats->first();
    }

    public function getCoverUrlAttribute(): string
    {
        $path = $this->cover_image;
        if (! $path) {
            return asset('images/logo.png');
        }

        return str_starts_with($path, 'http') ? $path : asset('storage/' . ltrim($path, '/'));
    }

    public function getThumbUrlAttribute(): string
    {
        $path = $this->cover_thumb ?: $this->cover_image;
        if (! $path) {
            return asset('images/logo.png');
        }

        return str_starts_with($path, 'http') ? $path : asset('storage/' . ltrim($path, '/'));
    }

    public function getInStockAttribute(): bool
    {
        if ($this->is_upcoming) {
            return true;
        }

        $formats = $this->relationLoaded('formats') ? $this->formats : $this->activeFormats()->get();

        return $formats->contains(fn (BookFormat $f) => $f->is_active && ($f->format === 'ebook' || $f->stock > 0));
    }

    public function recalculateRating(): void
    {
        $stats = $this->reviews()->where('status', 'approved')
            ->selectRaw('COUNT(*) as cnt, COALESCE(AVG(rating), 0) as avg_rating')
            ->first();

        $this->update([
            'rating_count' => (int) ($stats->cnt ?? 0),
            'rating_avg' => round((float) ($stats->avg_rating ?? 0), 2),
        ]);
    }
}
