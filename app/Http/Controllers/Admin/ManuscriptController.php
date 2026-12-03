<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendManuscriptStatusJob;
use App\Models\Manuscript;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ManuscriptController extends Controller
{
    public function index(Request $request)
    {
        $query = Manuscript::with('editor')->latest('submitted_at');
        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $manuscripts = $query->paginate(20)->withQueryString();

        return view('admin.manuscripts.index', compact('manuscripts'));
    }

    public function show(Manuscript $manuscript)
    {
        $manuscript->load(['notes.author', 'editor']);
        $editors = User::role(['Admin', 'Editor'])->get();

        return view('admin.manuscripts.show', compact('manuscript', 'editors'));
    }

    public function update(Request $request, Manuscript $manuscript): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', Manuscript::STATUSES)],
            'assigned_editor_id' => ['nullable', 'exists:users,id'],
            'note' => ['nullable', 'string', 'max:3000'],
            'is_visible_to_author' => ['nullable', 'boolean'],
            'send_email' => ['nullable', 'boolean'],
        ]);

        $manuscript->update([
            'status' => $data['status'],
            'assigned_editor_id' => $data['assigned_editor_id'] ?? $manuscript->assigned_editor_id,
            'reviewed_at' => now(),
        ]);

        if (! empty($data['note'])) {
            $manuscript->notes()->create([
                'user_id' => auth()->id(),
                'note' => $data['note'],
                'is_visible_to_author' => $request->boolean('is_visible_to_author'),
                'email_sent' => $request->boolean('send_email'),
            ]);
        }

        if ($request->boolean('send_email')) {
            SendManuscriptStatusJob::dispatch(
                $manuscript->fresh(),
                $request->boolean('is_visible_to_author') ? ($data['note'] ?? null) : null
            );
        }

        ActivityLogger::log('manuscript.updated', "Manuscript {$manuscript->tracking_code} set to {$data['status']}", $manuscript);

        return back()->with('success', 'Manuscript review updated.');
    }

    public function downloadSample(Manuscript $manuscript)
    {
        if (Storage::disk('local')->exists($manuscript->sample_file_path)) {
            return Storage::disk('local')->download($manuscript->sample_file_path, $manuscript->sample_file_name);
        }
        if (Storage::disk('public')->exists($manuscript->sample_file_path)) {
            return Storage::disk('public')->download($manuscript->sample_file_path, $manuscript->sample_file_name);
        }

        abort(404, 'Sample file not found.');
    }
}
