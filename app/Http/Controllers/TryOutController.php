<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TryOutAttempt;
use App\Models\TryOutQuestion;
use Illuminate\Http\Request;

class TryOutController extends Controller
{
    public function index(Request $request)
    {
        $selectedMode = strtoupper($request->query('mode', 'SKD'));
        if (! in_array($selectedMode, ['SKD', 'TWK', 'TIU', 'TKP'], true)) {
            $selectedMode = 'SKD';
        }

        $counts = [
            'TWK' => TryOutQuestion::where('category', 'TWK')->count(),
            'TIU' => TryOutQuestion::where('category', 'TIU')->count(),
            'TKP' => TryOutQuestion::where('category', 'TKP')->count(),
        ];
        $counts['SKD'] = array_sum($counts);

        $recentEmail = session('tryout_last_email');
        $recentAttempts = $recentEmail
            ? TryOutAttempt::where('participant_email', $recentEmail)->latest()->take(5)->get()
            : collect();

        return view('tryout.index', compact('selectedMode', 'counts', 'recentAttempts', 'recentEmail'));
    }

    public function start(Request $request)
    {
        $isAdminPreview = auth()->check()
            && auth()->user()->role === 'admin'
            && $request->boolean('admin_preview');

        $rules = [
            'mode' => 'required|in:SKD,TWK,TIU,TKP',
        ];

        if (! $isAdminPreview) {
            $rules['email'] = 'required|email';
        }

        $validated = $request->validate($rules);
        $mode = $validated['mode'];

        if ($isAdminPreview) {
            $participantName = auth()->user()->name . ' (Mode Uji Admin)';
            $participantEmail = auth()->user()->email;
            $transactionId = null;
        } else {
            $transaction = Transaction::where('email', $validated['email'])
                ->where('status', 'approved')
                ->latest()
                ->first();

            if (! $transaction) {
                return back()
                    ->withInput()
                    ->with('error', 'Email tersebut belum memiliki pendaftaran yang disetujui (Approved) oleh Admin. Pastikan pembayaran sudah diverifikasi terlebih dahulu.');
            }

            $participantName = $transaction->name;
            $participantEmail = $transaction->email;
            $transactionId = $transaction->id;
        }

        $questions = TryOutQuestion::query()
            ->when($mode !== 'SKD', fn ($q) => $q->where('category', $mode))
            ->orderByRaw("CASE category WHEN 'TWK' THEN 1 WHEN 'TIU' THEN 2 ELSE 3 END")
            ->orderBy('id')
            ->get();

        if ($questions->isEmpty()) {
            return back()->with('error', 'Belum ada soal tersedia untuk kategori ' . $mode . '. Silakan hubungi Admin.');
        }

        // Durasi ujian: 1 menit per soal (minimal 5 menit, maks 100 menit standar SKD)
        $durationMinutes = min(100, max(5, $questions->count()));

        session([
            'tryout_active' => [
                'transaction_id' => $transactionId,
                'participant_name' => $participantName,
                'participant_email' => $participantEmail,
                'mode' => $mode,
                'question_ids' => $questions->pluck('id')->all(),
                'started_at' => now()->timestamp,
            ],
            'tryout_last_email' => $participantEmail,
        ]);

        return view('tryout.exam', [
            'questions' => $questions,
            'mode' => $mode,
            'participantName' => $participantName,
            'participantEmail' => $participantEmail,
            'durationSeconds' => $durationMinutes * 60,
        ]);
    }

    public function submit(Request $request)
    {
        $active = session('tryout_active');

        if (! $active) {
            return redirect()->route('tryout.index')->with('error', 'Sesi ujian tidak ditemukan atau sudah berakhir. Silakan mulai ulang Try Out.');
        }

        $submittedAnswers = $request->input('answers', []);
        $questions = TryOutQuestion::whereIn('id', $active['question_ids'])
            ->orderByRaw("CASE category WHEN 'TWK' THEN 1 WHEN 'TIU' THEN 2 ELSE 3 END")
            ->orderBy('id')
            ->get();

        $scores = ['TWK' => 0, 'TIU' => 0, 'TKP' => 0];
        $maxScores = ['TWK' => 0, 'TIU' => 0, 'TKP' => 0];
        $normalizedAnswers = [];

        foreach ($questions as $question) {
            $selected = isset($submittedAnswers[$question->id])
                ? strtoupper((string) $submittedAnswers[$question->id])
                : null;

            if (! in_array($selected, ['A', 'B', 'C', 'D', 'E'], true)) {
                $selected = null;
            }

            $earned = $question->getScoreForOption($selected);
            $scores[$question->category] += $earned;
            $maxScores[$question->category] += 5;

            $normalizedAnswers[$question->id] = [
                'selected' => $selected,
                'score' => $earned,
                'category' => $question->category,
            ];
        }

        // Ambang batas Passing Grade BKN (TWK 65/150, TIU 80/175, TKP 166/225 — proporsional jika jumlah soal lebih sedikit)
        $pgTwk = $maxScores['TWK'] > 0 ? (int) ceil($maxScores['TWK'] * (65 / 150)) : 0;
        $pgTiu = $maxScores['TIU'] > 0 ? (int) ceil($maxScores['TIU'] * (80 / 175)) : 0;
        $pgTkp = $maxScores['TKP'] > 0 ? (int) ceil($maxScores['TKP'] * (166 / 225)) : 0;

        $isPassed = ($maxScores['TWK'] === 0 || $scores['TWK'] >= $pgTwk)
            && ($maxScores['TIU'] === 0 || $scores['TIU'] >= $pgTiu)
            && ($maxScores['TKP'] === 0 || $scores['TKP'] >= $pgTkp);

        $elapsed = max(1, now()->timestamp - ($active['started_at'] ?? now()->timestamp));

        $attempt = TryOutAttempt::create([
            'transaction_id' => $active['transaction_id'],
            'participant_name' => $active['participant_name'],
            'participant_email' => $active['participant_email'],
            'mode' => $active['mode'],
            'score_twk' => $scores['TWK'],
            'score_tiu' => $scores['TIU'],
            'score_tkp' => $scores['TKP'],
            'total_score' => $scores['TWK'] + $scores['TIU'] + $scores['TKP'],
            'is_passed' => $isPassed,
            'answers' => $normalizedAnswers,
            'duration_seconds' => $elapsed,
            'completed_at' => now(),
        ]);

        session()->forget('tryout_active');

        return redirect()->route('tryout.result', $attempt->id);
    }

    public function result(TryOutAttempt $attempt)
    {
        $answerMap = $attempt->answers ?? [];
        $questionIds = array_keys($answerMap);

        $questions = TryOutQuestion::whereIn('id', $questionIds)
            ->orderByRaw("CASE category WHEN 'TWK' THEN 1 WHEN 'TIU' THEN 2 ELSE 3 END")
            ->orderBy('id')
            ->get();

        $maxScores = [
            'TWK' => $questions->where('category', 'TWK')->count() * 5,
            'TIU' => $questions->where('category', 'TIU')->count() * 5,
            'TKP' => $questions->where('category', 'TKP')->count() * 5,
        ];

        $passingGrades = [
            'TWK' => $maxScores['TWK'] > 0 ? (int) ceil($maxScores['TWK'] * (65 / 150)) : 0,
            'TIU' => $maxScores['TIU'] > 0 ? (int) ceil($maxScores['TIU'] * (80 / 175)) : 0,
            'TKP' => $maxScores['TKP'] > 0 ? (int) ceil($maxScores['TKP'] * (166 / 225)) : 0,
        ];

        return view('tryout.result', compact('attempt', 'questions', 'answerMap', 'maxScores', 'passingGrades'));
    }
}