<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Student extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'reg_no',
        'name',
        'classroom_id',
        'gender'
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function results()
    {
        return $this->hasMany(Result::class);
    }

    /**
     * Get the assignments for this student.
     */
    public function assignments()
    {
        return $this->belongsToMany(Assignment::class, 'assignment_student');
    }

    public function getAuthIdentifierName()
    {
        return 'id';
    }
   public function reportSettings()
    {
        return $this->hasMany(ReportSetting::class);
    }
    public function getAuthIdentifier()
    {
        return $this->getKey();
    }

    public function getAuthPassword()
    {
        return bcrypt('hiddentreasurestudent');
    }
}