<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Setting; // <-- 1. Tambahkan ini
use App\Models\Transaction;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class GuestRegistrationController extends Controller
{
    // Step 1: Tampilkan Form Registrasi
    public function showForm(Course $course)
    {
        // <-- 2. Blokir akses halaman pendaftaran jika ditutup / tanggal habis
        if (! Setting::isRegistrationOpen()) {
            $endDate = Setting::registrationEndDateFormatted();
            $message = $endDate && Setting::isRegistrationExpired()
                ? "Pendaftaran sudah ditutup karena berakhir pada {$endDate}."
                : 'Mohon maaf, seluruh pendaftaran saat ini sedang ditutup.';

            return redirect()->route('courses.index')->with('error', $message);
        }

        return view('guest.register', compact('course'));
    }

    // Process Step 1: Simpan Pendaftaran & Kurangi Kuota
    public function store(Request $request, Course $course)
    {
        // <-- 3. Blokir pengiriman form jika pendaftaran ditutup / tanggal habis
        if (! Setting::isRegistrationOpen()) {
            $endDate = Setting::registrationEndDateFormatted();
            $message = $endDate && Setting::isRegistrationExpired()
                ? "Pendaftaran sudah ditutup karena berakhir pada {$endDate}."
                : 'Mohon maaf, seluruh pendaftaran saat ini sedang ditutup.';

            return redirect()->route('courses.index')->with('error', $message);
        }

        // 1. Validasi Input Form Pendaftaran
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email:rfc,dns', 'max:255', 'confirmed'],
            'whatsapp_number' => 'required|string|max:20',
            'payment_method' => 'required|in:qris,transfer',
        ]);

        // 2. Cek kuota, simpan transaksi, dan kurangi kuota secara atomik
        $transaction = DB::transaction(function () use ($request, $course) {
            $lockedCourse = Course::where('id', $course->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedCourse || $lockedCourse->remaining_quota <= 0) {
                return null;
            }

            $newTransaction = Transaction::create([
                'name' => $request->name,
                'email' => $request->email,
                'whatsapp_number' => $request->whatsapp_number,
                'course_id' => $lockedCourse->id,
                'payment_method' => $request->payment_method,
                'proof_image' => null,
                'status' => 'pending',
            ]);

            $lockedCourse->decrement('remaining_quota');

            return $newTransaction;
        });

        // Jika kuota habis saat proses pendaftaran
        if (! $transaction) {
            return back()->with('error', 'Mohon maaf, kuota untuk kelas ini sudah penuh!');
        }

        // 3. Lanjut ke Halaman Instruksi Pembayaran (Step 2)
        return redirect()->route('guest.payment', $transaction->id);
    }

    // Step 2: Tampilkan Halaman Instruksi Pembayaran & Generate QRIS bila dipilih
    public function showPayment(Transaction $transaction, PaymentGatewayService $paymentGateway)
    {
        $transaction->loadMissing('course');
        $qrisError = null;

        if ($transaction->payment_method === 'qris' && $transaction->status === 'pending') {
            try {
                $transaction = $paymentGateway->createQrisCharge($transaction);
            } catch (Throwable $e) {
                Log::error('Gagal membuat QRIS di halaman pembayaran', [
                    'transaction_id' => $transaction->id,
                    'error' => $e->getMessage(),
                ]);
                $qrisError = $e->getMessage();
            }
        }

        return view('guest.payment', compact('transaction', 'qrisError'));
    }

    // Process Step 2: Unggah Bukti Bayar (untuk metode transfer manual)
    public function uploadProof(Request $request, Transaction $transaction)
    {
        $request->validate([
            'proof_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $proofPath = $request->file('proof_image')->store('payment_proofs', 'public');
        $transaction->update(['proof_image' => $proofPath]);

        return redirect()->route('courses.index')->with(
            'success',
            'Bukti pembayaran berhasil terunggah! Undangan grup WhatsApp akan dikirimkan ke email (' . $transaction->email . ') setelah diverifikasi Admin.'
        );
    }
}