<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Message extends Model
{
    protected $fillable = ['conversation_id', 'sender_id', 'body', 'attachment_path', 'attachment_name'];

    public function conversation()
    {
        return $this->belongsTo(Conversation::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /** Messages from others, in the user's conversations, newer than their last_read_at. */
    public function scopeUnreadFor($q, int $userId)
    {
        return $q->where('messages.sender_id', '!=', $userId)
            ->whereIn('messages.conversation_id',
                DB::table('conversation_user')->where('user_id', $userId)->select('conversation_id'))
            ->whereRaw(
                "messages.created_at > COALESCE((select cu.last_read_at from conversation_user cu
                  where cu.conversation_id = messages.conversation_id and cu.user_id = ?), '1970-01-01 00:00:00')",
                [$userId]
            );
    }

    public function getAttachmentUrlAttribute(): ?string
    {
        return $this->attachment_path ? Storage::disk('public')->url($this->attachment_path) : null;
    }
}