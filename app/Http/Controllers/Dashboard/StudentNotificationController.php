<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Support\Facades\Auth;

class StudentNotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $announcements = Announcement::with('author')
            ->visibleToStudent($user)
            ->orderByDesc('is_pinned')
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('student.notifications', [
            'announcements' => $announcements,
        ]);
    }
}