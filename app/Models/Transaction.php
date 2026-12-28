<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'whatsapp_number',
        'course_id',
        'payment_method',
        'proof_image',
        'status',
        'payment_reference',
        'payment_gateway',
        'payment_amount',
        'qr_string',
        'qr_url',
        'payment_expires_at',
        'paid_at',
    ];

    protected $casts = [
        'payment_amount' => 'integer',
        'payment_expires_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}