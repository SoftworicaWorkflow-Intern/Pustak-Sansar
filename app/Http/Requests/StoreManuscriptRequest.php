<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreManuscriptRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'author_name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'min:7', 'max:25'],
            'city' => ['nullable', 'string', 'max:100'],
            'author_bio' => ['nullable', 'string', 'max:2000'],
            'title_ne' => ['nullable', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'min:2', 'max:200'],
            'genre' => ['required', 'string', 'max:80'],
            'language' => ['required', 'string', 'max:40'],
            'estimated_words' => ['nullable', 'integer', 'min:500', 'max:1000000'],
            'target_audience' => ['nullable', 'string', 'max:255'],
            'synopsis' => ['required', 'string', 'min:30', 'max:10000'],
            'sample_file' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:15360'],
        ];
    }
}
