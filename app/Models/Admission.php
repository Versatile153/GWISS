<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    protected $fillable = [
        'user_id', 
        'form_scan_path', 
        'payment_proof_path', 
        'status', 
        'exam_code',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
