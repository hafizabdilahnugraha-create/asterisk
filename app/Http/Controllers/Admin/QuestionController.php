<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TryOutQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->query('category');

        $questions = TryOutQuestion::query()
            ->when(in_array($category, ['TWK', 'TIU', 'TKP'], true), fn ($q) => $q->where('category', $category))
            ->latest()
            ->get();

        $counts = [
            'ALL' => TryOutQuestion::count(),
            'TWK' => TryOutQuestion::where('category', 'TWK')->count(),
            'TIU' => TryOutQuestion::where('category', 'TIU')->count(),
            'TKP' => TryOutQuestion::where('category', 'TKP')->count(),
        ];

        return view('admin.questions.index', compact('questions', 'category', 'counts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:TWK,TIU,TKP',
            'question' => 'required|string',
            'question_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'option_e' => 'required|string',
            'correct_option' => 'nullable|in:A,B,C,D,E',
            'score_a' => 'nullable|integer|min:0|max:5',
            'score_b' => 'nullable|integer|min:0|max:5',
            'score_c' => 'nullable|integer|min:0|max:5',
            'score_d' => 'nullable|integer|min:0|max:5',
            'score_e' => 'nullable|integer|min:0|max:5',
            'keyword' => 'nullable|string',
            'explanation' => 'nullable|string',
        ]);

        if ($request->hasFile('question_image')) {
            $validated['question_image'] = $request->file('question_image')->store('question_images', 'public');
        }

        $validated = $this->normalizeScores($validated);

        TryOutQuestion::create($validated);

        return redirect()
            ->route('admin.questions.index', ['category' => $validated['category']])
            ->with('success', 'Soal kategori ' . $validated['category'] . ' berhasil ditambahkan ke Bank Soal.');
    }

    public function updateImage(Request $request, TryOutQuestion $question)
    {
        $request->validate([
            'question_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($question->question_image && Storage::disk('public')->exists($question->question_image)) {
            Storage::disk('public')->delete($question->question_image);
        }

        $path = $request->file('question_image')->store('question_images', 'public');
        $question->update(['question_image' => $path]);

        return back()->with('success', 'Gambar soal #' . $question->id . ' berhasil diperbarui.');
    }

    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_soal_asterisk_skd.csv"',
        ];

        $callback = function () {
            $out = fopen('php://output', 'w');
            // BOM UTF-8 agar karakter rapi saat dibuka di Microsoft Excel
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($out, [
                'category', 'question', 'option_a', 'option_b', 'option_c', 'option_d', 'option_e',
                'correct_option', 'score_a', 'score_b', 'score_c', 'score_d', 'score_e', 'keyword', 'explanation',
            ]);

            fputcsv($out, [
                'TWK',
                'Contoh soal TWK: Pasal 1 ayat (3) UUD 1945 menyatakan Indonesia adalah negara...',
                'Kesatuan', 'Hukum', 'Maritim', 'Agraris', 'Serikat',
                'B', 0, 5, 0, 0, 0,
                'Negara hukum; UUD 1945 Pasal 1 ayat (3)',
                'Pasal 1 ayat (3) UUD 1945 secara tegas menyatakan bahwa Negara Indonesia adalah negara hukum.',
            ]);

            fputcsv($out, [
                'TKP',
                'Contoh soal TKP: Warga lansia datang saat jam istirahat dengan berkas belum lengkap. Sikap Anda...',
                'Menyuruh pulang', 'Tetap istirahat', 'Menyapa ramah dan membantu menjelaskan berkas', 'Meminta rekan lain', 'Memberi brosur saja',
                'C', 2, 1, 5, 4, 3,
                'Pelayanan publik; empati; solusi nyata',
                'Prinsip pelayanan publik mengutamakan keramahan dan bantuan konkret kepada masyarakat rentan.',
            ]);

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');

        if (! $handle) {
            return back()->with('error', 'File CSV tidak dapat dibaca.');
        }

        // Deteksi otomatis delimiter koma (,) atau titik koma (;) dari Excel Indonesia
        $firstLine = fgets($handle);
        rewind($handle);
        $delimiter = substr_count((string) $firstLine, ';') > substr_count((string) $firstLine, ',') ? ';' : ',';

        $header = fgetcsv($handle, 0, $delimiter);
        if (! $header) {
            fclose($handle);
            return back()->with('error', 'File CSV kosong.');
        }

        $header = array_map(function ($col) {
            return strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $col)));
        }, $header);

        $imported = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (count($row) < 7) {
                $skipped++;
                continue;
            }

            $data = [];
            foreach ($header as $idx => $colName) {
                $data[$colName] = isset($row[$idx]) ? trim((string) $row[$idx]) : null;
            }

            $category = strtoupper((string) ($data['category'] ?? ''));
            if (! in_array($category, ['TWK', 'TIU', 'TKP'], true) || empty($data['question'])) {
                $skipped++;
                continue;
            }

            $payload = $this->normalizeScores([
                'category' => $category,
                'question' => $data['question'],
                'option_a' => $data['option_a'] ?? '-',
                'option_b' => $data['option_b'] ?? '-',
                'option_c' => $data['option_c'] ?? '-',
                'option_d' => $data['option_d'] ?? '-',
                'option_e' => $data['option_e'] ?? '-',
                'correct_option' => strtoupper((string) ($data['correct_option'] ?? 'A')),
                'score_a' => ($data['score_a'] ?? '') !== '' ? (int) $data['score_a'] : null,
                'score_b' => ($data['score_b'] ?? '') !== '' ? (int) $data['score_b'] : null,
                'score_c' => ($data['score_c'] ?? '') !== '' ? (int) $data['score_c'] : null,
                'score_d' => ($data['score_d'] ?? '') !== '' ? (int) $data['score_d'] : null,
                'score_e' => ($data['score_e'] ?? '') !== '' ? (int) $data['score_e'] : null,
                'keyword' => $data['keyword'] ?? null,
                'explanation' => $data['explanation'] ?? null,
            ]);

            TryOutQuestion::create($payload);
            $imported++;
        }

        fclose($handle);

        return redirect()
            ->route('admin.questions.index')
            ->with('success', "Import selesai: {$imported} soal berhasil masuk ke Bank Soal" . ($skipped > 0 ? " ({$skipped} baris dilewati)." : '.'));
    }

    public function destroy(TryOutQuestion $question)
    {
        if ($question->question_image && Storage::disk('public')->exists($question->question_image)) {
            Storage::disk('public')->delete($question->question_image);
        }

        $question->delete();

        return back()->with('success', 'Soal berhasil dihapus dari Bank Soal.');
    }

    private function normalizeScores(array $data): array
    {
        if ($data['category'] === 'TKP') {
            $scores = [
                'A' => (int) ($data['score_a'] ?? 1),
                'B' => (int) ($data['score_b'] ?? 2),
                'C' => (int) ($data['score_c'] ?? 3),
                'D' => (int) ($data['score_d'] ?? 4),
                'E' => (int) ($data['score_e'] ?? 5),
            ];
            arsort($scores);
            $bestOption = array_key_first($scores);

            $data['score_a'] = $scores['A'];
            $data['score_b'] = $scores['B'];
            $data['score_c'] = $scores['C'];
            $data['score_d'] = $scores['D'];
            $data['score_e'] = $scores['E'];
            $data['correct_option'] = $bestOption;
        } else {
            $correct = in_array($data['correct_option'] ?? '', ['A', 'B', 'C', 'D', 'E'], true)
                ? $data['correct_option']
                : 'A';
            $data['correct_option'] = $correct;

            foreach (['A', 'B', 'C', 'D', 'E'] as $opt) {
                $data['score_' . strtolower($opt)] = ($opt === $correct) ? 5 : 0;
            }
        }

        return $data;
    }
}