<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\User;
use App\Models\CbtExam;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommsController extends Controller
{
    /**
     * Display all announcements.
     */
    public function announcements()
    {
        $announcements = Announcement::with('author')
            ->orderBy('is_pinned', 'desc')
            ->latest()
            ->paginate(10);
            
        return view('admin.comms.announcements', compact('announcements'));
    }

    /**
     * Store a newly created announcement.
     */
    public function storeAnnouncement(Request $request)
    {
        $data = $request->validate([
            'title'     => 'required|string|max:255',
            'content'   => 'required|string',
            'audience'  => 'required|in:all,students,parents,staff',
            'is_pinned' => 'nullable|boolean',
        ]);

        Announcement::create([
            'user_id'   => Auth::id(),
            'title'     => $data['title'],
            'content'   => $data['content'],
            'audience'  => $data['audience'],
            'is_pinned' => $request->has('is_pinned') ? true : false,
        ]);

        return redirect()->route('portal.admin.announcements')
            ->with('status', 'Announcement published successfully.');
    }

    /**
     * Delete an announcement.
     */
    public function destroyAnnouncement(Announcement $announcement)
    {
        $announcement->delete();
        return back()->with('status', 'Announcement deleted.');
    }

    /**
     * Display the messages view.
     */
    public function messages()
    {
        return view('admin.comms.messages');
    }

    /**
     * Display system notifications (Mixed Activity Feed).
     */
    public function notifications()
    {
        $activities = collect();

        // 1. Recent User Registrations
        User::latest()->take(5)->get()->each(function($user) use ($activities) {
            $activities->push([
                'type' => 'user',
                'title' => 'New User Registered',
                'desc' => $user->name . ' (' . ucfirst($user->role->name ?? 'User') . ')',
                'time' => $user->created_at,
                'icon' => 'i-user',
                'color' => 'bg-navy'
            ]);
        });

        // 2. Recent CBT Exams Created
        CbtExam::latest()->take(5)->get()->each(function($exam) use ($activities) {
            $activities->push([
                'type' => 'exam',
                'title' => 'New Exam Created',
                'desc' => $exam->title . ' (' . $exam->exam_type . ')',
                'time' => $exam->created_at,
                'icon' => 'i-edit',
                'color' => 'bg-gold'
            ]);
        });

        // 3. Recent Contact Messages
        ContactMessage::latest()->take(5)->get()->each(function($msg) use ($activities) {
            $activities->push([
                'type' => 'message',
                'title' => 'New Message Received',
                'desc' => 'From: ' . ($msg->name ?? 'Unknown'),
                'time' => $msg->created_at,
                'icon' => 'i-message',
                'color' => 'bg-crimson'
            ]);
        });

        // Sort by most recent and take top 10
        $notifications = $activities->sortByDesc('time')->take(10);

        return view('admin.comms.notifications', compact('notifications'));
    }
}