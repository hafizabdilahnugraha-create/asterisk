<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $course->title }} - Capstone CPNS</title>
</head>
<body style="font-family: sans-serif; padding: 20px;">
    <a href="{{ route('courses.index') }}">&larr; Kembali ke Katalog</a>
    <hr>

    <h1>{{ $course->title }}</h1>
    <p>{{ $course->description }}</p>
    <p><strong>Harga:</strong> Rp {{ number_format($course->price, 0, ',', '.') }}</p>
    <p><strong>Sisa Kuota:</strong> {{ $course->remaining_quota }}</p>

    <hr>

    @if(session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    @if($isUnlocked)
        <div style="background: #e6fffa; border: 1px solid #319795; padding: 15px; border-radius: 5px;">
            <h2>🎉 Status: Kelas Terbuka (Approved)</h2>
            <p>Selamat! Anda telah terdaftar di kelas ini. Berikut adalah Bank Soal & Akses Ujian Anda:</p>
            <ul>
                @forelse($questionBanks as $bank)
                    <li><strong>[{{ $bank->category }}]</strong> {{ $bank->title }} - <a href="{{ $bank->content_url }}" target="_blank">Akses Soal</a></li>
                @empty
                    <li>Belum ada materi/bank soal yang diunggah untuk kelas ini.</li>
                @endforelse
            </ul>
        </div>
    @else
        <div style="background: #fff5f5; border: 1px solid #feb2b2; padding: 15px; border-radius: 5px;">
            <h2>🔒 Kelas Terkunci</h2>
            <p>Silakan selesaikan pembayaran untuk membuka akses materi dan bank soal.</p>

            @auth
                <form action="{{ route('transactions.store', $course->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <p>
                        <label>Metode Pembayaran:</label><br>
                        <select name="payment_method" required>
                            <option value="qris">QRIS</option>
                            <option value="transfer">Transfer Bank</option>
                        </select>
                    </p>
                    <p>
                        <label>Unggah Bukti Transfer (JPG/PNG):</label><br>
                        <input type="file" name="proof_image" accept="image/*">
                    </p>
                    <button type="submit" style="padding: 8px 16px; background: #3182ce; color: white; border: none; cursor: pointer;">
                        Kirim Bukti Pembayaran
                    </button>
                </form>
            @else
                <p>Anda harus <a href="{{ route('login') }}">Login</a> atau <a href="{{ route('register') }}">Register</a> terlebih dahulu untuk mendaftar kelas ini.</p>
            @endauth
        </div>
    @endif
</body>
</html>