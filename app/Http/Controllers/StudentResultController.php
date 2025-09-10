<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StudentResultController extends Controller
{
    public function getResults($studentId, Request $request)
    {
        try {
            $term = $request->query('term');
            $student = Student::findOrFail($studentId);
            $results = Result::where('student_id', $studentId)
                ->whereHas('term', function ($query) use ($term) {
                    $query->where('name', $term);
                })
                ->with('subject')
                ->get();

            return response()->json($results);
        } catch (\Exception $e) {
            Log::error('Error fetching results: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch results: ' . $e->getMessage()], 500);
        }
    }

    public function bulkUpdate(Request $request)
    {
        try {
            $studentId = $request->input('student_id');
            $termName = $request->input('term');
            $classroomId = $request->input('classroom_id');
            $resultsData = $request->input('results');

            $student = Student::findOrFail($studentId);
            $termId = Term::where('name', $termName)->firstOrFail()->id;

            foreach ($resultsData as $data) {
                if (!isset($data['subject_id']) || !$data['subject_id']) {
                    continue;
                }

                // Cap scores
                $kickOff = min(floatval($data['kick_off_test'] ?? 0), 5);
                $weekly = min(floatval($data['weekly_exercise'] ?? 0), 5);
                $assignment = min(floatval($data['take_home_assignment'] ?? 0), 5);
                $project = min(floatval($data['project'] ?? 0), 5);
                $midTerm = min(floatval($data['mid_term_test'] ?? 0), 20);
                $exam = min(floatval($data['exam'] ?? 0), 60);
                $total = $kickOff + $weekly + $assignment + $project + $midTerm + $exam;

                // Grading logic
                if ($total >= 90) {
                    $grade = 'A1';
                    $remark = 'Excellent';
                } elseif ($total >= 80) {
                    $grade = 'A';
                    $remark = 'Excellent';
                } elseif ($total >= 70) {
                    $grade = 'B';
                    $remark = 'Very Good';
                } elseif ($total >= 55) {
                    $grade = 'C';
                    $remark = 'Credit';
                } elseif ($total >= 45) {
                    $grade = 'P';
                    $remark = 'Pass';
                } else {
                    $grade = 'F';
                    $remark = 'Fail';
                }

                // Update or create result
                Result::updateOrCreate(
                    [
                        'id' => $data['id'] ?? null,
                        'student_id' => $studentId,
                        'subject_id' => $data['subject_id'],
                        'classroom_id' => $classroomId,
                        'term_id' => $termId,
                    ],
                    [
                        'kick_off_test' => $kickOff,
                        'weekly_exercise' => $weekly,
                        'take_home_assignment' => $assignment,
                        'project' => $project,
                        'mid_term_test' => $midTerm,
                        'exam' => $exam,
                        'total_score' => $total,
                        'grade' => $grade,
                        'remark' => $remark,
                    ]
                );

                // Recalculate rankings for the subject
                $results = Result::where('subject_id', $data['subject_id'])
                    ->where('classroom_id', $classroomId)
                    ->where('term_id', $termId)
                    ->orderByDesc('total_score')
                    ->get();

                $highest = $results->max('total_score') ?? 0;
                $lowest = $results->min('total_score') ?? 0;
                $average = $results->avg('total_score') ?? 0;

                $rank = 1;
                foreach ($results as $result) {
                    $result->update([
                        'position' => $rank++,
                        'highest_score' => $highest,
                        'lowest_score' => $lowest,
                        'average' => $average,
                    ]);
                }
            }

            return response()->json(['success' => true, 'message' => 'Results updated successfully']);
        } catch (\Exception $e) {
            Log::error('Error updating results: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to update results: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $result = Result::findOrFail($id);
            $subjectId = $result->subject_id;
            $classroomId = $result->classroom_id;
            $termId = $result->term_id;
            $result->delete();

            // Recalculate rankings
            $results = Result::where('subject_id', $subjectId)
                ->where('classroom_id', $classroomId)
                ->where('term_id', $termId)
                ->orderByDesc('total_score')
                ->get();

            $highest = $results->max('total_score') ?? 0;
            $lowest = $results->min('total_score') ?? 0;
            $average = $results->avg('total_score') ?? 0;

            $rank = 1;
            foreach ($results as $res) {
                $res->update([
                    'position' => $rank++,
                    'highest_score' => $highest,
                    'lowest_score' => $lowest,
                    'average' => $average,
                ]);
            }

            return response()->json(['success' => true, 'message' => 'Result deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Error deleting result: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to delete result: ' . $e->getMessage()], 500);
        }
    }

    public function getSubjects()
    {
        try {
            $subjects = Subject::all(['id', 'name']);
            return response()->json($subjects);
        } catch (\Exception $e) {
            Log::error('Error fetching subjects: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to fetch subjects: ' . $e->getMessage()], 500);
        }
    }
}