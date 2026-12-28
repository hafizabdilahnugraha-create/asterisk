<?php

use App\Http\Controllers\Api\PaymentController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('/courses', [PaymentController::class, 'courses'])->name('api.courses');
    Route::post('/payments/qris', [PaymentController::class, 'createQris'])->name('api.payments.qris');
    Route::get('/payments/{orderId}/status', [PaymentController::class, 'status'])->name('api.payments.status');
    Route::post('/webhooks/payment', [PaymentController::class, 'webhook'])->name('api.webhooks.payment');
});