<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CbtExam extends Model
{
    protected $guarded = [];

    public function questions()
    {
        return $this->hasMany(CbtQuestion::class);
    }

    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }

    /** Sibling rows for the same grouped exam (JAMB has 4). */
    public function siblings()
    {
        if (! $this->group_code) {
            return collect([$this]);
        }

        return static::where('staff_id', $this->staff_id)
            ->where('group_code', $this->group_code)
            ->orderBy('id')
            ->get();
    }

    public function isJamb(): bool
    {
        return $this->exam_type === 'JAMB';
    }

    public function expectedSubjectCount(): int
    {
        return $this->isJamb() ? 4 : 1;
    }

    public static function newGroupCode(): string
    {
        return 'CBT-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(6));
    }
}