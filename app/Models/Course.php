<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'remaining_quota',
        'wa_group_link',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'remaining_quota' => 'integer',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function questionBanks()
    {
        return $this->hasMany(QuestionBank::class);
    }

    public function hasAvailableQuota(): bool
    {
    return (int) $this->remaining_quota > 0;
    }
}