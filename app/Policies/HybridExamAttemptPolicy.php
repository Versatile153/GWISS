<?php

namespace App\Policies;

use App\Models\HybridExamAttempt;
use App\Models\User;

class HybridExamAttemptPolicy
{
    /** You can grade an attempt only if you can manage the paper it belongs to. */
    public function grade(User $user, HybridExamAttempt $attempt): bool
    {
        $attempt->loadMissing('paper');

        return $attempt->paper !== null && $user->can('manage', $attempt->paper);
    }
}