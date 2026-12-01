<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    
    use LogsActivity; 
    protected $fillable = [
        'user_id', 
        'form_scan_path', 
        'payment_proof_path', 
        'status', 
        'exam_code',
    ];


 public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll() // Log all attributes
            ->logOnlyDirty() // Only log changed attributes
            ->useLogName('application') // Name of the log
            ->setDescriptionForEvent(fn(string $eventName) => "Application {$this->reference} was {$eventName}");
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
