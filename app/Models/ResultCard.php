<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class ResultCard extends Model
{
    protected $fillable = [
        'serial', 'pin_hash', 'result_sheet_id', 'student_id',
        'max_uses', 'used_count', 'expires_at',
        'first_used_at', 'last_used_at', 'generated_by',
    ];

    protected $casts = [
        'expires_at'    => 'datetime',
        'first_used_at' => 'datetime',
        'last_used_at'  => 'datetime',
        'used_count'    => 'integer',
        'max_uses'      => 'integer',
    ];

    public function sheet()   { return $this->belongsTo(ResultSheet::class, 'result_sheet_id'); }
    public function student() { return $this->belongsTo(User::class, 'student_id'); }
    public function views()   { return $this->hasMany(ResultCardView::class); }

    public function verifyPin(string $pin): bool
    {
        return Hash::check($pin, $this->pin_hash);
    }

    public function isUsable(): bool
    {
        if ($this->used_count >= $this->max_uses) return false;
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        return true;
    }

    public function remaining(): int
    {
        return max(0, $this->max_uses - $this->used_count);
    }

    public function consume(?string $ip = null, ?string $ua = null): void
    {
        $this->increment('used_count');
        $this->forceFill([
            'first_used_at' => $this->first_used_at ?? now(),
            'last_used_at'  => now(),
        ])->save();

        $this->views()->create([
            'ip'         => $ip,
            'user_agent' => $ua ? substr($ua, 0, 255) : null,
        ]);
    }
}