<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class UpdateKeysSeeder extends Seeder
{
    public function run(): void
    {
        $twkKeys = [
            1 => 'C', 2 => 'C', 3 => 'C', 4 => 'B', 5 => 'B',
            6 => 'C', 7 => 'C', 8 => 'A', 9 => 'B', 10 => 'B',
            11 => 'C', 12 => 'C', 13 => 'B', 14 => 'B', 15 => 'B',
            16 => 'C', 17 => 'B', 18 => 'C', 19 => 'B', 20 => 'C',
            21 => 'C', 22 => 'B', 23 => 'B', 24 => 'C', 25 => 'C',
            26 => 'E', 27 => 'B', 28 => 'A', 29 => 'C', 30 => 'C',
        ];

        $tiuKeys = [
            31 => 'A', 32 => 'D', 33 => 'B', 34 => 'E', 35 => 'A',
            36 => 'E', 37 => 'D', 38 => 'C', 39 => 'E', 40 => 'E',
            41 => 'E', 42 => 'B', 43 => 'A', 44 => 'B', 45 => 'A',
            46 => 'C', 47 => 'A', 48 => 'E', 49 => 'C', 50 => 'C',
            51 => 'C', 52 => 'B', 53 => 'C', 54 => 'A', 55 => 'C',
            56 => 'C', 57 => 'D', 58 => 'B', 59 => 'C', 60 => 'A',
            61 => 'C', 62 => 'A', 63 => 'E', 64 => 'B', 65 => 'D',
        ];

        $tkpScores = [
            // Pelayanan publik (66-73)
            66 => ['A' => 1, 'B' => 3, 'C' => 4, 'D' => 5, 'E' => 2],
            67 => ['A' => 2, 'B' => 1, 'C' => 3, 'D' => 4, 'E' => 5],
            68 => ['A' => 4, 'B' => 5, 'C' => 2, 'D' => 1, 'E' => 3],
            69 => ['A' => 2, 'B' => 3, 'C' => 1, 'D' => 4, 'E' => 5],
            70 => ['A' => 5, 'B' => 3, 'C' => 1, 'D' => 2, 'E' => 4],
            71 => ['A' => 3, 'B' => 1, 'C' => 4, 'D' => 5, 'E' => 2],
            72 => ['A' => 3, 'B' => 1, 'C' => 4, 'D' => 5, 'E' => 2],
            73 => ['A' => 5, 'B' => 2, 'C' => 1, 'D' => 3, 'E' => 4],

            // Jejaring kerja (74-81)
            74 => ['A' => 3, 'B' => 5, 'C' => 4, 'D' => 2, 'E' => 1],
            75 => ['A' => 3, 'B' => 4, 'C' => 5, 'D' => 2, 'E' => 1],
            76 => ['A' => 4, 'B' => 5, 'C' => 3, 'D' => 1, 'E' => 2],
            77 => ['A' => 4, 'B' => 2, 'C' => 5, 'D' => 3, 'E' => 1],
            78 => ['A' => 2, 'B' => 1, 'C' => 3, 'D' => 4, 'E' => 5],
            79 => ['A' => 5, 'B' => 4, 'C' => 1, 'D' => 2, 'E' => 3],
            80 => ['A' => 5, 'B' => 1, 'C' => 4, 'D' => 2, 'E' => 3],
            81 => ['A' => 2, 'B' => 3, 'C' => 5, 'D' => 4, 'E' => 1],

            // Sosial budaya (82-88)
            82 => ['A' => 3, 'B' => 4, 'C' => 2, 'D' => 5, 'E' => 1],
            83 => ['A' => 1, 'B' => 4, 'C' => 5, 'D' => 2, 'E' => 3],
            84 => ['A' => 1, 'B' => 2, 'C' => 4, 'D' => 5, 'E' => 3],
            85 => ['A' => 5, 'B' => 1, 'C' => 2, 'D' => 4, 'E' => 3],
            86 => ['A' => 4, 'B' => 5, 'C' => 2, 'D' => 3, 'E' => 1],
            87 => ['A' => 4, 'B' => 5, 'C' => 2, 'D' => 3, 'E' => 1],
            88 => ['A' => 3, 'B' => 2, 'C' => 1, 'D' => 4, 'E' => 5],

            // Teknologi informasi dan komunikasi (89-96)
            89 => ['A' => 5, 'B' => 3, 'C' => 2, 'D' => 1, 'E' => 4],
            90 => ['A' => 4, 'B' => 1, 'C' => 3, 'D' => 2, 'E' => 5],
            91 => ['A' => 2, 'B' => 4, 'C' => 5, 'D' => 1, 'E' => 3],
            92 => ['A' => 5, 'B' => 1, 'C' => 4, 'D' => 2, 'E' => 3],
            93 => ['A' => 4, 'B' => 5, 'C' => 2, 'D' => 3, 'E' => 1],
            94 => ['A' => 3, 'B' => 2, 'C' => 4, 'D' => 5, 'E' => 1],
            95 => ['A' => 2, 'B' => 5, 'C' => 3, 'D' => 1, 'E' => 4],
            96 => ['A' => 3, 'B' => 5, 'C' => 1, 'D' => 2, 'E' => 4],

            // Profesionalisme (97-102)
            97 => ['A' => 2, 'B' => 4, 'C' => 5, 'D' => 3, 'E' => 1],
            98 => ['A' => 1, 'B' => 2, 'C' => 3, 'D' => 5, 'E' => 4],
            99 => ['A' => 4, 'B' => 1, 'C' => 2, 'D' => 3, 'E' => 5],
            100 => ['A' => 1, 'B' => 3, 'C' => 5, 'D' => 2, 'E' => 4],
            101 => ['A' => 4, 'B' => 1, 'C' => 3, 'D' => 5, 'E' => 2],
            102 => ['A' => 1, 'B' => 3, 'C' => 2, 'D' => 5, 'E' => 4],

            // Anti radikalisme (103-110)
            103 => ['A' => 2, 'B' => 3, 'C' => 1, 'D' => 4, 'E' => 5],
            104 => ['A' => 4, 'B' => 5, 'C' => 2, 'D' => 3, 'E' => 1],
            105 => ['A' => 5, 'B' => 2, 'C' => 4, 'D' => 1, 'E' => 3],
            106 => ['A' => 1, 'B' => 3, 'C' => 4, 'D' => 2, 'E' => 5],
            107 => ['A' => 1, 'B' => 4, 'C' => 5, 'D' => 2, 'E' => 3],
            108 => ['A' => 4, 'B' => 2, 'C' => 5, 'D' => 1, 'E' => 3],
            109 => ['A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'E' => 5],
            110 => ['A' => 5, 'B' => 3, 'C' => 1, 'D' => 4, 'E' => 2],
        ];

        $tkpSubCategories = [
            66 => 'Pelayanan publik', 67 => 'Pelayanan publik', 68 => 'Pelayanan publik', 69 => 'Pelayanan publik',
            70 => 'Pelayanan publik', 71 => 'Pelayanan publik', 72 => 'Pelayanan publik', 73 => 'Pelayanan publik',
            74 => 'Jejaring kerja', 75 => 'Jejaring kerja', 76 => 'Jejaring kerja', 77 => 'Jejaring kerja',
            78 => 'Jejaring kerja', 79 => 'Jejaring kerja', 80 => 'Jejaring kerja', 81 => 'Jejaring kerja',
            82 => 'Sosial budaya', 83 => 'Sosial budaya', 84 => 'Sosial budaya', 85 => 'Sosial budaya',
            86 => 'Sosial budaya', 87 => 'Sosial budaya', 88 => 'Sosial budaya',
            89 => 'Teknologi informasi dan komunikasi', 90 => 'Teknologi informasi dan komunikasi',
            91 => 'Teknologi informasi dan komunikasi', 92 => 'Teknologi informasi dan komunikasi',
            93 => 'Teknologi informasi dan komunikasi', 94 => 'Teknologi informasi dan komunikasi',
            95 => 'Teknologi informasi dan komunikasi', 96 => 'Teknologi informasi dan komunikasi',
            97 => 'Profesionalisme', 98 => 'Profesionalisme', 99 => 'Profesionalisme',
            100 => 'Profesionalisme', 101 => 'Profesionalisme', 102 => 'Profesionalisme',
            103 => 'Anti radikalisme', 104 => 'Anti radikalisme', 105 => 'Anti radikalisme', 106 => 'Anti radikalisme',
            107 => 'Anti radikalisme', 108 => 'Anti radikalisme', 109 => 'Anti radikalisme', 110 => 'Anti radikalisme',
        ];

        $updated = 0;

        foreach ($twkKeys as $number => $answer) {
            $scores = array_fill_keys(['A', 'B', 'C', 'D', 'E'], 0);
            $scores[$answer] = 5;

            $q = Question::where('category', 'TWK')->where('number', $number)->first();
            if ($q) {
                $q->update(['correct_answer' => $answer, 'scores' => $scores]);
                $updated++;
            }
        }

        foreach ($tiuKeys as $number => $answer) {
            $keys = $number === 62 ? ['A', 'B', 'C', 'D'] : ['A', 'B', 'C', 'D', 'E'];
            $scores = array_fill_keys($keys, 0);
            $scores[$answer] = 5;

            $q = Question::where('category', 'TIU')->where('number', $number)->first();
            if ($q) {
                $q->update(['correct_answer' => $answer, 'scores' => $scores]);
                $updated++;
            }
        }

        foreach ($tkpScores as $number => $scores) {
            $best = array_keys($scores, 5)[0];

            $q = Question::where('category', 'TKP')->where('number', $number)->first();
            if ($q) {
                $q->update([
                    'sub_category' => $tkpSubCategories[$number],
                    'correct_answer' => $best,
                    'scores' => $scores,
                ]);
                $updated++;
            }
        }

        $this->command->info("Berhasil memperbarui kunci & skor untuk {$updated} soal.");
    }
}