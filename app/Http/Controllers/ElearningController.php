<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ElearningController extends Controller
{
    public function store(Request $request)
    {
        Log::info('Starting assignment creation', ['request' => $request->all()]);

        $request->validate([
            'classroom_id' => 'required|exists:classrooms,id',
            'title' => 'required|string|max:255',
            'assignment_file' => 'nullable|file|mimes:pdf,doc,docx,xlsx,xls,csv,txt|max:20480',
            'external_link' => 'nullable|url',
            'description' => 'nullable|string',
            'due_date' => 'nullable|date',
            'teacher_name' => 'nullable|string|max:255',
        ]);

        try {
            $teacher = Auth::guard('teacher')->user();
            if (!$teacher) {
                Log::warning('Teacher not authenticated');
                return $request->expectsJson()
                    ? response()->json(['message' => 'Please log in to create an assignment.'], 401)
                    : redirect()->route('teacher.login')->with('error', 'Please log in to create an assignment.');
            }

            if (!$request->hasFile('assignment_file') && !$request->external_link) {
                Log::warning('No file or external link provided');
                return $request->expectsJson()
                    ? response()->json(['message' => 'Please provide either a file or an external link.'], 422)
                    : redirect()->back()->with('error', 'Please provide either a file or an external link.')->withInput();
            }

            DB::beginTransaction();

            $assignment = new Assignment();
            $assignment->classroom_id = $request->classroom_id;
            $assignment->title = $request->title;
            $assignment->description = $request->description;
            $assignment->due_date = $request->due_date;
            $assignment->external_link = $request->external_link;
            $assignment->teacher_name = $request->teacher_name ?? 'Hidden Treasures Teacher';
            $assignment->teacher_id = $teacher->id;

            if ($request->hasFile('assignment_file')) {
                $file = $request->file('assignment_file');
                $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '_', $file->getClientOriginalName());
                $path = $file->storeAs('elearning', $filename, 'public');
                $assignment->file_path = $path;
                Log::info('Uploaded assignment file', ['filename' => $filename, 'size' => $file->getSize(), 'path' => $path]);
            }

            Log::info('Attempting to save assignment', ['assignment' => $assignment->toArray()]);
            $assignment->save();
            Log::info('Assignment saved successfully', ['assignment_id' => $assignment->id]);

            $students = Student::where('classroom_id', $request->classroom_id)->pluck('id');
            if ($students->isNotEmpty()) {
                Log::info('Assigning to students', ['student_ids' => $students->toArray()]);
                $assignment->students()->attach($students);
                Log::info('Assignment assigned to students', ['assignment_id' => $assignment->id, 'student_count' => $students->count()]);
            } else {
                Log::warning('No students found in classroom', ['classroom_id' => $request->classroom_id]);
            }

            DB::commit();
            Log::info('Transaction committed successfully');

            return $request->expectsJson()
                ? response()->json(['message' => 'Assignment created and assigned to students successfully.'], 200)
                : redirect()->route('teacher.dashboard')->with('success', 'Assignment created and assigned to students successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Assignment creation failed', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return $request->expectsJson()
                ? response()->json(['message' => 'Failed to create assignment: ' . $e->getMessage()], 500)
                : redirect()->route('teacher.dashboard')->with('error', 'Failed to create assignment. Please try again.')->withInput();
        }
    }
}