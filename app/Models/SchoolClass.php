<?php

namespace App\Models;

use App\Models\Subject;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    protected $table = 'school_classes';

    protected $fillable = ['name', 'level','next_class_id'];

    /**
     * Staff (teachers) assigned to this class.
     * Pivot: staff_classes (school_class_id -> user_id).
     */
    public function staff()
    {
        return $this->belongsToMany(
            User::class,
            'staff_classes',
            'school_class_id',
            'user_id'
        )->withPivot('subject')
         ->withTimestamps();
    }
    
    public function timetables()
{
    return $this->hasMany(Timetable::class);
}

// App\Models\SchoolClass

public function nextClass()
{
    return $this->belongsTo(SchoolClass::class, 'next_class_id');
}

// optional, handy for showing which classes feed into this one
public function previousClasses()
{
    return $this->hasMany(SchoolClass::class, 'next_class_id');
}
    /**
     * Students enrolled in this class.
     * Pivot: class_student (school_class_id -> user_id).
     */
    public function students()
    {
        return $this->belongsToMany(
            User::class,
            'class_student',
            'school_class_id',
            'user_id'
        )->withTimestamps();
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function subjects()
    {
        return $this->belongsToMany(
            Subject::class,
            'class_subject',
            'school_class_id',
            'subject_id'
        )->withTimestamps();
    }
}