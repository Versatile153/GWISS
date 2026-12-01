<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id', 'admission_number', 'first_name', 'last_name', 'other_name',
        'date_of_birth', 'gender', 'class_level', 'stream', 'house', 'boarding_status',
        'previous_school', 'photo', 'guardian_name', 'guardian_phone', 'guardian_email',
        'address', 'blood_group', 'genotype', 'medical_notes', 'enrolled_at',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'enrolled_at'   => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parents()
    {
        return $this->belongsToMany(ParentModel::class, 'parent_student', 'student_id', 'parent_id');
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->other_name} {$this->last_name}");
    }

    /**
     * Public URL of the passport photo, or null if none.
     * Handles full URLs, "storage/..." paths and plain paths on the public disk.
     * Usage: $student->photo_url
     */
    public function getPhotoUrlAttribute(): ?string
    {
        $path = trim((string) $this->photo);

        if ($path === '') {
            return null;
        }

        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $path = ltrim($path, '/');

        return str_starts_with($path, 'storage/')
            ? asset($path)
            : asset('storage/' . $path);
    }

    /**
     * Two-letter initials used as a placeholder when there is no photo.
     * Usage: $student->initials
     */
    public function getInitialsAttribute(): string
    {
        return collect([$this->first_name, $this->last_name])
            ->filter()
            ->map(fn ($w) => mb_strtoupper(mb_substr(trim($w), 0, 1)))
            ->implode('') ?: '?';
    }
}