<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeBoundary extends Model
{
    // Change this if your existing table has a different name
    protected $table = 'grade_boundaries';

    protected $fillable = ['grade', 'min_score', 'max_score', 'remark'];
}