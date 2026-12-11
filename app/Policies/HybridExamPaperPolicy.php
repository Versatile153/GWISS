<?php

namespace App\Policies;

use App\Models\HybridExamPaper;
use App\Models\User;

class HybridExamPaperPolicy
{
    /**
     * Edit, publish, close, import, preview and grade a paper.
     * Admins can manage every paper; staff only the ones they created.
     * Students (and anyone else) are always refused.
     */
    public function manage(User $user, HybridExamPaper $paper): bool
    {
        $role = strtolower((string) $user->role?->name);

        return $role === 'admin'
            || ($role === 'staff' && (int) $paper->created_by === (int) $user->id);
    }
}