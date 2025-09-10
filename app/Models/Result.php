<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'subject_id',
        'classroom_id',
        'kick_off_test',
        'weekly_exercise',
        'take_home_assignment',
        'project',
        'mid_term_test',
        'exam',
        'total_score',
        'grade',
        'position',
        'highest_score',
        'lowest_score',
        'average',
        'remark',
        'term_id'
    ];

    public function student()
    {
        return $this->belongsTo(\App\Models\Student::class);
    }


    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function classroom()
    {
        return $this->belongsTo(\App\Models\Classroom::class);
    }
    public function term()
    {
        return $this->belongsTo(\App\Models\Term::class, 'term_id');
    }
}
