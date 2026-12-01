<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $student = $user->student;

        // Placeholders — wire to real models as those tables grow
        $stats = [
            'avg_score'        => 78,          // replace with real average
            'attendance_pct'   => 94,          // %
            'assignments_due'  => 2,
            'fees_outstanding' => '₦45,000',
        ];

        return view('student.dashboard', compact('user', 'student', 'stats'));
    }
}