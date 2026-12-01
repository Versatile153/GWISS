<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\VideoResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VideoUploadController extends Controller
{
    /* ============================================================
       EXISTING: Upload form + store
       ============================================================ */

    public function create()
    {
        return view('pages.staff.videos.upload');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'        => 'required|string|max:180',
            'description'  => 'nullable|string|max:4000',
            'category'     => 'required|string|max:80',
            'level'        => 'nullable|string|max:40',
            'subject'      => 'nullable|string|max:80',
            'source_type'  => 'required|in:youtube,file,webcam',

            'youtube_url'  => 'required_if:source_type,youtube|nullable|url',
            'video_file'   => 'required_if:source_type,file|nullable|file|mimes:mp4,mov,webm,avi,mkv|max:512000',
            'webcam_blob'  => 'required_if:source_type,webcam|nullable|file|mimes:webm,mp4|max:512000',

            'thumbnail'    => 'nullable|image|max:4096',
        ]);

        $data = $request->only([
            'title', 'description', 'category', 'level', 'subject', 'source_type',
        ]);
        $data['user_id'] = auth()->id();
        $data['slug']    = VideoResource::generateSlug($request->title);
        $data['status']  = 'pending';

        /* ---- YouTube ---- */
        if ($request->source_type === 'youtube') {
            $ytId = VideoResource::extractYouTubeId($request->youtube_url);
            if (!$ytId) {
                return back()->withInput()->withErrors([
                    'youtube_url' => 'Could not extract a valid YouTube ID from that URL.',
                ]);
            }
            $data['youtube_id']   = $ytId;
            $data['original_url'] = $request->youtube_url;
        }

        /* ---- File upload ---- */
        if ($request->source_type === 'file' && $request->hasFile('video_file')) {
            $file = $request->file('video_file');
            $path = $file->store('videos/files/' . now()->format('Y/m'), 'public');
            $data['file_path'] = $path;
        }

        /* ---- Webcam capture ---- */
        if ($request->source_type === 'webcam' && $request->hasFile('webcam_blob')) {
            $blob = $request->file('webcam_blob');
            $name = 'webcam-' . Str::random(16) . '.' . $blob->getClientOriginalExtension();
            $path = $blob->storeAs('videos/webcam/' . now()->format('Y/m'), $name, 'public');
            $data['file_path'] = $path;
        }

        /* ---- Thumbnail ---- */
        if ($request->hasFile('thumbnail')) {
            $data['thumbnail_path'] = $request->file('thumbnail')
                ->store('videos/thumbnails/' . now()->format('Y/m'), 'public');
        }

        $video = VideoResource::create($data);

        return redirect()
            ->route('staff.videos.index')   // ← was staff.videos.upload
            ->with('success', "Video “{$video->title}” submitted for approval. You'll be notified once it's reviewed.");
    }

    /* ============================================================
       NEW: Library (index / edit / update / destroy)
       ============================================================ */

    /**
     * List the current staff member's videos.
     */
    public function index(Request $request)
    {
        $query = VideoResource::where('user_id', auth()->id())->latest();

        if ($request->filled('status') && in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = '%' . $request->q . '%';
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', $q)
                    ->orWhere('subject', 'like', $q)
                    ->orWhere('category', 'like', $q);
            });
        }

        $videos = $query->paginate(12)->withQueryString();

        $counts = [
            'all'      => VideoResource::where('user_id', auth()->id())->count(),
            'pending'  => VideoResource::where('user_id', auth()->id())->where('status', 'pending')->count(),
            'approved' => VideoResource::where('user_id', auth()->id())->where('status', 'approved')->count(),
            'rejected' => VideoResource::where('user_id', auth()->id())->where('status', 'rejected')->count(),
        ];

        return view('pages.staff.videos.index', compact('videos', 'counts'));
    }

    /**
     * Edit form — only allowed while status is pending.
     */
    public function edit(VideoResource $video)
    {
        $this->authorizeOwner($video);
        abort_unless($video->status === 'pending', 403, 'Only pending videos can be edited.');

        return view('pages.staff.videos.edit', compact('video'));
    }

    /**
     * Update — only allowed while status is pending.
     */
    public function update(Request $request, VideoResource $video)
    {
        $this->authorizeOwner($video);
        abort_unless($video->status === 'pending', 403, 'Only pending videos can be edited.');

        $validated = $request->validate([
            'title'       => 'required|string|max:180',
            'description' => 'nullable|string|max:4000',
            'category'    => 'required|string|max:80',
            'level'       => 'nullable|string|max:40',
            'subject'     => 'nullable|string|max:80',
            'thumbnail'   => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($video->thumbnail_path) {
                Storage::disk('public')->delete($video->thumbnail_path);
            }
            $validated['thumbnail_path'] = $request->file('thumbnail')
                ->store('videos/thumbnails/' . now()->format('Y/m'), 'public');
        }

        unset($validated['thumbnail']);

        if ($video->title !== $validated['title']) {
            $validated['slug'] = VideoResource::generateSlug($validated['title'], $video->id);
        }

        $video->update($validated);

        return redirect()
            ->route('staff.videos.index')
            ->with('success', 'Video updated successfully.');
    }

    /**
     * Delete — only allowed while status is pending.
     */
    public function destroy(VideoResource $video)
    {
        $this->authorizeOwner($video);
        abort_unless($video->status === 'pending', 403, 'Only pending videos can be deleted.');

        if ($video->file_path && Storage::disk('public')->exists($video->file_path)) {
            Storage::disk('public')->delete($video->file_path);
        }
        if ($video->thumbnail_path && Storage::disk('public')->exists($video->thumbnail_path)) {
            Storage::disk('public')->delete($video->thumbnail_path);
        }

        $video->delete();

        return redirect()
            ->route('staff.videos.index')
            ->with('success', 'Video deleted.');
    }

    /**
     * Ensure the logged-in user owns the video.
     */
    protected function authorizeOwner(VideoResource $video): void
    {
        abort_unless($video->user_id === auth()->id(), 403, 'You do not own this video.');
    }
}