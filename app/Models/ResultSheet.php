<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultSheet extends Model
{
    protected $fillable = [
        'student_id', 'school_class_id', 'term', 'session',
        'total_marks', 'total_obtainable', 'avg_score',
        'next_term_date', 'gender', 'teacher_comment', 'principal_comment',
        'status', 'psychomotor', 'affective', 'cognitive',
    ];

    protected $casts = [
        'psychomotor' => 'array',
        'affective'   => 'array',
        'cognitive'   => 'array',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function entries()
    {
        return $this->hasMany(ResultEntry::class);
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function getTotalMarksAttribute()
    {
        // If entries are loaded, sum them. Otherwise, query the database.
        $entries = $this->relationLoaded('entries') ? $this->entries : $this->entries()->get();
        return $entries->sum('total');
    }

    /**
     * Automatically calculate the average score.
     */
    public function getAvgScoreAttribute()
    {
        $entries = $this->relationLoaded('entries') ? $this->entries : $this->entries()->get();

        if ($entries->isEmpty()) {
            return 0;
        }

        return round($entries->avg('total'), 2);
    }
}