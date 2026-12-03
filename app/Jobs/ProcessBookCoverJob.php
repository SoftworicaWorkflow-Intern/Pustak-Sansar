<?php

namespace App\Jobs;

use App\Models\Book;
use App\Services\ImageOptimizationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessBookCoverJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Book $book)
    {
    }

    public function handle(ImageOptimizationService $service): void
    {
        if (! $this->book->cover_image || str_starts_with($this->book->cover_image, 'http')) {
            return;
        }

        $variants = $service->generateCoverVariantsFromExisting($this->book->cover_image);
        if (! empty($variants)) {
            $this->book->update($variants);
        }
    }
}
