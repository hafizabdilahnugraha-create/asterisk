<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Transaction;
use App\Models\TryOutAttempt;
use App\Models\TryOutQuestion;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AsteriskCapstoneTest extends TestCase
{
    use DatabaseTransactions;

    private function getOrCreateAdmin(): User
    {
        return User::where('role', 'admin')->first() ?? User::create([
            'name' => 'Admin Penguji',
            'email' => 'admin.phpunit@asterisk.local',
            'password' => bcrypt('password123'),
            'role' => 'admin',
        ]);
    }

    /**
     * Skenario 1 (F-02 & F-04): Pendaftaran tanpa akun menyimpan transaksi dan mengurangi kuota 1.
     */
    public function test_guest_registration_creates_transaction_and_decrements_quota(): void
    {
        $course = Course::firstOrFail();
        $course->update(['remaining_quota' => 5]);

        $response = $this->post(route('guest.register.store', $course), [
            'name' => 'Peserta Uji Kuota',
            'email' => 'uji.kuota@test.com',
            'whatsapp_number' => '081234567890',
            'payment_method' => 'qris',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('transactions', [
            'course_id' => $course->id,
            'email' => 'uji.kuota@test.com',
            'status' => 'pending',
        ]);

        $this->assertSame(4, (int) $course->fresh()->remaining_quota);
    }

    /**
     * Skenario 2 (F-03 & NF-07): Pendaftaran ditolak saat kuota 0 dan kuota tidak pernah negatif.
     */
    public function test_guest_registration_is_rejected_when_quota_is_zero(): void
    {
        $course = Course::firstOrFail();
        $course->update(['remaining_quota' => 0]);

        $response = $this->post(route('guest.register.store', $course), [
            'name' => 'Peserta Kuota Habis',
            'email' => 'kuota.habis@test.com',
            'whatsapp_number' => '081299998888',
            'payment_method' => 'qris',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('transactions', [
            'email' => 'kuota.habis@test.com',
        ]);
        $this->assertSame(0, (int) $course->fresh()->remaining_quota);
    }

    /**
     * Skenario 3 (NF-03, F-07, F-08): Proteksi rute admin, blokir Approve tanpa bukti, dan Reject mengembalikan kuota.
     */
    public function test_admin_security_blocks_unauthenticated_and_reject_restores_quota(): void
    {
        // Tamu tanpa login wajib dialihkan ke halaman login
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $admin = $this->getOrCreateAdmin();
        $course = Course::firstOrFail();
        $course->update(['remaining_quota' => 5]);

        $tx = Transaction::create([
            'course_id' => $course->id,
            'name' => 'Peserta Tanpa Bukti',
            'email' => 'tanpa.bukti@test.com',
            'whatsapp_number' => '081200001111',
            'payment_method' => 'qris',
            'proof_image' => null,
            'status' => 'pending',
        ]);

        // Approve tanpa bukti transfer harus ditolak (status tetap pending)
        $this->actingAs($admin)
            ->patch(route('admin.transactions.update', $tx), ['status' => 'approved'])
            ->assertRedirect();

        $this->assertSame('pending', $tx->fresh()->status);

        // Reject mengubah status jadi rejected dan mengembalikan kuota (+1)
        $this->actingAs($admin)
            ->patch(route('admin.transactions.update', $tx), ['status' => 'rejected'])
            ->assertRedirect();

        $this->assertSame('rejected', $tx->fresh()->status);
        $this->assertSame(6, (int) $course->fresh()->remaining_quota);
    }

    /**
     * Skenario 4 (F-08 & F-09): Admin Approve transaksi berbukti mengubah status dan mengirim email grup WA.
     */
    public function test_admin_approve_with_proof_sends_whatsapp_invite_email(): void
    {
        Mail::fake();

        $admin = $this->getOrCreateAdmin();
        $course = Course::firstOrFail();

        $tx = Transaction::create([
            'course_id' => $course->id,
            'name' => 'Peserta Lunas',
            'email' => 'peserta.lunas@test.com',
            'whatsapp_number' => '081233334444',
            'payment_method' => 'qris',
            'proof_image' => 'payment_proofs/bukti-valid-test.jpg',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.transactions.update', $tx), ['status' => 'approved'])
            ->assertRedirect();

        $this->assertSame('approved', $tx->fresh()->status);
        Mail::assertSentCount(1);
    }

    /**
     * Skenario 5 (F-10 & F-11): Kontrol akses Try Out CAT dan perhitungan skor otomatis.
     */
    public function test_tryout_cat_access_control_and_automatic_scoring(): void
    {
        // Email yang belum Approved harus ditolak
        $this->post(route('tryout.start'), [
            'mode' => 'TWK',
            'email' => 'belum.terdaftar@test.com',
        ])->assertSessionHas('error');

        $course = Course::firstOrFail();
        $tx = Transaction::create([
            'course_id' => $course->id,
            'name' => 'Peserta CAT',
            'email' => 'peserta.cat@test.com',
            'whatsapp_number' => '081255556666',
            'payment_method' => 'qris',
            'proof_image' => 'payment_proofs/bukti-cat.jpg',
            'status' => 'approved',
        ]);

        // Pastikan minimal ada 1 soal TWK
        $question = TryOutQuestion::where('category', 'TWK')->first() ?? TryOutQuestion::create([
            'category' => 'TWK',
            'question' => 'Dasar negara Republik Indonesia adalah...',
            'option_a' => 'Pancasila',
            'option_b' => 'UUD 1945',
            'option_c' => 'Bhinneka Tunggal Ika',
            'option_d' => 'NKRI',
            'option_e' => 'Sumpah Pemuda',
            'correct_option' => 'A',
            'score_a' => 5,
            'score_b' => 0,
            'score_c' => 0,
            'score_d' => 0,
            'score_e' => 0,
            'explanation' => 'Pancasila adalah dasar negara Indonesia.',
        ]);

        // Mulai ujian
        $startResponse = $this->post(route('tryout.start'), [
            'mode' => 'TWK',
            'email' => $tx->email,
        ]);
        $startResponse->assertOk();

        $activeIds = session('tryout_active.question_ids');
        $this->assertNotEmpty($activeIds);

        // Kumpulkan jawaban benar untuk semua soal sesi ini
        $answers = [];
        foreach (TryOutQuestion::whereIn('id', $activeIds)->get() as $q) {
            $answers[$q->id] = $q->correct_option ?: 'A';
        }

        $submitResponse = $this->post(route('tryout.submit'), [
            'answers' => $answers,
        ]);
        $submitResponse->assertRedirect();

        $attempt = TryOutAttempt::where('participant_email', $tx->email)->latest()->first();
        $this->assertNotNull($attempt);
        $this->assertGreaterThan(0, $attempt->total_score);

        // Halaman hasil & grafik dapat dibuka
        $this->get(route('tryout.result', $attempt->id))->assertOk();
    }

    /**
     * Skenario 6 (F-13): Pembersihan otomatis transaksi pending > 24 jam mengembalikan kuota.
     */
    public function test_expire_pending_transactions_command_restores_quota(): void
    {
        $course = Course::firstOrFail();
        $course->update(['remaining_quota' => 5]);

        $expiredTx = Transaction::create([
            'course_id' => $course->id,
            'name' => 'Pending 25 Jam',
            'email' => 'pending25@test.com',
            'whatsapp_number' => '081277778888',
            'payment_method' => 'qris',
            'status' => 'pending',
        ]);
        DB::table('transactions')
            ->where('id', $expiredTx->id)
            ->update(['created_at' => now()->subHours(25)]);

        $recentTx = Transaction::create([
            'course_id' => $course->id,
            'name' => 'Pending 2 Jam',
            'email' => 'pending2@test.com',
            'whatsapp_number' => '081277779999',
            'payment_method' => 'qris',
            'status' => 'pending',
        ]);
        DB::table('transactions')
            ->where('id', $recentTx->id)
            ->update(['created_at' => now()->subHours(2)]);

        $this->artisan('transactions:expire-pending')->assertExitCode(0);

        $this->assertSame('expired', $expiredTx->fresh()->status);
        $this->assertSame('pending', $recentTx->fresh()->status);
        $this->assertSame(6, (int) $course->fresh()->remaining_quota);
    }
}