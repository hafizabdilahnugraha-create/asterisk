<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use PhpOffice\PhpWord\Element\Table;
use PhpOffice\PhpWord\Element\Text;
use PhpOffice\PhpWord\Element\TextRun;
use PhpOffice\PhpWord\IOFactory;

class ConvertDocxToJson extends Command
{
    // Nama perintah yang dipanggil di terminal
    protected $signature = 'soal:convert-docx {source} {output=database/data/questions_export.json}';
    protected $description = 'Mengonversi file soal .docx menjadi kerangka file .json';

    public function handle(): int
    {
        $sourcePath = base_path($this->argument('source'));
        $outputPath = base_path($this->argument('output'));

        if (!File::exists($sourcePath)) {
            $this->error("File sumber tidak ditemukan: {$sourcePath}");
            return self::FAILURE;
        }

        $phpWord = IOFactory::load($sourcePath);
        $lines = [];

        // 1. Baca semua elemen paragraf dan tabel menjadi baris teks
        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                $text = $this->extractElementText($element);
                foreach (preg_split('/\r\n|\r|\n/', $text) as $line) {
                    $trimmed = trim($line);
                    if ($trimmed !== '') {
                        $lines[] = $trimmed;
                    }
                }
            }
        }

        // 2. Kelompokkan baris berdasarkan nomor soal berurutan (1 s.d. 110)
        $rawBlocks = [];
        $current = null;
        $expectedNumber = 1;

        foreach ($lines as $line) {
            if (str_starts_with(strtoupper($line), 'DISCLAIMER')) {
                break;
            }

            // Hanya cocokkan nomor urut berikutnya dan pastikan bukan angka desimal/ribuan
            if ($expectedNumber <= 110 && preg_match('/^' . $expectedNumber . '\.\s*(?!\d)(.+)$/u', $line, $m)) {
                if ($current) {
                    $rawBlocks[] = $current;
                }
                $current = [
                    'number' => $expectedNumber,
                    'category' => $expectedNumber <= 30 ? 'TWK' : ($expectedNumber <= 65 ? 'TIU' : 'TKP'),
                    'body' => $m[1],
                ];
                $expectedNumber++;
            } elseif ($current) {
                $current['body'] .= "\n" . $line;
            }
        }

        if ($current) {
            $rawBlocks[] = $current;
        }

        // 3. Pecah teks soal dan opsi A - E
        $result = [];
        foreach ($rawBlocks as $block) {
            $normalized = preg_replace('/(?<=\S)([A-Ea-e])\.\s*/', "\n$1. ", $block['body']);
            $parts = preg_split('/\n(?=[A-Ea-e]\.\s*)/', $normalized);

            $questionText = trim(array_shift($parts));
            $options = ['A' => '', 'B' => '', 'C' => '', 'D' => '', 'E' => ''];

            foreach ($parts as $part) {
                if (preg_match('/^([A-Ea-e])\.\s*(.+)$/s', trim($part), $opt)) {
                    $options[strtoupper($opt[1])] = trim(preg_replace('/\s+/', ' ', $opt[2]));
                }
            }

            $result[] = [
                'number' => $block['number'],
                'category' => $block['category'],
                'sub_category' => null,
                'question_text' => $questionText,
                'question_image' => null,
                'options' => $options,
                'scores' => ['A' => 0, 'B' => 0, 'C' => 0, 'D' => 0, 'E' => 0],
                'correct_answer' => null,
                'explanation' => null,
            ];
        }

        // 4. Simpan ke file JSON dengan format rapi (pretty print)
        File::ensureDirectoryExists(dirname($outputPath));
        File::put($outputPath, json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        $this->info('Selesai! ' . count($result) . " soal berhasil diekspor ke {$outputPath}");
        return self::SUCCESS;
    }

    private function extractElementText($element): string
    {
        if ($element instanceof Text) {
            return $element->getText();
        }
        if ($element instanceof TextRun) {
            return collect($element->getElements())
                ->map(fn ($child) => $this->extractElementText($child))
                ->implode('');
        }
        if ($element instanceof Table) {
            return collect($element->getRows())->map(function ($row) {
                return collect($row->getCells())->map(function ($cell) {
                    return collect($cell->getElements())
                        ->map(fn ($el) => trim($this->extractElementText($el)))
                        ->implode(' ');
                })->implode(' | ');
            })->implode("\n");
        }
        return '';
    }
}