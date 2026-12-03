<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Manuscript extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = [
        'received',
        'under_review',
        'revision_requested',
        'accepted',
        'rejected',
    ];

    protected $fillable = [
        'tracking_code',
        'user_id',
        'author_name',
        'email',
        'phone',
        'city',
        'author_bio',
        'title_ne',
        'title_en',
        'genre',
        'language',
        'estimated_words',
        'target_audience',
        'synopsis',
        'sample_file_path',
        'sample_file_name',
        'status',
        'assigned_editor_id',
        'submitted_at',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_editor_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ManuscriptNote::class)->latest();
    }
}
