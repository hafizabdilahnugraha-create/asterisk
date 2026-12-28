<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Transaction;
use App\Services\PaymentGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentGatewayService $gateway)
    {
    }

    public function courses(): JsonResponse
    {
        $courses = Course::query()
            ->select(['id', 'title', 'description', 'price', 'remaining_quota', 'updated_at'])
            ->get()
            ->map(fn (Course $course) => [
                'id' => $course->id,
                'title' => $course->title,
                'description' => $course->description,
                'price' => (int) $course->price,
                'remaining_quota' => (int) $course->remaining_quota,
                'is_available' => $course->hasAvailableQuota(),
                'updated_at' => $course->updated_at?->toIso8601String(),
            ]);

        return response()->json(['data' => $courses]);
    }

    public function createQris(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'transaction_id' => 'required|integer|exists:transactions,id',
        ]);

        $transaction = Transaction::with('course')->findOrFail($validated['transaction_id']);

        if ($transaction->status !== 'pending') {
            return response()->json([
                'message' => 'Tagihan QRIS hanya dapat dibuat untuk transaksi berstatus pending.',
                'status' => $transaction->status,
            ], 409);
        }

        try {
            $updated = $this->gateway->createQrisCharge($transaction);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 502);
        }

        return response()->json([
            'order_id' => $updated->payment_reference,
            'gateway' => $updated->payment_gateway,
            'amount' => (int) $updated->payment_amount,
            'currency' => 'IDR',
            'status' => $updated->status,
            'qr_string' => $updated->qr_string,
            'qr_image_url' => $updated->qr_url,
            'expires_at' => $updated->payment_expires_at?->toIso8601String(),
        ], 201);
    }

    public function status(string $orderId): JsonResponse
    {
        $transaction = Transaction::where('payment_reference', $orderId)->firstOrFail();

        return response()->json([
            'order_id' => $transaction->payment_reference,
            'transaction_id' => $transaction->id,
            'status' => $transaction->status,
            'amount' => (int) $transaction->payment_amount,
            'paid_at' => $transaction->paid_at?->toIso8601String(),
            'expires_at' => $transaction->payment_expires_at?->toIso8601String(),
            'updated_at' => $transaction->updated_at?->toIso8601String(),
        ]);
    }

    public function webhook(Request $request): JsonResponse
    {
        if (! $this->gateway->verifyWebhookSignature($request)) {
            return response()->json(['message' => 'Signature webhook tidak valid.'], 401);
        }

        $result = $this->gateway->processWebhookPayload($request->all());

        return response()->json($result['body'], $result['http_code']);
    }
}