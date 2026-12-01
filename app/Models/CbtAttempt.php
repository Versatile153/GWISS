<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CbtAttempt extends Model
{
    protected $guarded = [];

    protected $casts = [
        'answers'      => 'array',
        'started_at'   => 'datetime',
        'submitted_at' => 'datetime',
        'late'         => 'boolean',
    ];

    /* ------------------------------------------------------------------
     * Relations
     * ----------------------------------------------------------------*/
    public function exam(): BelongsTo
    {
        return $this->belongsTo(CbtExam::class, 'cbt_exam_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'student_id');
    }

    /* ------------------------------------------------------------------
     * Helpers
     * ----------------------------------------------------------------*/

    /** Still in progress? */
    public function isInProgress(): bool
    {
        return $this->submitted_at === null;
    }

    /** Already finished (submitted or auto-submitted)? */
    public function isFinished(): bool
    {
        return $this->submitted_at !== null;
    }

    /** Seconds left, clamped to 0. */
    public function remainingSeconds(): int
    {
        if (! $this->started_at || ! $this->exam) {
            return 0;
        }

        $elapsed = $this->started_at->diffInSeconds(now(), true);
        $total   = $this->exam->duration_minutes * 60;

        return max(0, (int) ($total - $elapsed));
    }

    /** Deadline as a Carbon instance. */
    public function deadline(): ?\Illuminate\Support\Carbon
    {
        if (! $this->started_at || ! $this->exam) {
            return null;
        }

        return $this->started_at->copy()->addMinutes($this->exam->duration_minutes);
    }
}