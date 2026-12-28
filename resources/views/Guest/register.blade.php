<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran {{ $course->title }} - Asterisk Bimbel CPNS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen py-10 px-4">

    <div class="max-w-xl mx-auto">
        <a href="{{ route('courses.index') }}" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-800 mb-6">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Katalog Kelas
        </a>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-blue-700 to-indigo-600 p-6 text-white">
                <span class="text-xs font-semibold uppercase tracking-wider bg-white/20 px-3 py-1 rounded-full">Langkah 1 dari 2</span>
                <h1 class="text-2xl font-extrabold mt-2">Formulir Pendaftaran</h1>
                <p class="text-blue-100 text-sm mt-1">Isi data diri Anda terlebih dahulu sebelum memilih metode pembayaran.</p>
            </div>

            <form action="{{ route('guest.register.store', $course->id) }}" method="POST" class="p-6 space-y-5">
                @csrf

                <!-- Blok Notifikasi Error (mis. kuota penuh) -->
                @if(session('error'))
                    <div class="p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl shadow-sm flex items-start space-x-3">
                        <i class="fa-solid fa-circle-exclamation text-red-500 text-lg mt-0.5"></i>
                        <div>
                            <h4 class="text-sm font-bold text-red-800">Pendaftaran Gagal</h4>
                            <p class="text-xs text-red-700 mt-0.5">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Detail Kelas -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex justify-between items-center">
                    <div>
                        <span class="text-xs font-bold text-blue-600 uppercase">Kelas Dipilih</span>
                        <h3 class="font-bold text-slate-900">{{ $course->title }}</h3>
                    </div>
                    <span class="text-xl font-black text-blue-700">Rp {{ number_format($course->price, 0, ',', '.') }}</span>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap Anda" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Alamat Email (Untuk Link Grup WA)</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@domain.com" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Konfirmasi Alamat Email</label>
                    <input type="email" name="email_confirmation" value="{{ old('email_confirmation') }}" required placeholder="Ketik ulang alamat email Anda" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500">
                    <p class="text-slate-500 text-xs mt-1">Pastikan email aktif — link grup WhatsApp dikirim ke email ini setelah pembayaran diverifikasi.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Nomor WhatsApp</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required placeholder="081234567890" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500">
                    @error('whatsapp_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Metode Pembayaran</label>
                    <select name="payment_method" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="qris" {{ old('payment_method') === 'qris' ? 'selected' : '' }}>QRIS (Scan Barcode All Payment)</option>
                        <option value="transfer" {{ old('payment_method') === 'transfer' ? 'selected' : '' }}>Transfer Bank Manual (Mandiri/BCA/BRI)</option>
                    </select>
                </div>

                <button type="submit" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg transition">
                    Lanjut ke Instruksi Pembayaran &rarr;
                </button>
            </form>
        </div>
    </div>

</body>
</html>