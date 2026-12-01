<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'user_id', 'title', 'content', 'audience', 'is_pinned'
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope: announcements a given student should see.
     *
     * Adjust the `audience` values to match what your app stores
     * (e.g. 'all', 'students', 'class:12', etc.).
     */
    public function scopeVisibleToStudent($query, $student)
    {
        $classId = $student->student->school_class_id ?? $student->student->class_id ?? null;

        return $query->where(function ($q) use ($classId) {
            $q->whereIn('audience', ['all', 'students']);

            if ($classId) {
                $q->orWhere('audience', 'class:' . $classId);
            }
        });
    }
}