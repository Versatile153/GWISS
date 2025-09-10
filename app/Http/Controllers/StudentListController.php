<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classroom;
use App\Models\ReportSetting;
use Illuminate\Http\Request;

class StudentListController extends Controller
{
   public function index(Request $request)
{
    $classId = $request->query('class_id');
    $name = $request->query('name');
    $regNo = $request->query('reg_no');

    $students = Student::with('classroom')
        ->when($classId, fn($q) => $q->where('classroom_id', $classId))
        ->when($name, fn($q) => $q->where('name', 'LIKE', '%' . $name . '%'))
        ->when($regNo, fn($q) => $q->where('reg_no', 'LIKE', '%' . $regNo . '%'))
        ->orderBy('name')
        ->get()
        ->unique('name')  // ensure unique by name
        ->values();       // reset keys

    $classrooms = Classroom::all();
    $studentCount = $students->count();
    $selectedClassName = $classId ? Classroom::find($classId)->name ?? 'Unknown' : null;

    \Log::info('Students fetched', [
        'class_id' => $classId,
        'name' => $name,
        'reg_no' => $regNo,
        'student_count' => $studentCount,
        'students' => $students->map(fn($s) => [
            'id' => $s->id,
            'name' => $s->name,
            'reg_no' => $s->reg_no
        ])->toArray()
    ]);

    return view('all', compact('students', 'classrooms', 'classId', 'name', 'regNo', 'studentCount', 'selectedClassName'));
}

    public function updateGender(Request $request, $id)
    {
        $request->validate([
            'gender' => 'nullable|in:male,female',
        ]);

        $student = Student::findOrFail($id);
        $student->update([
            'gender' => $request->gender ?: null,
        ]);

        return redirect()->route('all')->with('success', 'Gender updated successfully.');
    }

    public function bulkUpdateGender(Request $request)
    {
        $request->validate([
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'exists:students,id',
            'gender' => 'nullable|in:male,female',
        ]);

        try {
            $updatedCount = Student::whereIn('id', $request->student_ids)->update([
                'gender' => $request->gender ?: null,
            ]);

            return redirect()->route('all')->with('success', "Gender updated for $updatedCount student(s) successfully.");
        } catch (\Exception $e) {
            \Log::error('Failed to bulk update gender', [
                'student_ids' => $request->student_ids,
                'gender' => $request->gender,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('all')->with('error', 'Failed to update gender: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $student = Student::findOrFail($id);
            $student->results()->delete(); // Delete related results
            $student->assignments()->detach(); // Detach related assignments
            $student->delete();
            return redirect()->route('all')->with('success', 'Student deleted successfully.');
        } catch (\Exception $e) {
            \Log::error('Failed to delete student', ['id' => $id, 'error' => $e->getMessage()]);
            return redirect()->route('all')->with('error', 'Failed to delete student: ' . $e->getMessage());
        }
    }
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
   
    public function showReport($id, $term_id)
    {
        $student = Student::with(['results.subject', 'results.term', 'reportSettings' => function ($query) use ($term_id) {
            $query->where('term_id', $term_id);
        }])->findOrFail($id);

        $results = $student->results->where('term_id', $term_id);
        $gradeCounts = $results->groupBy('grade')->map->count();
        $averageScore = $results->avg('total_score');

        $reportSetting = $student->reportSettings->first() ?? ReportSetting::create([
            'student_id' => $student->id,
            'term_id' => $term_id,
            'session' => '2024/2025',
            'next_term_begins' => now()->addMonths(3)->format('Y-m-d'),
            'form_teacher_comment' => $this->generateComment($averageScore, $gradeCounts, 'form_teacher'),
            'principal_comment' => $this->generateComment($averageScore, $gradeCounts, 'principal'),
        ]);

        \Log::info('Report fetched', [
            'student_id' => $id,
            'term_id' => $term_id,
            'average_score' => $averageScore,
            'grade_counts' => $gradeCounts->toArray(),
            'report_setting' => $reportSetting->toArray()
        ]);

        return view('report', compact('student', 'reportSetting'));
    }

    public function updateGlobalReportSettings(Request $request)
    {
        $request->validate([
            'term_id' => 'required|exists:terms,id',
            'session' => 'nullable|string|max:255',
            'next_term_begins' => 'nullable|date',
        ]);

        $students = Student::all();
        $term_id = $request->term_id;
        $updatedCount = 0;

        try {
            foreach ($students as $student) {
                $results = $student->results->where('term_id', $term_id);
                $gradeCounts = $results->groupBy('grade')->map->count();
                $averageScore = $results->avg('total_score');

                $existingSetting = ReportSetting::where('student_id', $student->id)
                    ->where('term_id', $term_id)
                    ->first();

                ReportSetting::updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'term_id' => $term_id,
                    ],
                    [
                        'session' => $request->session,
                        'next_term_begins' => $request->next_term_begins,
                        'form_teacher_comment' => $existingSetting ? $existingSetting->form_teacher_comment : $this->generateComment($averageScore, $gradeCounts, 'form_teacher'),
                        'principal_comment' => $existingSetting ? $existingSetting->principal_comment : $this->generateComment($averageScore, $gradeCounts, 'principal'),
                    ]
                );
                $updatedCount++;
            }

            \Log::info('Global report settings updated', [
                'term_id' => $term_id,
                'session' => $request->session,
                'next_term_begins' => $request->next_term_begins,
                'updated_count' => $updatedCount
            ]);

            return redirect()->route('all')->with('success', "Report settings updated for $updatedCount student(s) in the selected term.");
        } catch (\Exception $e) {
            \Log::error('Failed to update global report settings', [
                'term_id' => $term_id,
                'error' => $e->getMessage()
            ]);
            return redirect()->route('all')->with('error', 'Failed to update report settings: ' . $e->getMessage());
        }
    }

    protected function generateComment($averageScore, $gradeCounts, $type = 'form_teacher')
    {
        if (!is_numeric($averageScore) || $gradeCounts->isEmpty()) {
            return $type === 'form_teacher'
                ? 'No scores available for comment.'
                : 'Insufficient data for evaluation.';
        }

        $totalSubjects = $gradeCounts->sum();
        $excellentCount = $gradeCounts->get('A1', 0);
        $goodCount = $gradeCounts->get('B2', 0) + $gradeCounts->get('B3', 0) + $gradeCounts->get('C4', 0) + $gradeCounts->get('C5', 0) + $gradeCounts->get('C6', 0);
        $passCount = $gradeCounts->get('D7', 0) + $gradeCounts->get('E8', 0);
        $failCount = $gradeCounts->get('F9', 0);

        if ($averageScore >= 75) {
            $baseComment = $type === 'form_teacher'
                ? "Excellent performance with $excellentCount distinction(s) out of $totalSubjects subjects. Keep up the outstanding work!"
                : "Remarkable achievement with $excellentCount distinction(s) in $totalSubjects subjects. Maintain this high standard.";
        } elseif ($averageScore >= 60) {
            $baseComment = $type === 'form_teacher'
                ? "Good effort with $goodCount credit(s) out of $totalSubjects subjects. Consistent practice will lead to further improvement."
                : "Solid performance with $goodCount credit(s) in $totalSubjects subjects. Continue to work diligently.";
        } elseif ($averageScore >= 50) {
            $baseComment = $type === 'form_teacher'
                ? "Fair performance with $goodCount credit(s) and $passCount pass(es) in $totalSubjects subjects. More effort is needed."
                : "Satisfactory results with $goodCount credit(s) in $totalSubjects subjects. Increased dedication will improve outcomes.";
        } else {
            $baseComment = $type === 'form_teacher'
                ? "Needs improvement with $failCount failure(s) in $totalSubjects subjects. Please seek support and study more."
                : "Unsatisfactory results with $failCount failure(s) in $totalSubjects subjects. Engage with teachers to boost performance.";
        }

        return $baseComment;
    }
    
}
?>