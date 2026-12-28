<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Transaction;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ExpirePendingTransactions extends Command
{
    protected $signature = 'transactions:expire-pending
                            {--hours=24 : Batas waktu jam kedaluwarsa transaksi pending tanpa bukti bayar}
                            {--dry-run : Simulasi tanpa mengubah database}';

    protected $description = 'Ubah transaksi pending yang belum dibayar melewati 24 jam menjadi expired dan kembalikan kuota kelas';

    public function handle(): int
    {
        $hours = max(1, (int) $this->option('hours'));
        $dryRun = (bool) $this->option('dry-run');
        $cutoff = now()->subHours($hours);

        $candidates = Transaction::query()
            ->where('status', 'pending')
            ->whereNull('proof_image')
            ->whereNull('paid_at')
            ->where(function ($query) use ($cutoff) {
                $query->where(function ($sub) {
                    $sub->whereNotNull('payment_expires_at')
                        ->where('payment_expires_at', '<=', now());
                })->orWhere('created_at', '<=', $cutoff);
            })
            ->orderBy('id')
            ->get();

        if ($candidates->isEmpty()) {
            $this->info('Tidak ada transaksi pending yang melewati batas ' . $hours . ' jam.');
            return self::SUCCESS;
        }

        if ($dryRun) {
            $this->warn("[DRY-RUN] Ditemukan {$candidates->count()} transaksi yang memenuhi syarat kedaluwarsa:");
            foreach ($candidates as $tx) {
                $this->line("- #TX-{$tx->id} | {$tx->name} ({$tx->email}) | Dibuat: {$tx->created_at}");
            }
            return self::SUCCESS;
        }

        $expiredCount = 0;

        foreach ($candidates as $candidate) {
            $processed = DB::transaction(function () use ($candidate) {
                $tx = Transaction::whereKey($candidate->id)->lockForUpdate()->first();

                // Pastikan status masih pending & belum ada bukti/pembayaran saat dikunci
                if (! $tx || $tx->status !== 'pending' || ! empty($tx->proof_image) || ! empty($tx->paid_at)) {
                    return false;
                }

                $course = Course::whereKey($tx->course_id)->lockForUpdate()->first();

                $tx->update(['status' => 'expired']);

                if ($course) {
                    $course->increment('remaining_quota');
                }

                Log::info('Transaksi pending kedaluwarsa otomatis (F-13)', [
                    'transaction_id' => $tx->id,
                    'course_id' => $tx->course_id,
                    'email' => $tx->email,
                    'restored_quota' => $course ? 1 : 0,
                ]);

                return true;
            });

            if ($processed) {
                $expiredCount++;
            }
        }

        $this->info("Selesai: {$expiredCount} transaksi diubah ke status expired dan kuota kelas berhasil dikembalikan.");

        return self::SUCCESS;
    }
}
