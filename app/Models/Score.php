<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    protected $fillable = ['school_class_id', 'student_id', 'staff_id', 'subject', 'term', 'session', 'ca1', 'ca2', 'exam', 'total'];

    protected static function booted()
    {
        static::saving(function ($score) {
            $score->total = $score->ca1 + $score->ca2 + $score->exam;
        });
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }
    public function subjectModel()
{
    return $this->belongsTo(Subject::class, 'subject', 'name');
}
}