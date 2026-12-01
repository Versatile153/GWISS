<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $fillable = [
        'staff_id', 'school_class_id', 'title', 'description', 'file_path', 'file_type', 'subject'
    ];

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }
}