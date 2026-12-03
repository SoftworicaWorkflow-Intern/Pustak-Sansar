<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use HasFactory, HasLocalizedFields, SoftDeletes;

    protected $fillable = [
        'title_ne',
        'title_en',
        'subtitle_ne',
        'subtitle_en',
        'cta_text_ne',
        'cta_text_en',
        'cta_url',
        'badge_ne',
        'badge_en',
        'image',
        'position',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('images/og-default.jpg');
        }

        return str_starts_with($this->image, 'http')
            ? $this->image
            : asset('storage/' . ltrim($this->image, '/'));
    }
}
