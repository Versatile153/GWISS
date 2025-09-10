<?php

namespace App\Http\Controllers;

use App\Models\Curriculum;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    public function dashboard()
    {
        $curricula = Curriculum::where('teacher_id', Auth::guard('teacher')->id())->latest()->get();
        $results = Result::where('teacher_id', Auth::guard('teacher')->id())->latest()->get();

        return view('teacher-dashboard', compact('curricula', 'results'));
    }

   public function storeCurriculum(Request $request)
    {
        // Validate input
        $request->validate([
            'curriculum_file' => 'required|mimes:pdf|max:2048', // PDF, max 2MB
            'subject' => 'required|string|max:255',
        ]);

        try {
            // Check if teacher is authenticated
            $teacher = Auth::guard('teacher')->user();
            if (!$teacher) {
                return redirect()->route('teacher.login')->with('error', 'Please log in to upload curriculum.');
            }

            // Handle file upload
            $file = $request->file('curriculum_file');
            $filename = time() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
            $filePath = $file->storeAs('curricula', $filename, 'public');

            // Create curriculum record
            Curriculum::create([
                'subject' => $request->subject,
                'file' => $filename,
                'teacher_name' => $teacher->name ?? 'Subject Teacher', // Fallback if name is null
                'teacher_id' => $teacher->id,
            ]);

            return redirect()->route('teacher.dashboard')->with('success', 'Curriculum uploaded successfully.');
        } catch (\Exception $e) {
            Log::error('Curriculum upload failed: ' . $e->getMessage());
            return redirect()->route('teacher.dashboard')->with('error', 'Failed to upload curriculum. Please try again.');
        }
    }
}