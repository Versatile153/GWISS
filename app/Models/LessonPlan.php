<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonPlan extends Model
{
    protected $fillable = ['staff_id', 'school_class_id', 'subject', 'topic', 'objectives', 'content', 'week', 'status'];

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class);
    }
}