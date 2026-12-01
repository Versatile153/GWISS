<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CbtQuestion extends Model {
    protected $guarded = [];
    
    public function cbtExam() { 
        return $this->belongsTo(CbtExam::class); 
    }
}