<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = ['subject', 'last_message_at'];

    protected $casts = ['last_message_at' => 'datetime'];

    public function participants()
    {
        return $this->belongsToMany(User::class, 'conversation_user')
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function scopeForUser($q, int $userId)
    {
        return $q->whereHas('participants', fn ($p) => $p->where('users.id', $userId));
    }

    /** Existing one-to-one conversation between two users, if any. */
    public static function between(int $a, int $b): ?self
    {
        return static::whereHas('participants', fn ($q) => $q->where('users.id', $a))
            ->whereHas('participants', fn ($q) => $q->where('users.id', $b))
            ->has('participants', '=', 2)
            ->first();
    }

    public function otherParticipant(User $me): User
    {
        return $this->participants->firstWhere('id', '!=', $me->id) ?? $me;
    }
}