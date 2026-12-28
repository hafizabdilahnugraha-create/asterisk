@component('mail::message')
# Halo, {{ $transaction->name }}!

Pembayaran Anda untuk **{{ $transaction->course->title }}** telah diverifikasi dan disetujui oleh tim Admin Asterisk Bimbel.

Silakan klik tombol di bawah ini untuk langsung bergabung ke Grup WhatsApp Eksklusif peserta:

@component('mail::button', ['url' => $transaction->course->wa_group_link, 'color' => 'success'])
Gabung Grup WhatsApp Bimbel
@endcomponent

Jika tombol di atas tidak dapat diklik, Anda dapat menyalin tautan berikut ke browser Anda:  
[{{ $transaction->course->wa_group_link }}]({{ $transaction->course->wa_group_link }})

Selamat belajar dan semoga sukses!

Salam hangat,<br>
**Tim Asterisk Bimbel CPNS**
@endcomponent