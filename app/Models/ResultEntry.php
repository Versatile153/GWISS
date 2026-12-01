<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultEntry extends Model
{
    protected $fillable = [
        'result_sheet_id',
        'subject',
        'scores',
        'total',
        'grade',
        'highest_in_class',
        'lowest_in_class',
        'average',
        'remark',
        'source',
        'updated_by',
        'last_imported_at',
    ];

    protected $casts = [
        'scores'           => 'array',
        'total'            => 'float',
        'highest_in_class' => 'float',
        'lowest_in_class'  => 'float',
        'average'          => 'float',
        'last_imported_at' => 'datetime',
    ];

    public function sheet()
    {
        return $this->belongsTo(ResultSheet::class, 'result_sheet_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getSourceLabelAttribute(): string
    {
        return $this->source === 'staff' ? 'Staff' : 'Admin';
    }
}