<?php

use App\Http\Controllers\SuperAdmin\ActivityController;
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

    // Authenticated routes. Every write action made here is logged against the super admin.
    Route::middleware(['auth:super_admin', LogAccountActions::class])->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Audit log: every change in the system
        Route::get('/audit-trails', [AuditLogController::class, 'index'])->name('audit');

        // Account activity: what each student, staff member, admin, parent and super admin has done
        Route::prefix('activity')->name('activity.')->group(function () {
            Route::get('/', [ActivityController::class, 'index'])->name('index');                       // ?type=all|students|staff|admins|parents|super-admins&q=
            Route::get('/users/{user}', [ActivityController::class, 'showUser'])->name('users.show');
            Route::get('/super-admins/{superAdmin}', [ActivityController::class, 'showSuperAdmin'])->name('super-admins.show');
        });

        // Read-only record browser for every model listed in config/superadmin.php
        Route::prefix('records')->name('records.')->group(function () {
            Route::get('{model}', [RecordController::class, 'index'])->name('index');
            Route::get('{model}/{id}', [RecordController::class, 'show'])->whereNumber('id')->name('show');
        });

        // System controls
        Route::resource('users', UserController::class);
        Route::resource('admissions', AdmissionController::class);
    });
});