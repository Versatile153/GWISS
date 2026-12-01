<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EntranceExam extends Model
{
    protected $fillable = [
        'name', 'exam_date', 'duration_minutes', 
        'max_score', 'venue', 'instructions', 'is_active',
    ];

    protected $casts = [
        'exam_date' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}