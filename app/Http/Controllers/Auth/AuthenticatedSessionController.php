<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {   
    $request->authenticate();

    $request->session()->regenerate();

    $user = auth()->user();

    // 1. Jika pengguna adalah ADMIN -> LANGSUNG paksa ke Dashboard Admin
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // 2. Jika PESERTA belum diaktifkan Admin -> Logout & beri pesan error
    if (!$user->is_active) {
        auth()->guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->withErrors([
            'email' => 'Akun Anda belum diaktifkan oleh Admin. Silakan tunggu proses verifikasi pembayaran.',
        ]);
    }

    // 3. Jika PESERTA AKTIF -> Arahkan ke Katalog Kelas / Dashboard Peserta
    return redirect()->route('courses.index');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
