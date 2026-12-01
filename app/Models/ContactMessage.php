<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    public const DEPARTMENTS = [
        'admissions' => 'Admissions',
        'fees'       => 'Fees & Bursary',
        'academics'  => 'Academics',
        'boarding'   => 'Boarding',
        'general'    => 'General Enquiry',
    ];

    protected $fillable = [
        'name', 'email', 'phone', 'department', 'subject', 'message',
        'ip_address', 'user_agent', 'is_read', 'read_at',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function getDepartmentLabelAttribute(): string
    {
        return self::DEPARTMENTS[$this->department] ?? ucfirst($this->department);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}