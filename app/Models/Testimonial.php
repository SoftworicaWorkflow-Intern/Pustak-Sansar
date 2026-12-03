<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use HasFactory, HasLocalizedFields, SoftDeletes;

    protected $fillable = [
        'name_ne',
        'name_en',
        'role_ne',
        'role_en',
        'quote_ne',
        'quote_en',
        'avatar',
        'rating',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean'];
    }
}
