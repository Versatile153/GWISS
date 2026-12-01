<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class VideoApprovalController extends Controller
{
    public function index(Request $request)
    {
        // Default to "all" so approved videos never disappear from the list
        $status = $request->get('status', 'all');
        if (! in_array($status, ['all', 'pending', 'approved', 'rejected'], true)) {
            $status = 'all';
        }

        $videos = VideoResource::when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all'      => VideoResource::count(),
            'pending'  => VideoResource::where('status', 'pending')->count(),
            'approved' => VideoResource::where('status', 'approved')->count(),
            'rejected' => VideoResource::where('status', 'rejected')->count(),
        ];

        return view('pages.admin.videos.index', compact('videos', 'status', 'counts'));
    }

    public function approve(VideoResource $video)
    {
        $video->markApproved(auth()->id());
        return back()->with('success', "Approved “{$video->title}”.");
    }

    /** Move an approved (or rejected) video back to Pending. The video is kept. */
    public function unapprove(VideoResource $video)
    {
        $video->status = 'pending';

        // Clear review details only if those columns exist in your table
        foreach (['approved_by', 'approved_at', 'reviewed_by', 'reviewed_at', 'rejection_reason'] as $col) {
            if (Schema::hasColumn($video->getTable(), $col)) {
                $video->{$col} = null;
            }
        }

        $video->save();

        return back()->with('success', "“{$video->title}” moved back to Pending.");
    }

    public function reject(Request $request, VideoResource $video)
    {
        $request->validate(['reason' => 'required|string|max:500']);
        $video->markRejected($request->reason, auth()->id());
        return back()->with('success', "Rejected “{$video->title}”.");
    }

    public function destroy(VideoResource $video)
    {
        if ($video->file_path && Storage::disk('public')->exists($video->file_path)) {
            Storage::disk('public')->delete($video->file_path);
        }
        if ($video->thumbnail_path && Storage::disk('public')->exists($video->thumbnail_path)) {
            Storage::disk('public')->delete($video->thumbnail_path);
        }
        $video->delete();
        return back()->with('success', 'Video deleted.');
    }
}