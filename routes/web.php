<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\ExamPracticeController;
use App\Http\Controllers\VideoResourceController;
use App\Http\Controllers\MessageController;
use App\Models\Student;

use App\Http\Controllers\Admin\GradeBoundaryController;
use App\Http\Controllers\SuperAdmin\PromotionController;

use App\Http\Controllers\SuperAdmin\QuickActionController;
use App\Http\Controllers\SuperAdmin\MessageOversightController;

// Auth
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\ContactMessageController;
// Dashboards
use App\Http\Controllers\Dashboard\StudentDashboardController;
use App\Http\Controllers\Dashboard\ParentDashboardController;
use App\Http\Controllers\Dashboard\StaffDashboardController;
use App\Http\Controllers\Dashboard\AdminDashboardController;
use App\Http\Controllers\Dashboard\StudentNotificationController;
use App\Http\Controllers\Dashboard\StudentProfileController;

// Admin controllers
use App\Http\Controllers\Admin\AdmissionController as AdminAdmissions;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UsersController     as AdminUsers;
use App\Http\Controllers\Admin\StudentController   as AdminStudents;
use App\Http\Controllers\Admin\AcademicsController as AdminAcademics;
use App\Http\Controllers\Admin\FinanceController   as AdminFinance;
use App\Http\Controllers\Admin\CommsController     as AdminComms;
use App\Http\Controllers\Admin\SettingsController  as AdminSettings;
use App\Http\Controllers\Admin\ResultColumnController;
use App\Http\Controllers\Admin\ResultImportController;
use App\Http\Controllers\Admin\ResultSheetController;
use App\Http\Controllers\Admin\ExamApprovalController;
use App\Http\Controllers\Admin\VideoApprovalController;

// Staff controllers
use App\Http\Controllers\Staff\StaffController;
use App\Http\Controllers\Staff\VideoUploadController;
use App\Http\Controllers\Staff\TimetableController;

// ✅ HYBRID EXAM PORTAL — controllers
use App\Http\Controllers\HybridExamController;
use App\Http\Controllers\HybridExamAttemptController;
use App\Http\Controllers\HybridExamGraderController;

/*
|--------------------------------------------------------------------------
| PUBLIC / FRONT-OF-SITE PAGES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome', ['y' => 'someValue']);
})->name('home');

Route::get('/gwiss/home', function () {
    return view('homepage', ['y' => 'someValue']);
})->name('homepage');

Route::get('/about',        [PagesController::class, 'about'])->name('about');
Route::get('/academics',    [PagesController::class, 'academics'])->name('academics');
Route::get('/student-life', [PagesController::class, 'studentLife'])->name('student-life');
Route::get('/staff',        [PagesController::class, 'staff'])->name('staff');
Route::get('/faq',          [PagesController::class, 'faq'])->name('faq');

// Contact
Route::get('/contact',  [PagesController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])
    ->middleware('throttle:5,1')
    ->name('contact.submit');

// Legal / policies
Route::get('/legal',    [PagesController::class, 'legal'])->name('legal');
Route::get('/privacy',  fn () => redirect()->route('legal', ['tab' => 'privacy']))->name('privacy');
Route::get('/terms',    fn () => redirect()->route('legal', ['tab' => 'terms']))->name('terms');
Route::get('/cookies',  fn () => redirect()->route('legal', ['tab' => 'cookies']))->name('cookies');
Route::get('/policies', fn () => redirect()->route('legal', ['tab' => 'policies']))->name('policies');

// Resources hub
Route::view('/resources', 'pages.hub')->name('resources');

// Internal — hidden pages
Route::get('/hidden/privacy',   [PagesController::class, 'privacy']);
Route::get('/hidden/admission', [PagesController::class, 'admission']);
Route::get('/hidden/news',      [PagesController::class, 'news']);
Route::get('/hidden/facility',  [PagesController::class, 'faca']);
Route::get('/facilities',       [PagesController::class, 'fac'])->name('facilities');

/*
|--------------------------------------------------------------------------
| ADMISSIONS (public, throttled)
|--------------------------------------------------------------------------
*/
Route::get('/admissions',  [AdmissionController::class, 'index'])->name('admissions');
Route::post('/admissions', [AdmissionController::class, 'store'])
    ->name('admissions.store')
    ->middleware('throttle:5,1');

Route::get('/admissions/success/{reference}', [AdmissionController::class, 'success'])
    ->name('admissions.success');

/*
|--------------------------------------------------------------------------
| PORTAL LANDING & AUTH ERROR (public)
|--------------------------------------------------------------------------
*/
Route::get('/students/portal', [PagesController::class, 'portal'])->name('portal');
Route::get('/auth/error',      [LoginController::class, 'showError'])->name('auth.error');

/*
|--------------------------------------------------------------------------
| AUTH — PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/register',  [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');

Route::middleware('guest')->group(function () {
    Route::get('/password/reset',         [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/password/email',        [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/password/reset',        [ResetPasswordController::class, 'reset'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| EXAM PRACTICE (public)
|--------------------------------------------------------------------------
*/
Route::get('/exam-practice',         [ExamPracticeController::class, 'index'])->name('exam-practice.index');
Route::get('/exam-practice/{exam}',  [ExamPracticeController::class, 'show'])->name('exam-practice.show');
Route::post('/exam-practice/{exam}', [ExamPracticeController::class, 'submit'])->name('exam-practice.submit');

/*
|--------------------------------------------------------------------------
| VIDEO RESOURCES (public)
|--------------------------------------------------------------------------
*/
Route::get('/video-resources',         [VideoResourceController::class, 'index'])->name('video-resources.index');
Route::get('/video-resources/{video}', [VideoResourceController::class, 'show'])->name('video-resources.show');

/*
|--------------------------------------------------------------------------
| AUTH — LOGGED-IN ONLY (dashboards / portal routers)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Universal dashboard router
    Route::get('/dashboard', function () {
        $user  = Auth::user();
        $route = method_exists($user, 'getDashboardRoute') ? $user->getDashboardRoute() : null;

        if (! $route) {
            return response()->view('errors.pending', [
                'reason' => 'Your account doesn\'t have a dashboard assigned yet.',
            ], 503);
        }

        return redirect()->route($route);
    })->name('dashboard');

    // -------- Student portal (role:student) --------
    Route::middleware('role:student')
        ->prefix('portal/student')
        ->name('portal.student.')
        ->group(function () {
            Route::get('/', [StudentDashboardController::class, 'index'])->name('dashboard');

            Route::get('results',     [\App\Http\Controllers\Student\StudentPortalController::class, 'results'])->name('results');
            Route::get('timetable',   [\App\Http\Controllers\Student\StudentPortalController::class, 'timetable'])->name('timetable');
            Route::get('assignments', [\App\Http\Controllers\Student\StudentPortalController::class, 'assignments'])->name('assignments');
            Route::get('attendance',  [\App\Http\Controllers\Student\StudentPortalController::class, 'attendance'])->name('attendance');
            Route::get('resources',   [\App\Http\Controllers\Student\StudentPortalController::class, 'resources'])->name('resources');
            Route::get('fees',        [\App\Http\Controllers\Student\StudentPortalController::class, 'fees'])->name('fees');

            Route::get('results/sheets/{sheet}/print',
            [\App\Http\Controllers\Student\StudentPortalController::class, 'printSheet'])
            ->name('results.sheets.print');

            // CBT Exams (student side)
            Route::get('exams',                [\App\Http\Controllers\Student\CbtExamController::class, 'index'])->name('exams');
            Route::get('exams/{exam}/start',   [\App\Http\Controllers\Student\CbtExamController::class, 'start'])->name('exams.start');
            Route::post('exams/{exam}/submit', [\App\Http\Controllers\Student\CbtExamController::class, 'submit'])->name('exams.submit');
        });

    // -------- Student extras (notifications + profile) --------
    Route::middleware('role:student')
        ->prefix('portal/student')
        ->name('student.')
        ->group(function () {
            Route::get('/notifications', [StudentNotificationController::class, 'index'])->name('notifications.index');

            Route::get('/profile', [StudentProfileController::class, 'edit'])->name('profile.edit');
            Route::put('/profile', [StudentProfileController::class, 'update'])->name('profile.update');
        });

    // -------- Parent portal --------
    Route::middleware('role:parent')
        ->prefix('portal/parent')
        ->name('portal.parent.')
        ->group(function () {
            Route::get('/', [ParentDashboardController::class, 'index'])->name('dashboard');
            Route::get('/results', [ParentDashboardController::class, 'results'])->name('results');
            Route::get('/attendance', [ParentDashboardController::class, 'attendance'])->name('attendance');
            Route::get('/assignments', [ParentDashboardController::class, 'assignments'])->name('assignments');
            Route::get('/fees', [ParentDashboardController::class, 'fees'])->name('fees');
        });

    // -------- Staff portal (landing dashboard only; full group below) --------
    Route::middleware('role:staff')
        ->prefix('portal/staff')
        ->name('portal.staff.')
        ->group(function () {
            Route::get('/', [StaffDashboardController::class, 'index'])->name('dashboard');
        });

    // -------- Admin portal (landing dashboard only; full group below) --------
    Route::middleware('role:admin')
        ->prefix('portal/admin')
        ->name('portal.admin.')
        ->group(function () {
            Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::get('scores',            [\App\Http\Controllers\Admin\ScoreController::class, 'index'])->name('scores');
            Route::get('scores/{score}',    [\App\Http\Controllers\Admin\ScoreController::class, 'show'])->name('scores.show');
        });
});

/*
|--------------------------------------------------------------------------
| ADMIN AREA (full admin panel)
|--------------------------------------------------------------------------
*/
Route::prefix('portal/admin')
    ->name('portal.admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        // DASHBOARD
        Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');

        // USERS & ROLES
        Route::get('users',             [AdminUsers::class, 'index'])->name('users');
        Route::get('users/create',      [AdminUsers::class, 'create'])->name('users.create');
        Route::post('users',            [AdminUsers::class, 'store'])->name('users.store');
        Route::get('users/{user}',      [AdminUsers::class, 'show'])->name('users.show');
        Route::get('users/{user}/edit', [AdminUsers::class, 'edit'])->name('users.edit');
        Route::put('users/{user}',      [AdminUsers::class, 'update'])->name('users.update');
        Route::delete('users/{user}',   [AdminUsers::class, 'destroy'])->name('users.destroy');
        Route::post('timetable', [AdminAcademics::class, 'storeTimetable'])->name('timetable.store');
        Route::post('timetable/{timetable}/approve', [AdminAcademics::class, 'approveTimetable'])->name('timetable.approve');
        Route::put('timetable/{timetable}',          [AdminAcademics::class, 'updateTimetable'])->name('timetable.update');
        Route::delete('timetable/{timetable}',       [AdminAcademics::class, 'deleteTimetable'])->name('timetable.destroy');

        // PARENTS
        $p = \App\Http\Controllers\Admin\ParentController::class;

        Route::get('parents', [$p, 'index'])->name('parents');
        Route::post('parents/bulk-approve', [$p, 'bulkApprove'])->name('parents.bulk-approve');

        Route::get('parents/{parent}/letter', [$p, 'letter'])->name('parents.letter');
        Route::post('parents/{parent}/approve', [$p, 'approve'])->name('parents.approve');
        Route::post('parents/{parent}/suspend', [$p, 'suspend'])->name('parents.suspend');
        Route::post('parents/{parent}/reactivate', [$p, 'reactivate'])->name('parents.reactivate');
        Route::delete('parents/{parent}', [$p, 'destroy'])->name('parents.destroy');

        // Student linking
        Route::get('parents/{parent}/students/search', [$p, 'searchStudents'])->name('parents.students.search');
        Route::post('parents/{parent}/students', [$p, 'linkStudent'])->name('parents.students.link');
        Route::delete('parents/{parent}/students/{student}', [$p, 'unlinkStudent'])->name('parents.students.unlink');

        // MID-TERM RESULTS (ADMIN)
        Route::get('results/midterm', [\App\Http\Controllers\Admin\MidTermAdminController::class, 'index'])->name('results.midterm');
        Route::get('results/midterm/{studentId}/edit', [\App\Http\Controllers\Admin\MidTermAdminController::class, 'edit'])->name('results.midterm.edit');
        Route::put('results/midterm/{studentId}', [\App\Http\Controllers\Admin\MidTermAdminController::class, 'update'])->name('results.midterm.update');
        Route::get('results/midterm/{studentId}/print', [\App\Http\Controllers\Admin\MidTermAdminController::class, 'print'])->name('results.midterm.print');
        Route::get('results/cards',                      [\App\Http\Controllers\Admin\ResultCardController::class, 'index'])->name('results.cards');
        Route::post('results/sheets/{sheet}/card',       [\App\Http\Controllers\Admin\ResultCardController::class, 'store'])->name('results.sheets.card.store');
        Route::get('results/sheets/cards/{card}/print',  [\App\Http\Controllers\Admin\ResultCardController::class, 'print'])->name('results.sheets.card.print');

        Route::get('exams/grades', [\App\Http\Controllers\Admin\GradeBoundaryController::class, 'index'])->name('exams.grades');
        Route::post('exams/grades', [\App\Http\Controllers\Admin\GradeBoundaryController::class, 'store'])->name('exams.grades.store');
        Route::put('exams/grades/{grade}', [\App\Http\Controllers\Admin\GradeBoundaryController::class, 'update'])->name('exams.grades.update');
        Route::delete('exams/grades/{grade}', [\App\Http\Controllers\Admin\GradeBoundaryController::class, 'destroy'])->name('exams.grades.destroy');

        // STAFF DIRECTORY
        Route::get('staff',                         [AdminUsers::class, 'staffIndex'])->name('staff');
        Route::get('staff/bulk-login',              [AdminUsers::class, 'bulkLoginForm'])->name('staff.bulk-login');
        Route::post('staff/bulk-login',             [AdminUsers::class, 'bulkGenerateLogin'])->name('staff.bulk-generate-login');
        Route::post('staff/regenerate-all',         [AdminUsers::class, 'regenerateAllStaff'])->name('staff.regenerate-all');
        Route::post('staff/{staff}/generate-login', [AdminUsers::class, 'generateLogin'])->name('staff.generate-login');
        Route::get('staff/{user}/show',             [AdminUsers::class, 'showStaff'])->name('users.staff.show');

        // STUDENTS DIRECTORY
        Route::get('students', [AdminStudents::class, 'index'])->name('students');

        Route::get('students/import',  [AdminStudents::class, 'importForm'])->name('students.import');
        Route::post('students/import', [AdminStudents::class, 'importStore'])->name('students.import.store');

        Route::post('students/access',      [AdminStudents::class, 'access'])->name('students.access');
        Route::get('students/credentials',  [AdminStudents::class, 'credentials'])->name('students.credentials');

        Route::get('students/{student}/edit', [AdminStudents::class, 'edit'])->name('students.edit');
        Route::put('students/{student}',      [AdminStudents::class, 'update'])->name('students.update');
        Route::get('students/{student}',      [AdminStudents::class, 'show'])->name('students.show');
        Route::delete('students/{student}',   [AdminStudents::class, 'destroy'])->name('students.destroy');

        // TEACHER / STAFF ASSIGNMENTS
        Route::get('assignments',                                 [\App\Http\Controllers\Admin\ClassController::class, 'assignments'])->name('assignments.index');
        Route::post('assignments/{user}/classes',                 [\App\Http\Controllers\Admin\ClassController::class, 'assignClass'])->name('assignments.assign');
        Route::delete('assignments/{user}/classes/{schoolClass}', [\App\Http\Controllers\Admin\ClassController::class, 'unassignClass'])->name('assignments.unassign');

        // CBT EXAM APPROVALS
        Route::get('exams',                 [ExamApprovalController::class, 'index'])->name('exams.index');
        Route::get('exams/{exam}',          [ExamApprovalController::class, 'show'])->name('exams.show');
        Route::get('exams/{exam}/edit',     [ExamApprovalController::class, 'edit'])->name('exams.edit');
        Route::put('exams/{exam}',          [ExamApprovalController::class, 'update'])->name('exams.update');
        Route::post('exams/{exam}/approve', [ExamApprovalController::class, 'approve'])->name('exams.approve');
        Route::post('exams/{exam}/reject',  [ExamApprovalController::class, 'reject'])->name('exams.reject');

        // VIDEO APPROVALS
        Route::get('videos',                      [VideoApprovalController::class, 'index'])->name('videos.index');
        Route::patch('videos/{video}/approve',    [VideoApprovalController::class, 'approve'])->name('videos.approve');
        Route::patch('videos/{video}/unapprove',  [VideoApprovalController::class, 'unapprove'])->name('videos.unapprove');
        Route::patch('videos/{video}/reject',     [VideoApprovalController::class, 'reject'])->name('videos.reject');
        Route::delete('videos/{video}',           [VideoApprovalController::class, 'destroy'])->name('videos.destroy');

        // ADMISSIONS
        Route::get('admissions',                       [AdminAdmissions::class, 'index'])->name('admissions');
        Route::get('admissions/{application}',         [AdminAdmissions::class, 'show'])->name('admissions.show');
        Route::post('admissions/{application}/status', [AdminAdmissions::class, 'updateStatus'])->name('admissions.status');
        Route::delete('admissions/{application}',      [AdminAdmissions::class, 'destroy'])->name('admissions.destroy');

        // ACADEMICS
        Route::get('academics',  [AdminAcademics::class, 'index'])->name('academics');
        Route::get('classes',    [AdminAcademics::class, 'classes'])->name('classes');
        Route::get('subjects',   [AdminAcademics::class, 'subjects'])->name('subjects');
        Route::get('timetable',  [AdminAcademics::class, 'timetable'])->name('timetable');
        Route::get('results',    [AdminAcademics::class, 'results'])->name('results');
        Route::get('attendance', [AdminAcademics::class, 'attendance'])->name('attendance');

        Route::post('classes',           [AdminAcademics::class, 'storeClass'])->name('classes.store');
        Route::delete('classes/{class}', [AdminAcademics::class, 'destroyClass'])->name('classes.destroy');

        Route::post('classes/{class}/staff',          [AdminAcademics::class, 'assignStaff'])->name('classes.staff.assign');
        Route::delete('classes/{class}/staff/{user}', [AdminAcademics::class, 'unassignStaff'])->name('classes.staff.unassign');

        Route::post('subjects',             [AdminAcademics::class, 'storeSubject'])->name('subjects.store');
        Route::put('subjects/{subject}',    [AdminAcademics::class, 'updateSubject'])->name('subjects.update');
        Route::delete('subjects/{subject}', [AdminAcademics::class, 'destroySubject'])->name('subjects.destroy');

        // RESULT MANAGEMENT
        Route::get('results/columns',             [ResultColumnController::class, 'index'])->name('results.columns');
        Route::post('results/columns',            [ResultColumnController::class, 'store'])->name('results.columns.store');
        Route::put('results/columns/{column}',    [ResultColumnController::class, 'update'])->name('results.columns.update');
        Route::delete('results/columns/{column}', [ResultColumnController::class, 'destroy'])->name('results.columns.destroy');
        Route::post('results/columns/reorder',    [ResultColumnController::class, 'reorder'])->name('results.columns.reorder');

        Route::get('results/import',  [ResultImportController::class, 'show'])->name('results.import');
        Route::post('results/import', [ResultImportController::class, 'store'])->name('results.import.store');
        Route::get('results/template', [ResultImportController::class, 'downloadTemplate'])->name('results.template');

        Route::get('results/sheets',               [ResultSheetController::class, 'index'])->name('results.sheets');
        Route::get('results/sheets/{sheet}',       [ResultSheetController::class, 'show'])->name('results.sheets.show');
        Route::get('results/sheets/{sheet}/print', [ResultSheetController::class, 'print'])->name('results.sheets.print');
        
   // Manage subjects: deleting a subject removes it for the whole class
Route::get('results/subjects', [ResultSheetController::class, 'subjects'])
    ->name('results.subjects');

Route::delete('results/subjects', [ResultSheetController::class, 'destroySubject'])
    ->name('results.subjects.destroy');
    
    Route::get('results/sheets/{sheet}/edit', [ResultSheetController::class, 'edit'])
    ->name('results.sheets.edit');
Route::put('results/sheets/{sheet}', [ResultSheetController::class, 'update'])
    ->name('results.sheets.update');
Route::patch('results/sheets/{sheet}/publish', [ResultSheetController::class, 'togglePublish'])
    ->name('results.sheets.publish');
    Route::post('results/sheets/bulk-publish', [ResultSheetController::class, 'bulkPublish'])
    ->name('results.sheets.bulk-publish');

// "Manage" button: opens the subject list for that student's class, term and session
Route::get('results/sheets/{sheet}/subjects', [ResultSheetController::class, 'manage'])
    ->name('results.sheets.manage');
    Route::get('results/broadsheet', [ResultSheetController::class, 'broadsheet'])
    ->name('results.broadsheet');

        // FINANCE
        Route::get('finance',  [AdminFinance::class, 'index'])->name('finance');
        Route::get('fees',     [AdminFinance::class, 'fees'])->name('fees');
        Route::get('payments', [AdminFinance::class, 'payments'])->name('payments');
        Route::get('invoices', [AdminFinance::class, 'invoices'])->name('invoices');

        // COMMUNICATIONS
        Route::get('announcements',                   [AdminComms::class, 'announcements'])->name('announcements');
        Route::post('announcements',                  [AdminComms::class, 'storeAnnouncement'])->name('announcements.store');
        Route::delete('announcements/{announcement}', [AdminComms::class, 'destroyAnnouncement'])->name('announcements.destroy');

        Route::get('messages',      [AdminComms::class, 'messages'])->name('messages');
        Route::get('notifications', [AdminComms::class, 'notifications'])->name('notifications');

        // CONTACT MESSAGES
        Route::get('contact-messages',                                [ContactMessageController::class, 'index'])->name('contact-messages.index');
        Route::post('contact-messages/mark-all-read',                 [ContactMessageController::class, 'markAllRead'])->name('contact-messages.mark-all-read');
        Route::get('contact-messages/{contactMessage}',               [ContactMessageController::class, 'show'])->name('contact-messages.show');
        Route::patch('contact-messages/{contactMessage}/toggle-read', [ContactMessageController::class, 'toggleRead'])->name('contact-messages.toggle-read');
        Route::delete('contact-messages/{contactMessage}',            [ContactMessageController::class, 'destroy'])->name('contact-messages.destroy');

        // SETTINGS
        Route::get('settings',  [AdminSettings::class, 'index'])->name('settings');
        Route::post('settings', [AdminSettings::class, 'updateGeneral'])->name('settings.update');

        Route::get('settings/roles', [AdminSettings::class, 'roles'])->name('settings.roles');

        Route::get('settings/academic',  [AdminSettings::class, 'academic'])->name('settings.academic');
        Route::post('settings/academic', [AdminSettings::class, 'updateAcademic'])->name('settings.academic.update');

        Route::get('settings/content',  [AdminSettings::class, 'content'])->name('settings.content');
        Route::post('settings/content', [AdminSettings::class, 'updateContent'])->name('settings.content.update');

        Route::get('settings/system',              [AdminSettings::class, 'system'])->name('settings.system');
        Route::post('settings/system/clear-cache', [AdminSettings::class, 'clearCache'])->name('settings.clear-cache');
        Route::get('settings/system/backup',       [AdminSettings::class, 'downloadBackup'])->name('settings.backup');
        Route::post('settings/system/maintenance', [AdminSettings::class, 'toggleMaintenance'])->name('settings.maintenance');
    });

/*
|--------------------------------------------------------------------------
| STAFF AREA (teaching portal)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

        // Dashboard
        Route::get('dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');

        // Staff — own results uploads (list + import + template)
        Route::get('results/uploads',           [StaffController::class, 'uploads'])->name('results.uploads');
        Route::post('results/uploads',          [StaffController::class, 'storeUpload'])->name('results.uploads.store');
        Route::get('results/uploads/template',  [StaffController::class, 'uploadTemplate'])->name('results.uploads.template');

        // ✅ view uploaded results
        Route::get('/results/uploads/view', [StaffController::class, 'uploadedResults'])
            ->name('results.uploads.view');

        Route::delete('/results/uploads/{entry}', [StaffController::class, 'destroyResultEntry'])
            ->name('results.uploads.destroy');

        Route::get('/results/uploads/{studentId}/edit', [StaffController::class, 'editStudentResult'])->name('results.student.edit');
        Route::put('/results/uploads/{studentId}', [StaffController::class, 'updateStudentResult'])->name('results.student.update');

        Route::get('results/midterm/view', [\App\Http\Controllers\Staff\MidTermResultController::class, 'viewResults'])->name('results.midterm.view');
        Route::get('results/midterm/{studentId}/print', [\App\Http\Controllers\Staff\MidTermResultController::class, 'printResult'])->name('results.midterm.print');

        // Resources
        Route::get('resources',               [\App\Http\Controllers\Staff\ResourceController::class, 'index'])->name('resources');
        Route::post('resources',              [\App\Http\Controllers\Staff\ResourceController::class, 'store'])->name('resources.store');
        Route::delete('resources/{resource}', [\App\Http\Controllers\Staff\ResourceController::class, 'destroy'])->name('resources.destroy');

        // Classes / Attendance / Subjects
        Route::get('classes',     [StaffController::class, 'classes'])->name('classes');
        Route::get('attendance',  [StaffController::class, 'attendance'])->name('attendance');
        Route::get('subjects',    [StaffController::class, 'mySubjects'])->name('subjects');
        Route::post('attendance', [StaffController::class, 'storeAttendance'])->name('attendance.store');

        // Results / Import
        Route::get('results/template', [StaffController::class, 'downloadTemplate'])->name('results.template');
        Route::post('results/import',  [StaffController::class, 'importResults'])->name('results.import');

        // Lesson plans
        Route::get('lesson-plans',  [StaffController::class, 'lessonPlans'])->name('lesson-plans');
        Route::post('lesson-plans', [StaffController::class, 'storeLessonPlan'])->name('lesson-plans.store');

        // Assignments
        Route::get('assignments',  [StaffController::class, 'assignments'])->name('assignments');
        Route::post('assignments', [StaffController::class, 'storeAssignment'])->name('assignments.store');

        // Scores
        Route::get('scores',  [StaffController::class, 'scores'])->name('scores');
        Route::post('scores', [StaffController::class, 'storeScores'])->name('scores.store');

        // Results management
        Route::get('results',                      [StaffController::class, 'results'])->name('results');
        Route::get('results/{score}/edit',         [StaffController::class, 'editScore'])->name('results.edit');
        Route::put('results/{score}',              [StaffController::class, 'updateScore'])->name('results.update');
        Route::delete('results/{score}',           [StaffController::class, 'destroyScore'])->name('results.destroy');
        Route::delete('results/student/{student}', [StaffController::class, 'destroyStudentScores'])->name('results.student.destroy');

        // Reports
        Route::get('reports', [StaffController::class, 'reports'])->name('reports');

        // CBT Exams (Staff side)
        Route::get('exams',                [\App\Http\Controllers\Staff\CbtExamController::class, 'index'])->name('exams');
        Route::post('exams',               [\App\Http\Controllers\Staff\CbtExamController::class, 'store'])->name('exams.store');
        Route::get('exams/template',       [\App\Http\Controllers\Staff\CbtExamController::class, 'downloadTemplate'])->name('exams.template');
        Route::get('exams/{exam}',         [\App\Http\Controllers\Staff\CbtExamController::class, 'show'])->name('exams.show');
        Route::post('exams/{exam}/import', [\App\Http\Controllers\Staff\CbtExamController::class, 'importQuestions'])->name('exams.import');
        Route::post('exams/{exam}/submit', [\App\Http\Controllers\Staff\CbtExamController::class, 'submitForApproval'])->name('exams.submit');

        // Announcements
        Route::get('announcements', [StaffController::class, 'announcements'])->name('announcements');

        // Profile
        Route::get('profile', function () {
            return view('staff.profile');
        })->name('profile');
        Route::post('profile', [StaffController::class, 'updateProfile'])->name('profile.update');
    });

/*
|--------------------------------------------------------------------------
| STAFF — VIDEO UPLOAD
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:staff,admin'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

        Route::get('videos/upload',  [VideoUploadController::class, 'create'])->name('videos.upload');
        Route::post('videos/upload', [VideoUploadController::class, 'store'])->name('videos.upload.store');
        Route::get('videos',         [VideoUploadController::class, 'index'])->name('videos.index');

        Route::get('videos/{video}/edit', [VideoUploadController::class, 'edit'])->name('videos.edit');
        Route::put('videos/{video}',      [VideoUploadController::class, 'update'])->name('videos.update');
        Route::delete('videos/{video}',   [VideoUploadController::class, 'destroy'])->name('videos.destroy');
    });

/*
|--------------------------------------------------------------------------
| STAFF — TIMETABLE
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])
    ->prefix('staff/timetable')
    ->name('staff.timetable.')
    ->group(function () {
        Route::get('/',               [TimetableController::class, 'index'])->name('index');
        Route::post('/',              [TimetableController::class, 'storeManual'])->name('store');
        Route::post('/upload',        [TimetableController::class, 'upload'])->name('upload');
        Route::delete('/{timetable}', [TimetableController::class, 'destroy'])->name('destroy');
    });

Route::middleware(['auth'])->get('staff/timetable/template', [TimetableController::class, 'template'])->name('timetable.template');

Route::get('/check-result',      [\App\Http\Controllers\ResultCheckController::class, 'form'])->name('results.check.form');
Route::post('/check-result',     [\App\Http\Controllers\ResultCheckController::class, 'check'])
    ->middleware('throttle:6,1')
    ->name('results.check.submit');
Route::get('/check-result/view', [\App\Http\Controllers\ResultCheckController::class, 'view'])->name('results.check.view');

Route::middleware(['auth', 'role:staff'])
    ->prefix('staff')
    ->name('staff.')
    ->group(function () {

        // Mid-Term Result Routes
        Route::get('results/midterm',            [\App\Http\Controllers\Staff\MidTermResultController::class, 'index'])->name('results.midterm');
        Route::get('results/midterm/template',   [\App\Http\Controllers\Staff\MidTermResultController::class, 'downloadTemplate'])->name('results.midterm.template');
        Route::post('results/midterm/import',    [\App\Http\Controllers\Staff\MidTermResultController::class, 'import'])->name('results.midterm.import');
    });

/*
|==========================================================================
| ✅ HYBRID EXAM PORTAL — ROUTES (ADDED)
|==========================================================================
| Two groups:
|   1. STAFF side   → /staff/hybrid/*   names: staff.hybrid.*
|   2. STUDENT side → /hybrid/*         names: hybrid.*
*/

// ---------------------------------------------------------
// HYBRID — STAFF SIDE  (/staff/hybrid/*)
// ---------------------------------------------------------
Route::middleware(['auth', 'role:staff,admin'])
    ->prefix('staff/hybrid')
    ->name('staff.hybrid.')
    ->group(function () {

        // Landing dashboard
        Route::get('/', [HybridExamController::class, 'staffDashboard'])
            ->name('dashboard');

        Route::get('/papers/template',         [HybridExamController::class, 'downloadTemplate'])->name('papers.template');
        Route::post('/papers/{paper}/import',  [HybridExamController::class, 'importQuestions'])->name('papers.import');

        // Paper management
        Route::get('/papers',                    [HybridExamController::class, 'manage'])->name('papers.index');
        Route::get('/papers/create',             [HybridExamController::class, 'create'])->name('papers.create');
        Route::post('/papers',                   [HybridExamController::class, 'store'])->name('papers.store');
        Route::get('/papers/{paper}/edit',       [HybridExamController::class, 'edit'])->name('papers.edit');
        Route::post('/papers/{paper}/questions', [HybridExamController::class, 'addQuestion'])->name('papers.questions');
        Route::post('/papers/{paper}/publish',   [HybridExamController::class, 'publish'])->name('papers.publish');
        Route::post('/papers/{paper}/close',     [HybridExamController::class, 'close'])->name('papers.close');

        // Attempts & grading
        Route::get('/attempts',                  [HybridExamController::class, 'attempts'])->name('attempts.index');
        Route::get('/attempts/{attempt}/grade',  [HybridExamGraderController::class, 'show'])->name('attempts.grade');
        Route::post('/attempts/{attempt}/grade', [HybridExamGraderController::class, 'save'])->name('attempts.grade.save');
    });

Route::match(['get', 'post'], 'staff/hybrid/papers/{paper}/preview',
        [\App\Http\Controllers\HybridExamController::class, 'preview'])
    ->middleware('auth')
    ->name('staff.hybrid.papers.preview');

Route::post('staff/hybrid/attempts/{attempt}/grade/save',
        [\App\Http\Controllers\HybridExamController::class, 'saveGrades'])
    ->middleware('auth')
    ->name('staff.hybrid.attempts.grade.save');

Route::post('staff/hybrid/papers/{paper}/assign',
        [\App\Http\Controllers\HybridExamController::class, 'assignTeacher'])
    ->middleware('auth')
    ->name('staff.hybrid.papers.assign');

Route::middleware('auth')->group(function () {
    $results = \App\Http\Controllers\HybridResultController::class;

    Route::get('my-report-card', [$results, 'mine'])->name('hybrid.report-card');
    Route::get('staff/hybrid/results', [$results, 'index'])->name('staff.hybrid.results.index');
    Route::get('staff/hybrid/results/{user}', [$results, 'show'])->name('staff.hybrid.results.show');
});

// ---------------------------------------------------------
// HYBRID — STUDENT SIDE  (/hybrid/*)
// ---------------------------------------------------------
Route::middleware(['auth'])->prefix('hybrid')->name('hybrid.')->group(function () {

    Route::get('/exams',                    [HybridExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/{paper}',            [HybridExamController::class, 'show'])->name('exams.show');
    Route::post('/exams/{paper}/start',     [HybridExamAttemptController::class, 'start'])->name('attempts.start');

    Route::get('/attempt/{attempt}',        [HybridExamAttemptController::class, 'take'])->name('attempts.take');
    Route::post('/attempt/{attempt}/save',  [HybridExamAttemptController::class, 'saveAnswer'])->name('attempts.save');
    Route::post('/attempt/{attempt}/upload', [HybridExamAttemptController::class, 'uploadPractical'])->name('attempts.upload');
    Route::post('/attempt/{attempt}/submit', [HybridExamAttemptController::class, 'submit'])->name('attempts.submit');
    Route::post('/attempt/{attempt}/log',    [HybridExamAttemptController::class, 'logEvent'])->name('attempts.log');
    Route::get('/attempt/{attempt}/result', [HybridExamAttemptController::class, 'result'])->name('attempts.result');
});

Route::get('/_route-check', function () {
    return response()->json([
        'routes_cached' => app()->routesAreCached(),
        'activity_routes' => collect(app('router')->getRoutes())
            ->map(fn ($r) => $r->getName())
            ->filter(fn ($n) => str_starts_with((string) $n, 'superadmin.activity'))
            ->values(),
    ]);
});

/*
|--------------------------------------------------------------------------
| MESSAGES — user inbox (web guard, all roles)
|--------------------------------------------------------------------------
| Everyone with a login uses this: staff, parents, students, admins.
| The layout is resolved inside MessageController::layout().
|
| ⚠️ This is the ONLY route group allowed to register the /messages URI.
| Any duplicate here is what sent staff/students to the superadmin view.
*/
Route::middleware('auth')
    ->prefix('messages')
    ->name('messages.')
    ->group(function () {
        Route::get('/',                [MessageController::class, 'index'])->name('index');
        Route::get('/new',             [MessageController::class, 'create'])->name('create');
        Route::get('/recipients',      [MessageController::class, 'recipients'])->name('recipients');
        Route::post('/',               [MessageController::class, 'store'])
            ->middleware('throttle:30,1')->name('store');
        Route::get('/{conversation}',  [MessageController::class, 'show'])->name('show');
        Route::post('/{conversation}', [MessageController::class, 'reply'])
            ->middleware('throttle:60,1')->name('reply');
    });

/*
|--------------------------------------------------------------------------
| SUPER-ADMIN — MESSAGE OVERSIGHT (super_admin guard, its own URI)
|--------------------------------------------------------------------------
| Deliberately lives at /superadmin/messages, NOT /messages, so it can
| never shadow the inbox above. Guarded by the super_admin guard so
| the superadmin layout's $user lookup is always populated.
|
| ⚠️ Do NOT register MessageOversightController against the /messages URI
| anywhere else in this file — that was the source of the whole bug.
*/
Route::middleware('auth:super_admin')
    ->prefix('superadmin/messages')
    ->name('superadmin.messages.')
    ->group(function () {
        Route::get('/',               [MessageOversightController::class, 'index'])->name('index');
        Route::get('/{conversation}', [MessageOversightController::class, 'show'])->name('show');
    });

/*
|--------------------------------------------------------------------------
| PROMOTIONS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('portal/admin')->name('portal.admin.')->group(function () {
    Route::get('promotions',         [PromotionController::class, 'index'])->name('promotions.index');
    Route::post('promotions',        [PromotionController::class, 'store'])->name('promotions.store');
    Route::get('promotions/history', [PromotionController::class, 'history'])->name('promotions.history');
});



Route::middleware('auth')->group(function () {
    Route::view('/portal/student/fee-structure', 'portal.student.fee-structure')->name('student.fee-structure');
    Route::view('/portal/student/tuckshop', 'portal.student.tuckshop')->name('student.tuckshop');
});
/*
|--------------------------------------------------------------------------
| QUICK ACTIONS (dashboard widgets)
|--------------------------------------------------------------------------
*/
Route::post('dashboard/refresh',          [QuickActionController::class, 'refresh'])->name('dashboard.refresh');
Route::post('quick/applications/{application}', [QuickActionController::class, 'application'])->name('quick.applications.decide');
Route::post('quick/videos/{video}',       [QuickActionController::class, 'video'])->name('quick.videos.decide');

require __DIR__.'/superadmin.php';