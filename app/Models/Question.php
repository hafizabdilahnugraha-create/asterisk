<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'number',
        'category',
        'sub_category',
        'question_text',
        'question_image',
        'options',
        'scores',
        'correct_answer',
        'explanation',
    ];

    protected $casts = [
        'options' => 'array',
        'scores' => 'array',
    ];
}