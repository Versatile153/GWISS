<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

// IMPORT THE TRAITS FROM SPATIE
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Application extends Model
{
    use HasFactory, SoftDeletes;
    
    // ADD THE TRAIT HERE
    use LogsActivity;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        // Reference
        'reference',
        'status',

        // Parent
        'parent_first_name',
        'parent_last_name',
        'parent_email',
        'parent_phone',
        'parent_address',
        'parent_relation',
        'parent_occupation',

        // Scholar
        'student_first_name',
        'student_last_name',
        'student_dob',
        'student_gender',
        'student_state',
        'student_lga',
        'class_applying',
        'boarding_pref',

        // Academic
        'prev_school',
        'prev_class',
        'prev_year',
        'prev_school_location',
        'interests',
        'learning_needs',

        // Documents
        'doc_birth_cert_path',
        'doc_results_path',
        'doc_passport_path',
        'doc_extra_path',

        // Declaration audit
        'declaration_confirmed_at',
        'declaration_consented_at',
        'submitted_ip',
        'submitted_user_agent',

        // Admin workflow
        'reviewed_by',
        'reviewed_at',
        'review_notes',
        'entrance_exam_id',
        'entrance_score',
        'offer_sent_at',
        'offer_accepted_at',

        // Fees
        'application_fee',
        'fee_status',
        'payment_reference',
        'fee_paid_at',

        // Enrollment
        'student_id',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'student_dob' => 'date',
        'interests' => 'array',
        'declaration_confirmed_at' => 'datetime',
        'declaration_consented_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'offer_sent_at' => 'datetime',
        'offer_accepted_at' => 'datetime',
        'fee_paid_at' => 'datetime',
        'application_fee' => 'decimal:2',
        'entrance_score' => 'decimal:2',
    ];

    /**
     * Activity Log Configuration
     * This tells the package WHAT to log and HOW to describe it.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll() // Log all attributes
            ->logOnlyDirty() // Only log the fields that were actually changed
            ->useLogName('application')
            ->setDescriptionForEvent(fn(string $eventName) => "Application {$this->reference} was {$eventName}");
    }

    /**
     * Attributes that should be hidden from JSON responses.
     */
    protected $hidden = [
        'submitted_ip',
        'submitted_user_agent',
        'review_notes',
    ];

    // ============================================================
    // RELATIONSHIPS
    // ============================================================

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function entranceExam(): BelongsTo
    {
        return $this->belongsTo(EntranceExam::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    // ============================================================
    // ACCESSORS — computed properties
    // ============================================================

    protected function parentFullName(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->parent_first_name} {$this->parent_last_name}"));
    }

    protected function studentFullName(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->student_first_name} {$this->student_last_name}"));
    }

    protected function studentAge(): Attribute
    {
        return Attribute::get(fn () => $this->student_dob
            ? $this->student_dob->diffInYears(now())
            : null
        );
    }

    protected function classLabel(): Attribute
    {
        return Attribute::get(fn () => strtoupper($this->class_applying));
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn () => match ($this->status) {
            'draft' => 'Draft',
            'submitted' => 'Submitted',
            'under_review' => 'Under Review',
            'exam_scheduled' => 'Exam Scheduled',
            'exam_completed' => 'Exam Completed',
            'offered' => 'Offer Extended',
            'accepted' => 'Offer Accepted',
            'enrolled' => 'Enrolled',
            'rejected' => 'Not Successful',
            'withdrawn' => 'Withdrawn',
            default => ucfirst($this->status),
        });
    }

    // ============================================================
    // SCOPES — reusable query fragments
    // ============================================================

    public function scopeSubmitted($query)
    {
        return $query->whereNotIn('status', ['draft']);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['submitted', 'under_review']);
    }

    public function scopeAwaitingPayment($query)
    {
        return $query->where('fee_status', 'pending');
    }

    public function scopeForClass($query, string $class)
    {
        return $query->where('class_applying', $class);
    }

    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('reference', 'like', "%{$term}%")
              ->orWhere('parent_email', 'like', "%{$term}%")
              ->orWhere('parent_phone', 'like', "%{$term}%")
              ->orWhere('student_first_name', 'like', "%{$term}%")
              ->orWhere('student_last_name', 'like', "%{$term}%");
        });
    }

    // ============================================================
    // HELPERS
    // ============================================================

    public static function generateReference(): string
    {
        $year = now()->year;
        $prefix = "GWISS-{$year}-";

        $last = static::withTrashed()
            ->where('reference', 'like', "{$prefix}%")
            ->orderByDesc('id')
            ->value('reference');

        $next = $last
            ? ((int) substr($last, strlen($prefix))) + 1
            : 1;

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    public function isEditable(): bool
    {
        return in_array($this->status, ['draft'], true);
    }

    public function isAwaitingExam(): bool
    {
        return $this->status === 'submitted' && ! $this->entrance_exam_id;
    }

    public function hasAllDocuments(): bool
    {
        return $this->doc_birth_cert_path
            && $this->doc_results_path
            && $this->doc_passport_path;
    }

    public function isFeePaid(): bool
    {
        return $this->fee_status === 'paid';
    }

    public function documentUrl(string $type): ?string
    {
        $path = match ($type) {
            'birth_cert' => $this->doc_birth_cert_path,
            'results' => $this->doc_results_path,
            'passport' => $this->doc_passport_path,
            'extra' => $this->doc_extra_path,
            default => null,
        };

        if (! $path) {
            return null;
        }

        return Storage::disk('private')->temporaryUrl($path, now()->addMinutes(10));
    }

    public function advanceTo(string $status): bool
    {
        $allowed = [
            'submitted' => ['under_review'],
            'under_review' => ['exam_scheduled', 'rejected'],
            'exam_scheduled' => ['exam_completed'],
            'exam_completed' => ['offered', 'rejected'],
            'offered' => ['accepted', 'rejected'],
            'accepted' => ['enrolled'],
        ];

        if (! in_array($status, $allowed[$this->status] ?? [], true)) {
            return false;
        }

        $this->status = $status;

        if ($status === 'offered') {
            $this->offer_sent_at = now();
        }
        if ($status === 'accepted') {
            $this->offer_accepted_at = now();
        }

        return $this->save();
    }
}