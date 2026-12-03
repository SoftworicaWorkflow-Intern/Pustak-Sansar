<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publisher extends Model
{
    use HasFactory, HasLocalizedFields, SoftDeletes;

    protected $fillable = [
        'name_ne',
        'name_en',
        'slug',
        'description_ne',
        'description_en',
        'logo',
        'website',
        'city',
        'is_own_imprint',
    ];

    protected function casts(): array
    {
        return [
            'is_own_imprint' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }
}
