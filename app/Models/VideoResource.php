<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class VideoResource extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'approved_by',
        'title', 'slug', 'description', 'category', 'level', 'subject', 'duration',
        'source_type', 'youtube_id', 'file_path', 'thumbnail_path', 'original_url',
        'status', 'rejection_reason', 'is_featured',
        'views', 'likes', 'approved_at', 'published_at',
    ];

    protected $casts = [
        'is_featured'  => 'boolean',
        'approved_at'  => 'datetime',
        'published_at' => 'datetime',
    ];

    /* ---------------- Relationships ---------------- */
    public function uploader()  { return $this->belongsTo(User::class, 'user_id'); }
    public function approver()  { return $this->belongsTo(User::class, 'approved_by'); }

    /* ---------------- Accessors ---------------- */
    public function getYoutubeUrlAttribute(): ?string
    {
        return $this->youtube_id ? 'https://www.youtube.com/watch?v=' . $this->youtube_id : null;
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return $this->youtube_id
            ? 'https://www.youtube.com/embed/' . $this->youtube_id . '?rel=0&modestbranding=1&playsinline=1'
            : null;
    }

    public function getThumbnailUrlAttribute(): string
    {
        if ($this->thumbnail_path) return asset('storage/' . $this->thumbnail_path);
        if ($this->youtube_id)     return "https://img.youtube.com/vi/{$this->youtube_id}/hqdefault.jpg";
        return asset('images/video-placeholder.png');
    }

    public function getStreamUrlAttribute(): ?string
    {
        if (in_array($this->source_type, ['file', 'webcam']) && $this->file_path) {
            return asset('storage/' . $this->file_path);
        }
        return $this->embed_url;
    }

    public function getRouteKeyName(): string { return 'slug'; }

    /* ---------------- Scopes ---------------- */
    public function scopeApproved($q)
    {
        return $q->where('status', 'approved')->whereNotNull('published_at');
    }

    public function scopePending($q) { return $q->where('status', 'pending'); }
    public function scopeFeatured($q) { return $q->where('is_featured', true); }

    /* ---------------- Helpers ---------------- */
    public static function extractYouTubeId(string $url): ?string
    {
        // Handles: youtu.be/ID, watch?v=ID, embed/ID, shorts/ID
        $patterns = [
            '/youtu\.be\/([A-Za-z0-9_-]{11})/',
            '/v=([A-Za-z0-9_-]{11})/',
            '/embed\/([A-Za-z0-9_-]{11})/',
            '/shorts\/([A-Za-z0-9_-]{11})/',
        ];
        foreach ($patterns as $p) {
            if (preg_match($p, $url, $m)) return $m[1];
        }
        return null;
    }

    public static function generateSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;
        while (static::where('slug', $slug)
            ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-" . (++$i);
        }
        return $slug;
    }

    public function markApproved(?int $adminId): void
    {
        $this->update([
            'status'       => 'approved',
            'approved_by'  => $adminId,
            'approved_at'  => now(),
            'published_at' => now(),
            'rejection_reason' => null,
        ]);
    }

    public function markRejected(string $reason, ?int $adminId): void
    {
        $this->update([
            'status'           => 'rejected',
            'approved_by'      => $adminId,
            'approved_at'      => now(),
            'rejection_reason' => $reason,
        ]);
    }
}