<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParentModel extends Model
{
    protected $table = 'parents';

    protected $fillable = [
        'user_id', 'first_name', 'last_name', 'relationship',
        'phone', 'occupation', 'address', 'photo',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Students linked to this parent.
     *
     * Pivot: parent_student
     *   parent_id  -> parents.id
     *   student_id -> students.id
     */
    public function students()
    {
        return $this->belongsToMany(
            Student::class,
            'parent_student',
            'parent_id',
            'student_id'
        )->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}