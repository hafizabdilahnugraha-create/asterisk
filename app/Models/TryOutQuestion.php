<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TryOutQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'category',
        'question',
        'question_image',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'option_e',
        'correct_option',
        'score_a',
        'score_b',
        'score_c',
        'score_d',
        'score_e',
        'keyword',
        'explanation',
    ];

    public function getScoreForOption(?string $option): int
    {
        $option = strtoupper((string) $option);

        return match ($option) {
            'A' => (int) $this->score_a,
            'B' => (int) $this->score_b,
            'C' => (int) $this->score_c,
            'D' => (int) $this->score_d,
            'E' => (int) $this->score_e,
            default => 0,
        };
    }
}