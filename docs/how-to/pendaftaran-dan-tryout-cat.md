# Panduan Penggunaan (How-to Guide): Pendaftaran Kelas & Try Out CAT
**Kategori Diátaxis:** How-to Guide (Berpusat pada Tugas)  
**Target Pengguna:** Calon Peserta & Peserta Terverifikasi Asterisk Bimbel CPNS  

Panduan ini membantu peserta menyelesaikan alur pendaftaran kelas tanpa akun (*guest registration*), melakukan pembayaran, hingga mengerjakan simulasi Try Out CAT SKD CPNS.

---

## Prasyarat
* Perangkat HP atau laptop dengan browser modern (Chrome, Edge, atau Safari).
* Alamat email aktif (untuk menerima tautan grup WhatsApp dan verifikasi akses Try Out CAT).
* Nomor WhatsApp aktif dan foto bukti transfer (JPG/PNG, maks. 2 MB) jika memilih pembayaran manual.

---

## Tugas 1: Mendaftar Kelas Tanpa Membuat Akun
1. Buka halaman utama aplikasi (`/`).
2. Pilih paket kelas yang diinginkan (**Reguler**, **Premium**, atau **Privat**) dan pastikan angka **Sisa Kuota** lebih dari `0`.
3. Klik tombol **Daftar Sekarang** pada kartu kelas tersebut.
4. Isi formulir singkat (**Nama Lengkap**, **Email Aktif**, **Nomor WhatsApp**, dan **Metode Pembayaran**), lalu klik **Lanjut ke Pembayaran**.

> **[Anotasi Gambar 1 — Katalog Kelas & Formulir Pendaftaran]**  
> ![Katalog Kelas dan Sisa Kuota](../images/01-katalog-dan-daftar.png)  
> *Keterangan anotasi: (1) Indikator sisa kuota real-time; (2) Tombol Daftar Sekarang; (3) Formulir pendaftaran 1 langkah tanpa password.*

---

## Tugas 2: Menyelesaikan Pembayaran (QRIS Otomatis / Manual)
Setelah mendaftar, sistem otomatis memotong 1 kuota kelas dan mengarahkan Anda ke halaman instruksi pembayaran (`/payment/{id}`):

* **Opsi A — QRIS Otomatis (Rekomendasi):**
  1. Scan kode QRIS dinamis yang tampil di kolom kiri.
  2. *(Khusus mode Sandbox uji coba)* Klik tombol **Simulasi Bayar Lunas (Sandbox)** untuk memicu verifikasi *webhook* otomatis.
  3. Klik **Cek Status Pembayaran Real-time** bila halaman belum memuat ulang otomatis. Status akan berubah menjadi **APPROVED**.
* **Opsi B — Cadangan Unggah Bukti Manual:**
  1. Transfer sesuai nominal tagihan.
  2. Pada kolom kanan, pilih foto bukti transfer (JPG/PNG, maksimal 2 MB) lalu klik **Unggah Bukti Pembayaran**.
  3. Tunggu Admin melakukan verifikasi di Dashboard Admin; setelah disetujui, tautan grup WhatsApp otomatis dikirim ke email Anda.

> **Penting:** Transaksi berstatus `pending` yang belum diselesaikan dalam **24 jam** akan dibatalkan otomatis (*expired*) oleh sistem dan kuota dikembalikan.

> **[Anotasi Gambar 2 — Halaman Pembayaran Hybrid QRIS & Manual]**  
> ![Halaman Pembayaran](../images/02-pembayaran-qris-manual.png)  
> *Keterangan anotasi: (1) Nomor transaksi & batas waktu 24 jam; (2) Kode QRIS & tombol cek status; (3) Form unggah bukti transfer cadangan.*

---

## Tugas 3: Mengerjakan Try Out CAT & Membaca Grafik Skor
1. Buka menu **Try Out CAT** (`/tryout`) dari bilah navigasi.
2. Pilih mode ujian: **Simulasi SKD Lengkap** (TWK + TIU + TKP) atau latihan per subtes (**TWK**, **TIU**, **TKP**).
3. Masukkan **email yang telah berstatus Approved**, lalu klik **Mulai Ujian**.
4. Kerjakan soal dengan memanfaatkan **panel navigasi nomor soal** (hijau = sudah dijawab, putih = belum) dan pantau **timer hitung mundur** di pojok atas.
5. Klik **Kumpulkan Jawaban** jika selesai (atau tunggu timer habis agar jawaban terkumpul otomatis).
6. Pada halaman hasil (`/tryout/result/{id}`), tinjau:
   * Ringkasan skor **TWK, TIU, TKP**, Total Skor, dan status **Lulus / Belum Lulus Passing Grade BKN**.
   * **Grafik perbandingan skor** terhadap ambang batas kelulusan.
   * **Pembahasan & Kata Kunci** pada setiap nomor soal untuk bahan evaluasi.

> **[Anotasi Gambar 3 — Layar Ujian CAT & Grafik Skor]**  
> ![Layar Try Out CAT dan Hasil Skor](../images/03-tryout-cat-dan-hasil.png)  
> *Keterangan anotasi: (1) Timer hitung mundur; (2) Navigasi nomor soal; (3) Grafik perbandingan skor vs Passing Grade; (4) Kotak kata kunci & pembahasan.*

---

## Tugas 4: Mengunduh Modul Belajar PDF
1. Buka menu **Modul PDF** (`/modules`).
2. Modul berlabel **Gratis** dapat langsung diunduh.
3. Modul khusus peserta dapat diakses dengan memverifikasi email yang sudah disetujui Admin.