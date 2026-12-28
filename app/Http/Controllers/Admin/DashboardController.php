<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\GroupInviteMail;
use App\Models\Course;
use App\Models\Setting;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('course')->latest()->get();

        return view('admin.dashboard', compact('transactions'));
    }

    // [1. BAGIAN YANG DIUBAH]
    public function courses()
    {
        $courses = Course::orderBy('id')->get();
        $registrationSettings = [
            'is_open' => Setting::get('registration_is_open', '1') === '1',
            'end_date' => Setting::get('registration_end_date'),
            'end_date_formatted' => Setting::registrationEndDateFormatted(),
            'is_expired' => Setting::isRegistrationExpired(),
            'effective_open' => Setting::isRegistrationOpen(),
        ];

        return view('admin.courses', compact('courses', 'registrationSettings'));
    }

    public function updateStatus(Request $request, Transaction $transaction)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $newStatus = $request->status;

        $result = DB::transaction(function () use ($transaction, $newStatus) {
            $lockedTransaction = Transaction::whereKey($transaction->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedTransaction) {
                return 'not_found';
            }

            $oldStatus = $lockedTransaction->status;

            if ($oldStatus === $newStatus) {
                return 'unchanged';
            }

            $course = Course::whereKey($lockedTransaction->course_id)
                ->lockForUpdate()
                ->first();

            $restoredQuota = false;

            // Kembalikan kuota +1 hanya dari pending/approved.
            // Status expired sudah dikembalikan oleh command transactions:expire-pending.
            if ($newStatus === 'rejected' && in_array($oldStatus, ['pending', 'approved'], true)) {
                if ($course) {
                    $course->increment('remaining_quota');
                    $restoredQuota = true;
                }
            }

            // Kurangi kuota -1 jika diaktifkan kembali dari rejected/expired ke approved.
            if ($newStatus === 'approved' && in_array($oldStatus, ['rejected', 'expired'], true)) {
                if (! $course || $course->remaining_quota <= 0) {
                    return 'no_quota';
                }
                $course->decrement('remaining_quota');
            }

            $lockedTransaction->update([
                'status' => $newStatus,
            ]);

            return $restoredQuota ? 'updated_restored' : 'updated';
        });

        if ($result === 'not_found') {
            return back()->with('error', 'Data transaksi tidak ditemukan.');
        }

        if ($result === 'unchanged') {
            return back()->with('info', 'Status transaksi sudah ' . $newStatus . '.');
        }

        if ($result === 'no_quota') {
            return back()->with('error', 'Gagal menyetujui transaksi karena kuota kelas ini sudah penuh.');
        }

        $transaction->refresh();

        if ($newStatus === 'approved') {
            $waLink = $transaction->course?->wa_group_link ?? 'https://chat.whatsapp.com/DefaultGroupLink';
            $courseTitle = $transaction->course?->title ?? 'Kelas';

            Mail::to($transaction->email)->send(new GroupInviteMail($transaction, $waLink));

            return back()->with('success', "Transaksi disetujui! Link Grup WA ({$courseTitle}) berhasil dikirim ke {$transaction->email}");
        }

        $message = $result === 'updated_restored'
            ? 'Transaksi ditolak dan kuota kelas berhasil dikembalikan (+1).'
            : 'Transaksi ditolak (kuota sudah dikembalikan sebelumnya).';

        return back()->with('success', $message);
    }

    public function destroy(Transaction $transaction)
    {
        if ($transaction->status === 'approved') {
            return back()->with('error', 'Transaksi yang sudah lunas (APPROVED) tidak dapat dihapus.');
        }

        $proofImage = null;
        $restoredQuota = false;

        $result = DB::transaction(function () use ($transaction, &$proofImage, &$restoredQuota) {
            $tx = Transaction::whereKey($transaction->id)
                ->lockForUpdate()
                ->first();

            if (! $tx) {
                return 'not_found';
            }

            if ($tx->status === 'approved') {
                return 'approved';
            }

            $proofImage = $tx->proof_image;

            // Kembalikan kuota +1 hanya jika status masih pending.
            // Status rejected & expired sudah dikembalikan sebelumnya.
            if ($tx->status === 'pending') {
                $course = Course::whereKey($tx->course_id)
                    ->lockForUpdate()
                    ->first();

                if ($course) {
                    $course->increment('remaining_quota');
                    $restoredQuota = true;
                }
            }

            $tx->delete();

            return 'deleted';
        });

        if ($result === 'not_found') {
            return back()->with('error', 'Data transaksi tidak ditemukan atau sudah dihapus.');
        }

        if ($result === 'approved') {
            return back()->with('error', 'Transaksi yang sudah lunas (APPROVED) tidak dapat dihapus.');
        }

        if ($proofImage && Storage::disk('public')->exists($proofImage)) {
            Storage::disk('public')->delete($proofImage);
        }

        $message = $restoredQuota
            ? 'Data transaksi berhasil dihapus dan kuota kelas dikembalikan (+1).'
            : 'Data transaksi berhasil dihapus.';

        return back()->with('success', $message);
    }

    public function resetCourseQuota(Request $request, Course $course)
    {
        $validated = $request->validate([
            'remaining_quota' => ['required', 'integer', 'min:0', 'max:10000'],
            'wa_group_link' => ['nullable', 'url', 'max:255'],
        ]);

        $data = [
            'remaining_quota' => $validated['remaining_quota'],
        ];

        // Link WA hanya diperbarui jika kolomnya diisi agar tidak terhapus tidak sengaja.
        if ($request->filled('wa_group_link')) {
            $data['wa_group_link'] = $validated['wa_group_link'];
        }

        $course->update($data);

        return back()->with('success', "Kuota kelas \"{$course->title}\" berhasil diperbarui menjadi {$validated['remaining_quota']}.");
    }

    // [2. METHOD BARU YANG DITAMBAHKAN]
    public function updateRegistrationSettings(Request $request)
    {
        $validated = $request->validate([
            'registration_is_open' => ['required', 'boolean'],
            'registration_end_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $isOpen = (bool) $validated['registration_is_open'];
        $endDate = $validated['registration_end_date'] ?? null;

        Setting::set('registration_is_open', $isOpen ? '1' : '0');
        Setting::set('registration_end_date', $endDate ?: null);

        if (! $isOpen) {
            $message = 'Seluruh menu pendaftaran telah ditutup.';
        } elseif (Setting::isRegistrationExpired()) {
            $message = 'Pengaturan disimpan, tetapi tanggal berakhir sudah lewat sehingga pendaftaran otomatis tetap tertutup sampai tanggal diubah atau dikosongkan.';
        } else {
            $message = 'Pengaturan pendaftaran disimpan (Status: Dibuka).';
        }

        return back()->with('success', $message);
    }
}