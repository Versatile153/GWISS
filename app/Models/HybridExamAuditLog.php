<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HybridExamAuditLog extends Model
{
    protected $fillable = ['hybrid_exam_attempt_id','event','meta','ip_address'];
    protected $casts = ['meta'=>'array'];

    public function attempt(): BelongsTo { return $this->belongsTo(HybridExamAttempt::class, 'hybrid_exam_attempt_id'); }
}