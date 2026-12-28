<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\GuestRegistrationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\TiuController;
use App\Http\Controllers\TkpController;
use App\Http\Controllers\TwkController;
use App\Http\Controllers\MateriController;


// 1. Landing Page / Katalog Kelas
Route::get('/', [CourseController::class, 'index'])->name('courses.index');

// 2. Form Pendaftaran Publik (Guest / Tanpa Login)
Route::get('/register-class/{course}', [GuestRegistrationController::class, 'showForm'])->name('guest.register');
Route::post('/register-class/{course}', [GuestRegistrationController::class, 'store'])->name('guest.register.store');

// Alias transaksi store jika dipanggil oleh form lain (mencegah RouteNotFoundException)
Route::post('/courses/{course}/checkout', [GuestRegistrationController::class, 'store'])->name('transactions.store');

// 3. Area Peserta (Memerlukan Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('courses.index');
    })->name('dashboard');

    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');
});

// 4. Area Admin (Memerlukan Login + Middleware Admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/courses', [AdminDashboardController::class, 'courses'])->name('courses.index');
    Route::patch('/transactions/{transaction}', [AdminDashboardController::class, 'updateStatus'])->name('transactions.update');
    Route::delete('/transactions/{transaction}', [AdminDashboardController::class, 'destroy'])->name('transactions.destroy');
    Route::patch('/courses/{course}/reset-quota', [AdminDashboardController::class, 'resetCourseQuota'])->name('courses.reset-quota');
    Route::patch('/settings/registration', [AdminDashboardController::class, 'updateRegistrationSettings'])->name('settings.registration.update');
});

require __DIR__.'/auth.php';

Route::get('/payment/{transaction}', [GuestRegistrationController::class, 'showPayment'])->name('guest.payment');
Route::post('/payment/{transaction}/proof', [GuestRegistrationController::class, 'uploadProof'])->name('guest.payment.proof');

Route::get('/latihan-twk', [TwkController::class, 'index'])->name('twk.index');
Route::post('/latihan-twk', [TwkController::class, 'submit'])->name('twk.submit');

Route::get('/latihan-tiu', [TiuController::class, 'index'])->name('tiu.index');
Route::post('/latihan-tiu', [TiuController::class, 'submit'])->name('tiu.submit');

Route::get('/latihan-tkp', [TkpController::class, 'index'])->name('tkp.index');
Route::post('/latihan-tkp', [TkpController::class, 'submit'])->name('tkp.submit');

Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');