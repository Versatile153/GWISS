<?php

namespace App\Models\Concerns;

use App\Models\Conversation;
use App\Models\User;

/** Add `use HasMessaging;` to your User model. */
trait HasMessaging
{
    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_user')
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    /** Canonical role: staff | student | parent | admin | super_admin (after aliases). */
    public function messagingRole(): string
    {
        // Your users table stores role_id; the name lives on the roles table (User::role()).
        $raw = strtolower(trim((string) optional($this->role)->name));
        $raw = str_replace([' ', '-'], '_', $raw);

        return config('messaging.role_aliases.' . $raw, $raw);
    }

    /** Users this user may start a conversation with. */
    public function allowedRecipients(?array $onlyRoles = null)
    {
        $canonical = config('messaging.can_message.' . $this->messagingRole(), []);
        if ($onlyRoles !== null) {
            $canonical = array_values(array_intersect($canonical, $onlyRoles));
        }

        // canonical names + every alias that maps to them
        $values = $canonical;
        foreach (config('messaging.role_aliases', []) as $alias => $target) {
            if (in_array($target, $canonical, true)) {
                $values[] = $alias;
            }
        }
        $values = array_values(array_unique($values));

        $query = User::query()->whereKeyNot($this->id);

        if (empty($values)) {
            return $query->whereRaw('1 = 0');
        }

        $placeholders = implode(',', array_fill(0, count($values), '?'));

        return $query->whereHas('role', function ($q) use ($placeholders, $values) {
            $q->whereRaw(
                "LOWER(REPLACE(REPLACE(roles.name, ' ', '_'), '-', '_')) IN ({$placeholders})",
                $values
            );
        });
    }

    public function messagingLabel(): string
    {
        $role = $this->messagingRole();

        return match (true) {
            $role === 'staff'   => optional($this->staff)->position ?: 'Staff',
            $role === 'student' => optional($this->student)->class_level ?: 'Student',
            default             => ucwords(str_replace('_', ' ', $role)),
        };
    }

    public function messagingInitials(): string
    {
        return collect(explode(' ', trim((string) $this->name)))
            ->filter()
            ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))
            ->take(2)
            ->implode('') ?: '?';
    }
}