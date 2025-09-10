<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curriculum extends Model
{
    protected $table = 'curricula'; // Explicitly set table name
    protected $fillable = ['subject', 'file', 'teacher_name', 'teacher_id'];

    /**
     * Get the full URL for the curriculum file.
     */
    public function getFileUrlAttribute()
    {
        return \Storage::url($this->file);
    }
}