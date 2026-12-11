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

    /**
     * Kept as it was so existing pages keep working.
     * NOTE: scores.student_id holds a students.id, so this does not reliably
     * return the right user. Prefer studentProfile() for names and classes.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /** The student this score belongs to (scores.student_id = students.id). */
    public function studentProfile()
    {
        return $this->belongsTo(Student::class, 'student_id');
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