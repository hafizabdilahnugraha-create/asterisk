<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class CleanTiuQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            31 => [
                'question_text' => 'Rapat : Keputusan = Dokumentasi : ...',
                'options' => [
                    'A' => 'Arsip',
                    'B' => 'Kamera',
                    'C' => 'Publikasi',
                    'D' => 'Informasi',
                    'E' => 'Kegiatan',
                ],
                'correct_answer' => 'A',
                'explanation' => "Kata kunci: Analogi verbal; hubungan kegiatan dengan hasil (produk); dokumentasi menghasilkan arsip\n\nPola hubungan: Rapat adalah kegiatan, Keputusan adalah hasil yang dihasilkan kegiatan itu. Pada pasangan kedua, Dokumentasi adalah kegiatan mencatat/merekam, dan hasil yang dihasilkannya adalah Arsip (kumpulan rekaman/dokumen tersimpan).\n• B (Kamera) salah: hubungan alat, bukan hasil.\n• C (Publikasi) salah: publikasi adalah tindak lanjut penyebaran, bukan hasil langsung dokumentasi.\n• D (Informasi) terlalu umum; hasil spesifik dokumentasi adalah arsip.\n• E (Kegiatan) salah: itu objek yang didokumentasikan, bukan hasilnya.",
            ],
            32 => [
                'question_text' => 'Pelayanan : Masyarakat = Pengawasan : ...',
                'options' => [
                    'A' => 'Pimpinan',
                    'B' => 'Anggaran',
                    'C' => 'Laporan',
                    'D' => 'Pelaksanaan',
                    'E' => 'Sanksi',
                ],
                'correct_answer' => 'D',
                'explanation' => "Kata kunci: Analogi verbal; hubungan tindakan dan sasarannya (objek); pengawasan atas pelaksanaan\n\nPelayanan ditujukan kepada Masyarakat (sasaran/penerima tindakan). Pengawasan ditujukan kepada Pelaksanaan (kegiatan/tugas) yang diawasi.\n• A (Pimpinan) salah: pimpinan biasanya pihak yang mengawasi, bukan sasaran.\n• B (Anggaran) dan C (Laporan) bukan sasaran utama; laporan adalah sarana/hasil pengawasan.\n• E (Sanksi) salah: sanksi adalah akibat, bukan sasaran.",
            ],
            33 => [
                'question_text' => 'Hujan : Banjir = Panas : ...',
                'options' => [
                    'A' => 'Kemarau',
                    'B' => 'Kebakaran',
                    'C' => 'Kering',
                    'D' => 'Terik',
                    'E' => 'Musim',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Analogi verbal; hubungan sebab-akibat (bencana); intensitas berlebih\n\nHujan (deras/berlebih) menyebabkan Banjir, yaitu peristiwa/bencana. Panas (ekstrem) menyebabkan Kebakaran, yaitu peristiwa/bencana juga.\n• A (Kemarau) dan D (Terik) adalah kondisi/sinonim panas, bukan akibat.\n• C (Kering) berupa kata sifat; pasangan 'banjir' berupa kata benda peristiwa.\n• E (Musim) tidak berhubungan sebab-akibat.",
            ],
            34 => [
                'question_text' => '"Langit yang mendung membuat orang-orang takut kehujanan" memiliki hubungan yang sama dengan ...',
                'options' => [
                    'A' => 'Kekuasaan membuat orang-orang berani dalam melakukan perbuatan semena-mena.',
                    'B' => 'Lebah membuat orang-orang takut tersengat.',
                    'C' => 'Tempat yang tinggi membuat orang-orang takut terjatuh.',
                    'D' => 'Kegelapan membuat orang-orang berhati-hati untuk melakukan pergerakan.',
                    'E' => 'Surutnya air laut membuat orang-orang waspada terhadap ancaman tsunami.',
                ],
                'correct_answer' => 'E',
                'explanation' => "Kata kunci: Analogi verbal; hubungan pertanda dengan peristiwa yang akan terjadi\n\nPada kalimat soal, langit mendung adalah pertanda akan terjadinya hujan. Pada pilihan E, surutnya air laut adalah pertanda akan terjadinya tsunami. Hubungan pertanda ke peristiwa itu sama.\n• A: kekuasaan bukan pertanda perbuatan semena-mena.\n• B: lebah bukan pertanda tersengat (lebah adalah penyebab langsung).\n• C: tempat tinggi bukan pertanda terjatuh.\n• D: kegelapan bukan pertanda pergerakan.",
            ],
            35 => [
                'question_text' => "Sampah yang menumpuk di saluran air membuat aliran menjadi terhambat. Warga setempat biasanya mengadakan kerja bakti pada Minggu pagi. Aliran air yang terhambat membuat genangan meluas ketika hujan deras. Hujan deras turun sejak sore, tetapi genangan di lingkungan tersebut tidak meluas.\nKesimpulan yang paling tepat adalah ...",
                'options' => [
                    'A' => 'Sampah tidak menumpuk di saluran air.',
                    'B' => 'Kerja bakti Minggu pagi pasti mencegah banjir.',
                    'C' => 'Curah hujan sore itu sebenarnya rendah.',
                    'D' => 'Saluran air tetap terhambat tetapi genangan tidak terlihat.',
                    'E' => 'Genangan tidak meluas karena warga sudah membuat saluran baru.',
                ],
                'correct_answer' => 'A',
                'explanation' => "Kata kunci: Penalaran deduktif; silogisme hipotetik; modus tollens (kontraposisi); informasi pengecoh (kerja bakti)\n\nSimbolkan: S = sampah menumpuk, T = aliran terhambat, G = genangan meluas saat hujan deras.\nPremis: S → T; T → G; hujan deras turun, namun G tidak terjadi (tidak G).\nDari T → G dan tidak G, diperoleh tidak T (modus tollens). Dari S → T dan tidak T, diperoleh tidak S. Jadi sampah tidak menumpuk.\n• B salah: kerja bakti 'biasanya' dilakukan; tidak ada kepastian dan itu premis pengecoh.\n• C salah: premis menyatakan hujan deras.\n• D salah: bertentangan dengan 'tidak T'.\n• E salah: informasi saluran baru tidak ada di premis.",
            ],
            36 => [
                'question_text' => "Akun yang melewati verifikasi identitas memperoleh status terverifikasi. Akun berstatus terverifikasi dapat mengakses fitur pencairan dana. Pengguna biasanya menerima notifikasi promosi setiap akhir pekan. Akun Mila telah melewati verifikasi identitas, sedangkan notifikasi promosi pada ponselnya sedang dinonaktifkan.\nKesimpulan yang harus benar adalah ...",
                'options' => [
                    'A' => 'Mila akan menerima notifikasi promosi akhir pekan ini.',
                    'B' => 'Mila telah mencairkan dana dari akunnya.',
                    'C' => 'Mila harus mengaktifkan notifikasi agar akunnya terverifikasi.',
                    'D' => 'Akun Mila adalah akun tertua di sistem.',
                    'E' => 'Akun Mila dapat mengakses fitur pencairan dana.',
                ],
                'correct_answer' => 'E',
                'explanation' => "Kata kunci: Silogisme hipotetik; modus ponens; kata 'harus benar'; 'dapat mengakses' bukan 'sudah mencairkan'\n\nVerifikasi identitas → terverifikasi → dapat mengakses fitur pencairan dana. Mila lolos verifikasi, maka Mila dapat mengakses fitur pencairan dana (rantai implikasi).\n• A salah: notifikasi dinonaktifkan dan 'biasanya' bukan kepastian.\n• B salah: 'dapat mengakses' tidak berarti sudah mencairkan.\n• C salah: urutan sebab terbalik; notifikasi tidak terkait verifikasi.\n• D salah: tidak ada informasi usia akun.",
            ],
            37 => [
                'question_text' => "Produk yang menggunakan kemasan rusak dipisahkan dari jalur pengiriman. Produk yang sudah dipisahkan tidak memperoleh label siap kirim. Gudang memiliki tiga jalur pengiriman yang beroperasi bergantian. Produk P-8 sudah memperoleh label siap kirim.\nKesimpulan yang sah adalah ...",
                'options' => [
                    'A' => 'P-8 dikirim melalui jalur pertama.',
                    'B' => 'P-8 pasti memiliki kemasan baru.',
                    'C' => 'P-8 sudah sampai ke pelanggan.',
                    'D' => 'P-8 tidak menggunakan kemasan rusak.',
                    'E' => 'Semua produk berlabel siap kirim dikemas pada hari yang sama.',
                ],
                'correct_answer' => 'D',
                'explanation' => "Kata kunci: Silogisme; kontraposisi berantai; kesimpulan sah (valid); P-8 berlabel siap kirim\n\nPremis: kemasan rusak → dipisahkan; dipisahkan → tidak berlabel. P-8 berlabel (bukan 'tidak berlabel').\nKontraposisi premis 2: berlabel → tidak dipisahkan. Kontraposisi premis 1: tidak dipisahkan → tidak kemasan rusak. Jadi P-8 tidak menggunakan kemasan rusak.\n• A salah: jalur tidak ditentukan; jalur 'bergantian' pengecoh.\n• B salah: 'tidak rusak' tidak sama dengan 'baru'.\n• C dan E: informasi tidak tersedia.",
            ],
            38 => [
                'question_text' => "Pegawai yang menyelesaikan pelatihan keamanan memperoleh kartu akses aktif. Kartu akses aktif memberikan izin memasuki ruang server. Ruang server berada di lantai paling atas dan hanya memiliki satu pintu. Dewa belum mendapat izin memasuki ruang server.\nKesimpulan yang paling tepat adalah ...",
                'options' => [
                    'A' => 'Dewa tidak pernah bekerja di gedung tersebut.',
                    'B' => 'Dewa kehilangan kartu aksesnya.',
                    'C' => 'Dewa belum menyelesaikan pelatihan keamanan.',
                    'D' => 'Ruang server sedang ditutup untuk semua pegawai.',
                    'E' => 'Dewa sudah menyelesaikan pelatihan tetapi memilih tidak masuk.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Modus tollens berantai; kontraposisi; 'belum mendapat izin'\n\nRantai: pelatihan selesai → kartu aktif → izin masuk. Dewa tidak punya izin, maka (kontraposisi) kartu aktif tidak dimiliki, maka pelatihan belum selesai.\n• A, B, D, E: tidak ada dasar dalam premis atau tidak diturunkan secara logis (hanya kemungkinan).",
            ],
            39 => [
                'question_text' => "Lima pemain, Raka, Sinta, Tono, Vina, dan Wawan, bermain secara berurutan dari giliran pertama sampai kelima. Masing-masing menggunakan satu set catur dengan bahan berbeda: kayu, logam, akrilik, kaca, dan batu. Bahan yang digunakan pada tiap giliran memenuhi ketentuan berikut.\nDiketahui:\n1. Set catur akrilik digunakan pada giliran ketiga.\n2. Set catur logam digunakan tepat sebelum set catur kayu.\n3. Set catur kayu digunakan sebelum set catur akrilik.\n4. Set catur kaca digunakan tepat sebelum set catur batu.\n5. Set catur batu digunakan setelah set catur akrilik.\nUrutan bahan set catur yang digunakan dari giliran pertama sampai kelima adalah ...",
                'options' => [
                    'A' => 'Giliran 1 = Kayu, Giliran 2 = Logam, Giliran 3 = Akrilik, Giliran 4 = Kaca, Giliran 5 = Batu',
                    'B' => 'Giliran 1 = Logam, Giliran 2 = Akrilik, Giliran 3 = Kayu, Giliran 4 = Kaca, Giliran 5 = Batu',
                    'C' => 'Giliran 1 = Logam, Giliran 2 = Kayu, Giliran 3 = Kaca, Giliran 4 = Akrilik, Giliran 5 = Batu',
                    'D' => 'Giliran 1 = Logam, Giliran 2 = Kayu, Giliran 3 = Akrilik, Giliran 4 = Batu, Giliran 5 = Kaca',
                    'E' => 'Giliran 1 = Logam, Giliran 2 = Kayu, Giliran 3 = Akrilik, Giliran 4 = Kaca, Giliran 5 = Batu',
                ],
                'correct_answer' => 'E',
                'explanation' => "Kata kunci: Penalaran analitis; urutan; 'tepat sebelum' (berurutan langsung) vs 'sebelum'; mulai dari informasi pasti\n\nMulai dari informasi pasti: akrilik = giliran 3.\nKayu sebelum akrilik, jadi kayu di giliran 1 atau 2. Logam tepat sebelum kayu, jadi kayu tidak bisa di giliran 1; maka kayu = 2 dan logam = 1.\nSisa giliran 4 dan 5 untuk kaca dan batu. Kaca tepat sebelum batu, maka kaca = 4, batu = 5 (batu setelah akrilik terpenuhi).\nUrutan: Logam, Kayu, Akrilik, Kaca, Batu.\n• A: kayu di giliran 1 melanggar 'logam tepat sebelum kayu'.\n• B: akrilik di giliran 2 melanggar aturan 1.\n• C: akrilik di giliran 4 melanggar aturan 1.\n• D: batu (4) sebelum kaca (5) melanggar aturan 4.",
            ],
            40 => [
                'question_text' => "Lima sampel diberi warna merah, biru, hijau, kuning, dan ungu. Sampel ditempatkan pada rak A sampai E dari kiri ke kanan, masing-masing satu sampel per rak.\nDiketahui:\n1. Sampel merah berada di rak C.\n2. Sampel kuning berada di rak D.\n3. Sampel biru berada di rak E.\n4. Sampel hijau berada tepat sebelum sampel ungu.\n5. Sampel ungu berada di sebelah kiri sampel merah.\nSusunan warna sampel pada rak A sampai E adalah ...",
                'options' => [
                    'A' => 'A = Ungu, B = Hijau, C = Merah, D = Kuning, E = Biru',
                    'B' => 'A = Hijau, B = Merah, C = Ungu, D = Kuning, E = Biru',
                    'C' => 'A = Hijau, B = Ungu, C = Kuning, D = Merah, E = Biru',
                    'D' => 'A = Hijau, B = Ungu, C = Merah, D = Biru, E = Kuning',
                    'E' => 'A = Hijau, B = Ungu, C = Merah, D = Kuning, E = Biru',
                ],
                'correct_answer' => 'E',
                'explanation' => "Kata kunci: Penalaran analitis; penempatan posisi; eliminasi (tiga posisi sudah pasti)\n\nPosisi pasti: merah = C, kuning = D, biru = E. Sisa rak A dan B untuk hijau dan ungu.\nHijau tepat sebelum ungu: hijau = A, ungu = B. Cek aturan 5: ungu (B) di kiri merah (C). Terpenuhi.\nSusunan: A = Hijau, B = Ungu, C = Merah, D = Kuning, E = Biru.\n• A: ungu sebelum hijau melanggar aturan 4.\n• B: ungu di C, padahal merah harus di C.\n• C: kuning di C dan merah di D melanggar aturan 1 dan 2.\n• D: biru di D dan kuning di E melanggar aturan 2 dan 3.",
            ],
            41 => [
                'question_text' => 'Terdapat 5 dokter: D1, D2, D3, D4, dan D5. Jumlah pasien D1 lebih banyak dari D3, tetapi tidak lebih banyak dari D2. Jika D3 bukan yang paling sedikit dan D2 bukan yang paling banyak, maka dokter dengan pasien paling banyak adalah ...',
                'options' => [
                    'A' => 'D1',
                    'B' => 'D2',
                    'C' => 'D3',
                    'D' => 'D4',
                    'E' => 'D5',
                ],
                'correct_answer' => 'E',
                'explanation' => "Kata kunci: Penalaran analitis; pengurutan; eliminasi kandidat terbanyak\n\nSusun relasi: D3 < D1 ≤ D2, dan D4 < D5.\nKandidat paling banyak hanya yang tidak punya dokter lain di atasnya: D2 atau D5 (D1 di bawah D2; D3 di bawah D1; D4 di bawah D5).\nD2 dinyatakan bukan yang paling banyak, maka yang paling banyak adalah D5.\nInformasi 'D3 bukan yang paling sedikit' menunjukkan D4 yang paling sedikit; ini tidak mengubah jawaban.\nUrutan akhir: D4 < D3 < D1 ≤ D2 < D5.",
            ],
            42 => [
                'question_text' => "Sebuah perusahaan swasta yang tengah menawarkan pekerjaan memilih satu dari 6 kantor konsultan yang masing-masing diwakili oleh Anwar, Bahtiar, Charles, Dadang, Endang, dan Fahrial untuk melakukan presentasi mengenai penawaran mereka di hadapan pimpinan perusahaan tersebut. Masing-masing wakil hanya melakukan presentasi satu kali dengan urutan sebagai berikut:\n1. Bahtiar presentasi sebelum Charles.\n2. Charles presentasi pada urutan keempat atau terakhir.\n3. Dadang presentasi setelah Anwar.\n4. Fahrial presentasi sebelum Dadang.\nDari urutan berikut ini, manakah yang memenuhi persyaratan tersebut?",
                'options' => [
                    'A' => 'Anwar, Fahrial, Charles, Dadang, Bahtiar, Endang.',
                    'B' => 'Bahtiar, Anwar, Fahrial, Endang, Dadang, Charles.',
                    'C' => 'Dadang, Endang, Fahrial, Anwar, Bahtiar, Charles.',
                    'D' => 'Endang, Fahrial, Anwar, Charles, Bahtiar, Dadang.',
                    'E' => 'Bahtiar, Dadang, Endang, Charles, Anwar, Fahrial.',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Penalaran analitis; uji opsi satu per satu terhadap semua syarat; 'keempat atau terakhir'\n\nUji tiap opsi terhadap empat syarat (S1 Bahtiar < Charles; S2 Charles urutan 4 atau 6; S3 Dadang > Anwar; S4 Fahrial < Dadang):\n• A: Charles urutan 3 (S2 gagal) dan Bahtiar setelah Charles (S1 gagal).\n• B: Bahtiar 1 < Charles 6 (S1 ok); Charles urutan 6 (S2 ok); Dadang 5 > Anwar 2 (S3 ok); Fahrial 3 < Dadang 5 (S4 ok). Semua syarat terpenuhi.\n• C: Dadang 1 sebelum Anwar 4 (S3 gagal).\n• D: Bahtiar 5 setelah Charles 4 (S1 gagal).\n• E: Dadang 2 sebelum Anwar 5 (S3 gagal).",
            ],
            43 => [
                'question_text' => 'Panitia mencatat beberapa bentuk perkalian untuk menentukan jumlah barang yang dikirim dari dua gudang berbeda. Pasangan perkalian yang menunjukkan jumlah barang sama adalah ...',
                'options' => [
                    'A' => '330 × 280 sama dengan 420 × 220',
                    'B' => '330 × 280 sama dengan 440 × 220',
                    'C' => '300 × 300 sama dengan 400 × 240',
                    'D' => '350 × 260 sama dengan 420 × 220',
                    'E' => '310 × 300 sama dengan 420 × 230',
                ],
                'correct_answer' => 'A',
                'explanation' => "Kata kunci: Aritmetika; perkalian; cek hasil dua sisi\n\nHitung tiap sisi:\n• A: 330 × 280 = 92.400 dan 420 × 220 = 92.400. Sama.\n• B: 92.400 dan 440 × 220 = 96.800.\n• C: 90.000 dan 96.000.\n• D: 91.000 dan 92.400.\n• E: 93.000 dan 96.600.\nHanya A yang bernilai sama.",
            ],
            44 => [
                'question_text' => 'Panitia mencatat beberapa bentuk perkalian untuk menentukan jumlah barang yang dikirim dari dua gudang berbeda. Pasangan perkalian yang menunjukkan jumlah barang sama adalah ...',
                'options' => [
                    'A' => '125 × 360 sama dengan 150 × 320',
                    'B' => '125 × 360 sama dengan 150 × 300',
                    'C' => '120 × 375 sama dengan 150 × 280',
                    'D' => '100 × 480 sama dengan 200 × 250',
                    'E' => '180 × 250 sama dengan 225 × 210',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Aritmetika; perkalian; cek hasil dua sisi\n\n• A: 125 × 360 = 45.000 dan 150 × 320 = 48.000.\n• B: 45.000 dan 150 × 300 = 45.000. Sama.\n• C: 120 × 375 = 45.000 dan 150 × 280 = 42.000.\n• D: 100 × 480 = 48.000 dan 200 × 250 = 50.000.\n• E: 180 × 250 = 45.000 dan 225 × 210 = 47.250.\nHanya B yang bernilai sama.",
            ],
            45 => [
                'question_text' => 'Pasangan pembagian manakah yang menghasilkan nilai sama?',
                'options' => [
                    'A' => '180 : 3 sama dengan 120 : 2',
                    'B' => '240 : 4 sama dengan 150 : 3',
                    'C' => '360 : 6 sama dengan 180 : 4',
                    'D' => '420 : 7 sama dengan 240 : 3',
                    'E' => '560 : 8 sama dengan 240 : 4',
                ],
                'correct_answer' => 'A',
                'explanation' => "Kata kunci: Aritmetika; pembagian; bandingkan hasil kedua sisi\n\n• A: 180 : 3 = 60 dan 120 : 2 = 60. Sama.\n• B: 60 dan 150 : 3 = 50.\n• C: 60 dan 180 : 4 = 45.\n• D: 60 dan 240 : 3 = 80.\n• E: 560 : 8 = 70 dan 240 : 4 = 60.",
            ],
            46 => [
                'question_text' => 'Pasangan operasi hitung manakah yang menghasilkan nilai sama?',
                'options' => [
                    'A' => '(240 + 160) : 5 sama dengan (180 + 220) : 4',
                    'B' => '(350 - 150) × 2 sama dengan (500 - 250) × 2',
                    'C' => '(480 : 6) + 20 sama dengan (360 : 4) + 10',
                    'D' => '(125 × 4) - 100 sama dengan (150 × 3) - 40',
                    'E' => '(600 - 240) : 3 sama dengan (500 - 200) : 2',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Aritmetika; urutan operasi (kurung, perkalian/pembagian, lalu tambah/kurang)\n\n• A: 400 : 5 = 80 dan 400 : 4 = 100.\n• B: 200 × 2 = 400 dan 250 × 2 = 500.\n• C: 480 : 6 = 80, ditambah 20 = 100; 360 : 4 = 90, ditambah 10 = 100. Sama.\n• D: 500 - 100 = 400 dan 450 - 40 = 410.\n• E: 360 : 3 = 120 dan 300 : 2 = 150.",
            ],
            47 => [
                'question_text' => 'Dalam sebuah maraton, pelari A memiliki kecepatan 12 km/jam dan pelari B 10 km/jam. Jika kedua pelari start bersamaan, berapa jam kemudian pelari A 5 km di depan pelari B?',
                'options' => [
                    'A' => '2,5 jam',
                    'B' => '3,6 jam',
                    'C' => '4,2 jam',
                    'D' => '5,5 jam',
                    'E' => '6 jam',
                ],
                'correct_answer' => 'A',
                'explanation' => "Kata kunci: Jarak-kecepatan-waktu; kecepatan relatif; selisih jarak\n\nSelisih kecepatan = 12 - 10 = 2 km/jam. Selisih jarak = selisih kecepatan × waktu, jadi 5 = 2 × t, sehingga t = 2,5 jam.\nCek: A menempuh 30 km, B menempuh 25 km, selisih 5 km.",
            ],
            48 => [
                'question_text' => "Perhatikan tabel deret aritmatika berikut.\n\nSuku ke- | Nilai\n4 | 79\n8 | 51\n12 | 23\n15 | 2\n20 | P\n\nNilai P adalah ...",
                'options' => [
                    'A' => '-26',
                    'B' => '-40',
                    'C' => '-19',
                    'D' => '-47',
                    'E' => '-33',
                ],
                'correct_answer' => 'E',
                'explanation' => "Kata kunci: Deret aritmatika; Un = a + (n - 1)b; beda = (selisih nilai) : (selisih suku)\n\nBeda b = (51 - 79) : (8 - 4) = -28 : 4 = -7.\nCek konsistensi: U12 = 51 + 4(-7) = 23 (sesuai), U15 = 23 + 3(-7) = 2 (sesuai).\nU20 = U15 + 5b = 2 + 5(-7) = 2 - 35 = -33.",
            ],
            49 => [
                'question_text' => "Perhatikan tabel deret aritmatika berikut.\n\nSuku ke- | Nilai\n2 | 13\n5 | 46\n7 | 68\n10 | 101\n14 | P\n\nNilai P adalah ...",
                'options' => [
                    'A' => '134',
                    'B' => '156',
                    'C' => '145',
                    'D' => '167',
                    'E' => '123',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Deret aritmatika; beda b; Un = Um + (n - m)b\n\nBeda b = (46 - 13) : (5 - 2) = 33 : 3 = 11.\nCek: U7 = 46 + 2(11) = 68 (sesuai); U10 = 68 + 3(11) = 101 (sesuai).\nU14 = U10 + 4b = 101 + 44 = 145.",
            ],
            50 => [
                'question_text' => "Perhatikan tabel berikut.\n\nA | B | C\n3 | 4 | 11\n5 | 6 | 17\n7 | 8 | ?\n\nBerdasarkan pola pada tabel tersebut, angka yang tepat untuk kolom C pada baris ketiga adalah ...",
                'options' => [
                    'A' => '21',
                    'B' => '22',
                    'C' => '23',
                    'D' => '24',
                    'E' => '25',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Pola bilangan pada tabel; hubungan antarkolom; uji rumus pada semua baris\n\nTemukan rumus yang berlaku di baris 1 dan 2. Kolom B selalu A + 1. Salah satu pola: C = 3A + 2.\nBaris 1: 3(3) + 2 = 11. Baris 2: 3(5) + 2 = 17. Cocok.\nBaris 3: C = 3(7) + 2 = 23.\nRumus setara: C = 3B - 1 (baris 1: 11; baris 2: 17; baris 3: 3(8) - 1 = 23). Semua pola linear yang cocok menghasilkan angka yang sama, yaitu 23.",
            ],
            51 => [
                'question_text' => "Perhatikan tabel berikut.\n\nA | B | C\n6 | 2 | 16\n5 | 3 | 17\n8 | 4 | ?\n\nBerdasarkan pola pada tabel tersebut, angka yang tepat untuk kolom C pada baris ketiga adalah ...",
                'options' => [
                    'A' => '32',
                    'B' => '34',
                    'C' => '36',
                    'D' => '38',
                    'E' => '40',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Pola bilangan pada tabel; kombinasi operasi A × B dan A - B\n\nCoba kombinasi perkalian: A × B baris 1 = 12 (C = 16, selisih 4 = A - B); baris 2 = 15 (C = 17, selisih 2 = A - B).\nRumus: C = (A × B) + (A - B).\nBaris 3: (8 × 4) + (8 - 4) = 32 + 4 = 36.\nBentuk setara: C = (A - 1)(B + 1) + 1. Baris 3: 7 × 5 + 1 = 36.",
            ],
            52 => [
                'question_text' => "Perhatikan tabel berikut.\n\nA | B | C\n4 | 3 | 8\n6 | ? | 24\n9 | 4 | 27\n\nBerdasarkan pola pada tabel tersebut, angka yang tepat untuk kolom B pada baris kedua adalah ...",
                'options' => [
                    'A' => '6',
                    'B' => '5',
                    'C' => '4',
                    'D' => '3',
                    'E' => '2',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Pola bilangan pada tabel; C = A × (B - 1); soal mencari unsur yang hilang (kolom B)\n\nBaris 1: 4 × 3 = 12, dikurangi 4 (= A) menjadi 8. Baris 3: 9 × 4 = 36, dikurangi 9 (= A) menjadi 27.\nRumus: C = A × B - A = A(B - 1).\nBaris 2: 24 = 6(B - 1), sehingga B - 1 = 4 dan B = 5.",
            ],
            53 => [
                'question_text' => "Diketahui k dan m adalah bilangan asli. Berapakah nilai k + m?\n\nInformasi | Pernyataan\n(1) | 2k + m = 14\n(2) | k - m = 1",
                'options' => [
                    'A' => 'Pernyataan (1) SAJA cukup untuk menjawab pertanyaan, sedangkan pernyataan (2) SAJA tidak cukup.',
                    'B' => 'Pernyataan (2) SAJA cukup untuk menjawab pertanyaan, sedangkan pernyataan (1) SAJA tidak cukup.',
                    'C' => 'DUA pernyataan BERSAMA-SAMA cukup untuk menjawab pertanyaan, tetapi masing-masing pernyataan SAJA tidak cukup.',
                    'D' => 'Pernyataan (1) SAJA cukup dan pernyataan (2) SAJA juga cukup untuk menjawab pertanyaan.',
                    'E' => 'Pernyataan (1) dan (2), baik sendiri-sendiri maupun BERSAMA-SAMA, tidak cukup untuk menjawab pertanyaan.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Kecukupan data (data sufficiency); bilangan asli; uji tiap pernyataan sendiri lalu gabungan\n\nPernyataan (1) saja: 2k + m = 14 memiliki banyak pasangan bilangan asli, misalnya (k, m) = (1, 12), (2, 10), (3, 8), (4, 6), (5, 4), (6, 2), dengan k + m = 13, 12, 11, 10, 9, 8. Nilainya tidak tunggal, maka tidak cukup.\nPernyataan (2) saja: k = m + 1 sehingga k + m = 2m + 1 yang berubah bersama m. Tidak cukup.\nGabungan: substitusi k = m + 1 ke (1): 2(m + 1) + m = 14, jadi 3m = 12, m = 4, k = 5, sehingga k + m = 9. Cukup bila digabung.",
            ],
            54 => [
                'question_text' => "Dapur umum posko bencana membutuhkan beras sedikitnya 40 kilogram.\nKetentuan:\n1. Harus membeli tepat 3 karung.\n2. Minimal 1 karung Standar.\n3. Super maksimal 1 karung.\n4. Kelebihan maksimal 5 kg.\n\nJenis Karung | Ukuran | Harga\nEkonomi | 5 kg | Rp62.000\nStandar | 10 kg | Rp125.000\nPremium | 15 kg | Rp195.000\nSuper | 25 kg | Rp300.000\n\nKombinasi yang paling hemat adalah ...",
                'options' => [
                    'A' => '1 karung Ekonomi, 1 karung Standar, 1 karung Super',
                    'B' => '2 karung Standar, 1 karung Super',
                    'C' => '1 karung Standar, 2 karung Premium',
                    'D' => '1 karung Standar, 1 karung Premium, 1 karung Super',
                    'E' => '1 karung Standar, 2 karung Super',
                ],
                'correct_answer' => 'A',
                'explanation' => "Kata kunci: Soal cerita berkendala; saring dengan syarat (jumlah karung, minimal Standar, maksimal Super, total 40-45 kg), lalu bandingkan harga\n\nTotal berat harus 40 sampai 45 kg (kebutuhan 40 kg, kelebihan maksimal 5 kg).\n• A: 5 + 10 + 25 = 40 kg; memenuhi semua syarat; harga 62.000 + 125.000 + 300.000 = Rp487.000.\n• B: 10 + 10 + 25 = 45 kg; memenuhi; harga 250.000 + 300.000 = Rp550.000.\n• C: 10 + 15 + 15 = 40 kg; memenuhi; harga 125.000 + 390.000 = Rp515.000.\n• D: 10 + 15 + 25 = 50 kg; kelebihan 10 kg melanggar ketentuan 4.\n• E: dua karung Super melanggar ketentuan 3 (dan 60 kg).\nOpsi valid: A, B, C. Termurah adalah A (Rp487.000). Dicek dengan pencacahan seluruh kombinasi tiga karung: tidak ada kombinasi valid lain yang lebih murah.",
            ],
            55 => [
                'question_text' => "Empat kendaraan berangkat dari kota yang sama menuju kota tujuan yang berjarak 240 km melalui rute yang sama.\nKetentuan:\n1. Jarak ke kota tujuan adalah 240 km.\n2. Kecepatan rata-rata dihitung hanya saat kendaraan berjalan.\n3. Waktu istirahat ditambahkan ke lama perjalanan.\n4. Setiap kendaraan beristirahat satu kali.\n\nKendaraan | Berangkat | Kecepatan | Istirahat\nMotor | 06.30 | 48 km/jam | 30 menit\nMobil | 08.00 | 80 km/jam | 15 menit\nBus | 07.00 | 60 km/jam | 30 menit\nTravel | 07.15 | 72 km/jam | 20 menit\n\nKendaraan yang tiba paling awal di kota tujuan adalah ...",
                'options' => [
                    'A' => 'Motor, pukul 12.00',
                    'B' => 'Mobil, pukul 11.15',
                    'C' => 'Travel, pukul 10.55',
                    'D' => 'Bus, pukul 11.30',
                    'E' => 'Travel, pukul 10.35',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Jarak-kecepatan-waktu; waktu tiba = berangkat + (jarak : kecepatan) + istirahat\n\n• Motor: 240 : 48 = 5 jam, + 30 menit = 5 jam 30 menit; 06.30 + 5.30 = 12.00.\n• Mobil: 240 : 80 = 3 jam, + 15 menit = 3 jam 15 menit; 08.00 + 3.15 = 11.15.\n• Bus: 240 : 60 = 4 jam, + 30 menit = 4 jam 30 menit; 07.00 + 4.30 = 11.30.\n• Travel: 240 : 72 = 3 jam 20 menit, + 20 menit istirahat = 3 jam 40 menit; 07.15 + 3.40 = 10.55.\nTiba paling awal: Travel pukul 10.55. Opsi E (10.35) keliru karena lupa menambah waktu istirahat.",
            ],
            56 => [
                'question_text' => "Perhatikan informasi berikut! Jumlah siswa laki-laki dinyatakan L dan jumlah siswa perempuan dinyatakan P.\nPernyataan (1): Perbandingan L : P adalah 3 : 2.\nPernyataan (2): Jumlah seluruh siswa adalah 400.\nApakah jumlah siswa laki-laki lebih dari 150?",
                'options' => [
                    'A' => 'Pernyataan (1) SAJA cukup untuk menjawab pertanyaan, tetapi pernyataan (2) SAJA tidak cukup.',
                    'B' => 'Pernyataan (2) SAJA cukup untuk menjawab pertanyaan, tetapi pernyataan (1) SAJA tidak cukup.',
                    'C' => 'DUA pernyataan BERSAMA-SAMA cukup untuk menjawab pertanyaan, tetapi SATU pernyataan SAJA tidak cukup.',
                    'D' => 'Pernyataan (1) SAJA cukup DAN pernyataan (2) SAJA cukup untuk menjawab pertanyaan.',
                    'E' => 'Pernyataan (1) dan (2), bahkan jika digunakan BERSAMA-SAMA, TIDAK cukup untuk menjawab pertanyaan.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Kecukupan data; perbandingan; jumlah total diperlukan agar nilai pasti\n\n• (1) saja: L : P = 3 : 2 hanya memberi proporsi. Jika total 5 siswa, L = 3 (tidak lebih dari 150); jika total 500, L = 300 (lebih dari 150). Jawaban tidak pasti.\n• (2) saja: total 400 tanpa proporsi. L bisa 100 atau 300. Tidak pasti.\n• Gabungan: L = 3/5 × 400 = 240, yang lebih dari 150. Jawaban pasti 'ya'.",
            ],
            57 => [
                'question_text' => "Sebuah toko roti menggunakan dua oven A dan B. Oven A menghasilkan 180 roti dalam 3 jam. Kedua oven bekerja dengan laju produksi tetap.\nPertanyaan utama: Berapa total roti yang dapat diproduksi kedua oven dalam 4 jam?\nPernyataan (1): Dalam satu siklus, Oven B menghasilkan 120 roti.\nPernyataan (2): Satu siklus Oven B membutuhkan waktu 2 jam.\n\nOven | Jumlah roti per siklus | Waktu\nA | 180 roti | 3 jam\nB | ? | ?",
                'options' => [
                    'A' => 'Pernyataan (1) SAJA cukup untuk menjawab, tetapi pernyataan (2) SAJA tidak cukup.',
                    'B' => 'Pernyataan (2) SAJA cukup untuk menjawab, tetapi pernyataan (1) SAJA tidak cukup.',
                    'C' => 'Pernyataan (1) SAJA maupun pernyataan (2) SAJA masing-masing cukup untuk menjawab.',
                    'D' => 'Pernyataan (1) DAN (2) BERSAMA-SAMA cukup untuk menjawab, tetapi masing-masing pernyataan saja tidak cukup.',
                    'E' => 'Pernyataan (1) dan (2), bahkan jika digunakan BERSAMA-SAMA, tidak cukup untuk menjawab.',
                ],
                'correct_answer' => 'D',
                'explanation' => "Kata kunci: Kecukupan data; laju produksi = jumlah : waktu; butuh jumlah dan waktu siklus\n\nLaju Oven A = 180 : 3 = 60 roti/jam, sehingga dalam 4 jam menghasilkan 240 roti.\n• (1) saja: 120 roti per siklus, tetapi lama siklus tidak diketahui, laju B tidak bisa dihitung. Tidak cukup.\n• (2) saja: siklus 2 jam, tetapi jumlah roti per siklus tidak diketahui. Tidak cukup.\n• Gabungan: laju B = 120 : 2 = 60 roti/jam, sehingga dalam 4 jam 240 roti. Total = 240 + 240 = 480 roti.",
            ],
            58 => [
                'question_text' => "Kapasitas efektif ruangan adalah jumlah kursi tersedia dikurangi kursi yang harus dikosongkan.\n\nRuangan | Kursi Tersedia | Dikosongkan\nR1 | 40 | 6\nR2 | 48 | 10\nR3 | 36 | 4\nR4 | 52 | 12\n\nUrutan ruangan dari kapasitas efektif terkecil hingga terbesar adalah ...",
                'options' => [
                    'A' => 'R3 - R2 - R1 - R4',
                    'B' => 'R3 - R1 - R2 - R4',
                    'C' => 'R1 - R3 - R2 - R4',
                    'D' => 'R3 - R1 - R4 - R2',
                    'E' => 'R4 - R2 - R1 - R3',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Aritmetika dasar; kapasitas efektif = tersedia - dikosongkan; pengurutan naik\n\nR1 = 40 - 6 = 34; R2 = 48 - 10 = 38; R3 = 36 - 4 = 32; R4 = 52 - 12 = 40.\nUrut dari terkecil: R3 (32), R1 (34), R2 (38), R4 (40).",
            ],
            59 => [
                'question_text' => "Harga bersih adalah harga awal setelah dikurangi diskon.\n\nRuangan | Harga Awal (juta) | Diskon\nR1 | 20 | 10%\nR2 | 28 | 20%\nR3 | 18 | 5%\nR4 | 30 | 15%\n\nUrutan ruangan dari harga bersih termurah hingga termahal adalah ...",
                'options' => [
                    'A' => 'R3 - R2 - R1 - R4',
                    'B' => 'R1 - R3 - R2 - R4',
                    'C' => 'R3 - R1 - R2 - R4',
                    'D' => 'R3 - R1 - R4 - R2',
                    'E' => 'R4 - R2 - R1 - R3',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Persentase; harga bersih = harga awal × (1 - diskon); pengurutan naik\n\nR1 = 20 × 0,90 = 18,0; R2 = 28 × 0,80 = 22,4; R3 = 18 × 0,95 = 17,1; R4 = 30 × 0,85 = 25,5 (juta).\nUrut termurah: R3 (17,1), R1 (18,0), R2 (22,4), R4 (25,5).",
            ],
            60 => [
                'question_text' => 'Perhatikan pola gambar berikut. Pilih gambar yang paling tepat untuk menggantikan tanda tanya (?).',
                'options' => [
                    'A' => 'Gambar A',
                    'B' => 'Gambar B',
                    'C' => 'Gambar C',
                    'D' => 'Gambar D',
                    'E' => 'Gambar E',
                ],
                'correct_answer' => 'A',
                'explanation' => "Kata kunci: Figural; matriks 3 × 3; pola per baris; operasi XOR (kotak yang sama-sama hitam menjadi putih)\n\nPada tiap baris, gambar ketiga adalah hasil gabungan gambar pertama dan kedua dengan aturan XOR: petak yang hitam di salah satu gambar saja menjadi hitam; petak yang hitam di kedua gambar menjadi putih.\n• Baris 1: diagonal (kiri atas, kanan bawah) XOR kolom kanan (kanan atas, kanan bawah) = baris atas hitam. Sesuai gambar ketiga.\n• Baris 2: kolom kiri XOR diagonal (kiri atas, kanan bawah) = baris bawah hitam. Sesuai gambar ketiga.\n• Baris 3: diagonal (kanan atas, kiri bawah) XOR kolom kiri (kiri atas, kiri bawah) = kanan atas dan kiri atas hitam, yaitu baris atas hitam. Jawaban: pilihan A.",
            ],
            61 => [
                'question_text' => 'Perhatikan pola gambar berikut. Pilih gambar yang paling tepat untuk menggantikan tanda tanya (?).',
                'options' => [
                    'A' => 'Gambar A',
                    'B' => 'Gambar B',
                    'C' => 'Gambar C',
                    'D' => 'Gambar D',
                    'E' => 'Gambar E',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Figural; deret gambar; tiga pola serentak: bentuk luar bersiklus, arah segitiga kecil berputar 90° searah jarum jam, isi hitam mengikuti bentuk luar\n\nAda tiga unsur yang berubah bersamaan:\n1) Bentuk luar bersiklus tiga langkah: segitiga, persegi, lingkaran, segitiga, persegi, lalu lingkaran.\n2) Arah segitiga kecil berputar 90° searah jarum jam tiap langkah: atas, kanan, bawah, kiri, atas, lalu kanan.\n3) Segitiga kecil berwarna hitam hanya ketika bentuk luarnya segitiga (gambar 1 dan 4); selain itu kosong (outline).\nGambar ke-6: lingkaran, segitiga kecil mengarah ke kanan, kosong. Jawaban: C.\nPilihan A salah karena segitiga hitam; D mengarah ke bawah; B berbentuk persegi; E bukan lingkaran.",
            ],
            62 => [
                'question_text' => 'Pilihlah yang merupakan lanjutan dari barisan gambar yang diberikan.',
                'options' => [
                    'A' => 'Gambar A',
                    'B' => 'Gambar B',
                    'C' => 'Gambar C',
                    'D' => 'Gambar D',
                ],
                'correct_answer' => 'A',
                'explanation' => "Kata kunci: Figural; deret gambar; rotasi 90° searah jarum jam; warna hitam-putih ikut berputar\n\nGambar 1: dua segitiga bertemu di titik, kiri putih dan kanan hitam. Gambar 2: tersusun vertikal, atas putih dan bawah hitam. Gambar 3: horizontal, kiri hitam dan kanan putih.\nTiap langkah memutar seluruh gambar 90° searah jarum jam. Posisi putih berpindah: kiri, atas, kanan, lalu bawah. Hitam berpindah: kanan, bawah, kiri, lalu atas.\nGambar ke-4: vertikal, atas hitam dan bawah putih. Jawaban: A.\nPilihan C bentuknya tidak bertemu di satu titik; B berbentuk horizontal; D miring.",
            ],
            63 => [
                'question_text' => 'Perhatikan pola gambar berikut. Pilih gambar yang paling tepat untuk menggantikan tanda tanya (?).',
                'options' => [
                    'A' => 'Gambar A',
                    'B' => 'Gambar B',
                    'C' => 'Gambar C',
                    'D' => 'Gambar D',
                    'E' => 'Gambar E',
                ],
                'correct_answer' => 'E',
                'explanation' => "Kata kunci: Figural; hubungan gambar A ke B sama dengan C ke ?; rotasi 90° searah jarum jam; isi bulatan hitam menjadi kosong dan sebaliknya\n\nDari A ke B: bentuk siku diputar 90° searah jarum jam (siku kiri-bawah menjadi siku kiri-atas), bulatan yang berada di ujung lengan ikut berpindah ke ujung lengan hasil putaran, dan warnanya berbalik (hitam menjadi kosong).\nTerapkan pada C: siku kanan-atas diputar 90° searah jarum jam menjadi siku kanan-bawah; bulatan di ujung lengan yang tadinya vertikal berpindah ke ujung kiri lengan horizontal bawah; warna berbalik (kosong menjadi hitam).\nHasil: siku kanan-bawah dengan bulatan hitam di ujung kiri. Jawaban: E.\nPilihan A salah karena bulatan tetap kosong; D salah karena bulatan dekat sudut, bukan di ujung lengan.",
            ],
            64 => [
                'question_text' => 'Perhatikan pola gambar berikut. Pilih gambar yang paling tepat untuk menggantikan tanda tanya (?).',
                'options' => [
                    'A' => 'Gambar A',
                    'B' => 'Gambar B',
                    'C' => 'Gambar C',
                    'D' => 'Gambar D',
                    'E' => 'Gambar E',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Figural; matriks 3 × 3; kuadrat latin (tiap baris dan kolom memuat tiap unsur sekali); posisi titik bergeser berurutan\n\nTiga unsur dianalisis terpisah:\n1) Bentuk luar: baris 1 lingkaran, persegi, segitiga; baris 2 persegi, segitiga, lingkaran; baris 3 segitiga, lingkaran, lalu persegi. Jadi bentuk luar ke-9 adalah persegi.\n2) Simbol dalam: baris 1 plus, minus, silang; baris 2 silang, plus, minus; baris 3 minus, silang, lalu plus. Jadi simbol ke-9 adalah plus.\n3) Posisi titik berurutan atas, kiri, bawah, kanan, lalu mengulang. Baris 1: atas, kiri, bawah; baris 2: kiri, bawah, kanan; baris 3: bawah, kanan, lalu atas.\nHasil: persegi dengan tanda plus dan titik di atas. Jawaban: B.\nPilihan A titiknya di kanan; C berbentuk lingkaran; D bersimbol minus; E berbentuk segitiga.",
            ],
            65 => [
                'question_text' => 'Perhatikan pola gambar berikut. Pilih gambar yang paling tepat untuk menggantikan tanda tanya (?).',
                'options' => [
                    'A' => 'Gambar A',
                    'B' => 'Gambar B',
                    'C' => 'Gambar C',
                    'D' => 'Gambar D',
                    'E' => 'Gambar E',
                ],
                'correct_answer' => 'D',
                'explanation' => "Kata kunci: Figural; matriks 3 × 3 kuadrat latin untuk jenis ikon; arah panah berputar 90° searah jarum jam menurut urutan baca; posisi sumbu mengikuti arah panah\n\n1) Jenis ikon: orang, grafik batang, lalu grafik garis, dengan setiap baris memuat ketiganya sekali (kuadrat latin). Baris 3 sudah memuat grafik garis (kolom 2) dan orang (kolom 3), jadi ? adalah grafik batang.\n2) Arah panah berputar 90° searah jarum jam menurut urutan baca (kiri ke kanan, atas ke bawah): kanan-atas, kanan-bawah, kiri-bawah, kiri-atas, lalu mengulang. Sel 1 (naik kanan), sel 2 (turun kanan), sel 3 (turun kiri), sel 4 (naik kiri), sel 5 (naik kanan), sel 6 (turun kanan), maka sel 7 = turun kiri (panah ke kiri-bawah), sel 8 = naik kiri, sel 9 = naik kanan. Sesuai gambar.\n3) Sumbu: panah menunjuk ke kanan maka sumbu di kiri; panah menunjuk ke kiri maka sumbu di kanan (sel 2, 3, 4, 6, 8 konsisten).\nJadi ?: grafik batang, panah ke kiri-bawah, sumbu di kanan. Jawaban: D.\nPilihan C panah kanan-atas; E panah kanan-bawah dengan sumbu kiri; B ikon batang horizontal (jenis lain); A tanpa panah.",
            ],
        ];

        $saved = 0;

        foreach ($items as $number => $data) {
            $keys = $number === 62 ? ['A', 'B', 'C', 'D'] : ['A', 'B', 'C', 'D', 'E'];
            $scores = array_fill_keys($keys, 0);
            $scores[$data['correct_answer']] = 5;

            Question::updateOrCreate(
                ['category' => 'TIU', 'number' => $number],
                [
                    'question_text' => $data['question_text'],
                    'options' => $data['options'],
                    'correct_answer' => $data['correct_answer'],
                    'scores' => $scores,
                    'explanation' => $data['explanation'],
                ]
            );
            $saved++;
        }

        $this->command->info("TIU selesai: {$saved} soal (No. 31-65) berhasil diperbarui bersih.");
    }
}