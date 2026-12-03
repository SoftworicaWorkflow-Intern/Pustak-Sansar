<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $format = $this->default_format;

        return [
            'id' => $this->id,
            'title' => $this->localized('title'),
            'title_ne' => $this->title_ne,
            'title_en' => $this->title_en,
            'slug' => $this->slug,
            'isbn' => $this->isbn,
            'language' => $this->language,
            'author' => $this->authors->map(fn ($a) => $a->localized('name'))->implode(', '),
            'thumb' => $this->thumb_url,
            'price' => $format ? npr($format->effective_price) : null,
            'raw_price' => $format?->effective_price,
            'rating_avg' => $this->rating_avg,
            'url' => route('books.show', $this->slug),
        ];
    }
}
