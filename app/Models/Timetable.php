<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
   protected $fillable = [
    'school_class_id', 'subject_id', 'staff_id',
    'session', 'term', 'day', 'start_time', 'end_time', 'room', 'status',
];

    protected $casts = [
        'start_time' => 'string',
        'end_time'   => 'string',
    ];

    public function schoolClass() { return $this->belongsTo(SchoolClass::class); }
    public function subject()     { return $this->belongsTo(Subject::class); }
   public function staff() 
{ 
    return $this->belongsTo(\App\Models\Staff::class, 'staff_id'); 
}
    public function scopeForTerm($q, $session, $term)
    {
        return $q->where('session', $session)->where('term', $term);
    }
    
   
}