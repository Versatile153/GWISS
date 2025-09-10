<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherLoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
            'school' => 'required|string',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
            'school' => $request->school,
            'status' => 'active',
        ];

        if (Auth::guard('teacher')->attempt($credentials)) {
            $request->session()->regenerate();

            // Optional: Store teacher name for tracking
            if ($request->has('teacher_name')) {
                session(['teacher_name' => $request->teacher_name]);
            }

            return redirect()->intended('/teacher/dashboard');
        }

        return back()->with('error', 'Invalid username, password, or school.');
    }
}