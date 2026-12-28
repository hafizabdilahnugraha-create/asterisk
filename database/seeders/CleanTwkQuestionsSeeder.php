<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class CleanTwkQuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            1 => [
                'question_text' => 'Di sebuah lingkungan masyarakat, terjadi perbedaan pendapat mengenai pelaksanaan kegiatan kebudayaan karena setiap kelompok masyarakat memiliki tradisi yang berbeda. Ketua RT kemudian mengajak seluruh warga berdiskusi untuk menentukan kegiatan yang dapat mengakomodasi keberagaman tersebut tanpa menghilangkan identitas budaya masing-masing. Sikap tersebut mencerminkan implementasi nilai Pancasila, khususnya sila Persatuan Indonesia, serta sejalan dengan Pasal 32 ayat (1) UUD NRI Tahun 1945 mengenai kebudayaan nasional. Berdasarkan kasus tersebut, tindakan yang paling tepat adalah ...',
                'options' => [
                    'A' => 'Mengutamakan tradisi kelompok mayoritas agar kegiatan lebih mudah dilaksanakan',
                    'B' => 'Menyeragamkan seluruh tradisi masyarakat agar tidak terjadi perbedaan',
                    'C' => 'Mengakomodasi keberagaman tradisi melalui musyawarah dengan tetap menjaga persatuan masyarakat',
                    'D' => 'Membiarkan setiap kelompok melaksanakan kegiatan sendiri agar tidak terjadi konflik',
                    'E' => 'Mengutamakan tradisi yang dianggap paling sesuai dengan budaya nasional',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Sila ke-3 Persatuan Indonesia; Pasal 32 ayat (1); Bhinneka Tunggal Ika; musyawarah; akomodasi keberagaman\n\nPasal 32 ayat (1) UUD NRI 1945 menyatakan negara memajukan kebudayaan nasional Indonesia di tengah peradaban dunia dengan menjamin kebebasan masyarakat memelihara dan mengembangkan nilai budayanya. Artinya keberagaman dijaga, bukan diseragamkan. Sila ke-3 menuntut perbedaan dikelola dalam satu kesatuan, dan caranya adalah musyawarah (sila ke-4). Pilihan C memenuhi ketiganya: ada dialog, semua tradisi diakomodasi, persatuan terjaga.\n• A salah: mendahulukan mayoritas melanggar prinsip kesetaraan dan menghilangkan identitas kelompok lain.\n• B salah: penyeragaman bertentangan dengan jaminan kebebasan budaya dan Bhinneka Tunggal Ika.\n• D salah: membiarkan kelompok berjalan sendiri-sendiri tidak membangun persatuan, hanya menunda masalah.\n• E salah: memilih satu tradisi 'paling sesuai' tetap menyisihkan tradisi lain dan tidak melalui musyawarah.",
            ],
            2 => [
                'question_text' => 'Pemerintah daerah menyediakan program bantuan pendidikan bagi masyarakat kurang mampu. Dalam pelaksanaannya, ditemukan bahwa seorang pejabat daerah berusaha memasukkan kerabatnya yang tergolong mampu sebagai penerima bantuan. Jika dikaitkan dengan nilai Pancasila dan ketentuan Pasal 34 ayat (1) UUD NRI Tahun 1945, tindakan yang paling mencerminkan prinsip tersebut adalah ...',
                'options' => [
                    'A' => 'Tetap memberikan bantuan kepada kerabat pejabat karena memiliki hubungan keluarga',
                    'B' => 'Membagikan bantuan secara merata kepada seluruh masyarakat tanpa melihat kondisi ekonomi',
                    'C' => 'Menetapkan penerima berdasarkan kriteria yang objektif agar bantuan diberikan kepada masyarakat yang benar-benar membutuhkan',
                    'D' => 'Memberikan bantuan terlebih dahulu kepada masyarakat yang memiliki hubungan dengan pemerintah daerah',
                    'E' => 'Mengutamakan masyarakat yang paling aktif mendukung program pemerintah',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Sila ke-5 Keadilan Sosial; Pasal 34 ayat (1); kriteria objektif; tepat sasaran; nepotisme\n\nPasal 34 ayat (1) UUD NRI 1945: fakir miskin dan anak-anak terlantar dipelihara oleh negara. Bantuan untuk kelompok kurang mampu harus sampai kepada yang berhak. Ini wujud sila ke-5 (keadilan sosial bagi seluruh rakyat Indonesia): adil berarti sesuai kebutuhan, bukan sesuai kedekatan.\nHanya pilihan C yang memakai ukuran objektif dan terukur, sehingga tepat sasaran dan mencegah nepotisme.\n• A dan D salah: nepotisme dan favoritisme, mengalahkan hak warga yang membutuhkan.\n• B salah: pemerataan tanpa melihat kondisi ekonomi menyalahi tujuan program (bantuan untuk yang kurang mampu).\n• E salah: dukungan politik bukan kriteria kelayakan bantuan sosial.",
            ],
            3 => [
                'question_text' => 'Seorang warga melaporkan dugaan tindak pidana yang dilakukan oleh seseorang yang memiliki jabatan penting. Sebagian masyarakat meminta agar proses hukum terhadap orang tersebut dihentikan karena kedudukannya dianggap penting bagi daerah. Namun, aparat penegak hukum tetap memproses perkara berdasarkan ketentuan hukum yang berlaku. Kondisi tersebut merupakan implementasi nilai Pancasila dan sesuai dengan Pasal 27 ayat (1) UUD NRI Tahun 1945. Prinsip yang paling tepat berdasarkan kasus tersebut adalah ...',
                'options' => [
                    'A' => 'Pejabat negara memiliki kedudukan hukum yang lebih tinggi daripada masyarakat',
                    'B' => 'Proses hukum dapat disesuaikan dengan kedudukan sosial seseorang',
                    'C' => 'Setiap warga negara memiliki kedudukan yang sama di dalam hukum dan pemerintahan',
                    'D' => 'Kepentingan daerah dapat mengesampingkan proses penegakan hukum',
                    'E' => 'Aparat sebaiknya mempertimbangkan status sosial sebelum melakukan penegakan hukum',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Pasal 27 ayat (1); equality before the law; kedudukan sama di hadapan hukum; sila ke-5 dan ke-2\n\nPasal 27 ayat (1) UUD NRI 1945: segala warga negara bersamaan kedudukannya di dalam hukum dan pemerintahan dan wajib menjunjung hukum dan pemerintahan itu dengan tidak ada kecualinya. Jabatan, status sosial, atau pengaruh tidak memberi kekebalan.\n• A, B, D, E salah: semuanya membedakan perlakuan hukum berdasarkan jabatan, status, atau kepentingan, sehingga bertentangan dengan asas persamaan di hadapan hukum.",
            ],
            4 => [
                'question_text' => 'Ki Hajar Dewantara mendirikan Perguruan Taman Siswa sebagai bentuk perjuangan dalam memberikan kesempatan pendidikan kepada masyarakat pribumi pada masa penjajahan. Perjuangan tersebut menunjukkan bahwa pendidikan dapat menjadi sarana membangun kesadaran kebangsaan dan mempersiapkan masyarakat untuk mencapai kemerdekaan. Jika dikaitkan dengan nilai Pancasila dan kehidupan berbangsa saat ini, pelajaran yang paling tepat dari perjuangan Ki Hajar Dewantara adalah ...',
                'options' => [
                    'A' => 'Pendidikan sebaiknya diprioritaskan bagi masyarakat yang memiliki kemampuan akademik tinggi',
                    'B' => 'Pendidikan merupakan sarana membangun kesadaran, mencerdaskan kehidupan bangsa, dan memperkuat persatuan',
                    'C' => 'Perjuangan mencapai kemerdekaan hanya dapat dilakukan melalui perlawanan fisik',
                    'D' => 'Pendidikan harus diarahkan untuk membentuk masyarakat yang memiliki pemikiran seragam',
                    'E' => 'Pendidikan merupakan tanggung jawab kelompok tertentu yang memiliki kemampuan ekonomi',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Taman Siswa (1922); Ki Hajar Dewantara; pendidikan untuk semua; mencerdaskan kehidupan bangsa; Pembukaan UUD alinea ke-4\n\nKi Hajar Dewantara mendirikan Taman Siswa pada 3 Juli 1922 di Yogyakarta agar pribumi mendapat pendidikan yang tidak hanya dinikmati kaum bangsawan dan elite. Nilainya sejalan dengan tujuan negara dalam Pembukaan UUD 1945, yaitu mencerdaskan kehidupan bangsa, dan dengan sila ke-3 dan ke-5.\n• A salah: pendidikan untuk semua, bukan hanya yang berkemampuan akademik tinggi.\n• C salah: soal justru menunjukkan perjuangan lewat pendidikan, bukan hanya fisik.\n• D salah: pendidikan menghormati keberagaman berpikir, bukan menyeragamkan.\n• E salah: pendidikan adalah tanggung jawab negara dan seluruh warga, bukan kelompok kaya tertentu.",
            ],
            5 => [
                'question_text' => 'Dalam kondisi perjuangan mempertahankan kemerdekaan, Jenderal Soedirman tetap memimpin perjuangan meskipun berada dalam kondisi kesehatan yang tidak memungkinkan untuk menjalankan tugas secara normal. Sikap tersebut menunjukkan pentingnya tanggung jawab terhadap bangsa dan negara. Apabila nilai tersebut diterapkan oleh seorang ASN dalam kehidupan sekarang, tindakan yang paling sesuai adalah ...',
                'options' => [
                    'A' => 'Menjalankan tugas hanya apabila memperoleh keuntungan pribadi',
                    'B' => 'Melaksanakan tugas secara bertanggung jawab dan mengutamakan kepentingan negara sesuai ketentuan',
                    'C' => 'Mengutamakan kepentingan kelompok sebelum kepentingan negara',
                    'D' => 'Menolak tugas yang tidak memberikan penghargaan',
                    'E' => 'Melaksanakan tugas hanya ketika diawasi oleh pimpinan',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Jenderal Soedirman; perang gerilya; rela berkorban; bela negara; Pasal 27 ayat (3); integritas ASN\n\nSoedirman memimpin perang gerilya pasca Agresi Militer Belanda II (1948) dalam kondisi sakit parah, demi kepentingan bangsa. Nilai yang dipetik: tanggung jawab dan kerelaan berkorban. Pasal 27 ayat (3) UUD 1945 menegaskan hak dan kewajiban setiap warga ikut dalam upaya pembelaan negara; bagi ASN, bentuknya adalah menjalankan tugas dengan tanggung jawab, kepentingan negara di atas pribadi/golongan, dan sesuai aturan.\n• A, C, D salah: mengutamakan keuntungan pribadi, kelompok, atau penghargaan.\n• E salah: bertanggung jawab berarti bekerja baik tanpa harus diawasi (integritas).",
            ],
            6 => [
                'question_text' => 'Sebuah daerah mengalami permasalahan panjang terkait regulasi daerah yang mewajibkan tata busana keagamaan tertentu bagi seluruh siswi sekolah, terlepas dari latar belakang keyakinan mereka. Kebijakan ini menuai banyak protes dari berbagai kelompok minoritas yang merasa hak konstitusionalnya tercederai, sementara pemerintah di daerah tersebut berdalih bahwa regulasi tersebut dibuat untuk menjaga moralitas lokal berdasarkan prinsip Otonomi Daerah. Berdasarkan prinsip konstitusi dan hierarki peraturan perundang-undangan yang ada di Indonesia, penyelesaian yang paling tepat ialah ...',
                'options' => [
                    'A' => 'Pemerintah daerah tetap mempertahankan pemberlakuan regulasi tersebut karena merupakan bentuk diskresi otonomi daerah yang sah untuk melindungi kearifan lokal masyarakat setempat.',
                    'B' => 'Kelompok masyarakat minoritas disarankan langsung mengajukan gugatan pembatalan regulasi kepada Mahkamah Konstitusi agar hak-hak konstitusionalnya segera dipulihkan secara mutlak.',
                    'C' => 'Perda tersebut dapat diuji melalui hak uji materiil (judicial review) di Mahkamah Agung dan dibatalkan apabila terbukti bertentangan dengan peraturan perundang-undangan yang lebih tinggi serta UUD NRI Tahun 1945.',
                    'D' => 'Pihak sekolah diberikan kebebasan penuh secara mandiri untuk menerapkan aturan tersebut tanpa intervensi pusat demi menjaga stabilitas dan ketertiban sosial di wilayahnya.',
                    'E' => 'Dewan Perwakilan Rakyat Daerah tingkat kabupaten dapat merevisi perda tersebut secara internal tanpa harus menunggu evaluasi atau persetujuan dari pemerintah atasan.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Hierarki peraturan perundang-undangan; asas lex superior derogat legi inferiori; perda; judicial review ke Mahkamah Agung (Pasal 24A ayat (1)); Pasal 28E dan 29 ayat (2)\n\nPerda berada di bawah UU dan UUD. Otonomi daerah (Pasal 18 UUD) tidak boleh melanggar konstitusi; kewajiban busana keagamaan bagi siswi berbeda keyakinan bertentangan dengan kebebasan beragama dan hak konstitusional (Pasal 28E, 28I, dan 29 ayat (2)). Berlaku asas lex superior derogat legi inferiori: aturan yang lebih tinggi mengalahkan yang lebih rendah.\nMekanisme koreksinya: pengujian peraturan di bawah undang-undang dilakukan di Mahkamah Agung (Pasal 24A ayat (1) UUD 1945). Setelah Putusan MK No. 137/PUU-XIII/2015 dan No. 56/PUU-XIV/2016, pemerintah pusat tidak lagi dapat membatalkan perda lewat keputusan menteri (executive review dihapus; yang tersisa pengawasan preventif/executive preview). Pembatalan perda kini hanya melalui judicial review di MA.\n• A salah: otonomi tidak membenarkan perda yang bertentangan dengan konstitusi.\n• B salah: MK menguji UU terhadap UUD, bukan perda. Perda diuji di MA.\n• D salah: sekolah tidak berwenang menerapkan aturan diskriminatif dan pusat tetap punya fungsi pembinaan dan pengawasan.\n• E salah: perubahan perda tetap harus mengikuti prosedur dan tidak lepas dari pengawasan; opsi ini bukan penyelesaian atas pertentangan dengan aturan yang lebih tinggi.\nCatatan revisi: opsi C asli ('pemerintah pusat melalui kementerian dapat membatalkan perda') sudah tidak sesuai putusan MK 2017, sehingga diganti menjadi mekanisme uji materiil di MA.",
            ],
            7 => [
                'question_text' => "Dalam dinamika demokrasi elektoral di Indonesia, partisipasi masyarakat tidak hanya berhenti pada saat pencoblosan di bilik suara, melainkan berlanjut pada pengawasan kebijakan publik. Perhatikan pernyataan-pernyataan di bawah ini terkait sikap ideal warga negara dalam kehidupan demokratis:\n1) Menerima hasil pemilihan umum secara sportif sekaligus tetap aktif mengkritisi kebijakan pemerintah secara konstruktif demi perbaikan bangsa.\n2) Melakukan aksi boikot terhadap lembaga negara apabila calon pemimpin yang didukungnya kalah dalam kontestasi politik tingkat nasional.\n3) Memanfaatkan ruang kebebasan media sosial untuk menyebarkan informasi alternatif guna mendukung kelompok politik tertentu meskipun validitasnya diragukan.\n4) Terlibat aktif secara sukarela dalam musyawarah perencanaan pembangunan (Musrenbang) di tingkat desa atau kelurahan guna mengawal anggaran publik.\n5) Mengarahkan kelompok masyarakat lain agar mengikuti pandangan politik yang sejalan dengan mayoritas demi menciptakan keseragaman stabilitas daerah.\n6) Menghormati dan menghargai hak berpendapat warga negara lain meskipun memiliki perbedaan pandangan politik yang tajam secara ideologis.\nPernyataan yang menunjukkan sikap paling sesuai dengan nilai-nilai kehidupan demokratis yang bertanggung jawab adalah ...",
                'options' => [
                    'A' => 'Pernyataan nomor 1, 3, dan 5',
                    'B' => 'Pernyataan nomor 2, 4, dan 6',
                    'C' => 'Pernyataan nomor 1, 4, dan 6',
                    'D' => 'Pernyataan nomor 2, 3, dan 5',
                    'E' => 'Pernyataan nomor 3, 4, dan 6',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Demokrasi bertanggung jawab; sila ke-4; sportif; kritik konstruktif; Musrenbang; toleransi; hoaks\n\nTelaah tiap pernyataan:\n• (1) Sesuai: menerima hasil pemilu dan tetap mengawasi pemerintah secara konstruktif.\n• (2) Tidak sesuai: boikot lembaga negara karena kalah bukan sikap sportif dan merusak legitimasi lembaga.\n• (3) Tidak sesuai: menyebarkan informasi yang validitasnya diragukan adalah penyebaran hoaks.\n• (4) Sesuai: Musrenbang adalah kanal partisipasi resmi mengawal anggaran publik.\n• (5) Tidak sesuai: menggiring orang lain demi keseragaman bertentangan dengan kebebasan berpendapat.\n• (6) Sesuai: menghormati hak berpendapat orang lain.\nPernyataan yang sesuai: 1, 4, 6, yaitu pilihan C.",
            ],
            8 => [
                'question_text' => 'Seorang dokter spesialis anak yang bertugas di daerah perbatasan memilih untuk tetap memberikan pelayanan medis darurat gratis kepada anak-anak pengungsi asing korban konflik lintas negara, meskipun fasilitas kesehatan di daerah tersebut sangat terbatas dan diprioritaskan untuk warga lokal. Tindakan dokter tersebut merupakan wujud nyata implementasi Pancasila, khususnya ...',
                'options' => [
                    'A' => 'Sila kedua, karena mendasarkan tindakan pada nilai kemanusiaan universal tanpa membedakan status kewarganegaraan.',
                    'B' => 'Sila ketiga, karena ikut menjaga perdamaian dunia melalui aksi kemanusiaan di wilayah perbatasan negara.',
                    'C' => 'Sila kelima, karena memberikan keadilan sosial bagi setiap orang yang membutuhkan pertolongan medis tanpa diskriminasi.',
                    'D' => 'Sila keempat, karena keputusan diambil secara bijaksana melalui musyawarah bersama tenaga kesehatan di daerah perbatasan.',
                    'E' => 'Sila kelima, karena menunjukkan sikap adil terhadap sesama manusia di tengah keterbatasan fasilitas negara.',
                ],
                'correct_answer' => 'A',
                'explanation' => "Kata kunci: Sila ke-2 Kemanusiaan yang Adil dan Beradab; kemanusiaan universal; tanpa diskriminasi kewarganegaraan; pengungsi\n\nKata kunci soal adalah 'pengungsi asing' dan 'diprioritaskan untuk warga lokal'. Dokter menolong tanpa memandang kewarganegaraan. Itu inti sila ke-2: mengakui martabat setiap manusia, mengembangkan sikap saling mencintai sesama manusia, dan tidak membeda-bedakan.\n• B salah: sila ke-3 bicara persatuan bangsa Indonesia, bukan perdamaian dunia (itu bagian alinea ke-4 Pembukaan).\n• C dan E salah: sila ke-5 adalah keadilan sosial bagi seluruh rakyat Indonesia, sedangkan yang ditolong adalah warga asing.\n• D salah: tidak ada proses musyawarah dalam kasus.\nCatatan revisi: opsi D asli (juga sila kedua dengan alasan hak hidup anak) membuat dua jawaban sama-sama benar, sehingga diganti dengan pengecoh sila ke-4.",
            ],
            9 => [
                'question_text' => 'Pemerintah pusat meluncurkan program subsidi energi terintegrasi untuk membantu masyarakat kelas bawah. Namun, dalam pelaksanaannya, warga di sebuah desa terpencil sepakat melalui musyawarah warga untuk membagi rata uang subsidi tersebut kepada seluruh kepala keluarga, termasuk yang tergolong mampu, dengan alasan demi menjaga keharmonisan desa dan menghindari konflik sosial. Ditinjau dari sudut pandang Pancasila, keputusan musyawarah warga desa tersebut ...',
                'options' => [
                    'A' => 'Benar, karena mencerminkan implementasi nilai sila keempat yang mengutamakan musyawarah mufakat demi kedamaian bersama.',
                    'B' => 'Salah, karena mufakat tersebut melanggar keadilan sosial pada sila kelima yang mengharuskan bantuan diberikan sesuai hak dan kebutuhan objektifnya.',
                    'C' => 'Benar, karena perwujudan persatuan Indonesia pada sila ketiga jauh lebih penting daripada perdebatan mengenai keadilan ekonomi.',
                    'D' => 'Salah, karena mengabaikan hak asasi warga miskin untuk mendapatkan proteksi lebih besar yang dijamin oleh sila kedua.',
                    'E' => 'Benar, karena kearifan lokal dalam menjaga stabilitas sosial selaras dengan nilai-nilai Ketuhanan dan kemanusiaan.',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Sila ke-5 Keadilan Sosial; musyawarah tidak boleh melanggar keadilan; bantuan tepat sasaran; hikmat kebijaksanaan\n\nMusyawarah (sila ke-4) harus dilandasi hikmat kebijaksanaan dan tidak boleh menghasilkan keputusan yang melanggar keadilan dan aturan program. Subsidi untuk masyarakat kelas bawah; membaginya rata kepada yang mampu menyimpang dari tujuan dan merugikan yang berhak. Itu bertentangan dengan sila ke-5.\n• A, C, E salah: menganggap mufakat, persatuan, atau kearifan lokal membenarkan hasil yang tidak adil.\n• D salah arah: kesimpulan 'salah' benar, tetapi dasarnya keliru. Sila ke-2 tidak menjamin 'proteksi lebih besar'; yang dilanggar secara langsung adalah keadilan sosial (sila ke-5).",
            ],
            10 => [
                'question_text' => 'Seorang ilmuwan muda Indonesia berhasil menemukan teknologi pengolahan air limbah murah yang sangat dibutuhkan oleh industri kecil di dalam negeri. Sebuah perusahaan multinasional asing menawarkan dana riset besar dan hak paten komersial bernilai tinggi jika ia bersedia memindahkan penelitiannya ke luar negeri. Namun, ia menolaknya karena ingin memastikan teknologi ini tetap murah dan dapat langsung dimanfaatkan oleh pengrajin lokal di tanah air. Sikap ilmuwan ini paling dominan mencerminkan pengamalan Pancasila, yaitu perpaduan antara ...',
                'options' => [
                    'A' => 'Sila kedua dan sila kelima',
                    'B' => 'Sila ketiga dan sila kelima',
                    'C' => 'Sila kesatu dan sila ketiga',
                    'D' => 'Sila ketiga dan sila keempat',
                    'E' => 'Sila kedua dan sila ketiga',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Sila ke-3 (cinta tanah air, kepentingan bangsa); sila ke-5 (manfaat bagi rakyat kecil, keadilan sosial)\n\nDua unsur dalam kasus: (1) menolak tawaran asing demi mengabdi pada negeri, yaitu cinta tanah air dan mendahulukan kepentingan bangsa (sila ke-3); (2) teknologi dijaga tetap murah agar bisa dipakai pengrajin kecil, yaitu keadilan sosial (sila ke-5).\n• A dan E tidak dominan: sila ke-2 tidak menjadi inti kasus.\n• C dan D salah: tidak ada unsur ketuhanan atau musyawarah.",
            ],
            11 => [
                'question_text' => 'Dalam sebuah rapat koordinasi tingkat daerah terjadi perbedaan pendapat yang sangat tajam antara Kepala Dinas Lingkungan Hidup yang ingin menutup operasional pabrik perusak lingkungan, dengan Kepala Dinas Tenaga Kerja yang memikirkan nasib ribuan buruh yang akan di-PHK. Bupati selaku pimpinan rapat akhirnya mengambil keputusan tengah dengan memberikan sanksi administratif berat dan masa percobaan perbaikan lingkungan selama 3 bulan bagi pabrik tanpa menutupnya seketika. Tindakan Bupati ini mencerminkan sila keempat Pancasila karena ...',
                'options' => [
                    'A' => 'Keputusan diambil secara otoritatif oleh pemimpin demi menyelamatkan perekonomian daerah.',
                    'B' => 'Mampu mengakomodasi kepentingan mayoritas buruh di atas kepentingan kelestarian lingkungan hidup.',
                    'C' => 'Mengutamakan kebijaksanaan dalam mencari solusi jalan tengah yang meminimalisasi dampak negatif bagi semua pihak.',
                    'D' => 'Menghindari voting terbuka yang berpotensi memperuncing konflik horizontal antar instansi daerah.',
                    'E' => 'Menjunjung tinggi supremasi hukum lingkungan tanpa mengesampingkan keadilan ekonomi bagi masyarakat.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Sila ke-4: hikmat kebijaksanaan dalam permusyawaratan; solusi jalan tengah (win-win); musyawarah mufakat\n\nSila ke-4: kerakyatan yang dipimpin oleh hikmat kebijaksanaan dalam permusyawaratan/perwakilan. Kata kuncinya 'hikmat kebijaksanaan': mempertimbangkan semua pihak dan mencari solusi tengah. Bupati mendengar dua kepentingan lalu memutus dengan sanksi sekaligus kesempatan perbaikan.\n• A salah: keputusan otoriter bukan ciri sila ke-4.\n• B salah: tidak memihak buruh di atas lingkungan; keputusan justru menyeimbangkan.\n• D salah: soal tidak menyebut voting; yang menonjol adalah kebijaksanaan.\n• E ke arah supremasi hukum dan keadilan ekonomi, lebih dekat ke sila ke-5, bukan inti sila ke-4.",
            ],
            12 => [
                'question_text' => 'Sebuah festival budaya nasional menampilkan tari-tarian tradisional dari berbagai daerah. Namun, salah satu sanggar seni memodifikasi musik pengiring tari sakral dari suatu daerah dengan sentuhan musik modern agar lebih diminati generasi muda. Hal ini memicu protes keras dari tokoh adat daerah asal karena dinilai menghilangkan nilai kesucian tari tersebut. Dalam konteks Bhinneka Tunggal Ika, solusi terbaik untuk menyelesaikan ketegangan ini adalah ...',
                'options' => [
                    'A' => 'Menghentikan penampilan sanggar seni tersebut demi menghormati hak mutlak tokoh adat selaku pemilik kebudayaan asli.',
                    'B' => 'Memberikan kebebasan penuh kepada sanggar seni untuk berkreasi karena kebudayaan harus bersifat dinamis mengikuti perkembangan zaman.',
                    'C' => 'Memfasilitasi ruang dialog edukatif agar sanggar seni memahami batasan modifikasi seni sakral, sekaligus mengajak tokoh adat membuka ruang bagi pengenalan budaya secara adaptif.',
                    'D' => 'Menyerahkan keputusan penyelesaian kepada panitia festival selaku otoritas tertinggi penyelenggara acara kebudayaan.',
                    'E' => 'Meminta sanggar seni mengganti tari sakral tersebut dengan tari kreasi baru yang tidak memiliki ikatan nilai adat tertentu.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Bhinneka Tunggal Ika; dialog; pelestarian vs inovasi budaya; seni sakral; solusi win-win\n\nKonflik muncul dari dua nilai yang sah: pelestarian kesakralan dan pengembangan budaya. Solusi Bhinneka Tunggal Ika adalah dialog yang saling menghargai, bukan memenangkan satu pihak.\n• A salah: melarang total dan menyebut hak 'mutlak' mengabaikan sisi pengembangan budaya.\n• B salah: kebebasan penuh mengabaikan nilai sakral dan keberatan tokoh adat.\n• D salah: menyerahkan keputusan sepihak kepada panitia tidak menyelesaikan akar masalah.\n• E salah: menghindari masalah, bukan menyelesaikan; juga menghilangkan tari sakral dari panggung.",
            ],
            13 => [
                'question_text' => 'Di suatu perumahan suburban yang heterogen, rencana pendirian sebuah rumah ibadah minoritas mendapatkan penolakan dari sebagian warga mayoritas sekitar dengan alasan kekhawatiran akan terganggunya ketertiban lalu lintas dan ketenangan lingkungan. Sikap preventif yang paling tepat dilakukan oleh ketua RT setempat untuk meredam konflik berbasis kebhinekaan tersebut adalah ...',
                'options' => [
                    'A' => 'Menolak rencana pembangunan secara halus demi menjaga stabilitas dan kerukunan warga yang sudah ada.',
                    'B' => 'Mengadakan forum musyawarah formal warga dengan melibatkan FKUB (Forum Kerukunan Umat Beragama) untuk memberikan pemahaman regulasi dan memupuk toleransi.',
                    'C' => 'Menyarankan pihak panitia pembangunan rumah ibadah untuk mencari lokasi lain di luar kompleks perumahan agar tidak memicu gesekan.',
                    'D' => 'Meminta aparat kepolisian untuk berjaga di sekitar lokasi rencana pembangunan guna mengantisipasi tindakan anarkis warga.',
                    'E' => 'Menyerahkan sepenuhnya urusan perizinan kepada pemerintah daerah tanpa melibatkan warga sekitar agar tidak terjadi perdebatan.',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Preventif; musyawarah; FKUB; toleransi; Pasal 29 ayat (2); pendirian rumah ibadat sesuai regulasi\n\nKata kunci: 'preventif' dan 'ketua RT'. Tindakan pencegahan terbaik adalah dialog terbuka sebelum konflik membesar, melibatkan FKUB (wadah dialog antarumat beragama yang dibentuk berdasarkan PBM No. 9 dan 8 Tahun 2006) agar warga memahami regulasi pendirian rumah ibadat. Kebebasan beribadah dijamin Pasal 29 ayat (2) UUD 1945.\n• A dan C salah: menolak atau memindahkan secara halus mengikuti tekanan mayoritas, mengabaikan hak minoritas.\n• D salah: pengamanan aparat bersifat represif/antisipatif, bukan penyelesaian akar masalah, dan bukan peran utama ketua RT.\n• E salah: tidak melibatkan warga justru memicu ketidakpuasan.",
            ],
            14 => [
                'question_text' => 'Tingginya mobilitas kaum urban memicu terbentuknya lingkungan perkantoran yang sangat multietnis dan multiagama. Muncul fenomena "klik sosial" di mana karyawan cenderung makan siang, berdiskusi, atau membentuk kelompok kerja hanya dengan rekan yang memiliki latar belakang suku atau agama yang sama. Dampak paling berbahaya dari fenomena ini terhadap esensi kebhinekaan di ruang publik adalah ...',
                'options' => [
                    'A' => 'Menurunnya produktivitas dan kinerja profesional perusahaan akibat kurangnya kerja sama tim.',
                    'B' => 'Terbentuknya sekat-sekat eksklusivisme kelompok yang memperlemah kohesi sosial dan memicu prasangka (stereotip).',
                    'C' => 'Terjadinya kecemburuan sosial terkait promosi jabatan yang dianggap tidak transparan.',
                    'D' => 'Hilangnya identitas budaya asli masing-masing karyawan akibat pembauran yang dipaksakan.',
                    'E' => 'Meningkatnya potensi konflik fisik secara langsung antarpekerja di lingkungan kantor.',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Eksklusivisme; kohesi sosial; prasangka dan stereotip; kebhinekaan di ruang publik\n\nPertanyaan menanyakan dampak terhadap 'esensi kebhinekaan', yaitu hidup bersama dalam keberagaman. Kelompok yang hanya bergaul dengan sesamanya membentuk sekat, mengurangi interaksi lintas identitas, lalu memupuk stereotip dan melemahkan kohesi sosial.\n• A dan C: dampak ke kinerja dan promosi, bukan esensi kebhinekaan.\n• D salah: fenomena justru terjadi karena tidak berbaur.\n• E berlebihan: konflik fisik langsung tidak otomatis terjadi dari fenomena ini.",
            ],
            15 => [
                'question_text' => 'Sebuah tren di media sosial memperlihatkan netizen Indonesia secara massal melakukan perundungan digital (cyberbullying) terhadap akun warga negara asing yang dianggap telah menghina salah satu tradisi lokal Indonesia. Dilihat dari nilai kebhinekaan global dan semangat persatuan, tindakan netizen tersebut ...',
                'options' => [
                    'A' => 'Dapat dibenarkan sebagai wujud pembelaan harga diri bangsa atas pelecehan kebudayaan nasional oleh pihak asing.',
                    'B' => 'Keliru, karena menunjukkan sikap etnosentrisme sempit dan tidak mencerminkan karakter bangsa yang ramah serta toleran di ruang digital dunia.',
                    'C' => 'Benar, karena rasa nasionalisme harus ditunjukkan secara tegas dan agresif agar budaya Indonesia tidak diklaim bangsa lain.',
                    'D' => 'Keliru, karena perundungan digital bertentangan dengan hukum positif tata negara dan undang-undang informasi transaksi elektronik.',
                    'E' => 'Dapat dimaklumi karena merupakan bentuk reaksi spontan masyarakat dalam menjaga keutuhan nilai-nilai lokal.',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Etnosentrisme; nasionalisme vs chauvinisme; sila ke-2 dan ke-3; kebhinekaan global; etika digital\n\nSoal meminta sudut pandang 'kebhinekaan global dan semangat persatuan'. Perundungan massal menunjukkan etnosentrisme/chauvinisme, yaitu nasionalisme sempit yang menjadikan budaya sendiri ukuran tunggal, dan merusak citra bangsa yang ramah. Nasionalisme yang sehat tetap menjunjung kemanusiaan (sila ke-2).\n• A, C, E salah: membenarkan kekerasan verbal massal atas nama nasionalisme.\n• D keliru dalam penalaran: perundungan memang melanggar UU ITE, tetapi UU ITE bukan hukum tata negara, dan pertanyaan meminta tinjauan nilai kebhinekaan dan persatuan, yang dijawab B.",
            ],
            16 => [
                'question_text' => 'Seorang pranata komputer di sebuah lembaga negara menemukan adanya celah keamanan kritis (vulnerability) pada sistem basis data kependudukan nasional yang dikelolanya. Celah tersebut berpotensi dimanfaatkan oleh peretas asing. Tindakan bela negara yang paling tepat dan profesional dilakukan oleh aparatur tersebut adalah ...',
                'options' => [
                    'A' => 'Segera menutup celah tersebut secara mandiri tanpa melaporkannya kepada pimpinan agar tidak menimbulkan kepanikan internal.',
                    'B' => 'Menjual informasi celah keamanan tersebut kepada perusahaan keamanan siber swasta nasional agar mendapatkan pendanaan riset perbaikan.',
                    'C' => 'Mendokumentasikan temuan secara komprehensif, melaporkan segera melalui jalur komando resmi, dan mengusulkan langkah mitigasi darurat bersama tim siber nasional.',
                    'D' => 'Memublikasikan temuan tersebut di media sosial pribadi agar pemerintah segera memberikan perhatian khusus dan anggaran darurat.',
                    'E' => 'Membiarkan celah tersebut sampai adanya audit sistem berkala resmi dari Badan Siber dan Sandi Negara (BSSN).',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Bela negara non-militer (siber); profesionalisme ASN; jalur komando; dokumentasi; mitigasi; kerahasiaan data\n\nBela negara bagi ASN diwujudkan lewat pelaksanaan tugas profesional. Temuan kerentanan pada data kependudukan harus ditangani cepat, tertib, dan rahasia: didokumentasikan, dilaporkan lewat jalur resmi, dan dimitigasi bersama pihak berwenang (misalnya BSSN).\n• A salah: menutup sendiri tanpa lapor menghilangkan akuntabilitas dan jejak audit.\n• B salah: menjual informasi kerentanan membocorkan rahasia negara dan memperbesar risiko.\n• D salah: publikasi terbuka justru mengundang peretas.\n• E salah: membiarkan celah kritis adalah kelalaian.",
            ],
            17 => [
                'question_text' => 'Di era globalisasi ekonomi saat ini, gempuran produk fesyen impor dengan harga murah dan kualitas tinggi menjadi tantangan berat bagi pengrajin tekstil lokal. Sebagai seorang mahasiswa, wujud kontribusi bela negara yang paling esensial dalam menghadapi ancaman di bidang ekonomi ini adalah ...',
                'options' => [
                    'A' => 'Mengadakan demonstrasi menuntut pemerintah untuk menutup seluruh akses impor produk fesyen luar negeri.',
                    'B' => 'Menggunakan produk lokal secara konsisten serta aktif mempromosikannya melalui konten kreatif di media sosial guna membangun kesadaran brand lokal.',
                    'C' => 'Fokus belajar di perkuliahan tanpa perlu memedulikan dinamika pasar ekonomi nasional yang menjadi urusan pemerintah.',
                    'D' => 'Membeli produk impor tiruan (KW) sebagai jalan tengah untuk menghemat pengeluaran sekaligus mengapresiasi desain global.',
                    'E' => 'Menyarankan pengrajin lokal untuk beralih profesi ke sektor jasa yang tidak terdampak oleh perdagangan bebas internasional.',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Bela negara non-militer bidang ekonomi; cinta produk dalam negeri; peran mahasiswa; kontribusi nyata dan proporsional\n\nPasal 30 ayat (1) UUD 1945: setiap warga berhak dan wajib ikut serta dalam usaha pertahanan dan keamanan negara; ancaman tidak hanya militer, tetapi juga ekonomi. Kontribusi mahasiswa yang realistis dan langsung: memakai dan mempromosikan produk lokal secara kreatif.\n• A salah: tuntutan menutup seluruh impor tidak realistis dan tidak proporsional.\n• C salah: bela negara adalah hak dan kewajiban setiap warga, bukan hanya urusan pemerintah.\n• D salah: produk tiruan melanggar hak kekayaan intelektual dan merugikan industri.\n• E salah: menyuruh beralih profesi bukan solusi memperkuat ekonomi nasional.",
            ],
            18 => [
                'question_text' => 'Ketika terjadi eskalasi ketegangan politik di wilayah Laut Natuna Utara akibat klaim sepihak kapal asing, banyak narasi provokatif di media sosial yang mengajak warga sipil untuk mempersenjatai diri dan berangkat ke garis depan pantai. Berdasarkan konsep bela negara kontemporer, respons terbaik warga negara yang proporsional adalah ...',
                'options' => [
                    'A' => 'Memenuhi ajakan tersebut sebagai bukti kesiapan fisik dan mental dalam mempertahankan kedaulatan wilayah NKRI.',
                    'B' => 'Menolak segala bentuk keterlibatan karena urusan pertahanan negara merupakan tugas mutlak dan eksklusif TNI tanpa melibatkan sipil.',
                    'C' => 'Mendukung ketahanan nasional dengan cara menyaring informasi, tidak ikut menyebarkan hoaks provokatif, serta mempercayakan strategi diplomasi dan militer kepada pemerintah.',
                    'D' => 'Menuntut pemerintah segera mengumumkan status darurat militer dan melakukan mobilisasi umum bagi seluruh pemuda.',
                    'E' => 'Menggalang dana publik untuk membeli alat utama sistem persenjataan tambahan bagi pasukan penjaga pantai.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Sishankamrata (Pasal 30 UUD 1945); TNI kekuatan utama, rakyat kekuatan pendukung; hoaks; literasi digital; proporsional\n\nPasal 30 ayat (2): pertahanan dan keamanan dilaksanakan melalui sistem pertahanan dan keamanan rakyat semesta, dengan TNI dan Polri sebagai kekuatan utama dan rakyat sebagai kekuatan pendukung. Warga sipil berperan lewat ketahanan nasional: menyaring informasi, tidak menyebar provokasi, dan mempercayakan langkah strategis kepada pemerintah.\n• A salah: mempersenjatai diri tanpa komando melanggar sistem dan membahayakan.\n• B salah: sipil tetap punya peran sebagai kekuatan pendukung.\n• D salah: status keadaan bahaya adalah kewenangan Presiden (Pasal 12), bukan tuntutan warga yang proporsional.\n• E salah: pengadaan alutsista adalah tugas negara melalui anggaran resmi.",
            ],
            19 => [
                'question_text' => 'Seorang guru honorer di sekolah dasar terpencil tetap bertahan mengajar dengan upah yang sangat minim, melintasi sungai berbahaya setiap hari demi memastikan anak-anak suku pedalaman tidak buta aksara. Aksi guru tersebut dinilai sebagai bentuk bela negara karena memenuhi indikator ...',
                'options' => [
                    'A' => 'Cinta tanah air secara fisik dengan menjaga wilayah perbatasan melalui jalur pendidikan.',
                    'B' => 'Rela berkorban demi bangsa dan negara dengan mendahulukan kepentingan mencerdaskan generasi penerus di atas kepentingan pribadi.',
                    'C' => 'Memiliki kemampuan awal bela negara berupa ketahanan fisik yang kuat dalam menghadapi medan geografis yang berat.',
                    'D' => 'Setia kepada Pancasila sebagai ideologi negara dengan mengamalkan nilai ketuhanan melalui pengajaran moral.',
                    'E' => 'Kesadaran berbangsa dan bernegara dengan cara mematuhi tugas kedinasan dari kementerian pendidikan.',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Lima nilai dasar bela negara; rela berkorban untuk bangsa dan negara; mencerdaskan kehidupan bangsa\n\nLima nilai dasar bela negara (Kemhan RI): cinta tanah air; sadar berbangsa dan bernegara; yakin/setia pada Pancasila sebagai ideologi negara; rela berkorban untuk bangsa dan negara; memiliki kemampuan awal bela negara. Kata kunci kasus: upah minim, melintasi sungai berbahaya, tetap mengajar. Itu pengorbanan pribadi demi mencerdaskan anak bangsa, yaitu rela berkorban.\n• A salah: guru tidak menjaga perbatasan secara fisik.\n• C salah: 'ketahanan fisik' hanya penyerta, bukan inti perbuatan.\n• D dan E salah: tidak ada indikasi pengamalan ideologi atau kepatuhan dinas sebagai penekanan; guru honorer, bukan ASN dinas.",
            ],
            20 => [
                'question_text' => 'Pasca-amandemen UUD 1945, sistem ketatanegaraan Indonesia menganut prinsip checks and balances. Apabila DPR mengajukan rancangan undang-undang yang dinilai oleh kelompok masyarakat sipil berpotensi melanggar hak-hak konstitusional warga negara, mekanisme kelembagaan yang disediakan oleh UUD 1945 untuk menyelesaikannya adalah ...',
                'options' => [
                    'A' => 'Presiden berhak membatalkan RUU tersebut secara sepihak melalui penerbitan Peraturan Pemerintah Pengganti Undang-Undang (Perppu).',
                    'B' => 'Mahkamah Agung berhak melakukan pengujian formil terhadap proses legislasi yang dilakukan oleh DPR dan Presiden.',
                    'C' => 'Masyarakat dapat mengajukan permohonan judicial review (pengujian undang-undang) ke Mahkamah Konstitusi setelah RUU tersebut disahkan menjadi UU.',
                    'D' => 'Komisi Yudisial dapat memberikan rekomendasi sanksi kepada anggota DPR yang merumuskan pasal-pasal bermasalah tersebut.',
                    'E' => 'Majelis Permusyawaratan Rakyat (MPR) dapat menggelar sidang istimewa untuk mengevaluasi kinerja legislasi DPR.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Checks and balances; Pasal 24C ayat (1) kewenangan MK; judicial review UU terhadap UUD; Pasal 20\n\nPasal 24C ayat (1) UUD 1945: MK berwenang menguji undang-undang terhadap UUD. Pengujian dilakukan setelah RUU disahkan menjadi UU (RUU hasil persetujuan bersama DPR dan Presiden, Pasal 20). Masyarakat yang haknya dirugikan dapat menjadi pemohon.\n• A salah: Perppu hanya untuk kegentingan memaksa (Pasal 22) dan tidak untuk membatalkan RUU.\n• B salah: MA menguji peraturan di bawah UU, bukan UU.\n• D salah: KY mengawasi hakim, bukan anggota DPR.\n• E salah: MPR pasca-amandemen tidak mengevaluasi kinerja legislasi DPR.",
            ],
            21 => [
                'question_text' => 'Pasal 31 Ayat (4) UUD 1945 mengamanatkan bahwa negara memprioritaskan anggaran pendidikan sekurang-kurangnya 20% dari APBN dan APBD. Namun, ketika suatu daerah dilanda bencana alam skala besar yang melumpuhkan seluruh infrastruktur publik ekonomi, pemerintah daerah mengalami dilema hukum untuk merelokasi sebagian dana pendidikan guna penanganan darurat bencana. Secara konstitusional, langkah yang paling tepat adalah ...',
                'options' => [
                    'A' => 'Melakukan relokasi dana pendidikan secara sepihak karena keselamatan jiwa masyarakat merupakan hukum tertinggi (salus populi suprema lex esto).',
                    'B' => 'Tetap mempertahankan porsi anggaran pendidikan 20% tanpa pengecualian, dan membiarkan penanganan bencana mengandalkan bantuan sukarela masyarakat.',
                    'C' => 'Mengajukan perubahan APBD darurat melalui mekanisme konsultasi bersama DPRD dan pemerintah pusat untuk mendapatkan dispensasi hukum yang sah tanpa melanggar substansi konstitusi.',
                    'D' => 'Meminta Mahkamah Konstitusi untuk menghapus pasal anggaran pendidikan tersebut selama masa tanggap darurat bencana berlangsung.',
                    'E' => 'Menunda seluruh kegiatan belajar mengajar dan mengalihkan aset fisik sekolah untuk dijadikan posko pengungsian tanpa mengubah nomenklatur anggaran.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Pasal 31 ayat (4); mandatory spending 20%; perubahan APBD; DPRD; prosedur hukum; negara hukum\n\nIndonesia adalah negara hukum: perubahan alokasi anggaran harus lewat prosedur yang sah, yaitu pembahasan bersama DPRD (fungsi anggaran) dan koordinasi dengan pemerintah pusat. Cara ini menjaga konstitusi sekaligus memberi ruang penanganan darurat.\n• A salah: sepihak, melanggar asas legalitas dan fungsi anggaran DPRD.\n• B salah: kaku dan mengabaikan keselamatan warga.\n• D salah: MK menguji UU terhadap UUD; MK tidak menghapus pasal UUD.\n• E salah: mengalihkan aset tanpa pengaturan anggaran melanggar tata kelola keuangan.",
            ],
            22 => [
                'question_text' => 'Presiden memiliki kewenangan konstitusional untuk menetapkan Peraturan Pemerintah Pengganti Undang-Undang (Perppu) dalam hal ihwal kegentingan yang memaksa berdasarkan Pasal 22 UUD 1945. Pembatasan kekuasaan agar kewenangan ini tidak disalahgunakan oleh Presiden menjadi bentuk otoritarianisme diatur dalam pasal yang sama, yaitu ...',
                'options' => [
                    'A' => 'Perppu tersebut harus mendapatkan persetujuan tertulis dari Mahkamah Konstitusi sebelum diberlakukan.',
                    'B' => 'Perppu harus diajukan kepada DPR dalam persidangan yang berikut untuk mendapatkan persetujuan atau penolakan.',
                    'C' => 'Majelis Permusyawaratan Rakyat dapat membatalkan Perppu jika dinilai bertentangan dengan Garis-Garis Besar Haluan Negara.',
                    'D' => 'Perppu secara otomatis gugur dalam waktu 30 hari apabila tidak dilaksanakan oleh jajaran kementerian terkait.',
                    'E' => 'Warga negara dapat langsung membatalkan Perppu melalui referendum nasional yang difasilitasi oleh KPU.',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Pasal 22 UUD 1945 ayat (1)-(3); Perppu; kegentingan memaksa; persetujuan DPR; dicabut jika ditolak\n\nPasal 22 UUD 1945: (1) dalam hal ihwal kegentingan yang memaksa, Presiden berhak menetapkan Perppu; (2) Perppu harus mendapat persetujuan DPR dalam persidangan yang berikut; (3) jika tidak mendapat persetujuan, Perppu harus dicabut. Inilah pembatasan dalam pasal yang sama (checks and balances).\n• A salah: MK tidak memberi persetujuan sebelum berlaku (MK dapat menguji Perppu setelahnya).\n• C salah: MPR tidak berwenang; GBHN tidak lagi menjadi acuan UUD.\n• D salah: tidak ada aturan gugur otomatis 30 hari karena tidak dilaksanakan kementerian.\n• E salah: referendum tidak dikenal untuk membatalkan Perppu.",
            ],
            23 => [
                'question_text' => 'Pasal 28I Ayat (1) UUD 1945 menyatakan bahwa hak untuk hidup, hak untuk tidak disiksa, hak kemerdekaan pikiran dan hati nurani, hak beragama, hak untuk tidak diperbudak, hak untuk diakui sebagai pribadi di hadapan hukum, dan hak untuk tidak dituntut atas dasar hukum yang berlaku surut adalah hak asasi manusia yang tidak dapat dikurangi dalam keadaan apa pun (nonderogable rights). Bagaimana implementasi pasal ini dikorelasikan dengan penerapan hukuman mati bagi pelaku tindak pidana korupsi kelas berat di Indonesia?',
                'options' => [
                    'A' => 'Hukuman mati tidak dapat diterapkan sama sekali karena melanggar hak hidup yang bersifat absolut dalam Pasal 28I Ayat (1).',
                    'B' => 'Hukuman mati tetap dapat diterapkan karena hak asasi tersebut dibatasi oleh Pasal 28J Ayat (2) demi menghormati hak orang lain dan memenuhi tuntutan keadilan berdasarkan undang-undang.',
                    'C' => 'Pasal 28I Ayat (1) hanya berlaku bagi warga negara yang tidak melakukan tindak pidana kejahatan luar biasa (extraordinary crime).',
                    'D' => 'Penerapan hukuman mati mutlak menjadi kewenangan penuh lembaga peradilan tanpa perlu mempertimbangkan pasal-pasal hak asasi dalam UUD 1945.',
                    'E' => 'Hukuman mati hanya boleh diterapkan apabila negara dalam kondisi status darurat militer atau perang sipil.',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Pasal 28I ayat (1) vs Pasal 28J ayat (2); pembacaan sistematis UUD; Putusan MK 2-3/PUU-V/2007; pidana mati; UU Tipikor Pasal 2 ayat (2)\n\nDalam Putusan No. 2-3/PUU-V/2007 (perkara UU Narkotika), MK menyatakan pidana mati tidak bertentangan dengan UUD 1945: hak-hak dalam Pasal 28I ayat (1) dibaca bersama Pasal 28J ayat (2), yang membolehkan pembatasan hak dengan undang-undang demi hak orang lain, moral, nilai agama, keamanan, dan ketertiban umum. Putusan itu tidak bulat; ada hakim yang berpendapat berbeda (jadi ini posisi hukum positif, bukan konsensus mutlak). Untuk korupsi, UU Tipikor (Pasal 2 ayat (2)) mengatur pidana mati hanya dalam 'keadaan tertentu'.\n• A salah: bertentangan dengan pembacaan MK dan hukum positif.\n• C salah: tidak ada pengecualian hak berdasarkan jenis kejahatan di dalam Pasal 28I.\n• D salah: peradilan terikat pada ketentuan HAM dalam UUD.\n• E salah: tidak ada syarat 'hanya saat darurat militer' dalam UUD maupun UU Tipikor.",
            ],
            24 => [
                'question_text' => 'Saat membahas bentuk negara dalam sidang BPUPKI, Prof. Dr. Soepomo memaparkan teori Negara Integralistik (Persatuan). Menurut teori ini, negara tidak memihak kepada golongan yang paling kuat atau paling besar, melainkan negara menjamin keselamatan hidup bangsa seluruhnya sebagai satu kesatuan yang tidak dapat dipisahkan. Konsekuensi logis dari konsep integralistik ini terhadap pola hubungan antara pemerintah dan warga negara adalah ...',
                'options' => [
                    'A' => 'Warga negara memiliki hak mutlak untuk menuntut pemerintah secara hukum jika terjadi pelanggaran hak individu.',
                    'B' => 'Adanya pemisahan kekuasaan secara kaku antara eksekutif, legislatif, dan yudikatif agar tidak terjadi tirani.',
                    'C' => 'Hubungan yang selaras, serasi, dan seimbang seperti hubungan keluarga, di mana kepentingan umum dilekatkan bersama dengan kewajiban warga negara.',
                    'D' => 'Negara memberikan kebebasan seluas-luasnya bagi persaingan bebas kapitalisme untuk memajukan ekonomi.',
                    'E' => 'Kedudukan kepala negara bersifat absolut dan tidak dapat dikontrol oleh lembaga perwakilan rakyat apa pun.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Soepomo; negara integralistik; manunggal; tidak ada dualisme negara-individu; hubungan kekeluargaan\n\nDalam pidato 31 Mei 1945, Soepomo menyatakan negara bukan alat golongan tertentu, melainkan satu kesatuan organik dengan seluruh rakyat. Tidak ada pertentangan antara negara dan individu; hubungannya selaras seperti keluarga, dengan kewajiban warga melekat pada kepentingan umum.\n• A salah: konsep individualistik-liberal (hak individu versus negara) justru ditolak.\n• B salah: pemisahan kekuasaan kaku bukan ciri integralistik.\n• D salah: kapitalisme-liberal ditolak Soepomo.\n• E salah: tidak berarti kekuasaan absolut; ini tafsir ekstrem.",
            ],
            25 => [
                'question_text' => 'Perhatikan paragraf berikut! Pemerintah kota metropolitan mulai menerapkan konsep green rooftop pada bangunan-bangunan bertingkat guna menekan efek pulau panas perkotaan (urban heat island). Di sisi lain, asosiasi pengembang properti menyatakan bahwa regulasi ini berpotensi menghambat pertumbuhan investasi sektor konstruksi akibat membengkaknya biaya awal pembangunan. Namun, riset dari berbagai lembaga independen justru membuktikan bahwa efisiensi energi jangka panjang dari penurunan penggunaan pendingin ruangan jauh melampaui biaya instalasi awal tersebut. Pernyataan yang paling akurat menggambarkan posisi atau keberpihakan penulis dalam paragraf di atas adalah ...',
                'options' => [
                    'A' => 'Penulis bersikap netral dengan memaparkan argumen pemerintah, pengembang, dan lembaga riset secara seimbang.',
                    'B' => 'Penulis mendukung penuh langkah pengembang properti karena menyadari dampak buruk regulasi terhadap investasi kota.',
                    'C' => 'Penulis secara implisit menyetujui penerapan green rooftop dengan melemahkan kekhawatiran pihak pengembang melalui data riset.',
                    'D' => 'Penulis mengkritik pemerintah kota karena terburu-buru menerapkan regulasi tanpa studi kelayakan finansial yang matang.',
                    'E' => 'Penulis menyarankan agar konsep green rooftop ditunda sampai biaya instalasi awal konstruksi menjadi lebih murah.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Posisi/keberpihakan penulis; kata penanda 'Namun' dan 'justru'; sikap implisit\n\nPenanda sikap penulis ada pada kata 'Namun' dan 'justru membuktikan': keberatan pengembang dibantah dengan data riset yang menyatakan manfaat jangka panjang melampaui biaya awal. Struktur ini memperlemah argumen pengembang, sehingga penulis secara implisit mendukung green rooftop. Penulis tidak menyatakannya terang-terangan, maka jawabannya 'secara implisit menyetujui'.\n• A salah: penyajian tidak seimbang; argumen terakhir memenangkan satu sisi.\n• B salah: kebalikan dari arah paragraf.\n• D dan E salah: tidak ada kritik terhadap pemerintah atau saran penundaan dalam teks.",
            ],
            26 => [
                'question_text' => 'Perhatikan teks berikut! Di tengah masifnya digitalisasi perbankan, tingkat literasi keuangan masyarakat pedesaan masih tertinggal jauh dibandingkan dengan penguasaan mereka terhadap teknologi gawai. Banyak warga dengan mudah mengoperasikan aplikasi dompet digital untuk konsumsi, tetapi gagap ketika harus membedakan antara investasi legal dan skema ponzi. Hal ini menunjukkan bahwa penetrasi teknologi informasi tidak serta-merta berbanding lurus dengan kematangan finansial. Simpulan yang paling tepat dan mencerminkan esensi dari teks di atas adalah ...',
                'options' => [
                    'A' => 'Digitalisasi perbankan sebaiknya dihentikan sementara di wilayah pedesaan untuk mencegah kerugian finansial warga.',
                    'B' => 'Kemampuan mengoperasikan teknologi digital merupakan prasyarat mutlak untuk menghindari penipuan investasi.',
                    'C' => 'Masyarakat desa lebih menyukai perilaku konsumtif daripada berinvestasi di lembaga keuangan formal.',
                    'D' => 'Penetrasi gawai di pedesaan gagal total karena tidak dibarengi dengan edukasi mengenai dasar-dasar investasi.',
                    'E' => 'Perlu ada pergeseran fokus dari sekadar penyediaan akses teknologi (aksesibilitas) menuju edukasi substansi keuangan (literasi).',
                ],
                'correct_answer' => 'E',
                'explanation' => "Kata kunci: Simpulan/gagasan utama; kalimat kunci 'tidak serta-merta berbanding lurus'; literasi vs akses\n\nGagasan inti ada pada kalimat simpulan teks: akses teknologi tidak otomatis menghasilkan kematangan finansial. Simpulan yang konsisten adalah perlunya menggeser fokus dari akses ke literasi.\n• A salah: teks tidak menyarankan penghentian digitalisasi.\n• B salah: kebalikan dari isi teks (bisa mengoperasikan aplikasi, tetapi tertipu).\n• C salah: generalisasi yang tidak didukung teks.\n• D salah: 'gagal total' berlebihan.",
            ],
            27 => [
                'question_text' => 'Perhatikan argumen berikut! "Semua siswa yang lulus ujian saringan masuk sekolah pilot memiliki penglihatan dengan orientasi ruang yang sangat prima. Sebagian atlet e-sports profesional memiliki penglihatan dengan orientasi ruang yang sangat prima. Oleh karena itu, sebagian atlet e-sports profesional pasti akan lulus jika mengikuti ujian saringan masuk sekolah pilot." Kelemahan logis (cacat logika) yang terdapat dalam penarikan kesimpulan di atas adalah ...',
                'options' => [
                    'A' => 'Generalisasi yang tergesa-gesa karena menggeneralisasi kemampuan semua atlet e-sports.',
                    'B' => 'Mengasumsikan bahwa kesamaan satu karakteristik (orientasi ruang) otomatis menjamin kelulusan syarat ujian yang bersifat menyeluruh.',
                    'C' => 'Premis pertama bertentangan dengan fakta objektif di lapangan mengenai standar kesehatan sekolah pilot.',
                    'D' => 'Penggunaan kata "sebagian" pada kesimpulan membuat pernyataan tersebut menjadi bias dan tidak terukur.',
                    'E' => 'Mengabaikan fakta bahwa atlet e-sports tidak memiliki ketahanan fisik yang sama dengan calon penerbang.',
                ],
                'correct_answer' => 'B',
                'explanation' => "Kata kunci: Silogisme; kekeliruan termin tengah tak terdistribusi (undistributed middle); syarat perlu vs syarat cukup\n\nBentuk argumen: Semua P adalah M; sebagian S adalah M; maka sebagian S adalah P. Ini cacat logika 'termin tengah tidak terdistribusi'. Memiliki orientasi ruang prima adalah syarat yang harus dipenuhi (syarat perlu) agar lulus, tetapi tidak cukup untuk menjamin lulus, sebab ujian menuntut banyak aspek lain. Karena itu kata 'pasti' pada kesimpulan tidak sah.\n• A salah: kesimpulan tentang 'sebagian' atlet, bukan generalisasi semua atlet.\n• C dan E salah: memasukkan fakta di luar argumen.\n• D salah: kata 'sebagian' sah secara logika; yang cacat adalah kata 'pasti'.",
            ],
            28 => [
                'question_text' => "Perhatikan kalimat-kalimat berikut!\n(1) Dengan demikian, pembatasan konsumsi gula sejak usia dini mutlak diperlukan.\n(2) Asupan gula yang berlebihan pada anak-anak dapat memicu resistensi insulin sejak dini.\n(3) Kondisi ini menjadi karpet merah bagi lonjakan kasus diabetes melitus tipe 2 pada usia produktif kelak.\n(4) Sayangnya, banyak orang tua yang belum menyadari bahaya laten di balik camilan manis kemasan.\nUrutan kalimat yang paling logis agar membentuk satu paragraf eksposisi yang padu dan kohesif adalah ...",
                'options' => [
                    'A' => '(2)-(3)-(4)-(1)',
                    'B' => '(4)-(2)-(3)-(1)',
                    'C' => '(2)-(4)-(3)-(1)',
                    'D' => '(4)-(3)-(2)-(1)',
                    'E' => '(2)-(1)-(4)-(3)',
                ],
                'correct_answer' => 'A',
                'explanation' => "Kata kunci: Kalimat utama; kohesi; kata rujukan 'Kondisi ini'; konjungsi 'Sayangnya' dan 'Dengan demikian'\n\nKalimat (2) memuat gagasan pokok dan tidak butuh kalimat sebelumnya. Kalimat (3) memakai rujukan 'Kondisi ini', yang merujuk pada resistensi insulin di (2), sehingga (3) harus tepat setelah (2). Kalimat (4) 'Sayangnya...' adalah kontras terhadap bahaya yang sudah dipaparkan. Kalimat (1) 'Dengan demikian' adalah simpulan, sehingga paling akhir. Urutan: 2-3-4-1.\n• B dan D salah: dimulai dari (4), yang berkonjungsi 'Sayangnya' sehingga memerlukan kalimat pendahulu.\n• C salah: (4) menyela antara (2) dan (3) sehingga 'Kondisi ini' kehilangan rujukan.\n• E salah: simpulan (1) berada di tengah.",
            ],
            29 => [
                'question_text' => 'Perhatikan kutipan teks berikut! Selama dekade terakhir, investasi pada sektor kecerdasan buatan (AI) di industri manufaktur global berfokus pada otomatisasi lini produksi kasar guna memangkas biaya tenaga kerja manusia. Strategi ini berhasil meningkatkan efisiensi output hingga 40%. Kendati demikian, laporan terbaru menunjukkan adanya titik jenuh baru: mesin-mesin canggih tersebut kerap mengalami downtime sistem akibat ketidakmampuan beradaptasi dengan perubahan desain produk yang dinamis tanpa intervensi pemrograman ulang manual yang memakan waktu lama. [...] Kalimat yang paling logis untuk melanjutkan paragraf di atas guna mengarahkan pada solusi atau tren masa depan adalah ...',
                'options' => [
                    'A' => 'Oleh karena itu, industri manufaktur disarankan kembali menggunakan tenaga kerja manusia secara penuh demi fleksibilitas.',
                    'B' => 'Akibatnya, perusahaan harus menerima penurunan keuntungan operasional demi menjaga stabilitas sistem lama.',
                    'C' => 'Fenomena ini memicu pergeseran investasi AI menuju pengembangan sistem yang adaptif dan berbasis pembelajaran mandiri (machine learning) untuk menjembatani celah fleksibilitas tersebut.',
                    'D' => 'Pemerintah di berbagai negara mulai membatasi penggunaan AI di pabrik untuk menekan angka pengangguran akibat otomatisasi.',
                    'E' => 'Namun, biaya pemrograman ulang manual jauh lebih murah dibandingkan dengan membeli lisensi perangkat lunak baru.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: Kalimat penutup/lanjutan paragraf; masalah lalu solusi; arah ke tren masa depan; konsistensi topik\n\nParagraf berpola: strategi lama berhasil, lalu muncul masalah (tidak adaptif). Lanjutan yang logis adalah solusi atau tren yang menjawab masalah itu, yaitu sistem AI adaptif berbasis machine learning. Soal secara eksplisit meminta arah 'solusi atau tren masa depan'.\n• A salah: kembali ke tenaga manusia bertentangan dengan kemajuan yang dipaparkan.\n• B salah: pasif, bukan solusi.\n• D salah: topik regulasi dan pengangguran tidak berkaitan dengan masalah teknis.\n• E salah: membandingkan biaya, bukan menjawab masalah.",
            ],
            30 => [
                'question_text' => 'Panitia Sembilan dibentuk pada masa reses sidang BPUPKI pertama untuk menjembatani perbedaan pandangan yang sangat tajam antara golongan kebangsaan (nasionalis sekuler) dan golongan Islam (nasionalis religius). Keberhasilan Panitia Sembilan dalam merumuskan Piagam Jakarta pada 22 Juni 1945 membuktikan bahwa prinsip utama dalam proses perumusan dasar negara Indonesia adalah ...',
                'options' => [
                    'A' => 'Dominasi kelompok mayoritas dalam memaksakan kehendak politik melalui pemungutan suara terbuka.',
                    'B' => 'Kepatuhan mutlak terhadap instruksi dari pemerintah pendudukan militer Jepang agar persidangan cepat selesai.',
                    'C' => 'Semangat kompromi politik yang luhur demi mencapai konsensus bersama guna meletakkan fundamen kemerdekaan.',
                    'D' => 'Pengabaian prinsip-prinsip ideologis demi mengejar kepentingan ekonomi praktis pascakemerdekaan.',
                    'E' => 'Penyerahan keputusan perumusan dasar negara kepada tokoh tunggal yang dianggap paling karismatik.',
                ],
                'correct_answer' => 'C',
                'explanation' => "Kata kunci: BPUPKI; Panitia Sembilan; Piagam Jakarta 22 Juni 1945; kompromi dan konsensus; musyawarah mufakat\n\nPanitia Sembilan beranggotakan 9 tokoh (Soekarno, Mohammad Hatta, A.A. Maramis, Abikoesno Tjokrosoejoso, Abdul Kahar Muzakir, H. Agus Salim, Achmad Soebardjo, K.H. Wahid Hasjim, Muhammad Yamin) yang mewakili golongan kebangsaan dan Islam. Mereka menyepakati rumusan dasar negara lewat kompromi, mencerminkan musyawarah mufakat. Piagam Jakarta kemudian disempurnakan menjadi Pembukaan UUD 1945 pada 18 Agustus 1945.\n• A salah: bukan pemungutan suara yang memaksakan.\n• B salah: bukan kepatuhan pada Jepang.\n• D salah: justru membahas ideologi.\n• E salah: keputusan dirumuskan oleh panitia, bukan tokoh tunggal.",
            ],
        ];

        $saved = 0;

        foreach ($items as $number => $data) {
            $scores = array_fill_keys(['A', 'B', 'C', 'D', 'E'], 0);
            $scores[$data['correct_answer']] = 5;

            Question::updateOrCreate(
                ['category' => 'TWK', 'number' => $number],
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

        $this->command->info("TWK selesai: {$saved} soal (No. 1-30) berhasil diperbarui bersih.");
    }
}