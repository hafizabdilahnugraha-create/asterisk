<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asterisk Bimbel CPNS - Persiapan Lolos NIP ASN 2026</title>
    
    <!-- CDN Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- CDN FontAwesome Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen">

    <!-- NAVBAR UTAMA -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-blue-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-3">
                    <img src="{{ secure_asset('image/logo.arterisk.jpeg') }}" 
                         alt="Arterisk Bimbel CPNS" 
                         class="h-12 w-auto object-contain"
                         onerror="this.onerror=null; this.src='{{ asset('image/logo_asterisk.jpeg') }}';">
                    <span class="text-xl font-extrabold text-blue-950 tracking-tight">Asterisk Bimbel</span>
                </div>

                <!-- NAVIGASI KANAN -->
                <div class="flex items-center space-x-4">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <div class="flex items-center space-x-3">
                                <span class="text-sm text-slate-600">
                                    Halo, <strong class="text-purple-700">{{ auth()->user()->name }}</strong> (Admin)
                                </span>
                                
                                <a href="{{ route('admin.dashboard') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-medium px-4 py-2 rounded-lg text-sm transition shadow flex items-center">
                                    <i class="fa-solid fa-gauge-high mr-1.5"></i> Dashboard Admin
                                </a>

                                <form method="POST" action="{{ route('logout') }}" class="inline ml-2">
                                    @csrf
                                    <button type="submit" class="text-slate-500 hover:text-red-600 text-sm font-medium transition flex items-center">
                                        <i class="fa-solid fa-right-from-bracket mr-1"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        @endif
                    @else 
                        <!-- Pengunjung publik tidak melihat tombol 'Masuk Akun' -->
                        <!-- Admin dapat mengakses login via URL manual: /login -->
                    @endauth
                </div>

            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="bg-gradient-to-b from-blue-50/70 via-white to-slate-50 py-12 lg:py-16 border-b border-blue-100/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- SISI KIRI: KATA-KATA -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center space-x-2 bg-blue-100/80 text-blue-800 px-3.5 py-1.5 rounded-full text-xs font-bold tracking-wide border border-blue-200">
                        <span class="w-2 h-2 rounded-full bg-blue-600 animate-pulse"></span>
                        <span>BIMBINGAN BELAJAR CPNS TERPERCAYA</span>
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-black text-slate-900 leading-[1.15] tracking-tight">
                        Lolos NIP impian <br>
                        <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent underline decoration-blue-300 decoration-wavy underline-offset-8">
                            dimulai dari sini.
                        </span>
                    </h1>

                    <p class="text-slate-600 text-base sm:text-lg leading-relaxed max-w-2xl font-normal">
                        Siapkan diri lebih awal bersama pendampingan ahli. Pilih paket kelas, selesaikan pembayaran, dan akun belajarmu langsung diaktifkan oleh Admin. Praktis tanpa ribet di awal!
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        @if($registrationOpen)
                            <a href="#katalog-kelas" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-7 py-3.5 rounded-xl shadow-lg shadow-blue-600/30 transition-all hover:scale-[1.02]">
                                Pilih Kelas Sekarang &rarr;
                            </a>
                        @else
                            <a href="#katalog-kelas" class="bg-slate-400 hover:bg-slate-500 text-white font-bold px-7 py-3.5 rounded-xl shadow-md transition-all">
                                <i class="fa-solid fa-lock mr-1.5"></i> Pendaftaran Ditutup
                            </a>
                        @endif
                        <a href="#cara-daftar" class="text-slate-700 hover:text-blue-700 font-semibold px-4 py-3 rounded-xl transition border border-slate-200 hover:border-blue-300 hover:bg-blue-50/50">
                            Bagaimana Cara Daftarnya?
                        </a>
                    </div>

                    <!-- INFO STATUS / TANGGAL BERAKHIR PENDAFTARAN (HERO) -->
                    @if($registrationOpen && $registrationEndDate)
                        <div class="inline-flex items-center space-x-2 bg-amber-50 text-amber-900 px-3.5 py-2 rounded-xl text-sm font-medium border border-amber-200 shadow-sm">
                            <i class="fa-regular fa-calendar-check text-amber-600"></i>
                            <span>Batas pendaftaran: <strong>{{ $registrationEndDate }}</strong> (23:59 WIB)</span>
                        </div>
                    @elseif(! $registrationOpen)
                        <div class="inline-flex items-center space-x-2 bg-red-50 text-red-800 px-3.5 py-2 rounded-xl text-sm font-semibold border border-red-200 shadow-sm">
                            <i class="fa-solid fa-lock text-red-600"></i>
                            <span>
                                @if($registrationExpired && $registrationEndDate)
                                    Pendaftaran telah ditutup (berakhir {{ $registrationEndDate }})
                                @else
                                    Pendaftaran saat ini sedang ditutup
                                @endif
                            </span>
                        </div>
                    @endif

                    <div class="pt-6 grid grid-cols-3 gap-4 border-t border-slate-200/80">
                        <div>
                            <p class="text-2xl font-extrabold text-blue-900">100%</p>
                            <p class="text-xs text-slate-500 font-medium mt-0.5">Soal FR Update</p>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-blue-900">CAT</p>
                            <p class="text-xs text-slate-500 font-medium mt-0.5">Simulasi BKN</p>
                        </div>
                        <div>
                            <p class="text-2xl font-extrabold text-blue-900">Mentor</p>
                            <p class="text-xs text-slate-500 font-medium mt-0.5">ASN Berpengalaman</p>
                        </div>
                    </div>
                </div>

                <!-- SISI KANAN: POSTER -->
                <div class="lg:col-span-5 flex justify-center">
                    <div class="relative group max-w-sm sm:max-w-md">
                        <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-cyan-500 rounded-3xl blur-xl opacity-30 group-hover:opacity-50 transition duration-500"></div>
                        <div class="relative bg-white p-3 rounded-2xl shadow-2xl border border-blue-100">
                            <img src="{{ asset('image/posterCPNS.jpeg') }}" 
                                 alt="Poster Asterisk Bimbel CPNS" 
                                 class="w-full h-auto rounded-xl object-cover shadow-inner"
                                 onerror="this.onerror=null; this.src='https://placehold.co/600x800/1e40af/ffffff?text=Poster+CPNS+Asterisk';">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION FITUR UTAMA (3 KOTAK INTERAKTIF) -->
    <section class="py-16 bg-white border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
            <!-- Judul Section -->
            <div class="text-center max-w-3xl mx-auto mb-12">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Mulai dari memahami materi sampai menguji diri dengan simulasi yang menyerupai ujian sebenarnya.
                </h2>
            </div>

            <!-- Grid 3 Kotak Fitur -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <!-- KOTAK 1: Materi SKD -->
                <div class="bg-white border-2 border-slate-200 hover:border-blue-600 rounded-2xl p-7 shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-300 flex flex-col justify-between group">
                    <div>
                        <!-- Ikon Soft Blue -->
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-xl mb-5 group-hover:bg-blue-600 group-hover:text-white transition duration-300">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Materi SKD</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            Ringkasan materi TWK, TIU dan TKP yang disusun per topik, lengkap dengan tautan video.
                        </p>
                    </div>
                    <div class="pt-6">
                        <a href="{{ route('materi.index') }}" class="inline-flex items-center text-sm font-bold text-blue-700 hover:text-blue-900 transition">
                            Buka materi <span class="ml-1.5 transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- KOTAK 2: Latihan per Kategori -->
                <div class="bg-white border-2 border-slate-200 hover:border-blue-600 rounded-2xl p-7 shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-300 flex flex-col justify-between group">
                    <div>
                        <!-- Ikon Dark Blue -->
                        <div class="w-12 h-12 bg-blue-900 text-white rounded-xl flex items-center justify-center text-xl mb-5 shadow-sm group-hover:bg-blue-600 transition duration-300">
                            <i class="fa-solid fa-square-check"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Latihan per kategori</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            Kerjakan soal TWK, TIU atau TKP secara terpisah, tanpa batas waktu, untuk menguatkan satu bagian.
                        </p>
                    </div>
                    <div class="pt-6">
                        <a href="#latihan-kategori" class="inline-flex items-center text-sm font-bold text-blue-700 hover:text-blue-900 transition">
                            Pilih kategori <span class="ml-1.5 transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                        </a>
                    </div>
                </div>

                <!-- KOTAK 3: Bimbel Premium -->
                <div class="bg-white border-2 border-slate-200 hover:border-blue-700 rounded-2xl p-7 shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-300 flex flex-col justify-between group">
                    <div>
                        <!-- Ikon Ribbon/Medali -->
                        <div class="w-12 h-12 bg-blue-900 text-white rounded-2xl flex items-center justify-center text-xl mb-5 shadow-md group-hover:bg-blue-700 transition duration-300">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Bimbel premium</h3>
                        <p class="text-slate-500 text-sm leading-relaxed">
                            Pendampingan mentor, grup privat, dan paket try out lengkap untuk persiapan intensif.
                        </p>
                    </div>
                    <div class="pt-6">
                        <a href="#katalog-kelas" class="inline-flex items-center text-sm font-bold text-blue-900 hover:text-blue-700 transition">
                            Lihat paket bimbel <span class="ml-1.5 transition-transform duration-300 group-hover:translate-x-1">&rarr;</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION LATIHAN PER KATEGORI SKD (TWK, TIU, TKP) -->
    <section id="latihan-kategori" class="py-16 bg-slate-50 border-b border-slate-200 scroll-mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
            <!-- Header Judul Section -->
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="text-blue-600 text-xs font-bold uppercase tracking-widest">Tiga Bagian SKD</span>
                <h2 class="text-3xl font-extrabold text-slate-900 mt-1 mb-3">Pilih bagian yang ingin dilatih</h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                    Latihan satu kategori tanpa batas waktu, untuk menguatkan bagian yang masih lemah sebelum masuk ke simulasi penuh.
                </p>
            </div>

            <!-- Grid 3 Card Kategori (TWK, TIU, TKP) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
                <!-- CARD 1: TWK (BORDER TOP BIRU TUA) -->
                <div class="bg-white rounded-2xl border border-slate-200 border-t-4 border-t-blue-800 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <!-- Title & Subtitle -->
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="text-2xl font-black text-slate-900">TWK</h3>
                            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-md">30 soal · PG 65</span>
                        </div>
                        <p class="text-sm font-medium text-slate-600 mb-6">Tes Wawasan Kebangsaan</p>

                        <!-- Tag Cakupan -->
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2.5">Cakupan</span>
                        <div class="flex flex-wrap gap-2 mb-8">
                            <span class="bg-blue-50 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200/60">Nasionalisme</span>
                            <span class="bg-blue-50 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200/60">Integritas</span>
                            <span class="bg-blue-50 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200/60">Bela Negara</span>
                            <span class="bg-blue-50 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200/60">Pilar Negara</span>
                            <span class="bg-blue-50 text-blue-800 text-xs font-semibold px-3 py-1 rounded-full border border-blue-200/60">Bahasa Indonesia</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center space-x-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('twk.index') }}" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; background-color: #163a84; color: #ffffff; font-weight: 700; padding: 12px 24px; border-radius: 9999px; text-decoration: none;">
                            Latihan TWK
                        </a>
                        <a href="{{ route('materi.index', ['kategori' => 'twk']) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2.5 px-4 rounded-xl text-sm transition border border-slate-200">
                            Materi
                        </a>
                    </div>
                </div>

                <!-- CARD 2: TIU (BORDER TOP BIRU SEDANG / INDIGO) -->
                <div class="bg-white rounded-2xl border border-slate-200 border-t-4 border-t-indigo-600 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <!-- Title & Subtitle -->
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="text-2xl font-black text-slate-900">TIU</h3>
                            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-md">35 soal · PG 80</span>
                        </div>
                        <p class="text-sm font-medium text-slate-600 mb-6">Tes Intelegensia Umum</p>

                        <!-- Tag Cakupan -->
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2.5">Cakupan</span>
                        <div class="flex flex-wrap gap-2 mb-8">
                            <span class="bg-indigo-50 text-indigo-900 text-xs font-semibold px-3 py-1 rounded-full border border-indigo-200/60">Verbal: analogi, silogisme</span>
                            <span class="bg-indigo-50 text-indigo-900 text-xs font-semibold px-3 py-1 rounded-full border border-indigo-200/60">Numerik: berhitung, deret angka</span>
                            <span class="bg-indigo-50 text-indigo-900 text-xs font-semibold px-3 py-1 rounded-full border border-indigo-200/60">Figural: serial gambar</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center space-x-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('tiu.index') }}" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; background-color: #163a84; color: #ffffff; font-weight: 700; padding: 12px 24px; border-radius: 9999px; text-decoration: none;">
                            Latihan TIU
                        </a>
                        <a href="{{ route('materi.index', ['kategori' => 'tiu']) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2.5 px-4 rounded-xl text-sm transition border border-slate-200">
                            Materi
                        </a>
                    </div>
                </div>

                <!-- CARD 3: TKP (BORDER TOP BIRU CERAH / CYAN) -->
                <div class="bg-white rounded-2xl border border-slate-200 border-t-4 border-t-cyan-600 p-6 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <!-- Title & Subtitle -->
                        <div class="flex justify-between items-start mb-1">
                            <h3 class="text-2xl font-black text-slate-900">TKP</h3>
                            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-md">45 soal · PG 166</span>
                        </div>
                        <p class="text-sm font-medium text-slate-600 mb-6">Tes Karakteristik Pribadi</p>

                        <!-- Tag Cakupan -->
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2.5">Cakupan</span>
                        <div class="flex flex-wrap gap-2 mb-8">
                            <span class="bg-cyan-50 text-cyan-900 text-xs font-semibold px-3 py-1 rounded-full border border-cyan-200/60">Pelayanan Publik</span>
                            <span class="bg-cyan-50 text-cyan-900 text-xs font-semibold px-3 py-1 rounded-full border border-cyan-200/60">Jejaring Kerja</span>
                            <span class="bg-cyan-50 text-cyan-900 text-xs font-semibold px-3 py-1 rounded-full border border-cyan-200/60">Sosial Budaya</span>
                            <span class="bg-cyan-50 text-cyan-900 text-xs font-semibold px-3 py-1 rounded-full border border-cyan-200/60">TIK</span>
                            <span class="bg-cyan-50 text-cyan-900 text-xs font-semibold px-3 py-1 rounded-full border border-cyan-200/60">Profesionalisme</span>
                            <span class="bg-cyan-50 text-cyan-900 text-xs font-semibold px-3 py-1 rounded-full border border-cyan-200/60">Anti Radikalisme</span>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center space-x-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('tkp.index') }}" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; background-color: #163a84; color: #ffffff; font-weight: 700; padding: 12px 24px; border-radius: 9999px; text-decoration: none;">
                            Latihan TKP
                        </a>
                        <a href="{{ route('materi.index', ['kategori' => 'tkp']) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2.5 px-4 rounded-xl text-sm transition border border-slate-200">
                            Materi
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- KATALOG KELAS -->
    <main id="katalog-kelas" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        
        @if(session('success'))
            <div class="mb-8 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-xl shadow-sm flex items-center">
                <i class="fa-solid fa-circle-check text-xl mr-3 text-emerald-600"></i>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-8 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-r-xl shadow-sm flex items-center">
                <i class="fa-solid fa-circle-exclamation text-xl mr-3 text-red-600"></i>
                <span class="font-medium">{{ session('error') }}</span>
            </div>
        @endif

        <div class="text-center max-w-2xl mx-auto mb-8">
            <h2 class="text-3xl font-extrabold text-slate-900">Pilih Paket Belajarmu</h2>
            <p class="text-slate-600 mt-2 text-sm sm:text-base">Setiap kelas didesain khusus dengan kuota terbatas agar pendampingan lebih maksimal.</p>
        </div>

        <!-- BANNER TANGGAL BERAKHIR / PENUTUPAN PENDAFTARAN -->
        @if($registrationOpen && $registrationEndDate)
            <div class="mb-8 p-4 bg-amber-50 border border-amber-200 text-amber-900 rounded-xl shadow-sm flex items-center justify-center text-sm font-medium text-center">
                <i class="fa-regular fa-calendar-check text-lg mr-2.5 text-amber-600"></i>
                <span>Pendaftaran dibuka hingga <strong class="font-bold">{{ $registrationEndDate }} (23:59 WIB)</strong>.</span>
            </div>
        @elseif(! $registrationOpen)
            <div class="mb-8 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl shadow-sm flex items-center justify-center text-sm font-semibold text-center">
                <i class="fa-solid fa-lock text-lg mr-2.5 text-red-600"></i>
                <span>
                    @if($registrationExpired && $registrationEndDate)
                        Pendaftaran telah ditutup (berakhir pada <strong class="font-bold">{{ $registrationEndDate }}</strong>).
                    @else
                        Mohon maaf, seluruh pendaftaran saat ini sedang ditutup.
                    @endif
                </span>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($courses as $course)
                <div class="bg-white border border-slate-200 rounded-2xl p-7 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between relative overflow-hidden">
                    <div class="absolute top-0 right-0 bg-blue-600 text-white text-[10px] uppercase font-bold tracking-widest px-3 py-1 rounded-bl-lg">
                        {{ strtoupper($course->type ?? 'Pilihan') }}
                    </div>

                    <div>
                        <h3 class="text-xl font-bold text-slate-900 mb-3">{{ $course->title }}</h3>
                        <p class="text-slate-600 text-sm leading-relaxed mb-6">{{ $course->description }}</p>
                    </div>

                    <div class="border-t border-slate-100 pt-5 mt-4">
                        <div class="flex items-baseline justify-between mb-4">
                            <div>
                                <span class="text-xs text-slate-400 block font-medium">Investasi Belajar</span>
                                <span class="text-2xl font-extrabold text-blue-700">
                                    Rp {{ number_format($course->price, 0, ',', '.') }}
                                </span>
                            </div>

                            @if($course->remaining_quota > 5)
                                <span class="text-xs font-semibold text-slate-600 bg-slate-100 px-2.5 py-1 rounded-md">
                                    Sisa Kuota: {{ $course->remaining_quota }}
                                </span>
                            @elseif($course->remaining_quota > 0)
                                <span class="text-xs font-semibold text-amber-700 bg-amber-100 px-2.5 py-1 rounded-md">
                                    Sisa Kuota: {{ $course->remaining_quota }}
                                </span>
                            @else
                                <span class="text-xs font-semibold text-red-700 bg-red-100 px-2.5 py-1 rounded-md">
                                    Kuota Penuh
                                </span>
                            @endif
                        </div>

                        @if($registrationOpen && $course->remaining_quota > 0)
                            <a href="{{ route('guest.register', $course->id) }}" class="block text-center bg-slate-900 hover:bg-blue-600 text-white font-bold py-3 rounded-xl transition shadow-md text-sm">
                                Daftar Kelas Ini
                            </a>
                        @elseif(! $registrationOpen)
                            <button type="button" disabled class="w-full text-center bg-slate-300 text-slate-600 font-bold py-3 rounded-xl cursor-not-allowed text-sm">
                                <i class="fa-solid fa-lock mr-1.5"></i> Pendaftaran Ditutup
                            </button>
                        @else
                            <button type="button" disabled class="w-full text-center bg-slate-300 text-slate-500 font-bold py-3 rounded-xl cursor-not-allowed text-sm">
                                Kuota Habis
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    <!-- SECTION CARA DAFTAR (WARNA BIRU ELEGAN BANNER 3 LANGKAH) -->
    <section id="cara-daftar" class="bg-slate-900 text-white py-16 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-12">
                <span class="text-blue-400 text-xs font-bold uppercase tracking-widest">Alur Pendaftaran Mudah</span>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-white mt-1">Daftar & Bayar Dulu, Akun Aktif Otomatis</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pt-4">
                
                <!-- LANGKAH 01 -->
                <div class="border-t-2 border-blue-500/80 pt-6">
                    <span class="text-blue-400 font-extrabold text-2xl">01</span>
                    <h3 class="text-xl font-bold text-white mt-2 mb-3">Pilih Paket Belajar</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Pilih paket bimbel pilihanmu di atas, lalu lengkapi form pendaftaran singkat (Nama, Email, dan Password) tanpa perlu daftar akun terpisah di awal.
                    </p>
                </div>

                <!-- LANGKAH 02 -->
                <div class="border-t-2 border-blue-500/80 pt-6">
                    <span class="text-blue-400 font-extrabold text-2xl">02</span>
                    <h3 class="text-xl font-bold text-white mt-2 mb-3">Transfer & Unggah Bukti</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Lakukan pembayaran via QRIS atau Transfer Bank sesuai nominal kelas, lalu unggah foto bukti transfer langsung pada halaman pendaftaran.
                    </p>
                </div>

                <!-- LANGKAH 03 -->
                <div class="border-t-2 border-blue-500/80 pt-6">
                    <span class="text-blue-400 font-extrabold text-2xl">03</span>
                    <h3 class="text-xl font-bold text-white mt-2 mb-3">Verifikasi & Akses Soal</h3>
                    <p class="text-slate-400 text-sm leading-relaxed">
                        Tim Admin akan memverifikasi bukti bayar Anda. Begitu disetujui,anda akan bergabung dengan grup whatsapp arterisk bimbel sebagai tempat diskusi.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <!-- FOOTER UTAMA -->
    <footer class="bg-slate-900 text-slate-400 py-8 border-t border-slate-800 text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row justify-between items-center gap-4">
            <div>
                <p>&copy; 2026 Asterisk Bimbel CPNS. All rights reserved.</p>
            </div>
            <div>
                <!-- Link Akses Admin Tersembunyi/Kecil di Footer -->
                @guest
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-400 transition">
                        <i class="fa-solid fa-lock mr-1"></i> Akses Pengelola / Admin
                    </a>
                @endguest
            </div>
        </div>
    </footer>

</body>
</html>