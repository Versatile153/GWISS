<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    protected $fillable = ['staff_id', 'school_class_id', 'title', 'description', 'due_date', 'total_marks'];

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }
}