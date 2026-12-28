<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class FixTruncatedQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $fixes = [
            // TWK (15 soal)
            1 => "Di sebuah lingkungan masyarakat, terjadi perbedaan pendapat mengenai pelaksanaan kegiatan kebudayaan karena setiap kelompok masyarakat memiliki tradisi yang berbeda. Ketua RT kemudian mengajak seluruh warga berdiskusi untuk menentukan kegiatan yang dapat mengakomodasi keberagaman tersebut tanpa menghilangkan identitas budaya masing-masing. Sikap tersebut mencerminkan implementasi nilai Pancasila, khususnya sila Persatuan Indonesia, serta sejalan dengan Pasal 32 ayat (1) UUD NRI Tahun 1945 mengenai kebudayaan nasional. Berdasarkan kasus tersebut, tindakan yang paling tepat adalah ...",

            5 => "Dalam kondisi perjuangan mempertahankan kemerdekaan, Jenderal Soedirman tetap memimpin perjuangan meskipun berada dalam kondisi kesehatan yang tidak memungkinkan untuk menjalankan tugas secara normal. Sikap tersebut menunjukkan pentingnya tanggung jawab terhadap bangsa dan negara. Apabila nilai tersebut diterapkan oleh seorang ASN dalam kehidupan sekarang, tindakan yang paling sesuai adalah ...",

            6 => "Sebuah daerah mengalami permasalahan panjang terkait regulasi daerah yang mewajibkan tata busana keagamaan tertentu bagi seluruh siswi sekolah, terlepas dari latar belakang keyakinan mereka. Kebijakan ini menuai banyak protes dari berbagai kelompok minoritas yang merasa hak konstitusionalnya tercederai, sementara pemerintah di daerah tersebut berdalih bahwa regulasi tersebut dibuat untuk menjaga moralitas lokal berdasarkan prinsip Otonomi Daerah. Berdasarkan prinsip konstitusi dan hierarki peraturan perundang-undangan yang ada di Indonesia, penyelesaian yang paling tepat ialah ...",

            7 => "Dalam dinamika demokrasi elektoral di Indonesia, partisipasi masyarakat tidak hanya berhenti pada saat pencoblosan di bilik suara, melainkan berlanjut pada pengawasan kebijakan publik. Perhatikan pernyataan-pernyataan di bawah ini terkait sikap ideal warga negara dalam kehidupan demokratis:\n1) Menerima hasil pemilihan umum secara sportif sekaligus tetap aktif mengkritisi kebijakan pemerintah secara konstruktif demi perbaikan bangsa.\n2) Melakukan aksi boikot terhadap lembaga negara apabila calon pemimpin yang didukungnya kalah dalam kontestasi politik tingkat nasional.\n3) Memanfaatkan ruang kebebasan media sosial untuk menyebarkan informasi alternatif guna mendukung kelompok politik tertentu meskipun validitasnya diragukan.\n4) Terlibat aktif secara sukarela dalam musyawarah perencanaan pembangunan (Musrenbang) di tingkat desa atau kelurahan guna mengawal anggaran publik.\n5) Mengarahkan kelompok masyarakat lain agar mengikuti pandangan politik yang sejalan dengan mayoritas demi menciptakan keseragaman stabilitas daerah.\n6) Menghormati dan menghargai hak berpendapat warga negara lain meskipun memiliki perbedaan pandangan politik yang tajam secara ideologis.\nPernyataan yang menunjukkan sikap paling sesuai dengan nilai-nilai kehidupan demokratis yang bertanggung jawab adalah ...",

            8 => "Seorang dokter spesialis anak yang bertugas di daerah perbatasan memilih untuk tetap memberikan pelayanan medis darurat gratis kepada anak-anak pengungsi asing korban konflik lintas negara, meskipun fasilitas kesehatan di daerah tersebut sangat terbatas dan diprioritaskan untuk warga lokal. Tindakan dokter tersebut merupakan wujud nyata implementasi Pancasila, khususnya ...",

            10 => "Seorang ilmuwan muda Indonesia berhasil menemukan teknologi pengolahan air limbah murah yang sangat dibutuhkan oleh industri kecil di dalam negeri. Sebuah perusahaan multinasional asing menawarkan dana riset besar dan hak paten komersial bernilai tinggi jika ia bersedia memindahkan penelitiannya ke luar negeri. Namun, ia menolaknya karena ingin memastikan teknologi ini tetap murah dan dapat langsung dimanfaatkan oleh pengrajin lokal di tanah air. Sikap ilmuwan ini paling dominan mencerminkan pengamalan Pancasila, yaitu perpaduan antara ...",

            11 => "Dalam sebuah rapat koordinasi tingkat daerah terjadi perbedaan pendapat yang sangat tajam antara Kepala Dinas Lingkungan Hidup yang ingin menutup operasional pabrik perusak lingkungan, dengan Kepala Dinas Tenaga Kerja yang memikirkan nasib ribuan buruh yang akan di-PHK. Bupati selaku pimpinan rapat akhirnya mengambil keputusan tengah dengan memberikan sanksi administratif berat dan masa percobaan perbaikan lingkungan selama 3 bulan bagi pabrik tanpa menutupnya seketika. Tindakan Bupati ini mencerminkan sila keempat Pancasila karena ...",

            12 => "Sebuah festival budaya nasional menampilkan tari-tarian tradisional dari berbagai daerah. Namun, salah satu sanggar seni memodifikasi musik pengiring tari sakral dari suatu daerah dengan sentuhan musik modern agar lebih diminati generasi muda. Hal ini memicu protes keras dari tokoh adat daerah asal karena dinilai menghilangkan nilai kesucian tari tersebut. Dalam konteks Bhinneka Tunggal Ika, solusi terbaik untuk menyelesaikan ketegangan ini adalah ...",

            14 => "Tingginya mobilitas kaum urban memicu terbentuknya lingkungan perkantoran yang sangat multietnis dan multiagama. Muncul fenomena \"klik sosial\" di mana karyawan cenderung makan siang, berdiskusi, atau membentuk kelompok kerja hanya dengan rekan yang memiliki latar belakang suku atau agama yang sama. Dampak paling berbahaya dari fenomena ini terhadap esensi kebhinekaan di ruang publik adalah ...",

            15 => "Sebuah tren di media sosial memperlihatkan netizen Indonesia secara massal melakukan perundungan digital (cyberbullying) terhadap akun warga negara asing yang dianggap telah menghina salah satu tradisi lokal Indonesia. Dilihat dari nilai kebhinekaan global dan semangat persatuan, tindakan netizen tersebut ...",

            16 => "Seorang pranata komputer di sebuah lembaga negara menemukan adanya celah keamanan kritis (vulnerability) pada sistem basis data kependudukan nasional yang dikelolanya. Celah tersebut berpotensi dimanfaatkan oleh peretas asing. Tindakan bela negara yang paling tepat dan profesional dilakukan oleh aparatur tersebut adalah ...",

            19 => "Seorang guru honorer di sekolah dasar terpencil tetap bertahan mengajar dengan upah yang sangat minim, melintasi sungai berbahaya setiap hari demi memastikan anak-anak suku pedalaman tidak buta aksara. Aksi guru tersebut dinilai sebagai bentuk bela negara karena memenuhi indikator ...",

            21 => "Pasal 31 Ayat (4) UUD 1945 mengamanatkan bahwa negara memprioritaskan anggaran pendidikan sekurang-kurangnya 20% dari APBN dan APBD. Namun, ketika suatu daerah dilanda bencana alam skala besar yang melumpuhkan seluruh infrastruktur publik ekonomi, pemerintah daerah mengalami dilema hukum untuk merelokasi sebagian dana pendidikan guna penanganan darurat bencana. Secara konstitusional, langkah yang paling tepat adalah ...",

            27 => "Perhatikan argumen berikut! \"Semua siswa yang lulus ujian saringan masuk sekolah pilot memiliki penglihatan dengan orientasi ruang yang sangat prima. Sebagian atlet e-sports profesional memiliki penglihatan dengan orientasi ruang yang sangat prima. Oleh karena itu, sebagian atlet e-sports profesional pasti akan lulus jika mengikuti ujian saringan masuk sekolah pilot.\" Kelemahan logis (cacat logika) yang terdapat dalam penarikan kesimpulan di atas adalah ...",

            29 => "Perhatikan kutipan teks berikut! Selama dekade terakhir, investasi pada sektor kecerdasan buatan (AI) di industri manufaktur global berfokus pada otomatisasi lini produksi kasar guna memangkas biaya tenaga kerja manusia. Strategi ini berhasil meningkatkan efisiensi output hingga 40%. Kendati demikian, laporan terbaru menunjukkan adanya titik jenuh baru: mesin-mesin canggih tersebut kerap mengalami downtime sistem akibat ketidakmampuan beradaptasi dengan perubahan desain produk yang dinamis tanpa intervensi pemrograman ulang manual yang memakan waktu lama. [...] Kalimat yang paling logis untuk melanjutkan paragraf di atas guna mengarahkan pada solusi atau tren masa depan adalah ...",

            // TIU (6 soal)
            36 => "Akun yang melewati verifikasi identitas memperoleh status terverifikasi. Akun berstatus terverifikasi dapat mengakses fitur pencairan dana. Pengguna biasanya menerima notifikasi promosi setiap akhir pekan. Akun Mila telah melewati verifikasi identitas, sedangkan notifikasi promosi pada ponselnya sedang dinonaktifkan.\nKesimpulan yang harus benar adalah ...",

            39 => "Lima pemain, Raka, Sinta, Tono, Vina, dan Wawan, bermain secara berurutan dari giliran pertama sampai kelima. Masing-masing menggunakan satu set catur dengan bahan berbeda: kayu, logam, akrilik, kaca, dan batu. Bahan yang digunakan pada tiap giliran memenuhi ketentuan berikut.\nDiketahui:\n1. Set catur akrilik digunakan pada giliran ketiga.\n2. Set catur logam digunakan tepat sebelum set catur kayu.\n3. Set catur kayu digunakan sebelum set catur akrilik.\n4. Set catur kaca digunakan tepat sebelum set catur batu.\n5. Set catur batu digunakan setelah set catur akrilik.\nUrutan bahan set catur yang digunakan dari giliran pertama sampai kelima adalah ...",

            43 => "Panitia mencatat beberapa bentuk perkalian untuk menentukan jumlah barang yang dikirim dari dua gudang berbeda. Pasangan perkalian yang menunjukkan jumlah barang sama adalah ...",

            44 => "Panitia mencatat beberapa bentuk perkalian untuk menentukan jumlah barang yang dikirim dari dua gudang berbeda. Pasangan perkalian yang menunjukkan jumlah barang sama adalah ...",

            55 => "Empat kendaraan berangkat dari kota yang sama menuju kota tujuan yang berjarak 240 km melalui rute yang sama.\nKetentuan:\n1. Jarak ke kota tujuan adalah 240 km.\n2. Kecepatan rata-rata dihitung hanya saat kendaraan berjalan.\n3. Waktu istirahat ditambahkan ke lama perjalanan.\n4. Setiap kendaraan beristirahat satu kali.\n\nMotor: Berangkat 06.30 | Kecepatan 48 km/jam | Istirahat 30 menit\nMobil: Berangkat 08.00 | Kecepatan 80 km/jam | Istirahat 15 menit\nBus: Berangkat 07.00 | Kecepatan 60 km/jam | Istirahat 30 menit\nTravel: Berangkat 07.15 | Kecepatan 72 km/jam | Istirahat 20 menit\n\nKendaraan yang tiba paling awal di kota tujuan adalah ...",

            65 => "Perhatikan pola gambar berikut. Pilih gambar yang paling tepat untuk menggantikan tanda tanya (?).",

            // TKP (17 soal)
            68 => "Seorang lansia datang untuk mendaftar layanan yang kini hanya bisa lewat aplikasi, tetapi ia tidak punya ponsel pintar dan tidak bisa mengoperasikannya.",

            70 => "Seorang warga mewakili ayahnya yang sedang sakit untuk mengambil dokumen, tetapi tidak membawa surat kuasa yang disyaratkan SOP. Ia sudah menempuh perjalanan dari luar kota.",

            71 => "Seorang warga mengeluh di media sosial bahwa layanan kantor Anda lambat, dan unggahannya mulai viral. Pimpinan meminta Anda menanggapinya.",

            74 => "Anda mendapat beban tugas tim jauh lebih banyak daripada rekan lain karena dianggap cepat bekerja. Tenggat tinggal beberapa hari dan Anda mulai kewalahan.",

            75 => "Dalam rapat, gagasan Anda dikritik keras oleh rekan dari divisi lain di depan peserta.",

            77 => "Anda ketua tim digitalisasi layanan. Dua anggota berselisih soal pendekatan teknis: satu ingin membangun sistem sendiri, satu ingin memakai platform yang sudah ada. Perselisihan itu memperlambat tim dan tenggat tinggal dua minggu.",

            80 => "Dua rekan Anda berselisih dan tidak saling bicara, padahal keduanya harus berkoordinasi dalam tugas yang sama dengan Anda.",

            81 => "Anda mewakili instansi dalam program edukasi bersama sebuah komunitas lokal. Komunitas meminta aula kantor dipakai gratis untuk acara besar mereka bulan depan. Menurut aturan, aset kantor untuk kegiatan di luar tugas dinas harus melalui persetujuan resmi, dan Anda ingin hubungan baik tetap terjaga.",

            83 => "Seorang warga memanggil Anda dengan sapaan khas daerahnya yang bagi Anda terdengar kasar, padahal di daerahnya itu sapaan akrab.",

            85 => "Anda ASN fasilitator di sebuah desa majemuk. Kepala desa menetapkan jadwal musyawarah pada hari ibadah salah satu kelompok minoritas. Kelompok itu keberatan tetapi sungkan menyampaikannya langsung, dan Anda mengetahuinya dari warga.",

            87 => "Seorang peserta pelatihan dari wilayah timur Indonesia dikomentari \"logatnya lucu\" oleh peserta lain, dan beberapa tertawa.",

            96 => "Instansi Anda meluncurkan dasbor publik data layanan. Anda menemukan angka yang berbeda dari data internal akibat perbedaan batas waktu pengambilan data, dan warga mulai bertanya.",

            101 => "Atasan meminta Anda mengantar anaknya ke sekolah pada jam kerja.",

            104 => "Seorang rekan membagikan meme yang mengolok agama tertentu di grup WhatsApp kantor, dan beberapa rekan tertawa.",

            105 => "Seorang rekan mengatakan hormat bendera dalam upacara adalah syirik, dan mengajak rekan lain tidak ikut upacara.",

            106 => "Rekan dekat Anda belakangan sering membagikan teori konspirasi bahwa pemerintah adalah \"musuh umat\" dan mengatakan \"perlu perlawanan\" tanpa merinci maksudnya. Ia mulai menarik diri dari pergaulan kantor dan menyebut Anda \"belum sadar\". Belum ada ancaman atau rencana kekerasan yang jelas.",

            107 => "Anda aparat desa. Seorang warga yang pernah bergabung dengan kelompok radikal dan telah menjalani proses hukum kembali ke kampung, tetapi warga menolak dan mengucilkannya.",
        ];

        $updated = 0;

        foreach ($fixes as $number => $text) {
            $q = Question::where('number', $number)->first();
            if ($q) {
                $q->update(['question_text' => $text]);
                $updated++;
            }
        }

        $this->command->info("Berhasil memperbaiki {$updated} soal yang terpotong.");
    }
}