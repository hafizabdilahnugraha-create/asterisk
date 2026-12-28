<?php

namespace App\Services;

use App\Mail\GroupInviteMail;
use App\Models\Course;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class PaymentGatewayService
{
    public function createQrisCharge(Transaction $transaction): Transaction
    {
        $transaction->loadMissing('course');

        $driver = config('services.payment.driver', 'mock');
        $expectedGateway = $driver === 'midtrans' ? 'midtrans_qris' : 'mock_qris';

        // Jika masih punya QRIS aktif dari gateway yang sama & belum kedaluwarsa, pakai ulang
        if (
            $transaction->payment_reference
            && $transaction->payment_gateway === $expectedGateway
            && $transaction->qr_url
            && $transaction->payment_expires_at
            && $transaction->payment_expires_at->isFuture()
            && $transaction->status === 'pending'
        ) {
            return $transaction;
        }

        $amount = (int) ($transaction->course->price ?? 0);
        if ($amount <= 0) {
            throw new RuntimeException('Nominal harga kelas tidak valid untuk pembuatan QRIS.');
        }

        $orderId = 'AST-TX-' . $transaction->id . '-' . strtoupper(Str::random(6));
        $expiresAt = now()->addHours(24);

        if ($driver === 'midtrans') {
            $serverKey = (string) config('services.payment.midtrans.server_key');
            if ($serverKey === '') {
                throw new RuntimeException('MIDTRANS_SERVER_KEY belum diisi di file .env.');
            }

            $baseUrl = rtrim((string) config('services.payment.midtrans.base_url', 'https://api.sandbox.midtrans.com'), '/');
            if ($baseUrl === '') {
                $baseUrl = 'https://api.sandbox.midtrans.com';
            }

            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->asJson()
                ->timeout(15)
                ->post($baseUrl . '/v2/charge', [
                    'payment_type' => 'qris',
                    'transaction_details' => [
                        'order_id' => $orderId,
                        'gross_amount' => $amount,
                    ],
                    'customer_details' => [
                        'first_name' => $transaction->name,
                        'email' => $transaction->email,
                        'phone' => $transaction->whatsapp_number,
                    ],
                    'custom_expiry' => [
                        'expiry_duration' => 24,
                        'unit' => 'hour',
                    ],
                ]);

            if (! $response->successful()) {
                Log::error('Midtrans QRIS charge gagal', [
                    'transaction_id' => $transaction->id,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                throw new RuntimeException('Gagal membuat tagihan QRIS ke Midtrans Sandbox.');
            }

            $data = $response->json() ?? [];
            $midtransStatus = (string) ($data['status_code'] ?? '');
            $qrAction = collect($data['actions'] ?? [])->firstWhere('name', 'generate-qr-code');
            $qrUrl = is_array($qrAction) ? ($qrAction['url'] ?? null) : null;

            if (! in_array($midtransStatus, ['200', '201'], true) || ! $qrUrl) {
                Log::error('Respons QRIS Midtrans tidak valid', [
                    'transaction_id' => $transaction->id,
                    'body' => $data,
                ]);
                throw new RuntimeException($data['status_message'] ?? 'QRIS tidak dikembalikan oleh Midtrans.');
            }

            $qrString = $data['qr_string'] ?? ('MIDTRANS:' . $orderId);
            $gatewayName = 'midtrans_qris';
        } else {
            // Mode Mock Sandbox (tanpa perlu akun pihak ketiga)
            $qrString = sprintf(
                '00020101021226620014ID.ASTERISK.CPNS011893600999%s520482995303360540%d5802ID5915ASTERISK BIMBEL6010LHOKSEUMAWE6304MOCK',
                $orderId,
                $amount
            );
            $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=260x260&data=' . urlencode($qrString);
            $gatewayName = 'mock_qris';
        }

        $transaction->update([
            'payment_method' => 'qris',
            'payment_reference' => $orderId,
            'payment_gateway' => $gatewayName,
            'payment_amount' => $amount,
            'qr_string' => $qrString,
            'qr_url' => $qrUrl,
            'payment_expires_at' => $expiresAt,
        ]);

        return $transaction->fresh('course');
    }

    public function generateMockSignature(string $rawPayload): string
    {
        $secret = (string) config('services.payment.webhook_secret');

        return hash_hmac('sha256', $rawPayload, $secret);
    }

    public function verifyWebhookSignature(Request $request): bool
    {
        $driver = config('services.payment.driver', 'mock');

        if ($driver === 'midtrans') {
            $signatureKey = (string) (
                config('services.payment.midtrans.signature_key')
                ?: config('services.payment.midtrans.server_key')
            );
            $orderId = (string) $request->input('order_id', '');
            $statusCode = (string) $request->input('status_code', '');
            $grossAmount = (string) $request->input('gross_amount', '');
            $signature = (string) $request->input('signature_key', '');

            if (
                $signatureKey === ''
                || $orderId === ''
                || $statusCode === ''
                || $grossAmount === ''
                || $signature === ''
            ) {
                return false;
            }

            $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $signatureKey);

            return hash_equals($expected, $signature);
        }

        $provided = (string) $request->header('X-Callback-Signature', '');
        if ($provided === '') {
            return false;
        }

        $expected = $this->generateMockSignature($request->getContent());

        return hash_equals($expected, $provided);
    }

    public function processWebhookPayload(array $payload): array
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $gatewayStatus = strtolower((string) ($payload['transaction_status'] ?? ''));

        if ($orderId === '' || $gatewayStatus === '') {
            return ['http_code' => 422, 'body' => ['message' => 'order_id dan transaction_status wajib diisi.']];
        }

        $shouldSendEmail = false;
        $targetTransaction = null;

        $result = DB::transaction(function () use ($orderId, $gatewayStatus, &$shouldSendEmail, &$targetTransaction) {
            $transaction = Transaction::where('payment_reference', $orderId)->lockForUpdate()->first();
            if (! $transaction) {
                return ['http_code' => 404, 'body' => ['message' => 'Transaksi tidak ditemukan.']];
            }

            $previousStatus = $transaction->status;
            $lockedCourse = Course::whereKey($transaction->course_id)->lockForUpdate()->first();

            if (in_array($gatewayStatus, ['settlement', 'capture', 'paid'], true)) {
                // Idempotency: abaikan jika sudah lunas/approved agar tidak kirim email ganda
                if ($previousStatus === 'approved') {
                    return [
                        'http_code' => 200,
                        'body' => [
                            'message' => 'Already processed (idempotent).',
                            'order_id' => $orderId,
                            'status' => 'approved',
                        ],
                    ];
                }

                // Jika sebelumnya expired/rejected lalu dibayar, kurangi kuota lagi bila masih ada
                if (in_array($previousStatus, ['rejected', 'expired'], true) && $lockedCourse && $lockedCourse->remaining_quota > 0) {
                    $lockedCourse->decrement('remaining_quota');
                }

                $transaction->update([
                    'status' => 'approved',
                    'paid_at' => now(),
                ]);

                $shouldSendEmail = true;
                $targetTransaction = $transaction->fresh('course');

                return [
                    'http_code' => 200,
                    'body' => [
                        'message' => 'Pembayaran terkonfirmasi otomatis.',
                        'order_id' => $orderId,
                        'status' => 'approved',
                        'paid_at' => $targetTransaction->paid_at?->toIso8601String(),
                    ],
                ];
            }

            if (in_array($gatewayStatus, ['expire', 'cancel', 'deny'], true)) {
                $newStatus = $gatewayStatus === 'expire' ? 'expired' : 'rejected';

                // Kembalikan kuota +1 hanya jika sebelumnya masih pending
                if ($previousStatus === 'pending' && $lockedCourse) {
                    $lockedCourse->increment('remaining_quota');
                }

                if ($previousStatus !== 'approved') {
                    $transaction->update(['status' => $newStatus]);
                }

                return [
                    'http_code' => 200,
                    'body' => [
                        'message' => 'Status transaksi diperbarui.',
                        'order_id' => $orderId,
                        'status' => $transaction->fresh()->status,
                    ],
                ];
            }

            return [
                'http_code' => 200,
                'body' => [
                    'message' => 'Menunggu pembayaran.',
                    'order_id' => $orderId,
                    'status' => $previousStatus,
                ],
            ];
        });
        // Kirim email undangan grup WA di luar transaksi DB; gagal email tidak membuat webhook 500
        if ($shouldSendEmail && $targetTransaction) {
            try {
                $waLink = $targetTransaction->course->wa_group_link ?? 'https://chat.whatsapp.com/DefaultGroupLink';
                $apiKey = (string) config('services.brevo.key');

                if ($apiKey !== '') {
                    $htmlContent = (new GroupInviteMail($targetTransaction, $waLink))->render();
                    $fromAddress = (string) config('mail.from.address');
                    $fromName = (string) config('mail.from.name', 'Asterisk Bimbel CPNS');

                    $response = Http::withHeaders([
                        'api-key' => $apiKey,
                        'accept' => 'application/json',
                        'content-type' => 'application/json',
                    ])
                        ->timeout(15)
                        ->post('https://api.brevo.com/v3/smtp/email', [
                            'sender' => [
                                'name' => $fromName,
                                'email' => $fromAddress,
                            ],
                            'to' => [
                                [
                                    'email' => $targetTransaction->email,
                                    'name' => $targetTransaction->name,
                                ],
                            ],
                            'subject' => 'Undangan Grup WhatsApp - ' . ($targetTransaction->course->title ?? $targetTransaction->course->name ?? 'Asterisk Bimbel CPNS'),
                            'htmlContent' => $htmlContent,
                        ]);

                    if (! $response->successful()) {
                        Log::error('Webhook berhasil namun Brevo gagal kirim email', [
                            'transaction_id' => $targetTransaction->id,
                            'status' => $response->status(),
                            'body' => $response->body(),
                        ]);
                    }
                } else {
                    // Fallback lokal (Laragon) bila BREVO_API_KEY belum diisi
                    Mail::to($targetTransaction->email)->send(new GroupInviteMail($targetTransaction, $waLink));
                }
            } catch (Throwable $e) {
                Log::error('Webhook berhasil namun gagal kirim email undangan grup WA', [
                    'transaction_id' => $targetTransaction->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $result;
    }
}