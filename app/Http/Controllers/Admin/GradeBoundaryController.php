<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GradeBoundary;
use App\Support\GradeCalculator;
use Illuminate\Http\Request;

class GradeBoundaryController extends Controller
{
    public function index()
    {
        $grades = GradeBoundary::orderByDesc('min_score')->get();
        
        // If the database is empty, seed it with the defaults
        if ($grades->isEmpty()) {
            $defaults = GradeCalculator::scale(); // This hits the fallback
            foreach ($defaults as $grade => $data) {
                GradeBoundary::create([
                    'grade' => $grade,
                    'min_score' => $data['min'],
                    'max_score' => $data['max'],
                    'remark' => $data['remark']
                ]);
            }
            $grades = GradeBoundary::orderByDesc('min_score')->get();
        }

        return view('admin.exams.grades', compact('grades'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'grade' => 'required|string|max:5|unique:grade_boundaries,grade',
            'min_score' => 'required|integer|min:0|max:100',
            'max_score' => 'required|integer|min:0|max:100',
            'remark' => 'required|string|max:50',
        ]);

        GradeBoundary::create($request->all());
        return back()->with('status', 'Grade boundary created successfully.');
    }

    public function update(Request $request, GradeBoundary $grade)
    {
        $request->validate([
            'min_score' => 'required|integer|min:0|max:100',
            'max_score' => 'required|integer|min:0|max:100',
            'remark' => 'required|string|max:50',
        ]);

        $grade->update([
            'min_score' => $request->min_score,
            'max_score' => $request->max_score,
            'remark' => $request->remark,
        ]);

        return back()->with('status', 'Grade boundary updated.');
    }

    public function destroy(GradeBoundary $grade)
    {
        $grade->delete();
        return back()->with('status', 'Grade boundary deleted.');
    }
}