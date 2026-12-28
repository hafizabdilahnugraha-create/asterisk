<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class QuestionJsonSeeder extends Seeder
{
    public function run(): void
    {
        $path = database_path('data/questions_export.json');

        if (!File::exists($path)) {
            $this->command->error("File JSON tidak ditemukan: {$path}");
            return;
        }

        $questions = json_decode(File::get($path), true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($questions)) {
            $this->command->error('Format JSON tidak valid: ' . json_last_error_msg());
            return;
        }

        foreach ($questions as $item) {
            Question::updateOrCreate(
                ['number' => $item['number']],
                [
                    'category' => $item['category'],
                    'sub_category' => $item['sub_category'] ?? null,
                    'question_text' => $item['question_text'],
                    'question_image' => $item['question_image'] ?? null,
                    'options' => $item['options'],
                    'scores' => $item['scores'],
                    'correct_answer' => $item['correct_answer'] ?? null,
                    'explanation' => $item['explanation'] ?? null,
                ]
            );
        }

        $this->command->info(count($questions) . ' soal berhasil dimasukkan/diperbarui.');
    }
}