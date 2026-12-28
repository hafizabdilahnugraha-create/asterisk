<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - Asterisk Bimbel CPNS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 text-slate-800 font-sans min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- CARD LOGIN NATURAL -->
        <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xl overflow-hidden">
            
            <!-- HEADER LOGO & JUDUL -->
            <div class="p-8 pb-4 text-center border-b border-slate-100">
                <div class="flex justify-center mb-3">
                    <img src="{{ secure_asset('image/logo-arterisk.png') }}" 
                         alt="Logo Asterisk Bimbel CPNS" 
                         class="h-16 w-auto object-contain"
                         onerror="this.onerror=null; this.src='{{ asset('image/logo_asterisk.jpeg') }}';">
                </div>
                <h1 class="text-xl font-bold text-slate-900">Portal Akses Pengelola</h1>
                <p class="text-xs text-slate-500 mt-1">Masuk untuk mengelola kelas dan verifikasi pendaftaran</p>
            </div>

            <!-- FORM LOGIN -->
            <form method="POST" action="{{ route('login') }}" class="p-8 space-y-5">
                @csrf

                <!-- Session Status -->
                @if (session('status'))
                    <div class="p-3 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 text-xs rounded">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold uppercase text-slate-600 mb-1">
                        Alamat Email
                    </label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus 
                           placeholder="admin@asterisk.com"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="block text-xs font-bold uppercase text-slate-600 mb-1">
                        Kata Sandi
                    </label>
                    <input id="password" type="password" name="password" required 
                           placeholder="••••••••"
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-600 focus:bg-white transition">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me & Lupa Password -->
                <div class="flex items-center justify-between text-xs">
                    <label for="remember_me" class="inline-flex items-center text-slate-600 cursor-pointer">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2">Ingat saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="font-semibold text-blue-600 hover:text-blue-800 transition">
                            Lupa kata sandi?
                        </a>
                    @endif
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-md transition duration-200">
                    Masuk Sekarang &rarr;
                </button>
            </form>

            <!-- FOOTER DOKUMEN -->
            <div class="bg-slate-50 px-8 py-4 border-t border-slate-100 text-center">
                <a href="{{ url('/') }}" class="text-xs font-semibold text-slate-600 hover:text-blue-700 transition inline-flex items-center">
                    <i class="fa-solid fa-arrow-left mr-1.5"></i> Kembali ke Halaman Utama
                </a>
            </div>

        </div>
    </div>

</body>
</html>