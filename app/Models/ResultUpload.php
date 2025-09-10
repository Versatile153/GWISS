<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultUpload extends Model
{
    use HasFactory;

    protected $table = 'result_uploads';

    protected $fillable = [
        'teacher_id',
        'class_id',
        'term_id',
        'file_path',
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function term()
    {
        return $this->belongsTo(Term::class, 'term_id');
    }
}
