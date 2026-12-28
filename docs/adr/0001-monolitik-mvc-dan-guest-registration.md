# ADR 0001: Arsitektur Monolitik MVC (Laravel) dan Pendaftaran Tanpa Akun (Guest Registration)

* **Status:** Accepted
* **Tanggal:** 2026-10-30 (Diperbarui 2026-12-28)
* **Pengambil Keputusan:** Tim Kelompok E (PM/SA, Backend, Frontend/QA)

## Konteks
Asterisk Bimbel CPNS sebelumnya mengelola pendaftaran, pemantauan kuota kelas, dan verifikasi transfer secara manual. Tim pengembang terdiri dari 3 orang dengan target jadwal 16 minggu (70% UTS, 100% UAS) dan harus menyajikan alur pendaftaran secepat mungkin bagi calon peserta CPNS.

## Keputusan
1. **Arsitektur Monolitik MVC menggunakan Laravel 12 + MySQL + Blade/Tailwind CSS:** Seluruh modul (katalog kelas, pendaftaran, dashboard admin, Try Out CAT, modul PDF, dan REST API) dijalankan dalam satu basis kode dan satu basis data `capstone_cpns` yang dinormalisasi hingga 3NF.
2. **Alur Pendaftaran Tanpa Akun (*Guest Registration*):** Calon peserta tidak perlu membuat akun atau kata sandi untuk mendaftar kelas. Autentikasi (`Laravel Breeze` + middleware `admin`) hanya diterapkan pada area pengelola/admin. Akses fitur lanjutan peserta (Try Out CAT dan Modul PDF berbayar) divalidasi menggunakan email transaksi berstatus `approved`.

## Alternatif yang Dipertimbangkan
* **Arsitektur Microservices (Frontend SPA + API terpisah):** Ditolak karena menambah kompleksitas deployment, sinkronisasi tim kecil (3 orang), dan beban infrastruktur tanpa manfaat nyata pada skala bimbel kecil-menengah.
* **Registrasi Wajib Akun Peserta:** Ditolak karena memperpanjang langkah pendaftaran (verifikasi email/password/lupa sandi) yang berpotensi menurunkan konversi pendaftar.

## Konsekuensi (Trade-offs)
* **Positif:** Waktu pengembangan cepat, pemeliharaan kode sederhana, pendaftaran peserta selesai dalam 2 langkah (< 5 menit), dan tidak ada risiko peserta lupa kata sandi.
* **Negatif / Risiko yang Diterima:** Identitas pendaftar disimpan langsung di tabel `transactions` sehingga satu orang yang mendaftar beberapa kelas akan memiliki beberapa baris transaksi. Riwayat Try Out dikaitkan melalui email transaksi yang disetujui.