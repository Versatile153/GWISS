<?php

use App\Http\Controllers\Auth\StudentLoginController;
use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CurriculumController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\StudentListController;

use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\TeacherLoginController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\ResultController;
use App\Models\Classroom;
use App\Models\Term;

use Barryvdh\DomPDF\Facade\Pdf;


use App\Models\Student;


use App\Http\Controllers\ImportController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\JobController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// routes/web.php
Route::get('/', function () {
    return view('welcome', ['y' => 'someValue']);
})->name('home');

Route::get('/student-results/{student_id}', [App\Http\Controllers\StudentResultController::class, 'getResults']);
Route::post('/student-results/bulk-update', [App\Http\Controllers\StudentResultController::class, 'bulkUpdate']);
Route::delete('/student-results/{id}', [App\Http\Controllers\StudentResultController::class, 'destroy']);
Route::get('/subjects', [App\Http\Controllers\StudentResultController::class, 'getSubjects']);

Route::patch('students/{id}/gender', [StudentListController::class, 'updateGender'])->name('student.update_gender');
Route::get('/all/students', [StudentListController::class, 'index'])->name('all');
Route::get('/hidden/faqs', [PagesController::class, 'faq']);
Route::get('/hidden/privacy', [PagesController::class, 'privacy']);
Route::get('/students/portal', [PagesController::class, 'portal']);
Route::get('/hidden/staffs', [PagesController::class, 'staff']);
Route::get('/hidden/admission', [PagesController::class, 'admission']);
Route::get('/hidden/news', [PagesController::class, 'news']);
Route::get('/hidden/facility', [PagesController::class, 'faca']);
Route::get('/facilities', [PagesController::class, 'fac']);
Route::get('/hidden/about', [PagesController::class, 'about']);


Route::delete('/students/{id}', [StudentListController::class, 'destroy'])->name('student.destroy');
Route::patch('/students/bulk-update-gender', [StudentListController::class, 'bulkUpdateGender'])->name('student.bulk_update_gender');




Route::get('/students/{id}/report/{term_id}', [StudentListController::class, 'showReport'])->name('student.report');
Route::patch('/students/{id}/report/{term_id}', [StudentListController::class, 'updateReportSettings'])->name('student.update_report_settings');







Route::get('/hidden/academics', function () { return view('academics'); })->name('academics');
Route::get('/hidden/events', function () { return view('events'); })->name('events');
Route::get('/hidden/alumni', function () { return view('alumni'); })->name('alumni');
Route::get('/hidden/careers', function () { return view('career1'); })->name('careers');
Route::get('/hidden/gallery', function () { return view('gallery'); })->name('gallery');
Route::get('/hidden/parent-portal', function () { return view('parent_portal'); })->name('parent-portal');



Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::post('/newsletter/subscribe', [NewsletterController::class, 'store'])->name('newsletter.subscribe');
Route::middleware('web')->group(function () {
    Route::get('/student/login', [StudentLoginController::class, 'showLoginForm'])->name('student.login.form');
    Route::post('/student/login', [StudentLoginController::class, 'login'])->name('student.login');
    Route::post('/student/logout', [StudentLoginController::class, 'logout'])->name('student.logout');
    // Ensure the home route exists (adjust as needed)
   
});

Route::get('/student/results', [StudentDashboardController::class, 'results'])->name('student.results');
Route::middleware(['auth:student'])->group(function () {
    Route::get('/student/dashboard', [StudentDashboardController::class, 'index'])->name('student.dashboard');
   Route::get('/student/profile', [StudentDashboardController::class, 'profile'])->name('student.profile');
    
    Route::get('/student/assignments', [StudentDashboardController::class, 'assignments'])->name('student.assignments');
    Route::get('/student/curriculum', [StudentDashboardController::class, 'curriculum'])->name('student.curriculum');
    Route::get('/student/e-learning', [StudentDashboardController::class, 'eLearning'])->name('student.e-learning');
    Route::get('/student/results/download', [StudentDashboardController::class, 'downloadResults'])->name('student.results.download');
});




Route::get('/curriculum', [CurriculumController::class, 'index'])->name('curriculum.index');
Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');
Route::get('/admissions', [AdmissionController::class, 'create'])->name('admissions.create');
Route::post('/admissions', [AdmissionController::class, 'store'])->name('admissions.store');
Route::get('/admissions/status', [AdmissionController::class, 'status'])->name('admissions.status');


Route::get('/student/results', [ResultController::class, 'showStudentResults'])->name('student.results');
Route::middleware(['auth', 'role:student'])->group(function () {
    
   
});
 Route::get('/student/results/pdf', [ResultController::class, 'downloadResultPdf'])->name('student.results.pdf');
Route::get('/teacher/upload-results', [ResultController::class, 'showUploadForm'])->name('teacher.upload.form');
Route::get('/teacher/admin', [ImportController::class, 'showadmin'])->name('teacher.admin');
Route::post('/teacher/upload-results', [ResultController::class, 'upload'])->name('teacher.upload');
Route::get('/download-template', [ResultController::class, 'downloadTemplate'])->name('download.template');

Route::post('/students/store', [ImportController::class, 'storeStudent'])->name('store.student');

Route::get('/results/upload', [ImportController::class, 'upload'])->name('results.template');


Route::middleware(['auth:teacher'])->get('/teacher/dashboard', [ImportController::class, 'dashboard'])->name('teacher.dashboard');


Route::post('/teachers', [TeacherLoginController::class, 'store'])->name('teachers.store');
Route::get('/staff/hidden', [TeacherLoginController::class, 'teachers'])->name('teacher');
Route::get('/staff/login', [TeacherLoginController::class, 'showLoginForm'])->name('teacher.login.form');
Route::post('/staff/login', [TeacherLoginController::class, 'login'])->name('teacher.login');
Route::post('/curriculum', [TeacherController::class, 'storeCurriculum'])->name('curriculum.store');

Route::get('/curriculums', [TeacherController::class, 'Curriculum'])->name('curriculum');
    Route::post('/results', [TeacherController::class, 'storeResults'])->name('results.store');
Route::post('/logout', [TeacherLoginController::class, 'logout'])->name('logout');


Route::middleware('auth:teacher')->group(function () {
    
    Route::post('/elearning/store', [App\Http\Controllers\ElearningController::class, 'store'])->name('elearning.store');
});

Route::get('/results/{reg_no}', function ($reg_no) {
    $student = \App\Models\Student::with(['results.subject', 'results.classroom', 'results.term'])
        ->where('reg_no', $reg_no)
        ->firstOrFail();

    // Filter results where all scores are zero and skip those subjects
    $filteredResults = $student->results
        ->filter(function ($result) {
            // Check if all score-related fields are zero
            return !($result->kick_off == 0 && $result->weekly_exercise == 0 && $result->take_home == 0); // Modify these fields as per your database schema
        })
        ->sortByDesc('id') // Sort by latest (or 'created_at' if you prefer)
        ->unique('subject_id')
        ->values(); // Reindex the array

    $student->setRelation('results', $filteredResults);

    $totalObtainable = 1200; // Adjust based on your logic
    $position = 'N/A'; // Calculate position if available

    return view('report-sheet', compact('student', 'totalObtainable', 'position'));
})->where('reg_no', '.*')->name('student.result');

Route::get('/students', function () {
    $classroom_id = request('classroom_id');
    $search = request('search');
    $term = request('term');

    // Fetch active term
    $activeTerm = Term::where('is_active', 1)->first();

    // If term isn't provided in the request, use active term's name
    if (!$term && $activeTerm) {
        $term = $activeTerm->name;
    }

    // Get term_id
    $term_id = null;
    if ($term) {
        $term_id = Term::where('name', $term)->value('id');
    }

    // Filter students
    $students = Student::when($classroom_id, function ($query, $classroom_id) {
        return $query->where('classroom_id', $classroom_id);
    })
    ->when($search, function ($query, $search) {
        return $query->where('name', 'like', '%' . $search . '%');
    })
    ->when($term_id, function ($query, $term_id) {
        return $query->whereHas('results', function ($q) use ($term_id) {
            $q->where('term_id', $term_id);
        });
    })
    ->with('classroom')
    ->paginate(20);

    $classrooms = Classroom::all();

    return view('student.index', compact('students', 'classrooms', 'classroom_id', 'search', 'term', 'activeTerm'));
})->name('students.index');


Route::get('/download-result/{id}', function ($id) {
    $student = \App\Models\Student::with('results.subject')->findOrFail($id);
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('report-sheet', [
        'student' => $student,
        'isPdf' => true, // ðŸ‘ˆ pass flag to view
    ]);

    $filename = str_replace(['/', '\\'], '-', $student->reg_no) . '_result.pdf';
    return $pdf->download($filename);
})->name('student.result.download');

Route::get('/boarding/hidden', function () {
    return view('boarding');
});

Route::get('/dash', function () {
    return view('dash');
});

Route::get('/import', [ImportController::class, 'showForms'])->name('import.form');
Route::post('/import-students', [ImportController::class, 'importStudents'])->name('import.students');
Route::post('/import-results', [ImportController::class, 'importResults'])->name('import.results');



Route::get('/teacher/results/{student}', [ImportController::class, 'showResults'])->name('teacher.results.show');


Route::get('/upload/curriculum', [ImportController::class, 'curi'])->name('import.curi');

Route::get('/students/{id}/report/{term_id}/edit-settings', [StudentListController::class, 'editReportSettings'])->name('student.edit_report_settings');
Route::patch('/students/{id}/report/{term_id}', [StudentListController::class, 'updateReportSettings'])->name('student.update_report_settings');

Route::patch('/students/update-global-report-settings', [StudentListController::class, 'updateGlobalReportSettings'])->name('student.update_global_report_settings');