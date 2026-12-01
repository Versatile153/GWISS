<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MidTermResult extends Model
{
    protected $fillable = [
        'student_id',
        'school_class_id',
        'subject',
        'session',
        'term',
        'tma',
        'cat_1',
        'total',
        'percentage',
        'grade',
        'remarks',
    ];

    /**
     * Link to the User model since we are saving the user_id in the student_id column.
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }
}