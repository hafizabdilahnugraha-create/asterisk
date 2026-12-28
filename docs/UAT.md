# Dokumen User Acceptance Testing (UAT) & Sign-Off
**Proyek:** Sistem Web Pendaftaran & Try Out CAT — Asterisk Bimbel CPNS  
**Tim Pengembang:** Kelompok E  
**Versi Pengujian:** 1.0 (Rilis Final 100%)  
**Lingkungan Uji:** Localhost (`http://127.0.0.1:8080`) / Cloudflare Tunnel HTTPS  
**Tanggal Pengujian:** ___ / ___ / 2026  

---

## 1. Tujuan Pengujian
Memastikan seluruh fitur sistem (**F-01 s.d. F-13**) sesuai dengan kebutuhan operasional klien (Asterisk Bimbel CPNS) dan memenuhi *Acceptance Criteria* pada User Story (**Us-01 s.d. Us-09**) sebelum dinyatakan layak rilis (*Go / No-Go*).

## 2. Profil Penguji (Tester / Peer UAT)
* **Nama Penguji:** ____________________________
* **Peran:** [ ] Klien (Asterisk Bimbel)  [ ] Peer UAT (Kelompok Lain)  [ ] QA Internal
* **Perangkat & Browser:** ____________________________

---

## 3. Skenario Pengujian Berbasis User Story

| Kode UAT | Relasi Fitur / US | Skenario & Langkah Pengujian | Hasil yang Diharapkan (Acceptance Criteria) | Status (Pass / Fail) | Catatan Penguji |
| :--- | :--- | :--- | :--- | :---: | :--- |
| **UAT-01** | F-01 / Us-02 | Buka halaman utama `/`, amati daftar paket kelas (Reguler, Premium, Privat). | Nama paket, deskripsi, harga, dan angka sisa kuota tampil akurat sesuai database (bukan 0). | [ ] Pass <br> [ ] Fail | |
| **UAT-02** | F-02, F-04 / Us-01, Us-03 | Klik daftar pada 1 kelas, isi Nama, Email, No. WA, dan metode bayar tanpa login, lalu kirim. | Pendaftaran tersimpan tanpa buat akun, dialihkan ke halaman pembayaran, dan sisa kuota berkurang 1. | [ ] Pass <br> [ ] Fail | |
| **UAT-03** | F-03 / Us-03 | Coba mendaftar pada kelas yang sisa kuotanya `0`. | Sistem menolak pendaftaran dengan pesan kuota habis; sisa kuota tetap `0` (tidak negatif). | [ ] Pass <br> [ ] Fail | |
| **UAT-04** | F-05, F-06 / Us-04 | Pada halaman pembayaran, unggah file non-gambar (PDF) lalu unggah gambar JPG/PNG ≤ 2 MB. | File tidak valid ditolak; bukti transfer JPG/PNG valid tersimpan dengan status `pending` dan pesan sukses tampil. | [ ] Pass <br> [ ] Fail | |
| **UAT-05** | F-12 | Pada halaman pembayaran, pilih/jalankan simulasi pembayaran QRIS otomatis (Sandbox/Webhook). | QRIS/kode pembayaran tampil; saat pembayaran terkonfirmasi otomatis, status berubah menjadi `approved`. | [ ] Pass <br> [ ] Fail | |
| **UAT-06** | F-07, NF-03 / Us-05 | Akses `/admin/dashboard` tanpa login, lalu login menggunakan akun admin. | Tanpa login dialihkan ke `/login`; setelah login tabel pendaftar lengkap beserta tautan "Lihat Bukti" tampil. | [ ] Pass <br> [ ] Fail | |
| **UAT-07** | F-08 / Us-06 | Klik **Approve** pada transaksi yang belum punya bukti bayar, lalu klik **Reject**. | **Approve** ditolak dengan pesan peringatan; **Reject** mengubah status ke `rejected` dan mengembalikan kuota (+1). | [ ] Pass <br> [ ] Fail | |
| **UAT-08** | F-08, F-09 / Us-06, Us-07 | Klik **Approve** pada transaksi yang sudah memiliki bukti bayar valid. | Status berubah menjadi `approved` dan email berisi tautan grup WhatsApp kelas terkirim (serta tombol kirim ulang tersedia). | [ ] Pass <br> [ ] Fail | |
| **UAT-09** | F-10 / Us-08 | Masuk ke `/tryout` dengan email peserta `approved`, pilih mode SKD/TWK/TIU/TKP, kerjakan soal dengan timer dan navigasi nomor. | Akses email belum disetujui ditolak; ujian berjalan dengan *countdown timer*, indikator nomor soal terjawab, dan gambar soal tampil jelas. | [ ] Pass <br> [ ] Fail | |
| **UAT-10** | F-11 / Us-09 | Klik kumpul jawaban pada layar Try Out CAT. | Skor TWK, TIU, TKP, total nilai, status Lulus/Tidak Lulus *Passing Grade*, grafik batang Chart.js, kata kunci, dan pembahasan tampil otomatis. | [ ] Pass <br> [ ] Fail | |
| **UAT-11** | Modul PDF | Buka menu `/modules`, unduh modul belajar gratis/peserta; uji unggah modul baru dari panel Admin. | Modul baru tersimpan dari Admin dan dapat diunduh peserta dengan pencatatan jumlah unduhan. | [ ] Pass <br> [ ] Fail | |
| **UAT-12** | F-13 | Jalankan perintah pembersihan `artisan transactions:expire-pending` pada transaksi `pending` berumur > 24 jam. | Status transaksi berubah menjadi `expired` dan sisa kuota kelas kembali bertambah sesuai jumlah transaksi kedaluwarsa. | [ ] Pass <br> [ ] Fail | |

---

## 4. Ringkasan Temuan & Umpan Balik Peer UAT
* **Total Skenario Diuji:** 12
* **Jumlah Pass:** ___ / 12
* **Jumlah Fail:** ___ / 12
* **Saran / Catatan Perbaikan:**
  1. _________________________________________________________
  2. _________________________________________________________

---

## 5. Formulir Persetujuan Peluncuran (*UAT Sign-Off*)

Berdasarkan hasil pengujian operasional di atas, sistem **Asterisk Bimbel CPNS** dinyatakan:
* [ ] **GO (Disetujui untuk Rilis)** — Seluruh skenario kritis (*Must Have* & *Should Have*) lulus uji.
* [ ] **GO WITH MINOR NOTES** — Disetujui dengan catatan perbaikan minor.
* [ ] **NO-GO (Ditunda)** — Ditemukan cacat kritis yang harus diperbaiki sebelum rilis.

| Pihak | Nama Lengkap | Peran | Tanda Tangan & Tanggal |
| :--- | :--- | :--- | :--- |
| **Penguji / Klien** | | Klien / Peer UAT | |
| **Perwakilan Tim** | | Project Manager & System Analyst | |