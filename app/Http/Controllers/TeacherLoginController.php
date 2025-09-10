<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use App\Models\TeacherLogin;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class TeacherLoginController extends Controller
{
 
    public function showLoginForm()
    {
        return view('teacher.login'); // Ensure this view exists
    }

public function teachers()
    {
        $teachers = Teacher::all();
        return view('teacher.teachers', compact('teachers'));
    }
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('username', 'password');

        if (Auth::guard('teacher')->attempt($credentials, $request->filled('remember'))) {
            // Force redirect to teacher dashboard
            return redirect()->intended(route('teacher.dashboard'));
        }

        return back()->withErrors([
            'username' => 'Invalid credentials.',
        ])->withInput($request->except('password'));
    }






public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:teachers,email',
                'phone' => 'required|string|max:20',
                'subject' => 'required|string|max:100',
                'gender' => 'required|in:Male,Female,Other',
                'dob' => 'required|date|before:today',
                'address' => 'required|string|max:500',
                'picture' => 'nullable|image|mimes:jpeg,png|max:2048',
            ]);

            $data = $request->only(['name', 'email', 'phone', 'subject', 'gender', 'dob', 'address']);

            if ($request->hasFile('picture')) {
                $data['picture'] = $request->file('picture')->store('teachers', 'public');
            }

            Teacher::create($data);

            return redirect()->route('teachers')->with('success', 'Teacher bio data added successfully.');
        } catch (\Exception $e) {
            Log::error('Error storing teacher: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to save teacher data: ' . $e->getMessage());
        }
    }

    public function logout()
    {
        Auth::guard('teacher')->logout();
        return redirect()->route('teacher.login');
    }
}