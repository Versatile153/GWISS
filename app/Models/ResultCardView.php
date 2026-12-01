<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResultCardView extends Model
{
    public $timestamps = false;

    protected $fillable = ['result_card_id', 'ip', 'user_agent', 'viewed_at'];

    protected $casts = ['viewed_at' => 'datetime'];

    public function card() { return $this->belongsTo(ResultCard::class, 'result_card_id'); }
}