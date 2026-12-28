<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Transaction;

class GroupInviteMail extends Mailable
{
    use Queueable, SerializesModels;

    public $transaction;
    public $waGroupLink;

    public function __construct(Transaction $transaction, $waGroupLink)
    {
        $this->transaction = $transaction;
        $this->waGroupLink = $waGroupLink;
    }

    public function build()
    {
        return $this->subject('Selamat! Akses Grup WhatsApp ' . $this->transaction->course->title)
                    ->markdown('emails.group_invite');
    }
}