<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HybridExamQuestion extends Model
{
    protected $fillable = ['hybrid_exam_paper_id','type','prompt','marks','sort_order','practical_accept'];

    public function paper(): BelongsTo { return $this->belongsTo(HybridExamPaper::class, 'hybrid_exam_paper_id'); }
    public function options(): HasMany { return $this->hasMany(HybridExamOption::class); }
}