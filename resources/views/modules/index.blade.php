<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Belajar & PDF - Asterisk Bimbel CPNS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-white border-b border-blue-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('courses.index') }}" class="flex items-center space-x-2.5">
                <i class="fa-solid fa-graduation-cap text-2xl text-blue-700"></i>
                <span class="text-lg font-extrabold text-blue-950 tracking-tight">Asterisk Bimbel</span>
            </a>

            <div class="flex items-center space-x-4 text-sm font-semibold">
                <a href="{{ route('courses.index') }}" class="text-slate-600 hover:text-blue-700 transition">Beranda</a>
                <a href="{{ route('tryout.index') }}" class="text-slate-600 hover:text-blue-700 transition">Try Out CAT</a>
                <a href="{{ route('modules.index') }}" class="text-blue-700 border-b-2 border-blue-700 pb-0.5">Modul PDF</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.modules.index') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition">
                            Kelola Modul
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="text-center max-w-2xl mx-auto mb-8">
            <span class="inline-flex items-center gap-1.5 bg-indigo-100 text-indigo-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-3">
                <i class="fa-solid fa-file-pdf"></i> Materi & Pembahasan
            </span>
            <h1 class="text-3xl font-black text-slate-900">Modul Belajar & Pembahasan PDF</h1>
            <p class="text-slate-600 mt-2 text-sm">Unduh ringkasan materi, bank soal prediksi SKD, dan pembahasan resmi dari tim tutor Asterisk Bimbel.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-xl shadow-sm text-sm flex items-center">
                <i class="fa-solid fa-circle-check mr-2.5 text-lg text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-r-xl shadow-sm text-sm flex items-center">
                <i class="fa-solid fa-circle-exclamation mr-2.5 text-lg text-red-600"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- VERIFIKASI AKSES PESERTA -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 mb-8 shadow-sm">
            @if($hasPremiumAccess)
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-emerald-100 text-emerald-700 rounded-xl flex items-center justify-center">
                            <i class="fa-solid fa-unlock-keyhole"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-slate-900">Akses Peserta Terbuka</p>
                            <p class="text-xs text-slate-500">
                                @if(auth()->check() && auth()->user()->role === 'admin')
                                    Login sebagai Admin — seluruh modul dapat langsung diunduh.
                                @else
                                    Email terverifikasi: <strong>{{ $verifiedEmail }}</strong>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            @else
                <form action="{{ route('modules.verify') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-3">
                    @csrf
                    <div class="flex-1">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">
                            Buka Modul Khusus Peserta (Masukkan Email Pendaftaran yang Sudah Approved)
                        </label>
                        <input type="email" name="email" value="{{ old('email', $verifiedEmail) }}" required
                               placeholder="email.peserta@gmail.com"
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none">
                    </div>
                    <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-bold px-5 py-2.5 rounded-xl text-sm transition whitespace-nowrap">
                        <i class="fa-solid fa-key mr-1.5"></i> Verifikasi Email
                    </button>
                </form>
            @endif
        </div>

        <!-- FILTER KATEGORI -->
        <div class="flex flex-wrap items-center gap-2 mb-6">
            @foreach(['' => 'Semua', 'SKD' => 'SKD', 'TWK' => 'TWK', 'TIU' => 'TIU', 'TKP' => 'TKP'] as $key => $label)
                <a href="{{ route('modules.index', $key ? ['category' => $key] : []) }}"
                   class="px-4 py-1.5 rounded-full text-xs font-bold border transition {{ ($category ?? '') === $key ? 'bg-blue-700 border-blue-700 text-white' : 'bg-white border-slate-300 text-slate-700 hover:border-blue-400' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <!-- DAFTAR MODUL -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($modules as $module)
                @php $canDownload = $module->is_free || $hasPremiumAccess; @endphp
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="text-xs font-bold px-2.5 py-1 rounded bg-blue-50 text-blue-800 border border-blue-200">
                                {{ $module->category }}
                            </span>
                            @if($module->is_free)
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700">GRATIS</span>
                            @else
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800">
                                    <i class="fa-solid fa-lock mr-1"></i> PESERTA
                                </span>
                            @endif
                        </div>

                        <h3 class="text-lg font-extrabold text-slate-900 mb-2">{{ $module->title }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed mb-4">{{ $module->description ?: 'Modul persiapan CPNS SKD dari Asterisk Bimbel.' }}</p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <span class="text-xs text-slate-500">
                            <i class="fa-solid fa-download mr-1"></i> {{ $module->download_count }} unduhan
                        </span>

                        @if($canDownload)
                            <a href="{{ route('modules.download', $module->id) }}"
                               class="bg-blue-700 hover:bg-blue-800 text-white text-xs font-bold px-4 py-2 rounded-xl transition inline-flex items-center gap-1.5">
                                <i class="fa-solid {{ $module->file_path ? 'fa-file-arrow-down' : 'fa-arrow-up-right-from-square' }}"></i>
                                {{ $module->file_path ? 'Unduh PDF' : 'Buka Materi' }}
                            </a>
                        @else
                            <span class="text-xs font-bold text-slate-400 bg-slate-100 px-3 py-2 rounded-xl">
                                <i class="fa-solid fa-lock mr-1"></i> Terkunci
                            </span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white border border-dashed border-slate-300 rounded-2xl p-12 text-center text-slate-500">
                    <i class="fa-solid fa-folder-open text-4xl text-slate-300 mb-3 block"></i>
                    <p class="font-semibold">Belum ada modul yang diunggah untuk kategori ini.</p>
                </div>
            @endforelse
        </div>

    </main>
</body>
</html>