<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StudentLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.student-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'registration_number' => ['required', 'string'],
            'school' => ['required', 'string'],
        ]);

        $student = Student::where('reg_no', trim($credentials['registration_number']))->first();

        if ($student) {
            Log::info('Student found', ['reg_no' => $credentials['registration_number'], 'student_id' => $student->id]);
            Auth::guard('student')->login($student);
            Log::info('Student logged in', ['user' => Auth::guard('student')->user()]);
            $request->session()->regenerate();
            return redirect()->intended('/student/dashboard');
        }

        Log::warning('Login failed: No student found', ['reg_no' => $credentials['registration_number']]);
        return back()->withErrors([
            'registration_number' => 'The provided registration number does not match our records.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/student/login');
    }
}