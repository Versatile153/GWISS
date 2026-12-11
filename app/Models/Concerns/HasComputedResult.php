<?php

namespace App\Models\Concerns;

use App\Models\ResultSheet;
use App\Support\ResultGrading;
use Illuminate\Support\Facades\DB;

/**
 * Add to App\Models\ResultEntry:   use \App\Models\Concerns\HasComputedResult;
 *
 * Then, anywhere:   $entry->grade    "A1" ... "F9"
 *                   $entry->remark   "Distinction", "Very Good", "Good", "Credit", "Pass", "Poor Pass", "Fail"
 *                   $entry->position 3          (rank in this subject, this class, term and session)
 *                   $entry->position_label "3rd"
 * ($entry->total is already worked out and stored by the importer.)
 */
trait HasComputedResult
{
    /** [class|term|session|subject => totals, highest first], filled once per request */
    protected static array $positionCache = [];

    public function getGradeAttribute($value = null): ?string
    {
        return ResultGrading::grade($this->total);
    }

    public function getRemarkAttribute($value = null): ?string
    {
        return ResultGrading::remark($this->total);
    }

    public function getPositionAttribute($value = null): ?int
    {
        if ($this->total === null || $this->total === '') {
            return null;
        }

        $sheet = ResultSheet::find($this->result_sheet_id);
        if (! $sheet) {
            return null;
        }

        $key = implode('|', [$sheet->school_class_id, $sheet->term, $sheet->session, $this->subject]);

        if (! isset(static::$positionCache[$key])) {
            static::$positionCache[$key] = DB::table($this->getTable() . ' as e')
                ->join((new ResultSheet)->getTable() . ' as s', 's.id', '=', 'e.result_sheet_id')
                ->where('s.school_class_id', $sheet->school_class_id)
                ->where('s.term', $sheet->term)
                ->where('s.session', $sheet->session)
                ->where('e.subject', $this->subject)
                ->whereNotNull('e.total')
                ->orderByDesc('e.total')
                ->pluck('e.total')
                ->map(fn ($t) => (float) $t)
                ->all();
        }

        // Equal totals share a position (two students on 80 are both 1st, the next is 3rd).
        $higher = count(array_filter(static::$positionCache[$key], fn ($t) => $t > (float) $this->total));

        return $higher + 1;
    }

    public function getPositionLabelAttribute(): ?string
    {
        return ResultGrading::ordinal($this->position);
    }

    public static function flushPositionCache(): void
    {
        static::$positionCache = [];
    }
}