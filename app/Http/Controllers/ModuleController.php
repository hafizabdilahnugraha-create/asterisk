<?php

namespace App\Http\Controllers;

use App\Models\StudyModule;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ModuleController extends Controller
{
    public function index(Request $request)
    {
        $category = strtoupper((string) $request->query('category', ''));
        if (! in_array($category, ['SKD', 'TWK', 'TIU', 'TKP'], true)) {
            $category = null;
        }

        $modules = StudyModule::query()
            ->when($category, fn ($q) => $q->where('category', $category))
            ->latest()
            ->get();

        $verifiedEmail = session('verified_member_email') ?? session('tryout_last_email');
        $hasPremiumAccess = $this->hasAccess($verifiedEmail);

        return view('modules.index', compact('modules', 'category', 'verifiedEmail', 'hasPremiumAccess'));
    }

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
        ]);

        $approved = Transaction::where('email', $validated['email'])
            ->where('status', 'approved')
            ->exists();

        if (! $approved) {
            return back()
                ->withInput()
                ->with('error', 'Email tersebut belum berstatus Approved. Selesaikan pembayaran dan verifikasi Admin untuk membuka seluruh modul PDF.');
        }

        session(['verified_member_email' => $validated['email']]);

        return redirect()
            ->route('modules.index')
            ->with('success', 'Akses peserta terverifikasi! Seluruh modul PDF kini dapat diunduh.');
    }

    public function download(StudyModule $module)
    {
        $verifiedEmail = session('verified_member_email') ?? session('tryout_last_email');

        if (! $module->is_free && ! $this->hasAccess($verifiedEmail)) {
            return redirect()
                ->route('modules.index')
                ->with('error', 'Modul ini khusus peserta terdaftar (Approved). Masukkan email pendaftaran Anda terlebih dahulu.');
        }

        $module->increment('download_count');

        if ($module->file_path && Storage::disk('public')->exists($module->file_path)) {
            $downloadName = $module->original_filename ?: ($module->title . '.pdf');
            return Storage::disk('public')->download($module->file_path, $downloadName);
        }

        if ($module->external_url) {
            return redirect()->away($module->external_url);
        }

        return back()->with('error', 'File modul tidak ditemukan di server.');
    }

    private function hasAccess(?string $email): bool
    {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return true;
        }

        if (! $email) {
            return false;
        }

        return Transaction::where('email', $email)
            ->where('status', 'approved')
            ->exists();
    }
}