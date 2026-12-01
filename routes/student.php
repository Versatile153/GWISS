<?php

use App\Http\Controllers\Student\DashboardController     as StudentDashboard;
use App\Http\Controllers\Student\ResultsController       as StudentResults;
use App\Http\Controllers\Student\TimetableController     as StudentTimetable;
use App\Http\Controllers\Student\AssignmentsController   as StudentAssignments;
use App\Http\Controllers\Student\AttendanceController    as StudentAttendance;
use App\Http\Controllers\Student\FeesController          as StudentFees;
use App\Http\Controllers\Student\ResourcesController     as StudentResources;

Route::middleware(['auth', 'role:student'])->group(function () {
    Route::get('/',                  [StudentDashboard::class,   'index'])->name('dashboard');

    // Academics
    Route::get('results',            [StudentResults::class,     'index'])->name('results');
    Route::get('timetable',          [StudentTimetable::class,   'index'])->name('timetable');
    Route::get('assignments',        [StudentAssignments::class, 'index'])->name('assignments');
    Route::get('assignments/{id}',   [StudentAssignments::class, 'show'])->name('assignments.show');
    Route::get('attendance',         [StudentAttendance::class,  'index'])->name('attendance');

    // Fees
    Route::get('fees',               [StudentFees::class,        'index'])->name('fees');

    // Library / resources
    Route::get('resources',          [StudentResources::class,   'index'])->name('resources');
});