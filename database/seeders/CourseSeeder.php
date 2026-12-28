<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        Course::create([
            'title' => 'Bimbel CPNS Reguler 2026',
            'description' => 'Akses semua materi TWK, TIU, TKP dasar, bank soal update, dan forum komunitas.',
            'price' => 50000,
            'remaining_quota' => 100, // Gunakan remaining_quota
            'wa_group_link' => 'https://chat.whatsapp.com/RegulerGroup123',
        ]);

        Course::create([
            'title' => 'Bimbel CPNS Premium 2026',
            'description' => 'Fasilitas lengkap + pendampingan mentor eksklusif, grup WA privat, dan 15 paket try out.',
            'price' => 100000,
            'remaining_quota' => 100,
            'wa_group_link' => 'https://chat.whatsapp.com/PremiumGroup456',
        ]);

        Course::create([
            'title' => 'Bimbel CPNS Privat Intensif',
            'description' => 'Bimbingan 1-on-1 intensif dengan tutor berpengalaman. Tempat sangat terbatas!',
            'price' => 250000,
            'remaining_quota' => 10,
            'wa_group_link' => 'https://chat.whatsapp.com/PrivatGroup789',
        ]);
    }
}