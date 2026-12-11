<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentPromotion extends Model
{
    protected $fillable = [
        'user_id', 'from_class_id', 'to_class_id',
        'session', 'action', 'processed_by',
    ];

    public function student()   { return $this->belongsTo(User::class, 'user_id'); }
    public function fromClass() { return $this->belongsTo(SchoolClass::class, 'from_class_id'); }
    public function toClass()   { return $this->belongsTo(SchoolClass::class, 'to_class_id'); }
}