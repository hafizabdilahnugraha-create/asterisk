<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TryOutAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'participant_name',
        'participant_email',
        'mode',
        'score_twk',
        'score_tiu',
        'score_tkp',
        'total_score',
        'is_passed',
        'answers',
        'duration_seconds',
        'completed_at',
    ];

    protected $casts = [
        'answers' => 'array',
        'is_passed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}