<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\VideoResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Decisions the super admin can make straight from the dashboard.
 *
 * CHECK BEFORE USE: the status values below must match what your admissions and
 * video-approval screens already write. If those screens also send emails, create
 * student records, notify uploaders, etc., call that same code from here instead
 * of just setting the status.
 */
class QuickActionController extends Controller
{
    private const APPLICATION_STATUS = ['approve' => 'approved', 'decline' => 'rejected'];
    private const VIDEO_STATUS       = ['approve' => 'approved', 'decline' => 'rejected'];

    /** Clear the one-minute analytics cache so figures are recalculated now. */
    public function refresh()
    {
        Cache::forget(DashboardController::ANALYTICS_CACHE_KEY);

        return back()->with('status', 'Figures refreshed.');
    }

    public function application(Request $request, Application $application)
    {
        $data = $request->validate(['decision' => 'required|in:approve,decline']);

        if ($application->status !== 'submitted') {
            return back()->withErrors(['decision' => 'That application has already been decided.']);
        }

        $application->status = self::APPLICATION_STATUS[$data['decision']];
        $application->save(); // logged by Activitylog if the model uses LogsActivity

        Cache::forget(DashboardController::ANALYTICS_CACHE_KEY);

        return back()->with('status', 'Application ' . ($data['decision'] === 'approve' ? 'approved.' : 'declined.'));
    }

    public function video(Request $request, VideoResource $video)
    {
        $data = $request->validate(['decision' => 'required|in:approve,decline']);

        if (! VideoResource::pending()->whereKey($video->getKey())->exists()) {
            return back()->withErrors(['decision' => 'That video has already been reviewed.']);
        }

        $video->status = self::VIDEO_STATUS[$data['decision']];
        $video->save();

        Cache::forget(DashboardController::ANALYTICS_CACHE_KEY);

        return back()->with('status', 'Video ' . ($data['decision'] === 'approve' ? 'approved.' : 'rejected.'));
    }
}