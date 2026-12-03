<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookFormat extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'book_id',
        'format',
        'sku',
        'price',
        'sale_price',
        'stock',
        'low_stock_threshold',
        'weight_grams',
        'ebook_file',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'float',
            'sale_price' => 'float',
            'is_active' => 'boolean',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function getEffectivePriceAttribute(): float
    {
        if ($this->sale_price !== null && $this->sale_price > 0 && $this->sale_price < $this->price) {
            return (float) $this->sale_price;
        }

        return (float) $this->price;
    }

    public function getDiscountPercentAttribute(): int
    {
        if ($this->sale_price !== null && $this->sale_price > 0 && $this->sale_price < $this->price && $this->price > 0) {
            return (int) round((($this->price - $this->sale_price) / $this->price) * 100);
        }

        return 0;
    }

    public function getIsInStockAttribute(): bool
    {
        return $this->is_active && ($this->format === 'ebook' || $this->stock > 0 || ($this->book?->is_upcoming ?? false));
    }

    public function getFormatLabelAttribute(): string
    {
        return match ($this->format) {
            'hardcover' => __('Hardcover'),
            'ebook' => __('E-Book (PDF/EPUB)'),
            default => __('Paperback'),
        };
    }
}
