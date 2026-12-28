<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionBank extends Model
{
    protected $table = 'question_banks';

    protected $fillable = [
        'course_id',
        'title',
        'category',
        'content_url',
    ];

    // Opsional: aktifkan jika Anda sudah punya model App\Models\Course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Opsional: aktifkan hanya jika tabel questions sudah diberi kolom question_bank_id
    public function questions()
    {
        return $this->hasMany(Question::class);
    }
}