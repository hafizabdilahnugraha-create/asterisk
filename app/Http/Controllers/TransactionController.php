<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller {
    public function store(Request $request, Course $course) {
        if ($course->remaining_quota <= 0) {
            return back()->with('error', 'Kuota kelas ini telah habis.');
        }

        $request->validate([
            'payment_method' => 'required|in:qris,transfer',
            'proof_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $proofPath = null;
        if ($request->hasFile('proof_image')) {
            $proofPath = $request->file('proof_image')->store('payment_proofs', 'public');
        }

        Transaction::create([
            'user_id' => auth()->id(),
            'course_id' => $course->id,
            'payment_method' => $request->payment_method,
            'proof_image' => $proofPath,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil dikirim. Menunggu verifikasi admin.');
    }
}
