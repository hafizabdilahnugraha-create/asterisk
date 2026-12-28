<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'description',
        'file_path',
        'original_filename',
        'external_url',
        'is_free',
        'download_count',
    ];

    protected $casts = [
        'is_free' => 'boolean',
    ];
}