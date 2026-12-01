<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HybridExamAttempt extends Model
{
    protected $fillable = [
        'hybrid_exam_paper_id', 'user_id',
        'started_at', 'ip_address', 'user_agent',
        // status / submitted_at / *_score / time_spent_seconds are intentionally
        // NOT fillable — they're set by the controller via forceFill().
    ];

    protected $casts = [
        'started_at'         => 'datetime',
        'submitted_at'       => 'datetime',
        'mcq_score'          => 'integer',
        'theory_score'       => 'integer',
        'practical_score'    => 'integer',
        'total_score'        => 'integer',
        'time_spent_seconds' => 'integer',
    ];

    public function paper(): BelongsTo {
        return $this->belongsTo(HybridExamPaper::class, 'hybrid_exam_paper_id');
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class);
    }

    public function answers(): HasMany {
        return $this->hasMany(HybridExamAnswer::class, 'hybrid_exam_attempt_id');
    }

    public function logs(): HasMany {
        return $this->hasMany(HybridExamAuditLog::class, 'hybrid_exam_attempt_id');
    }

    /**
     * Seconds remaining before the paper's duration expires.
     */
    public function remainingSeconds(): int
    {
        if ($this->status !== 'in_progress') {
            return 0;
        }
        if (!$this->started_at) {
            return 0;
        }

        $paper = $this->paper;
        $durationMinutes = (int) ($paper->duration_minutes ?? 0);
        if ($durationMinutes <= 0) {
            return 0;
        }

        // ✅ earlier -> later => positive elapsed seconds
        $elapsed = (int) $this->started_at->diffInSeconds(now());

        return max(0, ($durationMinutes * 60) - $elapsed);
    }
    
    public function student()
{
    return $this->hasOneThrough(
        Student::class,
        User::class,
        'id',        // users.id  (FK on intermediate that matches $this->user_id)
        'user_id',   // students.user_id
        'user_id',   // attempts.user_id  (local key)
        'id'         // users.id  (intermediate key)
    );
}
}