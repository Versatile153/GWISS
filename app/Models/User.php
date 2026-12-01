<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Route;
use App\Models\Concerns\HasMessaging;
// Import Spatie Traits
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\Traits\CausesActivity;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Models\Activity;

class User extends Authenticatable
{
    use HasMessaging ,Notifiable;
    
    // Add Spatie Traits
    use LogsActivity, CausesActivity;

    protected $fillable = [
        'role_id', 'name', 'email', 'password',
        'phone', 'status', 'avatar', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at'     => 'datetime',
    ];

    /**
     * Configure Activity Logging for the User model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone', 'status', 'role_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->useLogName('user')
            ->setDescriptionForEvent(fn(string $eventName) => "User {$this->name} was {$eventName}");
    }

    /* ---------------------------------------------------------
     | Relationships
     | --------------------------------------------------------- */

    // Get the activity logs where this user is the causer
    public function activities()
    {
        return $this->morphMany(Activity::class, 'causer');
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function student()
    {
        return $this->hasOne(Student::class, 'user_id');
    }

    // Alias of student(); used by the result sheet pages.
    public function studentProfile()
    {
        return $this->student();
    }

    // Alias of student(); used as $user->studentRecord.
    public function studentRecord()
    {
        return $this->student();
    }

    public function staff()
    {
        return $this->hasOne(Staff::class);
    }

    public function parentProfile()
    {
        return $this->hasOne(ParentModel::class);
    }

    public function staffClasses()
    {
        return $this->belongsToMany(SchoolClass::class, 'staff_classes', 'user_id', 'school_class_id')
            ->withPivot('subject')
            ->withTimestamps();
    }

    public function classes()
    {
        return $this->belongsToMany(SchoolClass::class, 'class_student', 'user_id', 'school_class_id')
            ->withTimestamps();
    }

    // A parent has many children (students)
    public function children()
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    // A student belongs to a parent
    public function parentUser()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function hybridAttempts()
    {
        return $this->hasMany(HybridExamAttempt::class, 'user_id');
    }

    /* ---------------------------------------------------------
     | Student profile helpers
     | --------------------------------------------------------- */

    public function classLevel(): ?string
    {
        return $this->studentValue('class_level');
    }

    public function sessionName(): ?string
    {
        return $this->studentValue('session');
    }

    public function studentName(): string
    {
        return $this->student?->full_name
            ?? $this->name
            ?? 'Unknown';
    }

    private function studentValue(string $field): ?string
    {
        $value = trim((string) $this->student?->{$field});

        return $value !== '' ? $value : null;
    }

    /* ---------------------------------------------------------
     | Role helpers
     | --------------------------------------------------------- */

    public function isAdmin(): bool
    {
        return $this->role?->name === 'admin';
    }

    public function isStaff(): bool
    {
        return $this->role?->name === 'staff';
    }

    public function isParent(): bool
    {
        return $this->role?->name === 'parent';
    }

    public function isStudent(): bool
    {
        return $this->role?->name === 'student';
    }

    public function isStaffOrAdmin(): bool
    {
        return $this->isAdmin() || $this->isStaff();
    }

    public function hasPermission(string $permission): bool
    {
        return $this->role?->hasPermission($permission) ?? false;
    }

    /* ---------------------------------------------------------
     | Dashboard routing
     | --------------------------------------------------------- */

    public function getDashboardRoute(): ?string
    {
        $role = $this->role?->name;

        if (! in_array($role, ['student', 'parent', 'staff', 'admin'], true)) {
            return null;
        }

        $route = "portal.{$role}.dashboard";

        return Route::has($route) ? $route : null;
    }
}