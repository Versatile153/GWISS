<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HybridExamAnswer extends Model
{
    protected $fillable = [
        'hybrid_exam_attempt_id','hybrid_exam_question_id','selected_option_id',
        'theory_answer','practical_file_path','is_flagged','awarded_marks','grader_note',
    ];
    protected $casts = ['is_flagged'=>'bool'];

    public function attempt():  BelongsTo { return $this->belongsTo(HybridExamAttempt::class, 'hybrid_exam_attempt_id'); }
    public function question(): BelongsTo { return $this->belongsTo(HybridExamQuestion::class, 'hybrid_exam_question_id'); }
}