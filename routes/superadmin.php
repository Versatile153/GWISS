<?php

use App\Http\Controllers\SuperAdmin\ActivityController;
use App\Http\Controllers\SuperAdmin\ActivityLogController;
use App\Http\Controllers\SuperAdmin\AdmissionController;
use App\Http\Controllers\SuperAdmin\AuditLogController;
use App\Http\Controllers\SuperAdmin\AuthController;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\RecordController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Middleware\LogAccountActions;
use Illuminate\Support\Facades\Route;

Route::prefix('super-admin')->name('superadmin.')->group(function () {

    // Guest routes (login)
    Route::middleware('guest:super_admin')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.submit');
    });

    // Password reset (remove this block if you do not use these controller methods)
    Route::get('forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email')->middleware('throttle:5,1');
    Route::get('reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

    // Authenticated routes. Every write action made here is logged against the super admin.
    Route::middleware(['auth:super_admin', LogAccountActions::class])->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        /*
         | Audit log: every change in the system.
         | export and prune must stay above {activity}.
         */
        Route::get('/audit-trails', [AuditLogController::class, 'index'])->name('audit');
        Route::get('/audit-trails/export', [AuditLogController::class, 'export'])->name('audit.export');
        Route::post('/audit-trails/prune', [AuditLogController::class, 'prune'])->name('audit.prune');
        Route::get('/audit-trails/{activity}', [AuditLogController::class, 'show'])->whereNumber('activity')->name('audit.show');
        Route::post('/audit-trails/{activity}/revert', [AuditLogController::class, 'revert'])->whereNumber('activity')->name('audit.revert');

        // Account activity: what each student, staff member, admin, parent and super admin has done
        Route::prefix('activity')->name('activity.')->group(function () {

            // Pages
            Route::get('/', [ActivityController::class, 'index'])->name('index');                         // ?type=all|students|staff|admins|parents|super-admins&q=
            Route::get('export-all', [ActivityLogController::class, 'exportAll'])->name('export-all');
            Route::get('/users/{user}', [ActivityController::class, 'showUser'])->name('users.show');
            Route::get('/super-admins/{superAdmin}', [ActivityController::class, 'showSuperAdmin'])->name('super-admins.show');

            // Log tools (logs/bulk and logs/prune must stay above logs/{log})
            Route::get('logs/{log}', [ActivityLogController::class, 'show'])->whereNumber('log')->name('logs.show');
            Route::delete('logs/bulk', [ActivityLogController::class, 'bulkDestroy'])->name('logs.bulk');
            Route::delete('logs/prune', [ActivityLogController::class, 'prune'])->name('prune');
            Route::delete('logs/{log}', [ActivityLogController::class, 'destroy'])->whereNumber('log')->name('logs.destroy');

            // Per-person tools
            Route::get('{kind}/{id}/export', [ActivityLogController::class, 'export'])
                ->whereIn('kind', ['user', 'super-admin'])->whereNumber('id')->name('export');
            Route::delete('{kind}/{id}/logs', [ActivityLogController::class, 'clear'])
                ->whereIn('kind', ['user', 'super-admin'])->whereNumber('id')->name('clear');
        });

        // Read-only record browser for every model listed in config/superadmin.php
        Route::prefix('records')->name('records.')->group(function () {
            Route::get('{model}', [RecordController::class, 'index'])->name('index');
            Route::get('{model}/{id}', [RecordController::class, 'show'])->whereNumber('id')->name('show');
        });

        // Users: custom routes first, then the resource
        Route::get('users/export', [UserController::class, 'export'])->name('users.export');
        Route::post('users/bulk', [UserController::class, 'bulk'])->name('users.bulk');
        Route::patch('users/{user}/sign-out', [UserController::class, 'signOut'])->name('users.sign-out');
        Route::patch('users/{user}/role', [UserController::class, 'changeRole'])->name('users.role');
        Route::patch('users/{user}/suspend', [UserController::class, 'suspend'])->name('users.suspend');
        Route::patch('users/{user}/activate', [UserController::class, 'activate'])->name('users.activate');
        Route::patch('users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password');
        Route::resource('users', UserController::class);

        // Admissions: export and bulk must come before {application}
        Route::get('admissions/export', [AdmissionController::class, 'export'])->name('admissions.export');
        Route::post('admissions/bulk', [AdmissionController::class, 'bulk'])->name('admissions.bulk');
        Route::get('admissions/{application}', [AdmissionController::class, 'show'])->name('admissions.show');
        Route::patch('admissions/{application}', [AdmissionController::class, 'decide'])->name('admissions.decide');
        Route::resource('admissions', AdmissionController::class)->only(['index']);
    });
});