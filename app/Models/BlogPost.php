<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogPost extends Model
{
    use HasFactory, HasLocalizedFields, SoftDeletes;

    protected $fillable = [
        'title_ne',
        'title_en',
        'slug',
        'excerpt_ne',
        'excerpt_en',
        'content_ne',
        'content_en',
        'category',
        'author_id',
        'user_id',
        'featured_image',
        'reading_time_minutes',
        'status',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getFeaturedImageUrlAttribute(): string
    {
        if (! $this->featured_image) {
            return asset('images/og-default.jpg');
        }

        return str_starts_with($this->featured_image, 'http')
            ? $this->featured_image
            : asset('storage/' . ltrim($this->featured_image, '/'));
    }
}
