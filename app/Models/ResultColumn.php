<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultColumn extends Model
{
    protected $fillable = ['key', 'label', 'max_score', 'weight', 'is_calculated', 'order'];

    protected $casts = [
        'is_calculated' => 'boolean',
    ];

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('id');
    }
}