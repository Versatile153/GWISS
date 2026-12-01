<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Staff;
use App\Models\CbtExam;
use App\Models\CbtAttempt;
use App\Models\VideoResource;
use App\Models\ContactMessage;
use App\Models\Attendance;
use App\Models\ResultSheet;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
   public function index()
{
    // 1. Core KPIs
    $stats = [
        'total_users'       => User::count(),
        'total_students'    => Student::count(),
        'total_staff'       => Staff::count(),
        'fees_outstanding'  => '₦0', 
        'attendance_rate'   => $this->getAttendanceRate(),
        'pending_results'   => ResultSheet::where('avg_score', 0)->orWhereNull('avg_score')->count(),
        'pass_rate'         => $this->getPassRate(),
    ];

    // 2. Student Enrollment (Last 6 Months) - Filling in zeros
    $chartMonths = [];
    $chartCounts = [];
    for ($i = 5; $i >= 0; $i--) {
        $month = now()->subMonths($i);
        $chartMonths[] = $month->format('M');
        
        $count = Student::whereYear('created_at', $month->year)
            ->whereMonth('created_at', $month->month)
            ->count();
        $chartCounts[] = $count;
    }

    // 3. CBT Attempts (Last 7 Days) - Filling in zeros
    $examDays = [];
    $examCounts = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = now()->subDays($i);
        $examDays[] = $date->format('D');
        
        $count = CbtAttempt::whereDate('created_at', $date->toDateString())->count();
        $examCounts[] = $count;
    }

    // 4. NEW: Grade Distribution (from ResultSheet entries)
    // We look at all avg_scores and bucket them based on the pass mark (40)
    $grades = [
        'Distinction (70-100)' => ResultSheet::where('avg_score', '>=', 70)->count(),
        'Merit (60-69)'        => ResultSheet::whereBetween('avg_score', [60, 69.99])->count(),
        'Pass (40-59)'         => ResultSheet::whereBetween('avg_score', [40, 59.99])->count(),
        'Fail (0-39)'          => ResultSheet::where('avg_score', '<', 40)->where('avg_score', '>', 0)->count(),
    ];

    // 5. NEW: Attendance Breakdown (Last 7 Days)
    $attDays = [];
    $attPresent = [];
    $attAbsent = [];
    for ($i = 6; $i >= 0; $i--) {
        $date = now()->subDays($i);
        $attDays[] = $date->format('D');
        
        $attPresent[] = Attendance::whereDate('date', $date->toDateString())->whereIn('status', ['present', 'late'])->count();
        $attAbsent[] = Attendance::whereDate('date', $date->toDateString())->where('status', 'absent')->count();
    }

    // 6. Recent Activity Feed (Mixed Data)
    $recentActivities = collect();

    User::latest('last_login_at')->take(3)->get()->each(function($user) use ($recentActivities) {
        if($user->last_login_at) {
            $recentActivities->push([
                'type' => 'login',
                'title' => 'User Logged In',
                'desc' => $user->name . ' (' . ucfirst($user->role?->name ?? 'User') . ')',
                'time' => $user->last_login_at,
                'icon' => 'i-user',
                'color' => 'c-navy'
            ]);
        }
    });

    CbtExam::latest()->take(2)->get()->each(function($exam) use ($recentActivities) {
        $recentActivities->push([
            'type' => 'exam',
            'title' => 'New Exam Created',
            'desc' => $exam->title . ' (' . $exam->exam_type . ')',
            'time' => $exam->created_at,
            'icon' => 'i-edit',
            'color' => 'c-gold'
        ]);
    });

    $recentActivities = $recentActivities->sortByDesc('time')->take(5);

    return view('admin.dashboard', compact(
        'stats', 
        'chartMonths', 'chartCounts', 
        'examDays', 'examCounts', 
        'grades', 
        'attDays', 'attPresent', 'attAbsent', 
        'recentActivities'
    ));
}
    // --- Helper Methods for Analytics ---

    private function getAttendanceRate(): string
    {
        $total = Attendance::count();
        if ($total === 0) return 'N/A';
        
        $present = Attendance::whereIn('status', ['present', 'late'])->count();
        return round(($present / $total) * 100) . '%';
    }

    private function getPassRate(): string
    {
        $total = ResultSheet::where('avg_score', '>', 0)->count();
        if ($total === 0) return 'N/A';
        
        $passed = ResultSheet::where('avg_score', '>=', 40)->count();
        return round(($passed / $total) * 100) . '%';
    }
}