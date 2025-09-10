<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $table = 'assignments';

    protected $fillable = [
        'classroom_id',
        'title',
        'description',
        'due_date',
        'status',
        'file_path',
        'teacher_name',
        'teacher_id',
        'external_link',
    ];

    protected $casts = [
        'due_date' => 'datetime',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'assignment_student');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}