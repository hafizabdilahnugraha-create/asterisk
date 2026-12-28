<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class CleanTkpQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            // Pelayanan publik (66-73)
            66 => [
                'sub_category' => 'Pelayanan publik',
                'question_text' => 'Seorang warga datang ke Dukcapil untuk memutakhirkan KK setelah ayahnya meninggal. Sistem menolak karena nama ibu di akta berbeda satu huruf dengan KTP. Pencairan asuransi warga itu terbit besok dan layanan tinggal 20 menit lagi.',
                'options' => [
                    'A' => 'Mengubah nama ibu di KK sesuai KTP langsung di sistem tanpa verifikasi berkas agar dokumen warga cepat selesai.',
                    'B' => 'Menjelaskan bahwa perbedaan data harus diperbaiki lebih dulu dan menyarankan warga mengurusnya besok saat layanan dibuka penuh.',
                    'C' => 'Memulai pengajuan perbaikan data dan memberi tanda terima, lalu menyampaikan bahwa proses akan mengikuti antrean verifikasi yang berlaku.',
                    'D' => 'Menjelaskan penyebab penolakan sistem, memulai pengajuan perbaikan data hari ini beserta persyaratannya, dan berkoordinasi dengan atasan tentang percepatan sesuai kewenangan.',
                    'E' => 'Menyarankan warga meminta pihak asuransi menerima dokumen dengan perbedaan satu huruf tersebut.',
                ],
                'scores' => ['A' => 1, 'B' => 3, 'C' => 4, 'D' => 5, 'E' => 2],
                'explanation' => "Kata kunci: Pelayanan prima; empati; prosedur; inisiatif; koordinasi dalam batas kewenangan; tidak memanipulasi data\n\nPrinsip: petugas wajib melayani cepat dan empatik tetapi tidak boleh melanggar prosedur data kependudukan. Jawaban terbaik menjelaskan sebab, memulai proses hari itu juga, dan mengupayakan percepatan lewat atasan sesuai kewenangan.\n• A (1): mengubah data tanpa verifikasi adalah manipulasi data dan melanggar prosedur.\n• B (3): benar secara prosedur, tetapi menunda dan tidak memulai proses padahal waktu masih ada.\n• C (4): proses dimulai dan ada bukti, tetapi penyebab tidak dijelaskan dan tidak ada upaya percepatan.\n• D (5): lengkap: penjelasan, tindakan sekarang, persyaratan, dan koordinasi percepatan.\n• E (2): menggeser masalah kepada pihak lain, tidak membantu.",
            ],
            67 => [
                'sub_category' => 'Pelayanan publik',
                'question_text' => 'Mesin nomor antrean di kantor Anda rusak dan warga mulai saling serobot di depan loket.',
                'options' => [
                    'A' => 'Menunggu teknisi memperbaiki mesin sambil meminta warga bersabar.',
                    'B' => 'Melayani warga yang paling dekat dengan loket lebih dulu agar layanan tetap berjalan cepat.',
                    'C' => 'Meminta satpam mengatur warga agar tidak saling serobot.',
                    'D' => 'Meminta warga membentuk barisan menurut kedatangan dan memanggil satu per satu tanpa pencatatan.',
                    'E' => 'Membuat nomor antrean manual berurutan, mengumumkan caranya dengan sopan, dan tetap menyediakan jalur prioritas sesuai aturan.',
                ],
                'scores' => ['A' => 2, 'B' => 1, 'C' => 3, 'D' => 4, 'E' => 5],
                'explanation' => "Kata kunci: Solusi darurat; keadilan layanan; antrean tertib; prioritas kelompok rentan\n\nPrinsip: layanan harus tetap adil, tertib, dan inklusif walau sarana rusak.\n• A (2): pasif; kericuhan berlanjut.\n• B (1): tidak adil dan mendorong serobotan.\n• C (3): ada upaya penertiban, tetapi melempar tugas ke satpam dan tanpa sistem pengganti.\n• D (4): ada sistem urutan, tetapi tanpa pencatatan dan tanpa jalur prioritas.\n• E (5): nomor manual, pengumuman santun, dan jalur prioritas sesuai aturan.",
            ],
            68 => [
                'sub_category' => 'Pelayanan publik',
                'question_text' => 'Seorang lansia datang untuk mendaftar layanan yang kini hanya bisa lewat aplikasi, tetapi ia tidak punya ponsel pintar dan tidak bisa mengoperasikannya.',
                'options' => [
                    'A' => 'Mendaftarkan warga memakai perangkat kantor tanpa menjelaskan langkahnya, lalu memberi tahu bahwa pendaftaran selesai.',
                    'B' => 'Mendampingi warga mendaftar memakai perangkat kantor langkah demi langkah, menjelaskan caranya, dan memastikan data pribadinya tidak tersimpan di perangkat.',
                    'C' => 'Menyarankan warga mengikuti pelatihan aplikasi bulan depan lalu kembali mendaftar.',
                    'D' => 'Mendaftar atas nama warga memakai ponsel dan akun pribadi Anda agar cepat, tanpa memberi tahu atasan.',
                    'E' => 'Menyarankan warga meminta bantuan anak atau tetangga yang paham aplikasi.',
                ],
                'scores' => ['A' => 4, 'B' => 5, 'C' => 2, 'D' => 1, 'E' => 3],
                'explanation' => "Kata kunci: Pelayanan inklusif; pendampingan; perlindungan data pribadi; tidak memakai akun pribadi\n\nPrinsip: pelayan publik membantu kelompok rentan agar tetap terlayani dan menjaga data pribadi.\n• A (4): layanan selesai, tetapi tidak ada penjelasan atau transparansi.\n• B (5): mendampingi, mengedukasi, dan menjaga keamanan data.\n• C (2): menunda layanan tanpa solusi saat itu.\n• D (1): memakai akun pribadi tanpa izin atasan melanggar prosedur dan berisiko bagi data.\n• E (3): praktis, tetapi layanan tidak diselesaikan oleh petugas dan data dititipkan ke pihak lain.",
            ],
            69 => [
                'sub_category' => 'Pelayanan publik',
                'question_text' => 'Seorang warga marah karena dokumennya belum selesai padahal sudah melewati estimasi. Ternyata berkas menunggu tanda tangan pejabat yang sedang dinas luar.',
                'options' => [
                    'A' => 'Menyampaikan bahwa estimasi waktu hanya perkiraan dan tidak mengikat kantor.',
                    'B' => 'Meminta maaf dan meminta warga menunggu hingga pejabat kembali.',
                    'C' => 'Menyebut berkas sedang diproses di bagian lain agar warga tidak bertanya lagi.',
                    'D' => 'Menjelaskan bahwa pejabat sedang dinas luar dan menghubungi sekretarisnya untuk menanyakan kapan beliau kembali.',
                    'E' => 'Menjelaskan kondisi sebenarnya, memeriksa apakah ada pejabat pengganti yang berwenang menandatangani, lalu memberi kepastian waktu kepada warga.',
                ],
                'scores' => ['A' => 2, 'B' => 3, 'C' => 1, 'D' => 4, 'E' => 5],
                'explanation' => "Kata kunci: Transparansi; empati; solusi (pejabat pengganti/plt); kepastian waktu; tidak berbohong\n\nPrinsip: jujur, empatik, dan mencari jalan keluar yang sah.\n• A (2): defensif dan tidak membantu.\n• B (3): sopan, tetapi pasif.\n• C (1): berbohong.\n• D (4): jujur dan menggali informasi, tetapi belum mencari alternatif penandatangan.\n• E (5): jujur, mencari pejabat pengganti, dan memberi kepastian.",
            ],
            70 => [
                'sub_category' => 'Pelayanan publik',
                'question_text' => 'Seorang warga mewakili ayahnya yang sedang sakit untuk mengambil dokumen, tetapi tidak membawa surat kuasa yang disyaratkan SOP. Ia sudah menempuh perjalanan dari luar kota.',
                'options' => [
                    'A' => 'Menjelaskan alasan syarat surat kuasa, menanyakan kepada atasan alternatif yang diperbolehkan SOP, lalu menyampaikan jalur tercepat yang bisa ditempuh warga.',
                    'B' => 'Menjelaskan bahwa dokumen hanya dapat diserahkan kepada pemiliknya sesuai SOP dan mempersilakan warga kembali bersama ayahnya.',
                    'C' => 'Menyerahkan dokumen dengan syarat warga berjanji membawa surat kuasa pada kunjungan berikutnya.',
                    'D' => 'Menyarankan warga menemui kepala kantor sendiri untuk meminta pengecualian.',
                    'E' => 'Menjelaskan syarat surat kuasa dan membantu warga memahami formatnya agar bisa kembali secepatnya.',
                ],
                'scores' => ['A' => 5, 'B' => 3, 'C' => 1, 'D' => 2, 'E' => 4],
                'explanation' => "Kata kunci: Kepatuhan SOP; empati; mencari solusi dalam aturan; keamanan dokumen\n\nPrinsip: SOP tidak boleh dilanggar, tetapi petugas aktif mencari jalan keluar yang sah.\n• A (5): menjelaskan, mengonsultasikan alternatif sah kepada atasan, dan memberi jalur tercepat.\n• B (3): sesuai SOP tetapi kaku dan tidak membantu, padahal ayahnya sakit.\n• C (1): melanggar SOP dan berisiko menyalahgunakan dokumen.\n• D (2): melempar urusan kepada warga tanpa pendampingan.\n• E (4): membantu memahami format surat kuasa, tetapi tidak menggali alternatif lain.",
            ],
            71 => [
                'sub_category' => 'Pelayanan publik',
                'question_text' => 'Seorang warga mengeluh di media sosial bahwa layanan kantor Anda lambat, dan unggahannya mulai viral. Pimpinan meminta Anda menanggapinya.',
                'options' => [
                    'A' => 'Menunggu arahan pimpinan sebelum menanggapi agar jawaban tidak keliru.',
                    'B' => 'Meminta warga menghapus unggahannya karena merugikan citra instansi.',
                    'C' => 'Menghubungi warga lewat pesan pribadi untuk menyelesaikan kasusnya tanpa menanggapi di unggahan yang terlihat publik.',
                    'D' => 'Menanggapi dengan sopan di unggahan tersebut, meminta rincian kasus lewat pesan pribadi, menindaklanjutinya, dan menyampaikan hasil perbaikannya kepada warga.',
                    'E' => 'Menanggapi bahwa keterlambatan terjadi karena jumlah pemohon meningkat dan warga diminta memaklumi.',
                ],
                'scores' => ['A' => 3, 'B' => 1, 'C' => 4, 'D' => 5, 'E' => 2],
                'explanation' => "Kata kunci: Pengelolaan pengaduan; respons publik yang sopan; tindak lanjut; akuntabilitas; tidak defensif\n\nPrinsip: keluhan ditanggapi cepat, sopan, terbuka, dan ditindaklanjuti.\n• A (3): berhati-hati, tetapi pimpinan sudah meminta Anda menanggapi dan viral butuh respons segera.\n• B (1): membungkam kritik.\n• C (4): menyelesaikan kasus, tetapi publik tidak melihat respons instansi.\n• D (5): respons publik sopan, data dikumpulkan secara privat, ditindaklanjuti, dan dilaporkan hasilnya.\n• E (2): defensif dan meminta warga memaklumi.",
            ],
            72 => [
                'sub_category' => 'Pelayanan publik',
                'question_text' => 'Tepat saat jam istirahat, seorang warga yang datang dari jauh baru tiba dan meminta dilayani, sementara loket terjadwal tutup satu jam.',
                'options' => [
                    'A' => 'Menjelaskan bahwa loket sedang istirahat dan meminta warga kembali setelah layanan dibuka.',
                    'B' => 'Meminta warga menitipkan berkas di meja tanpa pencatatan dan menunggu kabar.',
                    'C' => 'Menyapa warga dan mempersilakan menunggu di ruang tunggu sambil memberi tahu kapan layanan dibuka.',
                    'D' => 'Menyapa warga, memeriksa urusannya, lalu melayaninya segera bila singkat atau mengatur rekan piket agar ia tidak menunggu lama.',
                    'E' => 'Meminta satpam menyampaikan kepada warga bahwa loket tutup sementara.',
                ],
                'scores' => ['A' => 3, 'B' => 1, 'C' => 4, 'D' => 5, 'E' => 2],
                'explanation' => "Kata kunci: Pelayanan prima; fleksibilitas dalam aturan; piket; empati kepada warga dari jauh\n\nPrinsip: jam istirahat dihormati, tetapi pelayanan tidak boleh mengorbankan warga yang berkepentingan mendesak.\n• A (3): sesuai aturan tetapi kurang empatik.\n• B (1): tidak tercatat, berisiko hilang.\n• C (4): ramah dan memberi kepastian, tetapi tidak berupaya mempercepat layanan.\n• D (5): menilai urgensi dan mengatur solusi (layani singkat atau piket).\n• E (2): mendelegasikan komunikasi dan kesan tidak peduli.",
            ],
            73 => [
                'sub_category' => 'Pelayanan publik',
                'question_text' => 'Anda petugas layanan pengaduan. Seorang warga mengadukan jalan rusak yang membahayakan pengendara dan menyebut sudah dua minggu tidak ada tanggapan. Jalan itu bukan kewenangan dinas Anda, melainkan dinas pekerjaan umum.',
                'options' => [
                    'A' => 'Meneruskan pengaduan beserta data lokasi dan foto kepada dinas yang berwenang, memberi tahu warga tentang tindak lanjutnya, dan memantau hingga ada tanggapan.',
                    'B' => 'Menyarankan warga memperbaiki jalan secara swadaya karena penanganan dinas biasanya lama.',
                    'C' => 'Menutup pengaduan sebagai selesai karena di luar kewenangan agar tidak menurunkan capaian penyelesaian dinas Anda.',
                    'D' => 'Membalas bahwa pengaduan bukan kewenangan dinas Anda dan menyarankan warga menghubungi dinas yang berwenang.',
                    'E' => 'Meneruskan pengaduan ke dinas yang berwenang dan memberi tahu warga bahwa pengaduannya telah dialihkan.',
                ],
                'scores' => ['A' => 5, 'B' => 2, 'C' => 1, 'D' => 3, 'E' => 4],
                'explanation' => "Kata kunci: Pengaduan lintas instansi; tindak lanjut; pemantauan; akuntabilitas; integritas laporan kinerja\n\nPrinsip: pengaduan harus tuntas sampai ada tindak lanjut, walau di luar kewenangan.\n• A (5): meneruskan dengan data lengkap, memberi tahu warga, dan memantau.\n• B (2): mengalihkan tanggung jawab ke warga dan berisiko membahayakan.\n• C (1): memanipulasi capaian kinerja.\n• D (3): jujur tetapi menyerahkan beban kepada warga.\n• E (4): meneruskan dan memberi tahu, tetapi tanpa data pendukung dan pemantauan.",
            ],

            // Jejaring kerja (74-81)
            74 => [
                'sub_category' => 'Jejaring kerja',
                'question_text' => 'Anda mendapat beban tugas tim jauh lebih banyak daripada rekan lain karena dianggap cepat bekerja. Tenggat tinggal beberapa hari dan Anda mulai kewalahan.',
                'options' => [
                    'A' => 'Mengerjakan seluruh tugas dengan lembur agar target tercapai, lalu menyampaikan keberatan setelah proyek selesai.',
                    'B' => 'Menyampaikan kepada ketua tim dengan data beban kerja masing-masing dan mengusulkan pembagian ulang yang tetap mencapai target.',
                    'C' => 'Meminta rekan yang bebannya lebih ringan membantu secara langsung, lalu memberi tahu ketua tim hasilnya.',
                    'D' => 'Menolak sebagian tugas tanpa penjelasan karena merasa pembagiannya tidak adil.',
                    'E' => 'Menurunkan kualitas sebagian pekerjaan agar semua tugas selesai tepat waktu.',
                ],
                'scores' => ['A' => 3, 'B' => 5, 'C' => 4, 'D' => 2, 'E' => 1],
                'explanation' => "Kata kunci: Komunikasi dengan atasan; data; pembagian kerja adil; target tim; komunikasi tepat waktu\n\nPrinsip: masalah beban kerja disampaikan kepada ketua tim secara dini, berbasis data, dan berorientasi target.\n• A (3): target tercapai, tetapi keberatan terlambat dan berisiko kelelahan.\n• B (5): jalur yang benar, berbasis data, dan solusi tetap mencapai target.\n• C (4): kolaboratif, tetapi melangkahi ketua tim sebelum melapor.\n• D (2): menolak tanpa penjelasan merusak kerja sama.\n• E (1): mengorbankan kualitas.",
            ],
            75 => [
                'sub_category' => 'Jejaring kerja',
                'question_text' => 'Dalam rapat, gagasan Anda dikritik keras oleh rekan dari divisi lain di depan peserta.',
                'options' => [
                    'A' => 'Menanggapi kritik dengan tenang dan menegaskan alasan gagasan Anda tanpa membuka ruang revisi.',
                    'B' => 'Menerima kritik dan menyatakan akan merevisi gagasan, lalu membahasnya terpisah dengan rekan tersebut.',
                    'C' => 'Mendengarkan kritik sampai selesai, menanggapi substansinya dengan data, dan mengajak rekan itu berdiskusi lanjut agar gagasan diperbaiki bersama.',
                    'D' => 'Menyampaikan bahwa kritik sebaiknya disampaikan secara tertutup agar tidak menjatuhkan rekan.',
                    'E' => 'Membalas kritik dengan menyebut kelemahan pekerjaan rekan tersebut di rapat yang sama.',
                ],
                'scores' => ['A' => 3, 'B' => 4, 'C' => 5, 'D' => 2, 'E' => 1],
                'explanation' => "Kata kunci: Kontrol emosi; menerima kritik; berbasis data; kolaborasi lintas divisi\n\nPrinsip: tanggapi substansi, bukan orangnya, dan jadikan kritik bahan perbaikan bersama.\n• A (3): tenang, tetapi menutup ruang masukan.\n• B (4): terbuka pada kritik, tetapi langsung setuju merevisi tanpa menilai substansinya.\n• C (5): mendengar, menjawab dengan data, dan mengajak berdiskusi.\n• D (2): menegur rekan, bersifat defensif.\n• E (1): serangan balik.",
            ],
            76 => [
                'sub_category' => 'Jejaring kerja',
                'question_text' => 'Staf instansi mitra menghubungi Anda lewat pesan pribadi dan meminta data internal kantor Anda untuk proyek bersama, dengan alasan "biasanya juga saling berbagi".',
                'options' => [
                    'A' => 'Mengarahkan staf tersebut mengirim surat resmi kepada atasan Anda sebelum data apa pun diberikan.',
                    'B' => 'Menjelaskan bahwa permintaan data perlu melalui mekanisme resmi, lalu membantu menyiapkan permohonan dan memberikan data yang diizinkan atasan.',
                    'C' => 'Menunda membalas pesan itu agar tidak terjadi kesalahpahaman tentang kewenangan.',
                    'D' => 'Mengirim data yang diminta karena proyek ini adalah kepentingan bersama.',
                    'E' => 'Memberikan sebagian data yang tidak terlalu sensitif untuk menunjukkan itikad baik.',
                ],
                'scores' => ['A' => 4, 'B' => 5, 'C' => 3, 'D' => 1, 'E' => 2],
                'explanation' => "Kata kunci: Keamanan informasi; jalur resmi; kerja sama antarinstansi; kewenangan data\n\nPrinsip: data internal hanya dibagikan lewat mekanisme resmi dengan izin berwenang, tetapi kerja sama tetap difasilitasi.\n• A (4): benar prosedurnya, tetapi kurang membantu.\n• B (5): jalur resmi, membantu menyiapkan permohonan, dan hanya memberi data yang diizinkan.\n• C (3): tidak melanggar, tetapi tidak responsif.\n• D (1): membocorkan data tanpa izin.\n• E (2): tetap membagikan tanpa izin.",
            ],
            77 => [
                'sub_category' => 'Jejaring kerja',
                'question_text' => 'Anda ketua tim digitalisasi layanan. Dua anggota berselisih soal pendekatan teknis: satu ingin membangun sistem sendiri, satu ingin memakai platform yang sudah ada. Perselisihan itu memperlambat tim dan tenggat tinggal dua minggu.',
                'options' => [
                    'A' => 'Meminta tiap anggota menyusun ringkasan kelebihan dan kekurangan usulannya, lalu memutuskan sendiri berdasarkan ringkasan itu.',
                    'B' => 'Membagi tim menjadi dua kelompok agar masing-masing mengerjakan pendekatannya dan memilih yang terbaik nanti.',
                    'C' => 'Mempertemukan keduanya, menyepakati kriteria penilaian (waktu, biaya, keamanan), memutuskan bersama berdasarkan kriteria itu, dan mencatat alasannya.',
                    'D' => 'Memilih pendekatan yang lebih cepat dikerjakan agar tenggat terjaga dan meminta kedua pihak mengikutinya.',
                    'E' => 'Menyerahkan keputusan kepada anggota yang lebih senior tanpa pembahasan agar perselisihan cepat berhenti.',
                ],
                'scores' => ['A' => 4, 'B' => 2, 'C' => 5, 'D' => 3, 'E' => 1],
                'explanation' => "Kata kunci: Kepemimpinan; keputusan berbasis kriteria objektif; partisipatif; dokumentasi alasan\n\nPrinsip: pemimpin memfasilitasi keputusan objektif yang diterima semua pihak dalam waktu terbatas.\n• A (4): berbasis data, tetapi pemimpin memutuskan sendiri tanpa dialog.\n• B (2): memboroskan sumber daya saat waktu tinggal dua minggu.\n• C (5): kriteria disepakati, keputusan bersama, dan alasan dicatat.\n• D (3): sepihak dengan satu kriteria saja (kecepatan).\n• E (1): menghindari tanggung jawab sebagai pemimpin.",
            ],
            78 => [
                'sub_category' => 'Jejaring kerja',
                'question_text' => 'Rekan dari instansi lain terlambat hadir pada rapat bersama tiga kali berturut-turut.',
                'options' => [
                    'A' => 'Menyampaikan kepada ketua rapat agar kehadiran tiap instansi dicatat dan dilaporkan.',
                    'B' => 'Menegur rekan itu di grup rapat agar semua anggota mengetahui kebiasaannya.',
                    'C' => 'Memulai rapat tanpa menunggu dan meringkas hasilnya untuk rekan itu setelah rapat.',
                    'D' => 'Mengirim pengingat satu hari sebelum rapat dan mengonfirmasi kehadirannya.',
                    'E' => 'Menemui rekan itu, menanyakan kendalanya, dan menyepakati jadwal atau cara bergabung yang memungkinkan ia hadir tepat waktu.',
                ],
                'scores' => ['A' => 2, 'B' => 1, 'C' => 3, 'D' => 4, 'E' => 5],
                'explanation' => "Kata kunci: Komunikasi interpersonal; mencari akar masalah; kolaborasi lintas instansi; menjaga hubungan\n\nPrinsip: selesaikan akar masalah secara personal dan solutif, bukan menyalahkan di depan umum.\n• A (2): bersifat administratif, tidak menyelesaikan penyebab.\n• B (1): mempermalukan di depan umum.\n• C (3): menjaga jalannya rapat, tetapi tidak menyelesaikan masalah.\n• D (4): preventif dan sopan, tetapi tanpa mengetahui penyebab.\n• E (5): menggali kendala dan menyepakati solusi.",
            ],
            79 => [
                'sub_category' => 'Jejaring kerja',
                'question_text' => 'Anda menemukan template laporan yang memangkas waktu kerja Anda hampir separuh. Rekan menyarankan menyimpannya sendiri agar kinerja Anda tampak menonjol.',
                'options' => [
                    'A' => 'Membagikan template itu kepada seluruh tim, menjelaskan cara memakainya, dan memberi tahu atasan agar dapat dipakai lebih luas.',
                    'B' => 'Membagikan template kepada rekan satu bidang yang membutuhkannya dan mengajarkan cara memakainya.',
                    'C' => 'Menyimpannya untuk diri sendiri agar capaian kinerja Anda tetap lebih baik daripada rekan lain.',
                    'D' => 'Membagikan template hanya kepada rekan dekat agar tidak menimbulkan kecemburuan.',
                    'E' => 'Menunggu instruksi atasan tentang berbagi praktik kerja sebelum membagikannya.',
                ],
                'scores' => ['A' => 5, 'B' => 4, 'C' => 1, 'D' => 2, 'E' => 3],
                'explanation' => "Kata kunci: Berbagi pengetahuan; kolaborasi; kepentingan organisasi di atas pribadi; inovasi\n\nPrinsip: praktik baik dibagikan agar kinerja organisasi meningkat.\n• A (5): seluruh tim, ada panduan, dan dilaporkan ke atasan.\n• B (4): berbagi, tetapi terbatas.\n• C (1): egois.\n• D (2): pilih kasih.\n• E (3): tidak merugikan, tetapi pasif, padahal berbagi tidak perlu menunggu perintah.",
            ],
            80 => [
                'sub_category' => 'Jejaring kerja',
                'question_text' => 'Dua rekan Anda berselisih dan tidak saling bicara, padahal keduanya harus berkoordinasi dalam tugas yang sama dengan Anda.',
                'options' => [
                    'A' => 'Mempertemukan keduanya secara netral, mengajak fokus pada tujuan tugas, dan menyepakati pola koordinasi yang jelas.',
                    'B' => 'Mendukung salah satu pihak yang menurut Anda lebih benar agar perselisihan cepat selesai.',
                    'C' => 'Meminta ketua tim menunjuk koordinator yang menengahi mereka.',
                    'D' => 'Menceritakan perselisihan itu kepada rekan lain untuk mencari dukungan agar keduanya berdamai.',
                    'E' => 'Menjadi penghubung pesan antara keduanya agar pekerjaan tetap berjalan.',
                ],
                'scores' => ['A' => 5, 'B' => 1, 'C' => 4, 'D' => 2, 'E' => 3],
                'explanation' => "Kata kunci: Mediasi; netralitas; fokus pada tujuan; mengelola konflik\n\nPrinsip: konflik rekan dikelola secara netral dan berorientasi tugas.\n• A (5): menengahi langsung, netral, dan menetapkan pola koordinasi.\n• B (1): memihak memperparah konflik.\n• C (4): melibatkan atasan secara tepat, tetapi tidak berinisiatif lebih dulu.\n• D (2): bergosip.\n• E (3): pekerjaan jalan, tetapi konflik tidak selesai dan beban pada Anda.",
            ],
            81 => [
                'sub_category' => 'Jejaring kerja',
                'question_text' => 'Anda mewakili instansi dalam program edukasi bersama sebuah komunitas lokal. Komunitas meminta aula kantor dipakai gratis untuk acara besar mereka bulan depan. Menurut aturan, aset kantor untuk kegiatan di luar tugas dinas harus melalui persetujuan resmi, dan Anda ingin hubungan baik tetap terjaga.',
                'options' => [
                    'A' => 'Mengizinkan penggunaan aula secara tidak resmi dengan syarat acara tidak mengganggu kegiatan kantor.',
                    'B' => 'Menjelaskan aturan penggunaan aset dan menyarankan komunitas mencari tempat lain.',
                    'C' => 'Menjelaskan aturan penggunaan aset dengan ramah, membantu komunitas mengajukan permohonan resmi kepada pimpinan, dan menawarkan alternatif tempat bila permohonan tidak disetujui.',
                    'D' => 'Menyampaikan permintaan komunitas kepada pimpinan dan menunggu keputusan, lalu memberi tahu hasilnya.',
                    'E' => 'Menyerahkan kunci aula kepada komunitas karena program kerja sama ini adalah kepentingan bersama.',
                ],
                'scores' => ['A' => 2, 'B' => 3, 'C' => 5, 'D' => 4, 'E' => 1],
                'explanation' => "Kata kunci: Pengelolaan aset negara; kepatuhan aturan; menjaga hubungan baik; solusi alternatif\n\nPrinsip: aset negara hanya dipakai lewat persetujuan resmi, tetapi relasi dengan mitra dijaga lewat bantuan dan alternatif.\n• A (2): izin tidak resmi melanggar aturan.\n• B (3): patuh, tetapi tidak membantu dan merusak hubungan.\n• C (5): patuh, ramah, membantu proses, dan ada alternatif.\n• D (4): prosedural, tetapi pasif tanpa penjelasan aturan ke komunitas.\n• E (1): menyalahgunakan aset.",
            ],

            // Sosial budaya (82-88)
            82 => [
                'sub_category' => 'Sosial budaya',
                'question_text' => 'Seorang rekan yang berbeda agama mengundang Anda ke perayaan hari besarnya di rumah. Beberapa rekan lain ragu menghadiri karena takut dianggap ikut beribadah.',
                'options' => [
                    'A' => 'Menolak dengan halus dengan alasan kesibukan agar tidak ada kesalahpahaman soal keyakinan.',
                    'B' => 'Menerima undangan dan hadir sebentar untuk menyampaikan ucapan selamat serta menjaga hubungan baik.',
                    'C' => 'Meminta rekan lain mewakili Anda hadir agar Anda tidak perlu menjelaskan alasan.',
                    'D' => 'Menerima undangan, hadir untuk berbaur, dan menyampaikan dengan santun bila ada bagian ritual yang tidak dapat Anda ikuti.',
                    'E' => 'Menolak undangan dan menyampaikan bahwa Anda tidak menghadiri acara agama lain.',
                ],
                'scores' => ['A' => 3, 'B' => 4, 'C' => 2, 'D' => 5, 'E' => 1],
                'explanation' => "Kata kunci: Toleransi; menghargai perbedaan; batas keyakinan pribadi; komunikasi santun\n\nPrinsip: hadir sebagai bentuk silaturahmi dan toleransi tanpa mengorbankan keyakinan sendiri, dengan komunikasi yang jelas.\n• A (3): menolak dengan alasan tidak jujur.\n• B (4): hadir, tetapi singkat dan kurang berbaur.\n• C (2): menghindar.\n• D (5): hadir, berbaur, dan jelas dalam batas ritual.\n• E (1): intoleran.",
            ],
            83 => [
                'sub_category' => 'Sosial budaya',
                'question_text' => 'Seorang warga memanggil Anda dengan sapaan khas daerahnya yang bagi Anda terdengar kasar, padahal di daerahnya itu sapaan akrab.',
                'options' => [
                    'A' => 'Menegur warga bahwa sapaan itu kasar dan tidak pantas digunakan di kantor.',
                    'B' => 'Menerima sapaan itu dan tetap melayani dengan baik tanpa menanyakan artinya.',
                    'C' => 'Menanyakan arti sapaan itu dengan ramah, menanggapi dengan senang hati, dan menyesuaikan cara berkomunikasi dengan warga.',
                    'D' => 'Meminta warga memakai sapaan yang lebih sopan agar sesuai dengan suasana kantor.',
                    'E' => 'Meminta rekan setempat menjelaskan arti sapaan itu setelah warga pergi.',
                ],
                'scores' => ['A' => 1, 'B' => 4, 'C' => 5, 'D' => 2, 'E' => 3],
                'explanation' => "Kata kunci: Sensitivitas budaya; komunikasi adaptif; tidak menghakimi; pelayanan ramah\n\nPrinsip: pahami konteks budaya sebelum menilai, dan beradaptasi.\n• A (1): menghakimi dan menyinggung.\n• B (4): menerima dan melayani, tetapi tanpa memahami.\n• C (5): bertanya ramah, merespons, dan menyesuaikan komunikasi.\n• D (2): memaksakan standar sendiri.\n• E (3): ingin memahami, tetapi tidak bersama warga di saat itu.",
            ],
            84 => [
                'sub_category' => 'Sosial budaya',
                'question_text' => 'Seorang rekan baru dari komunitas minoritas mengenakan busana khas daerahnya pada hari Jumat. Beberapa rekan berbisik dan menganggapnya aneh, padahal aturan seragam kantor tidak melarang busana tersebut.',
                'options' => [
                    'A' => 'Ikut membicarakan busana itu karena menurut Anda tampilan seperti itu kurang lazim di kantor.',
                    'B' => 'Menyarankan rekan itu menyesuaikan busana dengan mayoritas agar cepat diterima.',
                    'C' => 'Menyapa rekan baru itu dan menanyakan apakah ia merasa nyaman di lingkungan kerja yang baru.',
                    'D' => 'Menyapa rekan itu dengan ramah, mengingatkan rekan yang berbisik bahwa tidak ada aturan yang dilanggar, dan mengajak mereka mengenal budayanya.',
                    'E' => 'Mengabaikan bisik-bisik tersebut karena rekan baru itu tampak tidak terganggu.',
                ],
                'scores' => ['A' => 1, 'B' => 2, 'C' => 4, 'D' => 5, 'E' => 3],
                'explanation' => "Kata kunci: Inklusivitas; anti diskriminasi; menghargai identitas budaya; peran aktif\n\nPrinsip: lingkungan kerja inklusif: dukung rekan, luruskan sikap yang keliru, dan bangun pemahaman.\n• A (1): ikut mendiskriminasi.\n• B (2): meminta minoritas menyesuaikan diri tanpa dasar aturan.\n• C (4): empatik, tetapi tidak menghentikan bisik-bisik.\n• D (5): menyapa, meluruskan, dan mengedukasi.\n• E (3): netral, tetapi pembiaran.",
            ],
            85 => [
                'sub_category' => 'Sosial budaya',
                'question_text' => 'Anda ASN fasilitator di sebuah desa majemuk. Kepala desa menetapkan jadwal musyawarah pada hari ibadah salah satu kelompok minoritas. Kelompok itu keberatan tetapi sungkan menyampaikannya langsung, dan Anda mengetahuinya dari warga.',
                'options' => [
                    'A' => 'Menemui kepala desa dan perwakilan kelompok minoritas, lalu mengusulkan jadwal alternatif yang tidak bertepatan dengan ibadah dan disepakati bersama.',
                    'B' => 'Tetap menjalankan musyawarah sesuai jadwal karena kepala desa telah menetapkannya.',
                    'C' => 'Meminta kelompok minoritas mengirim perwakilan saja agar musyawarah tetap berjalan.',
                    'D' => 'Menyampaikan keberatan kelompok itu kepada kepala desa dan menyerahkan keputusan jadwal kepadanya.',
                    'E' => 'Menyarankan kelompok minoritas menyampaikan sendiri keberatannya di forum musyawarah.',
                ],
                'scores' => ['A' => 5, 'B' => 1, 'C' => 2, 'D' => 4, 'E' => 3],
                'explanation' => "Kata kunci: Fasilitasi inklusif; kebebasan beribadah; musyawarah; menjembatani pihak yang sungkan\n\nPrinsip: fasilitator menjamin partisipasi semua kelompok dan menjaga kebebasan beribadah dengan mempertemukan para pihak.\n• A (5): mempertemukan kedua pihak dan menghasilkan jadwal alternatif yang disepakati.\n• B (1): mengabaikan hak ibadah dan partisipasi.\n• C (2): partisipasi minoritas direduksi.\n• D (4): menyampaikan aspirasi, tetapi tidak memfasilitasi kesepakatan.\n• E (3): menyuruh minoritas yang sungkan tampil sendiri.",
            ],
            86 => [
                'sub_category' => 'Sosial budaya',
                'question_text' => 'Anda menyusun daftar panitia acara kantor. Anda tergoda memilih rekan sesuku karena lebih mudah berkomunikasi.',
                'options' => [
                    'A' => 'Memilih panitia berdasarkan kompetensi tanpa mempertimbangkan keberagaman latar belakang.',
                    'B' => 'Menyusun panitia berdasarkan kompetensi dan kebutuhan acara, serta memastikan beragam bidang dan latar belakang terlibat.',
                    'C' => 'Memilih rekan sesuku karena lebih mudah berkomunikasi dan lebih cepat bekerja sama.',
                    'D' => 'Memilih rekan yang sudah dikenal baik agar koordinasi cepat, dengan tetap menyertakan satu atau dua orang dari latar belakang lain.',
                    'E' => 'Menghindari rekan dari suku tertentu karena pernah mengalami kesulitan bekerja sama dengan mereka.',
                ],
                'scores' => ['A' => 4, 'B' => 5, 'C' => 2, 'D' => 3, 'E' => 1],
                'explanation' => "Kata kunci: Meritokrasi; keberagaman; anti nepotisme/primordialisme; kesetaraan kesempatan\n\nPrinsip: seleksi berdasar kompetensi dan kebutuhan, dengan keterlibatan beragam latar belakang.\n• A (4): adil secara kompetensi, tetapi tidak memperhatikan inklusi.\n• B (5): kompetensi dan keberagaman.\n• C (2): primordialisme.\n• D (3): berbasis kenalan, dengan keberagaman yang bersifat simbolis.\n• E (1): diskriminatif.",
            ],
            87 => [
                'sub_category' => 'Sosial budaya',
                'question_text' => 'Seorang peserta pelatihan dari wilayah timur Indonesia dikomentari "logatnya lucu" oleh peserta lain, dan beberapa tertawa.',
                'options' => [
                    'A' => 'Mengingatkan peserta yang berkomentar bahwa logat adalah bagian dari identitas daerah.',
                    'B' => 'Menyapa peserta itu dengan hangat, mengingatkan peserta lain dengan santun agar tidak menjadikan logat bahan candaan, dan mengajak semua kembali berdiskusi.',
                    'C' => 'Menyarankan peserta itu berlatih berbicara tanpa logat agar tidak menjadi bahan candaan.',
                    'D' => 'Mengalihkan topik agar suasana tidak canggung.',
                    'E' => 'Ikut tertawa sebentar agar suasana mencair lalu melanjutkan pelatihan.',
                ],
                'scores' => ['A' => 4, 'B' => 5, 'C' => 2, 'D' => 3, 'E' => 1],
                'explanation' => "Kata kunci: Anti perundungan; menghargai identitas daerah; empati; menegur dengan santun\n\nPrinsip: dukung korban, luruskan pelaku dengan santun, pulihkan suasana belajar.\n• A (4): meluruskan, tetapi tidak merangkul peserta yang dikomentari.\n• B (5): merangkul, mengingatkan, dan melanjutkan kegiatan.\n• C (2): menyalahkan korban.\n• D (3): menghindar tanpa meluruskan.\n• E (1): ikut mengolok.",
            ],
            88 => [
                'sub_category' => 'Sosial budaya',
                'question_text' => 'Anda pindah ke kota baru. Tetangga mengadakan gotong royong rutin setiap Minggu pagi, sementara Anda bekerja shift malam dan butuh istirahat.',
                'options' => [
                    'A' => 'Menjelaskan kepada tetangga bahwa waktu istirahat Anda terbatas sehingga tidak bisa ikut.',
                    'B' => 'Mengikuti gotong royong setiap Minggu meskipun kelelahan agar diterima warga.',
                    'C' => 'Tidak ikut gotong royong dan tidak menjelaskan apa pun karena tidak ada aturan yang mewajibkan.',
                    'D' => 'Menyumbang dana untuk kegiatan itu tetapi tidak ikut bekerja karena kelelahan.',
                    'E' => 'Menyampaikan kondisi shift Anda kepada ketua RT, ikut gotong royong sesekali, dan berkontribusi dengan cara lain seperti konsumsi atau iuran.',
                ],
                'scores' => ['A' => 3, 'B' => 2, 'C' => 1, 'D' => 4, 'E' => 5],
                'explanation' => "Kata kunci: Gotong royong; adaptasi sosial; komunikasi dengan tokoh lingkungan; keseimbangan tugas dan kesehatan\n\nPrinsip: berintegrasi dengan lingkungan lewat komunikasi dan kontribusi yang realistis.\n• A (3): jujur, tetapi tanpa kontribusi.\n• B (2): tidak berkelanjutan dan dapat mengganggu pekerjaan dan kesehatan.\n• C (1): tidak komunikatif dan tidak berkontribusi.\n• D (4): berkontribusi, tetapi tanpa komunikasi.\n• E (5): komunikasi, partisipasi sesekali, dan kontribusi alternatif.",
            ],

            // Teknologi informasi dan komunikasi (89-96)
            89 => [
                'sub_category' => 'Teknologi informasi dan komunikasi',
                'question_text' => 'Instansi Anda mulai memakai tanda tangan digital. Seorang rekan senior menolak karena merasa tanda tangan basah lebih sah.',
                'options' => [
                    'A' => 'Menjelaskan dasar penggunaan tanda tangan digital di instansi, mendampingi rekan mencobanya, dan menyediakan panduan singkat.',
                    'B' => 'Menyetujui rekan itu tetap memakai tanda tangan basah untuk seluruh dokumennya.',
                    'C' => 'Menyerahkan penyelesaiannya kepada tim TI karena itu urusan sistem.',
                    'D' => 'Menandatangani dokumen rekan itu secara digital atas namanya agar prosesnya cepat.',
                    'E' => 'Menjelaskan manfaatnya dan menyarankan rekan mencobanya perlahan sambil tetap mencetak dokumen sebagai arsip.',
                ],
                'scores' => ['A' => 5, 'B' => 3, 'C' => 2, 'D' => 1, 'E' => 4],
                'explanation' => "Kata kunci: Adopsi teknologi; tanda tangan elektronik sah menurut UU ITE; edukasi; pendampingan; tidak memalsukan tanda tangan\n\nPrinsip: transformasi digital dijalankan dengan edukasi dan pendampingan berdasarkan dasar hukum yang jelas (tanda tangan elektronik memiliki kekuatan hukum menurut UU ITE bila memenuhi persyaratannya).\n• A (5): dasar, pendampingan, dan panduan.\n• B (3): pembiaran menghambat transformasi.\n• C (2): lepas tangan.\n• D (1): memalsukan tanda tangan.\n• E (4): persuasif, tetapi tanpa dasar dan pendampingan, serta mempertahankan cetak ganda.",
            ],
            90 => [
                'sub_category' => 'Teknologi informasi dan komunikasi',
                'question_text' => 'Anda menerima berkas Excel dari pihak luar yang meminta makro diaktifkan agar data dapat dilihat.',
                'options' => [
                    'A' => 'Membalas pengirim agar mengirim ulang berkas tanpa makro.',
                    'B' => 'Mengaktifkan makro karena pengirim adalah instansi yang sering bermitra.',
                    'C' => 'Tidak mengaktifkan makro dan membuka berkas hanya di komputer terpisah yang tidak tersambung ke jaringan kantor.',
                    'D' => 'Mengaktifkan makro hanya setelah memastikan antivirus komputer aktif.',
                    'E' => 'Tidak mengaktifkan makro, memverifikasi pengirim lewat kanal lain, memindai berkas, dan melaporkannya ke bagian TI.',
                ],
                'scores' => ['A' => 4, 'B' => 1, 'C' => 3, 'D' => 2, 'E' => 5],
                'explanation' => "Kata kunci: Keamanan siber; makro berbahaya; verifikasi pengirim; pelaporan insiden\n\nPrinsip: makro dari pihak luar adalah vektor malware umum; tangani dengan verifikasi, pemindaian, dan pelaporan.\n• A (4): aman, tetapi tidak memverifikasi atau melapor (akun pengirim bisa saja diretas).\n• B (1): kepercayaan tanpa verifikasi.\n• C (3): isolasi baik, tetapi tidak praktis dan tidak melapor.\n• D (2): antivirus tidak menjamin aman.\n• E (5): menolak makro, verifikasi kanal lain, pemindaian, dan lapor TI.",
            ],
            91 => [
                'sub_category' => 'Teknologi informasi dan komunikasi',
                'question_text' => 'Anda ditugaskan membuat laporan monitoring dari 50 formulir manual yang menumpuk setiap bulan. Anda tahu spreadsheet berformula dan formulir daring bisa menghemat waktu, tetapi atasan terbiasa dengan format cetak.',
                'options' => [
                    'A' => 'Mengerjakan laporan versi digital secara diam-diam dan hanya menyerahkan versi cetaknya kepada atasan.',
                    'B' => 'Mengusulkan perubahan secara lisan kepada atasan dengan menjelaskan penghematan waktunya.',
                    'C' => 'Membuat contoh kecil dengan data bulan lalu, menunjukkannya kepada atasan, dan mengusulkan penerapan bertahap sambil tetap menyediakan format cetak.',
                    'D' => 'Mengganti seluruh format laporan menjadi digital tanpa memberi tahu atasan agar lebih efisien.',
                    'E' => 'Tetap membuat laporan secara manual karena atasan sudah terbiasa dengan format cetak.',
                ],
                'scores' => ['A' => 2, 'B' => 4, 'C' => 5, 'D' => 1, 'E' => 3],
                'explanation' => "Kata kunci: Inovasi; efisiensi; pembuktian (prototipe); persuasi atasan; perubahan bertahap\n\nPrinsip: inovasi diusulkan secara terbuka, dibuktikan dengan contoh nyata, dan diterapkan bertahap tanpa memutus kebiasaan atasan.\n• A (2): tidak transparan.\n• B (4): terbuka, tetapi hanya lisan tanpa bukti.\n• C (5): prototipe, transparan, bertahap, dan tetap menyediakan format cetak.\n• D (1): mengubah sepihak.\n• E (3): aman tetapi tanpa inisiatif perbaikan.",
            ],
            92 => [
                'sub_category' => 'Teknologi informasi dan komunikasi',
                'question_text' => 'Anda perlu membagikan draf kebijakan internal yang belum final kepada narasumber luar untuk meminta masukan.',
                'options' => [
                    'A' => 'Meminta izin atasan, menandai dokumen sebagai draf terbatas, lalu mengirimkannya lewat kanal resmi dengan akses yang dibatasi.',
                    'B' => 'Mengunggah dokumen ke penyimpanan daring publik dan membagikan tautannya kepada narasumber.',
                    'C' => 'Mengirim dokumen lewat email resmi dengan catatan agar tidak disebarkan lebih lanjut.',
                    'D' => 'Mengirim dokumen lewat aplikasi pesan pribadi agar narasumber cepat menerimanya.',
                    'E' => 'Meminta narasumber membaca dokumen di kantor tanpa salinan.',
                ],
                'scores' => ['A' => 5, 'B' => 1, 'C' => 4, 'D' => 2, 'E' => 3],
                'explanation' => "Kata kunci: Klasifikasi informasi; izin atasan; kanal resmi; akses terbatas; kerahasiaan draf\n\nPrinsip: dokumen internal non-final dibagikan setelah izin, dengan penandaan dan pembatasan akses melalui kanal resmi.\n• A (5): izin, penandaan, kanal resmi, akses terbatas.\n• B (1): akses publik membuka kebocoran.\n• C (4): kanal resmi dengan catatan, tetapi tanpa izin dan pembatasan akses.\n• D (2): kanal pribadi tidak aman.\n• E (3): aman, tetapi tidak praktis dan tanpa izin.",
            ],
            93 => [
                'sub_category' => 'Teknologi informasi dan komunikasi',
                'question_text' => 'Anda mengelola akun media sosial resmi kantor. Atasan meminta pengumuman diunggah segera, padahal informasinya belum diverifikasi bagian teknis.',
                'options' => [
                    'A' => 'Menyiapkan unggahan dan menunggu atasan mengonfirmasi ulang sebelum diunggah.',
                    'B' => 'Memverifikasi informasi kepada bagian teknis lebih dulu, menyampaikan alasannya kepada atasan, dan mengunggah setelah informasi benar.',
                    'C' => 'Mengunggah sesuai permintaan atasan dan menghapusnya bila ternyata keliru.',
                    'D' => 'Mengunggah pengumuman dengan keterangan "informasi sementara" lalu memperbaikinya setelah diverifikasi.',
                    'E' => 'Mengunggah informasi dari sumber tidak resmi karena lebih cepat didapat.',
                ],
                'scores' => ['A' => 4, 'B' => 5, 'C' => 2, 'D' => 3, 'E' => 1],
                'explanation' => "Kata kunci: Akurasi informasi publik; verifikasi; etika media sosial resmi; komunikasi dengan atasan\n\nPrinsip: akun resmi instansi hanya memuat informasi terverifikasi; sampaikan alasan kepada atasan dengan santun.\n• A (4): tidak mengunggah informasi tak terverifikasi, tetapi tidak aktif memverifikasi.\n• B (5): verifikasi, komunikasi dengan atasan, lalu unggah.\n• C (2): informasi keliru sempat tersebar.\n• D (3): ada penandaan, tetapi tetap mengunggah yang belum valid.\n• E (1): sumber tidak resmi.",
            ],
            94 => [
                'sub_category' => 'Teknologi informasi dan komunikasi',
                'question_text' => 'Anda ingin memakai AI generatif untuk merangkum dokumen kantor yang bersifat internal.',
                'options' => [
                    'A' => 'Memakai AI hanya untuk dokumen yang tidak berlabel rahasia dan memeriksa hasilnya.',
                    'B' => 'Menyalin dokumen ke alat AI publik karena ringkasannya hanya untuk keperluan internal.',
                    'C' => 'Menghapus nama dan angka sensitif dari dokumen, lalu memakai alat AI publik dan memeriksa hasil ringkasan.',
                    'D' => 'Memastikan kebijakan instansi, memakai alat yang disetujui atau data yang sudah dianonimkan, dan memeriksa hasil ringkasan sebelum dipakai.',
                    'E' => 'Memasukkan seluruh dokumen termasuk data pegawai agar ringkasannya akurat.',
                ],
                'scores' => ['A' => 3, 'B' => 2, 'C' => 4, 'D' => 5, 'E' => 1],
                'explanation' => "Kata kunci: Tata kelola AI; kebijakan instansi; perlindungan data; anonimisasi; verifikasi keluaran AI\n\nPrinsip: gunakan AI sesuai kebijakan, lindungi data, dan periksa hasilnya.\n• A (3): sebagian hati-hati, tetapi tanpa memastikan kebijakan dan alat.\n• B (2): data internal ke layanan publik berisiko bocor.\n• C (4): anonimisasi baik, tetapi tidak memastikan kebijakan dan alat yang boleh dipakai.\n• D (5): kebijakan, alat disetujui atau data teranonimkan, dan verifikasi.\n• E (1): membocorkan data pegawai.",
            ],
            95 => [
                'sub_category' => 'Teknologi informasi dan komunikasi',
                'question_text' => 'Kata sandi email dinas Anda sama dengan akun pribadi. Bagian TI meminta semua pegawai memperbarui kata sandi dan mengaktifkan verifikasi dua langkah, dan rekan Anda mengeluh itu merepotkan.',
                'options' => [
                    'A' => 'Menunda pembaruan sampai bagian TI menegaskan batas waktunya.',
                    'B' => 'Memperbarui kata sandi menjadi unik, mengaktifkan verifikasi dua langkah, dan membantu rekan yang kesulitan melakukannya.',
                    'C' => 'Memperbarui kata sandi saja karena verifikasi dua langkah dianggap tidak wajib.',
                    'D' => 'Mengabaikan imbauan karena akun dinas Anda tidak berisi data penting.',
                    'E' => 'Memperbarui kata sandi dan mengaktifkan verifikasi dua langkah untuk akun Anda sendiri.',
                ],
                'scores' => ['A' => 2, 'B' => 5, 'C' => 3, 'D' => 1, 'E' => 4],
                'explanation' => "Kata kunci: Kebersihan siber; kata sandi unik; verifikasi dua langkah (2FA); budaya keamanan\n\nPrinsip: patuhi kebijakan keamanan dan bantu rekan.\n• A (2): menunda tanpa alasan.\n• B (5): patuh sepenuhnya dan membantu rekan.\n• C (3): setengah patuh.\n• D (1): mengabaikan.\n• E (4): patuh, tetapi tidak membantu rekan.",
            ],
            96 => [
                'sub_category' => 'Teknologi informasi dan komunikasi',
                'question_text' => 'Instansi Anda meluncurkan dasbor publik data layanan. Anda menemukan angka yang berbeda dari data internal akibat perbedaan batas waktu pengambilan data, dan warga mulai bertanya.',
                'options' => [
                    'A' => 'Menunda menjawab warga sampai tim data merilis angka resmi berikutnya.',
                    'B' => 'Menelusuri penyebab perbedaan, melapor ke tim data dan atasan, lalu menambahkan catatan metodologi atau koreksi pada dasbor dan menjawab pertanyaan warga.',
                    'C' => 'Mengubah angka di dasbor agar sama dengan data internal tanpa memberi tahu tim data.',
                    'D' => 'Menjawab warga bahwa perbedaan hanya karena waktu pengambilan data tanpa melakukan pengecekan.',
                    'E' => 'Melapor ke tim data dan atasan, lalu menunggu keputusan tentang koreksi dan jawaban kepada warga.',
                ],
                'scores' => ['A' => 3, 'B' => 5, 'C' => 1, 'D' => 2, 'E' => 4],
                'explanation' => "Kata kunci: Integritas data; transparansi; catatan metodologi; akuntabilitas; komunikasi publik\n\nPrinsip: perbedaan data ditelusuri, dilaporkan, dijelaskan secara terbuka, dan dikoreksi lewat jalur resmi.\n• A (3): menunda, warga tidak terlayani.\n• B (5): telusuri, lapor, perbaiki dengan catatan, dan jawab warga.\n• C (1): manipulasi data.\n• D (2): menjawab tanpa verifikasi.\n• E (4): melapor, tetapi pasif.",
            ],

            // Profesionalisme (97-102)
            97 => [
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Anda pemegang kunci kendaraan dinas. Seorang rekan meminjam kendaraan itu untuk keperluan keluarga pada akhir pekan, dan berkata "biasanya juga boleh".',
                'options' => [
                    'A' => 'Meminjamkan dengan syarat bahan bakar diganti dan kendaraan kembali sebelum Senin pagi.',
                    'B' => 'Menolak meminjamkan dan menyampaikan bahwa penggunaan kendaraan dinas diatur oleh aturan kantor.',
                    'C' => 'Menolak dengan sopan karena kendaraan dinas hanya untuk keperluan dinas, lalu menyarankan rekan itu menanyakan opsi kendaraan lain atau prosedur resmi kepada bagian yang berwenang.',
                    'D' => 'Menyampaikan bahwa Anda tidak berwenang memutuskan dan meminta rekan itu bertanya langsung kepada atasan.',
                    'E' => 'Meminjamkan kendaraan dan mencatatnya sebagai perjalanan dinas agar tidak menimbulkan masalah.',
                ],
                'scores' => ['A' => 2, 'B' => 4, 'C' => 5, 'D' => 3, 'E' => 1],
                'explanation' => "Kata kunci: Aset negara; larangan penyalahgunaan fasilitas dinas; integritas; menolak dengan sopan\n\nPrinsip: fasilitas dinas hanya untuk kepentingan dinas; tolak dengan sopan dan beri jalan resmi.\n• A (2): tetap menyalahgunakan aset dengan syarat.\n• B (4): menolak tegas, tetapi tanpa solusi.\n• C (5): menolak sopan, menjelaskan dasar, dan menunjukkan jalur resmi.\n• D (3): menghindar dari tanggung jawab sebagai pemegang kunci.\n• E (1): memalsukan catatan.",
            ],
            98 => [
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Saat rekap kas akhir hari, uang tunai yang Anda pegang kurang Rp 50.000 dibandingkan catatan.',
                'options' => [
                    'A' => 'Menutup selisih dengan uang pribadi tanpa mencatat agar laporan tampak sesuai.',
                    'B' => 'Menunggu beberapa hari karena selisih mungkin ditemukan sendiri sebelum melapor.',
                    'C' => 'Menghitung ulang kas dan mencatat selisih, lalu menunggu pemeriksaan rutin.',
                    'D' => 'Menghitung ulang kas, menelusuri transaksi hari itu, mencatat selisih apa adanya, dan melaporkannya kepada atasan.',
                    'E' => 'Menelusuri transaksi hari itu dan melapor secara lisan kepada atasan, lalu mencatatnya setelah penyebab selisih ditemukan.',
                ],
                'scores' => ['A' => 1, 'B' => 2, 'C' => 3, 'D' => 5, 'E' => 4],
                'explanation' => "Kata kunci: Akuntabilitas keuangan; pencatatan apa adanya; pelaporan segera; transparansi\n\nPrinsip: selisih kas dicatat apa adanya dan dilaporkan segera.\n• A (1): menutupi selisih menyembunyikan temuan.\n• B (2): menunda pelaporan.\n• C (3): mencatat, tetapi tidak melapor dan tidak menelusuri.\n• D (5): hitung ulang, telusur, catat apa adanya, dan lapor.\n• E (4): menelusuri dan melapor lisan, tetapi pencatatan ditunda.",
            ],
            99 => [
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Anda penanggung jawab kegiatan sosialisasi layanan. Seminggu sebelum acara, anggota kunci yang menjadi pembicara mundur karena sakit.',
                'options' => [
                    'A' => 'Mencari pengganti dan menyiapkan materi sendiri agar acara tetap berjalan, lalu melaporkannya setelah acara selesai.',
                    'B' => 'Menyampaikan kepada atasan bahwa jika acara gagal, penyebabnya adalah anggota yang mundur.',
                    'C' => 'Mengusulkan acara ditunda karena pembicara kunci tidak dapat hadir, tanpa mencari alternatif lain.',
                    'D' => 'Meminta atasan menunjuk pengganti dan menunggu arahan.',
                    'E' => 'Menginformasikan kendala kepada atasan, menyiapkan pengganti atau penyesuaian materi, tetap bertanggung jawab atas kelancaran acara, dan melaporkan perkembangannya.',
                ],
                'scores' => ['A' => 4, 'B' => 1, 'C' => 2, 'D' => 3, 'E' => 5],
                'explanation' => "Kata kunci: Tanggung jawab; manajemen risiko; pelaporan perkembangan; solusi alternatif\n\nPrinsip: penanggung jawab melaporkan kendala sejak dini, menyiapkan solusi, dan tetap memegang tanggung jawab.\n• A (4): bersolusi, tetapi pelaporan terlambat.\n• B (1): menyalahkan orang lain.\n• C (2): menyerah tanpa alternatif.\n• D (3): meminta solusi sepenuhnya dari atasan.\n• E (5): melapor, bersolusi, dan bertanggung jawab.",
            ],
            100 => [
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Anda anggota panitia pengadaan. Seorang penyedia yang menjadi peserta tender mengundang Anda makan malam lewat seorang teman, dengan alasan "hanya silaturahmi, tidak membahas tender". Proses tender masih berjalan.',
                'options' => [
                    'A' => 'Menghadiri undangan dan menerima jamuan karena hanya makan malam biasa dan tender tidak akan dibahas.',
                    'B' => 'Menolak dengan alasan sedang ada kesibukan lain, tanpa menjelaskan alasan sebenarnya dan tanpa melaporkan undangan itu.',
                    'C' => 'Menolak dengan sopan, menyampaikan bahwa Anda tidak dapat bertemu peserta selama proses berjalan, dan melaporkan undangan itu kepada ketua panitia atau atasan.',
                    'D' => 'Menghadiri undangan dengan membayar makanan sendiri dan tidak membahas tender sama sekali.',
                    'E' => 'Menolak undangan dan menyampaikan alasannya kepada teman Anda, tanpa melaporkannya kepada pihak lain.',
                ],
                'scores' => ['A' => 1, 'B' => 3, 'C' => 5, 'D' => 2, 'E' => 4],
                'explanation' => "Kata kunci: Benturan kepentingan; gratifikasi (UU Tipikor Pasal 12B-12C); integritas pengadaan; pelaporan\n\nPrinsip: hindari pertemuan dengan peserta tender selama proses; tolak dengan sopan dan laporkan upaya pendekatan.\n• A (1): menerima jamuan dari peserta tender termasuk gratifikasi dan benturan kepentingan.\n• B (3): menolak, tetapi tanpa transparansi dan tanpa laporan.\n• C (5): menolak sopan, menjelaskan alasan, dan melapor.\n• D (2): tetap bertemu peserta tender; membayar sendiri tidak menghilangkan benturan kepentingan.\n• E (4): menolak dengan alasan jelas, tetapi tidak melapor.",
            ],
            101 => [
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Atasan meminta Anda mengantar anaknya ke sekolah pada jam kerja.',
                'options' => [
                    'A' => 'Menolak dengan santun karena jam kerja untuk tugas dinas, tanpa menawarkan solusi lain.',
                    'B' => 'Mengantar anak atasan dan mencatat waktu itu sebagai kunjungan dinas.',
                    'C' => 'Mengatakan sedang banyak pekerjaan dan berharap atasan mengerti tanpa menyebut alasan sebenarnya.',
                    'D' => 'Menyampaikan dengan santun bahwa jam kerja untuk tugas dinas, dan menawarkan bantuan di luar jam kerja bila Anda bersedia.',
                    'E' => 'Mengantar anak atasan agar hubungan tetap baik, lalu mengganti waktunya dengan pulang lebih lambat.',
                ],
                'scores' => ['A' => 4, 'B' => 1, 'C' => 3, 'D' => 5, 'E' => 2],
                'explanation' => "Kata kunci: Penyalahgunaan waktu dinas; integritas; menolak perintah di luar tugas dengan santun; hubungan atasan-bawahan\n\nPrinsip: jam kerja untuk tugas dinas; tolak perintah pribadi dengan santun, boleh menawarkan bantuan di luar jam kerja.\n• A (4): tegas dan santun, tanpa solusi.\n• B (1): memalsukan catatan dinas.\n• C (3): tidak jujur tentang alasan.\n• D (5): santun, jelas alasan, dan menawarkan alternatif.\n• E (2): tetap melanggar jam kerja walau diganti.",
            ],
            102 => [
                'sub_category' => 'Profesionalisme',
                'question_text' => 'Anda sudah menandatangani laporan yang telah dikirim ke instansi lain. Dua hari kemudian Anda menyadari ada data yang keliru.',
                'options' => [
                    'A' => 'Menarik laporan lama dan menggantinya tanpa memberi tahu siapa pun.',
                    'B' => 'Memperbaiki data dan mengirim laporan revisi ke instansi penerima, lalu memberi tahu atasan setelah selesai.',
                    'C' => 'Membiarkan karena sudah terkirim dan selisihnya kecil, lalu memperbaikinya di laporan periode berikutnya tanpa penjelasan.',
                    'D' => 'Memeriksa besar kekeliruan, melaporkannya kepada atasan, dan mengirim revisi resmi ke instansi penerima disertai penjelasan.',
                    'E' => 'Melaporkan kekeliruan kepada atasan dan menunggu arahan sebelum bertindak.',
                ],
                'scores' => ['A' => 1, 'B' => 3, 'C' => 2, 'D' => 5, 'E' => 4],
                'explanation' => "Kata kunci: Akuntabilitas; koreksi kesalahan; transparansi; pelaporan kepada atasan; revisi resmi\n\nPrinsip: kesalahan diakui, dinilai dampaknya, dilaporkan, dan dikoreksi secara resmi dan transparan.\n• A (1): menyembunyikan kesalahan.\n• B (3): memperbaiki, tetapi atasan diberi tahu setelah selesai.\n• C (2): membiarkan kesalahan data.\n• D (5): menilai, lapor, revisi resmi, dan beri penjelasan.\n• E (4): akuntabel, tetapi pasif.",
            ],

            // Anti radikalisme (103-110)
            103 => [
                'sub_category' => 'Anti radikalisme',
                'question_text' => 'Dalam rapat koordinasi warga yang Anda hadiri, seorang peserta mengusulkan agar dasar negara diganti dan menyebut Pancasila sudah tidak relevan.',
                'options' => [
                    'A' => 'Mempermalukan peserta itu di depan forum agar tidak berani mengulangi usulannya.',
                    'B' => 'Mengabaikan usulan itu dan melanjutkan agenda karena rapat bukan forum membahas ideologi.',
                    'C' => 'Menyetujui sebagian argumennya agar tidak berselisih, lalu menyarankan usulan itu dibahas pada rapat berikutnya.',
                    'D' => 'Menyampaikan di rapat bahwa usulan itu tidak sesuai dengan dasar negara, lalu melanjutkan agenda.',
                    'E' => 'Menyampaikan dengan tenang bahwa Pancasila adalah dasar negara dan keberatan atas ideologi harus disalurkan lewat jalur konstitusional, mengajak peserta itu berdiskusi untuk memahami keluhannya, dan melapor kepada pihak berwenang bila ajakannya berubah menjadi gerakan melawan negara.',
                ],
                'scores' => ['A' => 2, 'B' => 3, 'C' => 1, 'D' => 4, 'E' => 5],
                'explanation' => "Kata kunci: Pancasila sebagai dasar negara; sikap tegas dan persuasif; jalur konstitusional; dialog; eskalasi bila ada gerakan melawan negara\n\nPrinsip: tegas membela dasar negara, tetapi persuasif, dan hanya melapor bila ada gerakan nyata.\n• A (2): mempermalukan memicu perlawanan.\n• B (3): tidak meluruskan.\n• C (1): kompromi terhadap dasar negara.\n• D (4): tegas, tetapi tanpa dialog dan solusi.\n• E (5): tegas, dialogis, jalur konstitusional, dan eskalasi bersyarat.",
            ],
            104 => [
                'sub_category' => 'Anti radikalisme',
                'question_text' => 'Seorang rekan membagikan meme yang mengolok agama tertentu di grup WhatsApp kantor, dan beberapa rekan tertawa.',
                'options' => [
                    'A' => 'Mengirim pesan di grup bahwa meme itu tidak pantas dan meminta agar tidak diulang.',
                    'B' => 'Menghubungi rekan itu secara pribadi, meminta meme dihapus karena mengolok agama, dan meminta admin menjaga etika grup.',
                    'C' => 'Mengirim emoji tertawa agar suasana grup tetap cair.',
                    'D' => 'Tidak ikut tertawa dan tidak merespons agar masalah tidak membesar.',
                    'E' => 'Membagikan meme itu ke grup lain karena dianggap lucu.',
                ],
                'scores' => ['A' => 4, 'B' => 5, 'C' => 2, 'D' => 3, 'E' => 1],
                'explanation' => "Kata kunci: Toleransi beragama; ujaran kebencian/SARA; etika grup digital; menegur dengan bijak\n\nPrinsip: konten yang mengolok agama harus dihentikan dengan cara yang tepat: tegur pribadi, hapus konten, dan libatkan admin.\n• A (4): menegur tegas di grup, tetapi tidak menyelesaikan konten dan tidak melibatkan admin.\n• B (5): tegur pribadi, hapus, dan libatkan admin.\n• C (2): ikut menormalisasi.\n• D (3): tidak ikut, tetapi tidak meluruskan.\n• E (1): menyebarkan.",
            ],
            105 => [
                'sub_category' => 'Anti radikalisme',
                'question_text' => 'Seorang rekan mengatakan hormat bendera dalam upacara adalah syirik, dan mengajak rekan lain tidak ikut upacara.',
                'options' => [
                    'A' => 'Mendengarkan alasannya tanpa menghakimi, menjelaskan bahwa hormat bendera adalah penghormatan kenegaraan dan bukan peribadatan, mengajaknya berdiskusi dengan tokoh agama yang dipercaya, dan meminta ia tidak mengajak rekan lain meninggalkan upacara.',
                    'B' => 'Melaporkan rekan itu kepada atasan sebagai penentang negara tanpa berdialog lebih dulu.',
                    'C' => 'Menyampaikan bahwa hormat bendera bukan peribadatan, lalu tidak membahasnya lagi.',
                    'D' => 'Menyebut rekan itu sesat dan tidak nasionalis di depan rekan lain agar tidak diikuti.',
                    'E' => 'Menghindari pembicaraan itu karena menyangkut keyakinan agama, dan tetap mengikuti upacara.',
                ],
                'scores' => ['A' => 5, 'B' => 2, 'C' => 4, 'D' => 1, 'E' => 3],
                'explanation' => "Kata kunci: Penghormatan kenegaraan vs ritual keagamaan; dialog; tokoh agama; mencegah ajakan; tidak menghakimi\n\nPrinsip: luruskan dengan dialog dan rujukan tokoh agama, serta batasi ajakan yang memecah kepatuhan upacara.\n• A (5): mendengar, meluruskan, merujuk tokoh agama, dan mencegah ajakan ke rekan lain.\n• B (2): melapor tanpa dialog.\n• C (4): meluruskan, tetapi berhenti di situ.\n• D (1): menghakimi di depan umum.\n• E (3): menghindar.",
            ],
            106 => [
                'sub_category' => 'Anti radikalisme',
                'question_text' => 'Rekan dekat Anda belakangan sering membagikan teori konspirasi bahwa pemerintah adalah "musuh umat" dan mengatakan "perlu perlawanan" tanpa merinci maksudnya. Ia mulai menarik diri dari pergaulan kantor dan menyebut Anda "belum sadar". Belum ada ancaman atau rencana kekerasan yang jelas.',
                'options' => [
                    'A' => 'Menyatakan setuju dengan pandangannya dan ikut kelompok daringnya agar hubungan tidak renggang.',
                    'B' => 'Membiarkan karena belum ada ancaman jelas dan menunggu apakah ia berubah sendiri.',
                    'C' => 'Mendengarkan dan meluruskan informasi yang ia bagikan dengan sumber terpercaya, tanpa menanyakan maksud "perlawanan" dan tanpa menyiapkan langkah lanjutan bila keadaan meningkat.',
                    'D' => 'Melaporkan rekan itu kepada aparat sebagai terduga teroris dan menjauhinya, tanpa menanyakan maksud ucapannya lebih dulu.',
                    'E' => 'Tetap menjaga komunikasi, mendengarkan keresahannya, menanyakan maksud "perlawanan", meluruskan hoaks dengan sumber terpercaya, mengajaknya kembali dalam kegiatan bersama, dan meminta bantuan atasan atau pihak berwenang bila muncul rencana kekerasan atau ajakan melanggar hukum.',
                ],
                'scores' => ['A' => 1, 'B' => 3, 'C' => 4, 'D' => 2, 'E' => 5],
                'explanation' => "Kata kunci: Deteksi dini; pendekatan persuasif; klarifikasi maksud; literasi anti hoaks; eskalasi proporsional\n\nPrinsip: pendekatan dini yang persuasif dan proporsional: pertahankan hubungan, gali maksud, luruskan hoaks, dan eskalasi hanya bila ada indikasi kekerasan atau pelanggaran hukum.\n• A (1): ikut terseret.\n• B (3): pembiaran.\n• C (4): meluruskan, tetapi tidak menggali maksud dan tanpa rencana lanjutan.\n• D (2): berlebihan: melabeli tanpa bukti dan memutus hubungan.\n• E (5): lengkap: komunikasi, klarifikasi, edukasi, reintegrasi, dan eskalasi bersyarat.",
            ],
            107 => [
                'sub_category' => 'Anti radikalisme',
                'question_text' => 'Anda aparat desa. Seorang warga yang pernah bergabung dengan kelompok radikal dan telah menjalani proses hukum kembali ke kampung, tetapi warga menolak dan mengucilkannya.',
                'options' => [
                    'A' => 'Ikut mengucilkannya dan melarangnya mengikuti kegiatan warga karena khawatir ia kembali ke kelompoknya.',
                    'B' => 'Menenangkan warga dan memastikan ia aman dari kekerasan, tanpa membahas penerimaan kembali.',
                    'C' => 'Mengajak warga berdialog tentang penerimaan kembali, menjelaskan pembinaan yang telah dijalaninya, dan memfasilitasi pendampingan melalui pihak berwenang.',
                    'D' => 'Menyarankan ia pindah ke tempat lain agar tidak terjadi gesekan.',
                    'E' => 'Menyampaikan kepada warga bahwa ini urusan aparat keamanan dan tidak mencampurinya.',
                ],
                'scores' => ['A' => 1, 'B' => 4, 'C' => 5, 'D' => 2, 'E' => 3],
                'explanation' => "Kata kunci: Reintegrasi sosial; deradikalisasi; dialog warga; pendampingan; perlindungan hak warga\n\nPrinsip: bekas pelaku yang telah menjalani hukum berhak diterima kembali; fasilitasi dialog dan pendampingan.\n• A (1): ikut mengucilkan.\n• B (4): menjamin keamanan, tetapi tidak membangun penerimaan.\n• C (5): dialog, informasi, dan pendampingan resmi.\n• D (2): memindahkan masalah.\n• E (3): melepas tanggung jawab sebagai aparat desa.",
            ],
            108 => [
                'sub_category' => 'Anti radikalisme',
                'question_text' => 'Anda menemukan akun media sosial yang terbuka mengajak anak muda bergabung dengan kelompok bersenjata yang menyerang aparat dan masyarakat.',
                'options' => [
                    'A' => 'Melaporkan akun itu ke platform media sosial saja.',
                    'B' => 'Membalas akun itu dengan menantang dan membongkar kesalahan argumennya di kolom komentar.',
                    'C' => 'Mendokumentasikan akun itu dengan tangkapan layar dan tautan, melaporkannya ke platform dan pihak berwenang, lalu tidak berinteraksi dengan akun tersebut.',
                    'D' => 'Membagikan unggahan akun itu ke banyak grup beserta tautannya agar semakin banyak orang mengetahuinya.',
                    'E' => 'Tidak mengikuti atau berinteraksi dengan akun itu dan menceritakannya kepada teman agar waspada.',
                ],
                'scores' => ['A' => 4, 'B' => 2, 'C' => 5, 'D' => 1, 'E' => 3],
                'explanation' => "Kata kunci: Konten radikal daring; dokumentasi bukti; lapor ke platform dan aparat; tidak menyebarkan\n\nPrinsip: dokumentasikan, laporkan ke platform dan aparat, jangan berinteraksi, dan jangan menyebarkan ulang.\n• A (4): melapor, tetapi hanya ke platform dan tanpa bukti.\n• B (2): berinteraksi memperbesar jangkauan.\n• C (5): bukti, lapor ke platform dan aparat, dan tidak berinteraksi.\n• D (1): menyebarkan propaganda.\n• E (3): menghindari, tetapi tidak melapor.",
            ],
            109 => [
                'sub_category' => 'Anti radikalisme',
                'question_text' => 'Anda anggota panitia seleksi pegawai kontrak. Anda menemukan unggahan lama seorang pelamar yang berisi ujaran kebencian terhadap kelompok agama tertentu. Pelamar itu sangat kompeten.',
                'options' => [
                    'A' => 'Menyembunyikan temuan itu agar pelamar yang kompeten tetap lolos.',
                    'B' => 'Mengabaikan unggahan itu karena sudah lama dan menilai pelamar hanya dari kompetensi.',
                    'C' => 'Mencoret pelamar itu sendiri karena unggahan tersebut, tanpa membicarakannya dengan panitia.',
                    'D' => 'Mencatat temuan dan menyampaikannya kepada panitia untuk dinilai, tanpa meminta klarifikasi dari pelamar.',
                    'E' => 'Menyampaikan temuan kepada panitia, meminta klarifikasi pelamar tentang pandangannya saat ini dalam wawancara, dan memutuskan berdasarkan kriteria seleksi yang berlaku.',
                ],
                'scores' => ['A' => 1, 'B' => 2, 'C' => 3, 'D' => 4, 'E' => 5],
                'explanation' => "Kata kunci: Integritas seleksi; keputusan kolektif panitia; klarifikasi; kriteria objektif; sikap anti intoleransi\n\nPrinsip: temuan dilaporkan kepada panitia, pelamar diberi kesempatan klarifikasi, dan keputusan diambil kolektif berdasarkan kriteria.\n• A (1): menyembunyikan temuan.\n• B (2): mengabaikan temuan yang relevan.\n• C (3): bertindak sepihak.\n• D (4): prosedur benar, tetapi tanpa klarifikasi.\n• E (5): lapor, klarifikasi, dan keputusan berbasis kriteria.",
            ],
            110 => [
                'sub_category' => 'Anti radikalisme',
                'question_text' => 'Anda ASN fasilitator di sebuah kecamatan. Beredar pesan di grup warga yang mengajak mendatangi dan "membubarkan" kegiatan ibadah komunitas minoritas karena dianggap menyimpang. Kegiatan ibadah itu dijadwalkan nanti malam.',
                'options' => [
                    'A' => 'Segera menyampaikan informasi kepada aparat keamanan setempat dan pimpinan kecamatan, menghubungi tokoh masyarakat dan tokoh agama untuk menenangkan warga serta menawarkan dialog, mengingatkan di grup bahwa main hakim sendiri melanggar hukum, dan memantau perkembangan.',
                    'B' => 'Menulis di grup warga bahwa ajakan itu tidak baik dan mengimbau warga tidak datang, tanpa melapor kepada aparat.',
                    'C' => 'Ikut mendatangi lokasi bersama warga untuk meminta penjelasan tentang kegiatan komunitas tersebut.',
                    'D' => 'Melaporkan kepada aparat keamanan dan pimpinan kecamatan, lalu menunggu tindak lanjut tanpa menghubungi tokoh masyarakat.',
                    'E' => 'Menghubungi pengurus komunitas itu agar membatalkan kegiatan malam ini demi menghindari bentrokan.',
                ],
                'scores' => ['A' => 5, 'B' => 3, 'C' => 1, 'D' => 4, 'E' => 2],
                'explanation' => "Kata kunci: Kebebasan beribadah (Pasal 29 ayat (2), 28E); pencegahan konflik; main hakim sendiri; koordinasi aparat dan tokoh masyarakat\n\nPrinsip: lindungi kebebasan beribadah, cegah kekerasan sejak dini, dan libatkan aparat serta tokoh masyarakat.\n• A (5): lapor aparat, melibatkan tokoh, edukasi hukum di grup, dan memantau.\n• B (3): imbauan benar, tetapi tanpa melapor.\n• C (1): ikut mendatangi berisiko memicu kekerasan.\n• D (4): melapor, tetapi tidak menggerakkan tokoh masyarakat.\n• E (2): meminta korban membatalkan ibadah melanggar kebebasan beribadah.",
            ],
        ];

        $saved = 0;

        foreach ($items as $number => $data) {
            $bestAnswer = array_search(5, $data['scores'], true);

            Question::updateOrCreate(
                ['category' => 'TKP', 'number' => $number],
                [
                    'sub_category' => $data['sub_category'],
                    'question_text' => $data['question_text'],
                    'options' => $data['options'],
                    'correct_answer' => $bestAnswer,
                    'scores' => $data['scores'],
                    'explanation' => $data['explanation'],
                ]
            );
            $saved++;
        }

        $this->command->info("TKP selesai: {$saved} soal (No. 66-110) berhasil diperbarui bersih.");
    }
}