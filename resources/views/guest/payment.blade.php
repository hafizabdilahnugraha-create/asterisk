<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran {{ $transaction->course->title }} - Asterisk Bimbel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen py-10 px-4">

    @php
        $qrisError = $qrisError ?? null;
        $isQris = $transaction->payment_method === 'qris';
        $status = $transaction->status;
        $displayAmount = (int) ($transaction->payment_amount ?: $transaction->course->price);
    @endphp

    <div class="max-w-xl mx-auto">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-xl overflow-hidden">

            <div class="bg-gradient-to-r from-blue-700 to-indigo-600 p-6 text-white text-center">
                <span class="text-xs font-semibold uppercase tracking-wider bg-white/20 px-3 py-1 rounded-full">
                    @if($status === 'approved')
                        Pembayaran Selesai
                    @else
                        Langkah 2 dari 2
                    @endif
                </span>
                <h1 class="text-2xl font-extrabold mt-2">
                    @if($status === 'approved')
                        Pembayaran Dikonfirmasi
                    @else
                        Instruksi Pembayaran
                    @endif
                </h1>
                <p class="text-blue-100 text-sm mt-1">
                    @if($status === 'approved')
                        Akses kelasmu sudah aktif dan undangan grup telah dikirim melalui email.
                    @else
                        Selesaikan pembayaran untuk menerima akses link WhatsApp Group.
                    @endif
                </p>
            </div>

            <div class="p-6 space-y-6">

                <!-- Ringkasan Tagihan & Data Pendaftar -->
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-center">
                    <span class="text-xs font-bold text-slate-500 uppercase">Total Tagihan</span>
                    <p class="text-3xl font-black text-blue-700 mt-1">Rp {{ number_format($displayAmount, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-500 mt-1">
                        Nomor Registrasi: <strong>#TX-{{ $transaction->id }}</strong>
                        @if($transaction->payment_reference)
                            <br>Order ID:
                            <strong class="font-mono text-slate-700">{{ $transaction->payment_reference }}</strong>
                            <button type="button" onclick="copyText(@js($transaction->payment_reference), this)" class="ml-1 text-blue-600 hover:text-blue-800 underline text-[11px] font-semibold">
                                Salin
                            </button>
                        @endif
                    </p>
                    <div class="mt-2 pt-2 border-t border-slate-200 text-xs text-slate-600">
                        Kelas: <strong>{{ $transaction->course->title }}</strong><br>
                        Pendaftar: <strong>{{ $transaction->name }}</strong> ({{ $transaction->email }})
                    </div>
                </div>

                @if($status === 'approved')
                    <!-- Status Lunas -->
                    <div class="border border-emerald-200 bg-emerald-50 p-5 rounded-xl text-center space-y-3">
                        <div class="w-12 h-12 mx-auto rounded-full bg-emerald-600 text-white flex items-center justify-center text-xl shadow">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <h2 class="text-lg font-extrabold text-emerald-900">Pembayaran Berhasil!</h2>
                        <p class="text-sm text-emerald-800">
                            Undangan grup WhatsApp telah dikirim ke <strong>{{ $transaction->email }}</strong>. Cek kotak masuk atau folder Spam.
                        </p>
                        @if($transaction->paid_at)
                            <p class="text-xs text-emerald-700">
                                Waktu bayar: {{ \Illuminate\Support\Carbon::parse($transaction->paid_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                            </p>
                        @endif
                        <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center gap-2 mt-2 px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold rounded-xl transition">
                            <i class="fa-solid fa-house"></i> Kembali ke Beranda
                        </a>
                    </div>

                @elseif(in_array($status, ['expired', 'rejected'], true))
                    <!-- Status Kedaluwarsa / Dibatalkan -->
                    <div class="border border-rose-200 bg-rose-50 p-5 rounded-xl text-center space-y-3">
                        <div class="w-12 h-12 mx-auto rounded-full bg-rose-600 text-white flex items-center justify-center text-xl shadow">
                            <i class="fa-solid fa-xmark"></i>
                        </div>
                        <h2 class="text-lg font-extrabold text-rose-900">
                            {{ $status === 'expired' ? 'Tagihan Kedaluwarsa' : 'Pembayaran Dibatalkan / Ditolak' }}
                        </h2>
                        <p class="text-sm text-rose-800">
                            Silakan lakukan pendaftaran ulang untuk mendapatkan tagihan baru.
                        </p>
                        <div class="flex flex-col sm:flex-row gap-2 justify-center pt-1">
                            <a href="{{ route('guest.register', $transaction->course_id) }}" class="px-5 py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold rounded-xl transition">
                                Daftar Ulang Kelas
                            </a>
                            <a href="{{ route('courses.index') }}" class="px-5 py-2.5 bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-sm font-bold rounded-xl transition">
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>

                @elseif($isQris)
                    <!-- Status Pending: QRIS Otomatis -->
                    @if($qrisError || ! $transaction->qr_url)
                        <div class="border border-rose-200 bg-rose-50 p-4 rounded-xl text-center space-y-3">
                            <p class="text-sm font-bold text-rose-900">
                                <i class="fa-solid fa-triangle-exclamation mr-1"></i> Gagal Memuat Kode QRIS
                            </p>
                            <p class="text-xs text-rose-700">{{ $qrisError ?? 'Kode QRIS belum tersedia. Silakan coba muat ulang halaman.' }}</p>
                            <button type="button" onclick="window.location.reload()" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-lg transition">
                                <i class="fa-solid fa-rotate-right mr-1"></i> Muat Ulang QRIS
                            </button>
                        </div>
                    @else
                        <div class="border border-blue-200 bg-blue-50/50 p-5 rounded-xl text-center space-y-3">
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                Menunggu Pembayaran
                            </div>

                            <p class="text-xs font-bold text-blue-900">Scan QRIS Asterisk Bimbel</p>

                            <div class="bg-white p-3 rounded-xl inline-block shadow-sm border border-blue-100">
                                <img src="{{ $transaction->qr_url }}" alt="QRIS Pembayaran {{ $transaction->payment_reference }}" class="w-56 h-56 mx-auto object-contain">
                            </div>

                            @if($transaction->payment_expires_at)
                                <p class="text-xs text-slate-600">
                                    Berlaku hingga:
                                    <strong>{{ \Illuminate\Support\Carbon::parse($transaction->payment_expires_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</strong>
                                </p>
                            @endif

                            <p class="text-xs text-slate-500">
                                Dapat di-scan menggunakan GoPay, OVO, Dana, ShopeePay, atau m-Banking. Halaman ini akan diperbarui otomatis setelah pembayaran terkonfirmasi.
                            </p>

                            <div class="pt-2 space-y-2">
                                <button id="check-status-btn" type="button" class="w-full py-2.5 bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold rounded-xl shadow transition">
                                    <i class="fa-solid fa-rotate mr-1.5"></i> Cek Status Pembayaran
                                </button>
                                <p id="status-feedback" class="text-xs text-slate-500 min-h-[1rem]">Memantau pembayaran secara otomatis setiap 5 detik…</p>
                            </div>
                        </div>

                        @if(app()->environment('local') && $transaction->payment_gateway === 'midtrans_qris')
                            <!-- Khusus mode lokal untuk mempermudah testing Midtrans Sandbox Simulator -->
                            <div class="border border-dashed border-amber-300 bg-amber-50/70 p-3.5 rounded-xl space-y-2">
                                <p class="text-[11px] font-bold uppercase tracking-wide text-amber-900">
                                    <i class="fa-solid fa-flask mr-1"></i> Mode Testing Lokal (Midtrans Sandbox)
                                </p>
                                <p class="text-xs text-amber-800">
                                    Salin URL gambar QR di bawah lalu tempel ke Simulator QRIS Midtrans Sandbox:
                                </p>
                                <div class="flex gap-2">
                                    <input type="text" readonly value="{{ $transaction->qr_url }}" class="flex-1 text-[11px] font-mono px-2.5 py-1.5 rounded-lg border border-amber-200 bg-white text-slate-700">
                                    <button type="button" onclick="copyText(@js($transaction->qr_url), this)" class="px-3 py-1.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-lg whitespace-nowrap transition">
                                        Salin URL
                                    </button>
                                </div>
                            </div>
                        @endif
                    @endif

                @else
                    <!-- Status Pending: Transfer Bank Manual -->
                    <div class="border border-slate-200 bg-slate-50 p-4 rounded-xl space-y-2 text-sm">
                        <p class="font-bold text-slate-800">Transfer ke Rekening Resmi:</p>
                        <div class="flex justify-between border-b pb-1 text-xs">
                            <span class="text-slate-500">Bank</span>
                            <span class="font-bold">Bank Mandiri</span>
                        </div>
                        <div class="flex justify-between border-b pb-1 text-xs">
                            <span class="text-slate-500">No. Rekening</span>
                            <span class="font-mono font-bold text-blue-700">123-000-9876543</span>
                        </div>
                        <div class="flex justify-between text-xs">
                            <span class="text-slate-500">Atas Nama</span>
                            <span class="font-bold">Asterisk Bimbel CPNS</span>
                        </div>
                    </div>

                    <form action="{{ route('guest.payment.proof', $transaction->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4 pt-2 border-t border-slate-100">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase text-slate-700 mb-1.5">Unggah Foto Bukti Transfer (JPG / PNG)</label>
                            <input type="file" name="proof_image" accept="image/*" required class="w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-slate-300 rounded-xl bg-slate-50 cursor-pointer">
                            @error('proof_image') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <button type="submit" class="w-full py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-lg transition">
                            <i class="fa-solid fa-circle-check mr-1.5"></i> Konfirmasi &amp; Kirim Bukti Pembayaran
                        </button>
                    </form>
                @endif

            </div>
        </div>
    </div>

    <script>
        function copyText(text, btn) {
            const done = () => {
                if (!btn) return;
                const oldText = btn.textContent;
                btn.textContent = 'Tersalin!';
                setTimeout(() => { btn.textContent = oldText; }, 1500);
            };

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(done).catch(() => fallbackCopy(text, done));
            } else {
                fallbackCopy(text, done);
            }
        }

        function fallbackCopy(text, done) {
            const el = document.createElement('textarea');
            el.value = text;
            el.style.position = 'fixed';
            el.style.left = '-9999px';
            document.body.appendChild(el);
            el.select();
            try { document.execCommand('copy'); done(); } catch (e) {}
            document.body.removeChild(el);
        }
    </script>

    @if($isQris && $status === 'pending' && $transaction->payment_reference)
        <script>
            (() => {
                const statusUrl = @js(route('api.payments.status', $transaction->payment_reference));
                const checkBtn = document.getElementById('check-status-btn');
                const feedback = document.getElementById('status-feedback');
                let checking = false;

                async function checkStatus(manual = false) {
                    if (checking) return;
                    checking = true;

                    if (manual && feedback) {
                        feedback.textContent = 'Sedang memeriksa status ke server…';
                    }

                    try {
                        const response = await fetch(statusUrl, {
                            headers: { 'Accept': 'application/json' },
                            cache: 'no-store'
                        });

                        if (!response.ok) return;

                        const data = await response.json();
                        if (['approved', 'expired', 'rejected'].includes(data.status)) {
                            window.location.reload();
                            return;
                        }

                        if (manual && feedback) {
                            feedback.textContent = 'Status masih menunggu pembayaran. Coba lagi beberapa detik setelah membayar.';
                        }
                    } catch (e) {
                        if (manual && feedback) {
                            feedback.textContent = 'Gagal memeriksa status. Pastikan koneksi server aktif.';
                        }
                    } finally {
                        checking = false;
                    }
                }

                if (checkBtn) {
                    checkBtn.addEventListener('click', () => checkStatus(true));
                }

                setInterval(() => checkStatus(false), 5000);
                document.addEventListener('visibilitychange', () => {
                    if (!document.hidden) checkStatus(false);
                });
            })();
        </script>
    @endif

</body>
</html>