<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model {
    protected $fillable = ['staff_id', 'school_class_id', 'title', 'subject', 'duration_minutes', 'total_marks', 'status', 'admin_feedback'];
    public function staff() { return $this->belongsTo(User::class, 'staff_id'); }
    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function questions() { return $this->hasMany(ExamQuestion::class); }
    public function attempts() { return $this->hasMany(ExamAttempt::class); }
}