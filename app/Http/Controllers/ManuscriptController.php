<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreManuscriptRequest;
use App\Jobs\SendManuscriptStatusJob;
use App\Models\Category;
use App\Models\Manuscript;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ManuscriptController extends Controller
{
    public function create()
    {
        $genres = Category::orderBy('sort_order')->pluck('name_en')->all();

        return view('manuscripts.create', compact('genres'));
    }

    public function store(StoreManuscriptRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $file = $request->file('sample_file');
        $storedPath = $file->store('manuscripts', 'local');

        $trackingCode = 'MS-' . now()->format('Y') . '-' . strtoupper(Str::random(5));

        $manuscript = Manuscript::create([
            'tracking_code' => $trackingCode,
            'user_id' => auth()->id(),
            'author_name' => strip_tags($data['author_name']),
            'email' => $data['email'],
            'phone' => strip_tags($data['phone']),
            'city' => strip_tags($data['city'] ?? ''),
            'author_bio' => strip_tags($data['author_bio'] ?? ''),
            'title_ne' => strip_tags($data['title_ne'] ?? ''),
            'title_en' => strip_tags($data['title_en']),
            'genre' => $data['genre'],
            'language' => $data['language'],
            'estimated_words' => $data['estimated_words'] ?? null,
            'target_audience' => strip_tags($data['target_audience'] ?? ''),
            'synopsis' => strip_tags($data['synopsis']),
            'sample_file_path' => $storedPath,
            'sample_file_name' => $file->getClientOriginalName(),
            'status' => 'received',
            'submitted_at' => now(),
        ]);

        SendManuscriptStatusJob::dispatch($manuscript, __('Thank you! Your manuscript has been received by our editorial desk.'));

        return redirect()->route('manuscripts.track', ['code' => $manuscript->tracking_code])
            ->with('success', __('Manuscript submitted! Save your tracking code: :code', ['code' => $manuscript->tracking_code]));
    }

    public function track(Request $request)
    {
        $code = trim((string) $request->query('code', ''));
        $manuscript = null;

        if ($code !== '') {
            $manuscript = Manuscript::with(['notes' => fn ($q) => $q->where('is_visible_to_author', true)])
                ->where('tracking_code', $code)
                ->first();
        }

        return view('manuscripts.track', compact('manuscript', 'code'));
    }
}
