<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Try Out CAT SKD - Asterisk Bimbel CPNS</title>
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
                <a href="{{ route('tryout.index') }}" class="text-blue-700 border-b-2 border-blue-700 pb-0.5">Try Out CAT</a>
                <a href="{{ route('modules.index') }}" class="text-slate-600 hover:text-blue-700 transition">Modul PDF</a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition">
                            Dashboard Admin
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="text-center max-w-2xl mx-auto mb-10">
            <span class="inline-flex items-center gap-1.5 bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-3">
                <i class="fa-solid fa-laptop-code"></i> Simulasi CAT BKN
            </span>
            <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight">Try Out SKD Asterisk</h1>
            <p class="text-slate-600 mt-2 text-sm sm:text-base leading-relaxed">
                Pilih simulasi penuh atau latihan per kategori lengkap dengan timer hitung mundur, navigasi soal, tanda ragu-ragu, skor otomatis, kata kunci, dan pembahasan.
            </p>
        </div>

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-r-xl shadow-sm flex items-center text-sm">
                <i class="fa-solid fa-circle-exclamation text-lg mr-3 text-red-600"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-r-xl shadow-sm flex items-center text-sm">
                <i class="fa-solid fa-circle-check text-lg mr-3 text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-800 rounded-r-xl shadow-sm text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- PILIHAN MODE -->
        @php
            $modes = [
                'SKD' => ['label' => 'Full SKD', 'desc' => 'TWK + TIU + TKP', 'badge' => 'PG 65 / 80 / 166', 'color' => 'blue'],
                'TWK' => ['label' => 'TWK', 'desc' => 'Wawasan Kebangsaan', 'badge' => 'Benar 5 · Salah 0', 'color' => 'slate'],
                'TIU' => ['label' => 'TIU', 'desc' => 'Intelegensia Umum', 'badge' => 'Benar 5 · Salah 0', 'color' => 'indigo'],
                'TKP' => ['label' => 'TKP', 'desc' => 'Karakteristik Pribadi', 'badge' => 'Bobot Poin 1–5', 'color' => 'cyan'],
            ];
        @endphp

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            @foreach($modes as $key => $info)
                <button type="button"
                        data-mode="{{ $key }}"
                        onclick="selectMode('{{ $key }}')"
                        class="mode-card text-left rounded-2xl border-2 p-5 transition shadow-sm {{ $selectedMode === $key ? 'border-blue-600 bg-blue-50 ring-2 ring-blue-200' : 'border-slate-200 bg-white hover:border-blue-300' }}">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-lg font-black text-slate-900">{{ $info['label'] }}</span>
                        <span class="text-xs font-bold px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $counts[$key] ?? 0 }} soal</span>
                    </div>
                    <p class="text-xs text-slate-600 font-medium">{{ $info['desc'] }}</p>
                    <p class="text-[11px] font-bold text-blue-700 mt-3">{{ $info['badge'] }}</p>
                </button>
            @endforeach
        </div>

        <!-- PANEL MULAI UJIAN -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-7 bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
                <h2 class="text-xl font-extrabold text-slate-900 mb-1">Akses Peserta Terdaftar</h2>
                <p class="text-sm text-slate-500 mb-5">
                    Masukkan email yang digunakan saat mendaftar kelas dan sudah berstatus <strong>Approved</strong> oleh Admin.
                </p>

                <form action="{{ route('tryout.start') }}" method="POST" class="space-y-4">
                    @csrf
                    <input type="hidden" name="mode" id="selectedModeInput" value="{{ $selectedMode }}">

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-1.5">Email Pendaftaran</label>
                        <input type="email" name="email" value="{{ old('email', $recentEmail) }}" required
                               placeholder="contoh: peserta@gmail.com"
                               class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none">
                    </div>

                    <button type="submit"
                            class="w-full bg-blue-700 hover:bg-blue-800 text-white font-bold py-3.5 rounded-xl text-sm shadow-md transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-play"></i>
                        <span>Mulai Try Out (<span id="modeLabelText">{{ $selectedMode }}</span>)</span>
                    </button>
                </form>

                @auth
                    @if(auth()->user()->role === 'admin')
                        <div class="mt-6 pt-6 border-t border-dashed border-purple-200">
                            <p class="text-xs font-bold text-purple-700 uppercase tracking-wider mb-2">
                                <i class="fa-solid fa-shield-halved mr-1"></i> Khusus Admin
                            </p>
                            <form action="{{ route('tryout.start') }}" method="POST">
                                @csrf
                                <input type="hidden" name="mode" id="adminModeInput" value="{{ $selectedMode }}">
                                <input type="hidden" name="admin_preview" value="1">
                                <button type="submit"
                                        class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-xl text-sm transition flex items-center justify-center gap-2 shadow-sm">
                                    <i class="fa-solid fa-flask"></i>
                                    <span>Uji Coba Langsung (Mode Admin - <span id="adminModeLabelText">{{ $selectedMode }}</span>)</span>
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>

            <!-- INFO ATURAN UJIAN -->
            <div class="lg:col-span-5 bg-slate-900 text-white rounded-2xl p-6 shadow-sm space-y-4">
                <h3 class="text-lg font-extrabold flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-blue-400"></i> Ketentuan & Passing Grade
                </h3>
                <ul class="space-y-2.5 text-sm text-slate-300 leading-relaxed">
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-clock text-blue-400 mt-1"></i>
                        <span>Durasi 1 menit per soal (minimal 5 menit, maksimal 100 menit standar SKD). Ujian otomatis dikumpulkan saat waktu habis.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-check-double text-emerald-400 mt-1"></i>
                        <span><strong>TWK & TIU:</strong> Benar +5, Salah/Kosong 0.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-layer-group text-cyan-400 mt-1"></i>
                        <span><strong>TKP:</strong> Bobot skor 1 sampai 5 (tidak ada jawaban bernilai 0 jika diisi).</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <i class="fa-solid fa-award text-amber-400 mt-1"></i>
                        <span><strong>Ambang Batas BKN:</strong> TWK 65 · TIU 80 · TKP 166 (dihitung proporsional jika jumlah soal latihan lebih sedikit).</span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- RIWAYAT SKOR TERAKHIR -->
        @if($recentAttempts->isNotEmpty())
            <div class="mt-10 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-lg font-extrabold text-slate-900 mb-4">Riwayat Skor Terakhir ({{ $recentEmail }})</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs uppercase text-slate-500">
                                <th class="py-2.5 px-3">Tanggal</th>
                                <th class="py-2.5 px-3">Mode</th>
                                <th class="py-2.5 px-3">TWK</th>
                                <th class="py-2.5 px-3">TIU</th>
                                <th class="py-2.5 px-3">TKP</th>
                                <th class="py-2.5 px-3">Total</th>
                                <th class="py-2.5 px-3">Status</th>
                                <th class="py-2.5 px-3 text-right">Pembahasan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($recentAttempts as $item)
                                <tr class="hover:bg-slate-50">
                                    <td class="py-3 px-3 text-slate-600">{{ $item->completed_at?->format('d M Y, H:i') ?? $item->created_at->format('d M Y, H:i') }}</td>
                                    <td class="py-3 px-3 font-bold">{{ $item->mode }}</td>
                                    <td class="py-3 px-3">{{ $item->score_twk }}</td>
                                    <td class="py-3 px-3">{{ $item->score_tiu }}</td>
                                    <td class="py-3 px-3">{{ $item->score_tkp }}</td>
                                    <td class="py-3 px-3 font-extrabold text-blue-700">{{ $item->total_score }}</td>
                                    <td class="py-3 px-3">
                                        @if($item->is_passed)
                                            <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-emerald-100 text-emerald-700">Lulus PG</span>
                                        @else
                                            <span class="px-2 py-0.5 text-xs font-bold rounded-full bg-red-100 text-red-700">Belum Lulus</span>
                                        @endif
                                    </td>
                                    <td class="py-3 px-3 text-right">
                                        <a href="{{ route('tryout.result', $item->id) }}" class="text-blue-600 hover:underline font-semibold">Lihat Hasil &rarr;</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

    </main>

    <script>
        function selectMode(mode) {
            document.getElementById('selectedModeInput').value = mode;
            document.getElementById('modeLabelText').textContent = mode;

            const adminInput = document.getElementById('adminModeInput');
            const adminLabel = document.getElementById('adminModeLabelText');
            if (adminInput && adminLabel) {
                adminInput.value = mode;
                adminLabel.textContent = mode;
            }

            document.querySelectorAll('.mode-card').forEach(card => {
                if (card.dataset.mode === mode) {
                    card.classList.remove('border-slate-200', 'bg-white');
                    card.classList.add('border-blue-600', 'bg-blue-50', 'ring-2', 'ring-blue-200');
                } else {
                    card.classList.remove('border-blue-600', 'bg-blue-50', 'ring-2', 'ring-blue-200');
                    card.classList.add('border-slate-200', 'bg-white');
                }
            });
        }
    </script>
</body>
</html>