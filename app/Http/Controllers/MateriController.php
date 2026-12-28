<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MateriController extends Controller
{
    public function index(Request $request)
    {
        $kategori = strtolower((string) $request->query('kategori', 'semua'));
        if (! in_array($kategori, ['semua', 'twk', 'tiu', 'tkp'], true)) {
            $kategori = 'semua';
        }

        $subtopik = strtolower((string) $request->query('subtopik', 'semua'));

        $semuaMateri = $this->getDaftarMateri();

        $materiFiltered = collect($semuaMateri)
            ->when($kategori !== 'semua', fn ($c) => $c->where('kategori', $kategori))
            ->when($subtopik !== 'semua', function ($c) use ($subtopik) {
                return $c->filter(function ($item) use ($subtopik) {
                    $tags = array_map('strtolower', $item['subtopik']);
                    return in_array($subtopik, $tags, true);
                });
            })
            ->values();

        $daftarSubtopikTwk = [
            'Nasionalisme',
            'Integritas',
            'Bela Negara',
            'Pilar Negara',
            'Bahasa Indonesia',
        ];

        $daftarSubtopikTiu = [
            'Verbal',
            'Numerik',
            'Figural',
        ];

        $daftarSubtopikTkp = [
            'Pelayanan Publik',
            'Jejaring Kerja',
            'Sosial Budaya',
            'TIK',
            'Profesionalisme',
            'Anti Radikalisme',
        ];

        return view('materi.index', compact(
            'kategori',
            'subtopik',
            'materiFiltered',
            'daftarSubtopikTwk',
            'daftarSubtopikTiu',
            'daftarSubtopikTkp'
        ));
    }

    private function getDaftarMateri(): array
    {
        return [
            // TWK
            [
                'id' => 'twk-nasionalisme-bela-negara',
                'kategori' => 'twk',
                'judul' => 'Nasionalisme & Bela Negara',
                'subtopik' => ['Nasionalisme', 'Bela Negara'],
                'ringkasan' => 'Konsep, jenis, dan aktualisasi nasionalisme dalam UUD 1945 serta dasar hukum dan lima nilai dasar bela negara.',
                'penyusun' => "Rizki Jum'at Ramadhan Lubis, A.Md.T",
                'tanggal' => '17 Okt 2025',
                'halaman' => 14,
                'file' => 'modul/twk/nasionalisme-bela-negara.pdf',
                'status' => 'tersedia',
            ],
            [
                'id' => 'twk-integritas',
                'kategori' => 'twk',
                'judul' => 'Integritas & Core Value ASN BerAKHLAK',
                'subtopik' => ['Integritas'],
                'ringkasan' => 'Pengertian integritas menurut PermenPANRB No. 7 Tahun 2021, nilai dasar BerAKHLAK, prinsip good governance, dan bentuk pelanggaran.',
                'penyusun' => "Rizki Jum'at Ramadhan Lubis, A.Md.T",
                'tanggal' => '29 Okt 2025',
                'halaman' => 7,
                'file' => 'modul/twk/integritas.pdf',
                'status' => 'tersedia',
            ],
            [
                'id' => 'twk-pilar-negara',
                'kategori' => 'twk',
                'judul' => 'Pilar Negara',
                'subtopik' => ['Pilar Negara'],
                'ringkasan' => 'Ringkasan Pancasila, pasal populer UUD 1945, fungsi lembaga negara, NKRI, Bhinneka Tunggal Ika, beserta latihan soal.',
                'penyusun' => 'Team Diskusi CPNS',
                'tanggal' => null,
                'halaman' => 12,
                'file' => 'modul/twk/pilar-negara.pdf',
                'status' => 'tersedia',
            ],
            [
                'id' => 'twk-bahasa-indonesia',
                'kategori' => 'twk',
                'judul' => 'Bahasa Indonesia',
                'subtopik' => ['Bahasa Indonesia'],
                'ringkasan' => 'Modul materi Bahasa Indonesia TWK sedang disiapkan dan akan segera tersedia.',
                'penyusun' => 'Tim Asterisk Bimbel CPNS',
                'tanggal' => null,
                'halaman' => null,
                'file' => null,
                'status' => 'segera',
            ],

            // TIU
            [
                'id' => 'tiu-analogi-silogisme',
                'kategori' => 'tiu',
                'judul' => 'Analogi & Silogisme',
                'subtopik' => ['Verbal', 'Analogi', 'Silogisme'],
                'ringkasan' => 'Kisi-kisi TIU, jenis hubungan analogi, modus ponens/tollens, silogisme rantai, ekuivalensi, kuantor, negasi, beserta latihan soal & PR.',
                'penyusun' => 'Sari Ramadani Nasution., S.Pd',
                'tanggal' => null,
                'halaman' => 16,
                'file' => 'modul/tiu/analogi-silogisme.pdf',
                'status' => 'tersedia',
            ],
            [
                'id' => 'tiu-perbandingan-soal-cerita',
                'kategori' => 'tiu',
                'judul' => 'Perbandingan Kuantitatif & Soal Cerita',
                'subtopik' => ['Numerik', 'Perbandingan Kuantitatif', 'Soal Cerita'],
                'ringkasan' => 'Perbandingan senilai & berbalik nilai, rasio/skala, KJW, untung-rugi-diskon, statistika (mean, median, modus), dan analisa tabel.',
                'penyusun' => 'Sari Ramadani Nasution., S.Pd',
                'tanggal' => null,
                'halaman' => 14,
                'file' => 'modul/tiu/perbandingan-kuantitatif-soal-cerita.pdf',
                'status' => 'tersedia',
            ],
            [
                'id' => 'tiu-serial-gambar',
                'kategori' => 'tiu',
                'judul' => 'Serial Gambar (Figural)',
                'subtopik' => ['Figural', 'Serial Gambar'],
                'ringkasan' => 'Pola rotasi, penambahan/pengurangan elemen, perubahan posisi, bentuk, warna, serta contoh soal serial 6 dan 9 kotak.',
                'penyusun' => 'Tim Asterisk Bimbel CPNS',
                'tanggal' => null,
                'halaman' => 7,
                'file' => 'modul/tiu/serial-gambar.pdf',
                'status' => 'tersedia',
            ],
            [
                'id' => 'tiu-berhitung-deret',
                'kategori' => 'tiu',
                'judul' => 'Berhitung & Deret Angka',
                'subtopik' => ['Numerik', 'Berhitung', 'Deret Angka'],
                'ringkasan' => 'Modul materi berhitung cepat dan deret angka TIU sedang disiapkan dan akan segera tersedia.',
                'penyusun' => 'Tim Asterisk Bimbel CPNS',
                'tanggal' => null,
                'halaman' => null,
                'file' => null,
                'status' => 'segera',
            ],

            // TKP
            [
                'id' => 'tkp-pelayanan-publik-profesionalisme',
                'kategori' => 'tkp',
                'judul' => 'Pelayanan Publik & Profesionalisme',
                'subtopik' => ['Pelayanan Publik', 'Profesionalisme'],
                'ringkasan' => 'Pengertian dan tujuan TKP, nilai inti pelayanan publik & profesionalisme, studi kasus, serta strategi memilih jawaban skor tertinggi.',
                'penyusun' => 'Fairuz Al Adli Putra Pujianto, S.Kom',
                'tanggal' => null,
                'halaman' => 11,
                'file' => 'modul/tkp/pelayanan-publik-profesionalisme.pdf',
                'status' => 'tersedia',
            ],
            [
                'id' => 'tkp-jejaring-kerja-sosial-budaya',
                'kategori' => 'tkp',
                'judul' => 'Jejaring Kerja & Sosial Budaya',
                'subtopik' => ['Jejaring Kerja', 'Sosial Budaya'],
                'ringkasan' => 'Jenis, strategi, dan tantangan jejaring kerja serta adaptasi sosial budaya, dilengkapi studi kasus dan kata kunci jawaban.',
                'penyusun' => 'Fairuz Al Adli Putra Pujianto, S.Kom',
                'tanggal' => null,
                'halaman' => 16,
                'file' => 'modul/tkp/jejaring-kerja-sosial-budaya.pdf',
                'status' => 'tersedia',
            ],
            [
                'id' => 'tkp-tik-anti-radikalisme',
                'kategori' => 'tkp',
                'judul' => 'TIK & Anti Radikalisme',
                'subtopik' => ['TIK', 'Anti Radikalisme'],
                'ringkasan' => 'Regulasi ASN, SPBE, etika dan keamanan data digital, serta peran dan strategi ASN menangkal radikalisme lengkap dengan kata kunci.',
                'penyusun' => 'Fairuz Al Adli Putra Pujianto, S.Kom',
                'tanggal' => null,
                'halaman' => 17,
                'file' => 'modul/tkp/tik-anti-radikalisme.pdf',
                'status' => 'tersedia',
            ],
        ];
    }
}