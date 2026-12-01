<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class AdmissionController extends Controller
{
    /**
     * Display a listing of all applications.
     */
    public function index(Request $request)
    {
        $query = Application::with('reviewer')->submitted()->latest();

        // Search by reference, parent email, or student name
        if ($request->filled('q')) {
            $query->search($request->q);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $applications = $query->paginate(15)->withQueryString();

        // Stats
        $stats = [
            'total'         => Application::submitted()->count(),
            'pending'       => Application::pending()->count(),
            'under_review'  => Application::where('status', 'under_review')->count(),
            'offered'       => Application::where('status', 'offered')->count(),
            'enrolled'      => Application::where('status', 'enrolled')->count(),
            'rejected'      => Application::where('status', 'rejected')->count(),
        ];

        return view('admin.admissions.index', compact('applications', 'stats'));
    }

    /**
     * Display the full application details.
     */
    public function show(Application $application)
    {
        $application->load('reviewer', 'entranceExam', 'student');
        return view('admin.admissions.show', compact('application'));
    }

    /**
     * Update the application status using the built-in workflow.
     */
    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => 'required|string',
            'notes'  => 'nullable|string|max:2000',
        ]);

        // Optionally add review notes
        if ($request->filled('notes')) {
            $application->review_notes = $request->notes;
        }

        $application->reviewed_by = auth()->id();
        $application->reviewed_at = now();

        // Use the model's own workflow method to prevent illegal transitions
        if (!$application->advanceTo($request->status)) {
            return back()->withErrors([
                'status' => "Cannot change status from '{$application->status}' to '{$request->status}'.",
            ]);
        }

        return back()->with('status', "Application updated to: " . $application->fresh()->status_label);
    }

    /**
     * Delete an application.
     */
    public function destroy(Application $application)
    {
        $application->delete(); // Soft delete
        return redirect()->route('portal.admin.admissions')
            ->with('status', 'Application moved to trash.');
    }
}