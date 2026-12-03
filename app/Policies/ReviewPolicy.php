<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    public function delete(User $user, Review $review): bool
    {
        return $user->hasAnyRole(['Admin', 'Editor']) || $review->user_id === $user->id;
    }
}
