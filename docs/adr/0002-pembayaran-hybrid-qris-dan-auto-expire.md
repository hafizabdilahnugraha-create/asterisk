# ADR 0002: Strategi Pembayaran Hybrid (QRIS Sandbox + Manual) & Auto-Expire Kuota 24 Jam

* **Status:** Accepted
* **Tanggal:** 2026-12-27
* **Pengambil Keputusan:** Tim Kelompok E (PM/SA, Backend, Frontend/QA)

## Konteks
Pendaftaran kelas yang memotong kuota langsung saat formulir dikirim memunculkan dua risiko operasional:
1. *Race condition* saat dua peserta mendaftar kursi terakhir secara bersamaan, atau kuota menggantung karena peserta mendaftar namun tidak pernah membayar.
2. Ketergantungan penuh pada *payment gateway* pihak ketiga berisiko menghambat operasional maupun demo jika layanan *sandbox* mengalami gangguan.

## Keputusan
1. **Pembayaran Hybrid (QRIS Otomatis + Cadangan Unggah Bukti Manual):** Sistem menyediakan pembuatan tagihan QRIS dinamis melalui `PaymentGatewayService` (mendukung driver `mock` sandbox dan `midtrans` sandbox) beserta endpoint webhook *idempotent* `/api/v1/webhooks/payment` yang dilindungi verifikasi tanda tangan HMAC-SHA256 / SHA-512 (terdokumentasi di `openapi.yaml`). Mekanisme unggah bukti transfer manual (JPG/PNG maks. 2 MB) tetap dipertahankan sebagai cadangan (*fallback*).
2. **Penguncian Baris Atomik & Auto-Expire 24 Jam:** Pengurangan dan pengembalian kuota dijalankan di dalam `DB::transaction()` menggunakan `lockForUpdate()`. Selain itu, perintah terjadwal `php artisan transactions:expire-pending` (Laravel Scheduler) dijalankan berkala untuk mengubah transaksi `pending` berumur > 24 jam menjadi `expired` dan mengembalikan kuota kelas secara otomatis.

## Alternatif yang Dipertimbangkan
* **Hanya Pembayaran Manual:** Ditolak karena tetap membebani admin melakukan verifikasi satu per satu saat pendaftar ramai.
* **Hanya Payment Gateway Produksi:** Ditolak karena memerlukan legalitas bisnis/merchant produksi yang di luar ruang lingkup proyek akademik serta tidak memiliki rencana cadangan saat gangguan jaringan.

## Konsekuensi (Trade-offs)
* **Positif:** Kuota kelas dijamin akurat (tidak pernah negatif), kursi yang tidak dibayar dalam 24 jam otomatis tersedia kembali, verifikasi bisa berjalan otomatis via webhook sekaligus tetap aman dengan *fallback* manual, dan kontrak API terdokumentasi rapi di OpenAPI 3.0.3.
* **Negatif / Risiko yang Diterima:** Menambah sedikit kompleksitas kode karena harus merawat dua jalur verifikasi (otomatis & manual) serta memerlukan cron/task scheduler aktif di server produksi agar perintah `schedule:run` berjalan tiap jam.