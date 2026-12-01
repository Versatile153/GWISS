<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HybridExamPaper extends Model
{
    protected $fillable = [
        'title',
        'subject',
        'class_level',
        'term',
        'session',
        'duration_minutes',
        'has_mcq',
        'has_theory',
        'has_practical',
        'status',
        'created_by',
        'opens_at',
        'closes_at',
    ];

    protected $casts = [
        'has_mcq'          => 'bool',
        'has_theory'       => 'bool',
        'has_practical'    => 'bool',
        'duration_minutes' => 'integer',
        'opens_at'         => 'datetime',
        'closes_at'        => 'datetime',
    ];

    /* ---------------------------------------------------------
     | Relationships
     | --------------------------------------------------------- */

    public function questions(): HasMany
    {
        return $this->hasMany(HybridExamQuestion::class, 'hybrid_exam_paper_id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(HybridExamAttempt::class, 'hybrid_exam_paper_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /* ---------------------------------------------------------
     | Open / closed
     | --------------------------------------------------------- */

    public function isOpen(): bool
    {
        if ($this->status !== 'published') {
            return false;
        }
        $now = now();
        if ($this->opens_at && $now->lt($this->opens_at)) {
            return false;
        }
        if ($this->closes_at && $now->gt($this->closes_at)) {
            return false;
        }
        return true;
    }

    /* ---------------------------------------------------------
     | Marks
     | --------------------------------------------------------- */

    public function totalMarks(): float
    {
        return (float) $this->questions()->sum('marks');
    }

    /* ---------------------------------------------------------
     | Class matching (student vs paper)
     | --------------------------------------------------------- */

    /**
     * Normalize a class label so "JSS 1", "JSS1", "jss-1", " JSS 1 " all match.
     * NOTE: this does NOT reconcile "JS1" vs "JSS1" — those are different letters.
     * Use SchoolClass.name as the canonical source and migrate old data.
     */
    public static function normalizeClass(?string $value): string
    {
        if ($value === null) {
            return '';
        }
        $lower = strtolower(trim($value));
        return preg_replace('/[^a-z0-9]/', '', $lower) ?? '';
    }

    /**
     * Is this paper intended for the given user?
     */
    public function isForUser(User $user): bool
    {
        if (!$user->isStudent()) {
            return false;
        }

        $paperClass   = self::normalizeClass($this->class_level);
        $studentClass = self::normalizeClass($user->classLevel());

        if ($paperClass === '' || $studentClass === '') {
            return false;
        }

        if ($paperClass !== $studentClass) {
            return false;
        }

        $paperSession   = trim((string) ($this->session ?? ''));
        $studentSession = $user->sessionName();

        if ($paperSession !== '' && $studentSession !== null
            && strcasecmp($paperSession, $studentSession) !== 0) {
            return false;
        }

        return true;
    }

    /**
     * Scope: only papers that match the student's own class.
     */
    public function scopeForStudent($query, User $student)
    {
        $level = $student->classLevel();

        if ($level === null) {
            return $query->whereRaw('1 = 0');
        }

        $normalized = self::normalizeClass($level);

        return $query->whereRaw(
            "LOWER(REPLACE(REPLACE(REPLACE(REPLACE(TRIM(class_level), ' ', ''), '-', ''), '.', ''), '/', '')) = ?",
            [$normalized]
        );
    }

    /* ---------------------------------------------------------
     | Dropdown source (used by create/edit forms)
     | --------------------------------------------------------- */

    /**
     * Canonical class names for the <select>.
     * Pulls from school_classes when available, falls back to existing papers.
     */
    public static function classOptions(): array
    {
        $fromSchoolClasses = \App\Models\SchoolClass::query()
            ->orderByRaw('CAST(level AS UNSIGNED)')
            ->orderBy('name')
            ->pluck('name')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (!empty($fromSchoolClasses)) {
            return $fromSchoolClasses;
        }

        return self::query()
            ->whereNotNull('class_level')
            ->where('class_level', '!=', '')
            ->distinct()
            ->orderBy('class_level')
            ->pluck('class_level')
            ->all();
    }
}