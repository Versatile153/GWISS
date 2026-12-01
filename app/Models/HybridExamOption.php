<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HybridExamOption extends Model
{
    protected $fillable = ['hybrid_exam_question_id','label','option_text','is_correct'];
    protected $casts = ['is_correct'=>'bool'];

    public function question(): BelongsTo { return $this->belongsTo(HybridExamQuestion::class, 'hybrid_exam_question_id'); }
}