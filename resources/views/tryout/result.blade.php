<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Try Out CAT - Asterisk Bimbel CPNS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen">

    <nav class="bg-white border-b border-blue-100 sticky top-0 z-50 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('courses.index') }}" class="flex items-center space-x-2">
                <i class="fa-solid fa-graduation-cap text-xl text-blue-700"></i>
                <span class="font-extrabold text-blue-950">Asterisk Bimbel</span>
            </a>
            <div class="flex items-center gap-3 text-sm font-semibold">
                <a href="{{ route('tryout.index', ['mode' => $attempt->mode]) }}" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-1.5 rounded-lg text-xs font-bold transition">
                    Coba Lagi
                </a>
                <a href="{{ route('courses.index') }}" class="text-slate-600 hover:text-blue-700 text-xs font-bold">Beranda</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        <!-- KARTU RINGKASAN SKOR -->
        <div class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-slate-100">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-blue-600">Hasil Simulasi CAT · Mode {{ $attempt->mode }}</p>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 mt-1">{{ $attempt->participant_name }}</h1>
                    <p class="text-xs text-slate-500 mt-1">
                        Selesai pada {{ $attempt->completed_at?->format('d M Y, H:i') ?? $attempt->created_at->format('d M Y, H:i') }}
                        · Durasi {{ gmdate('i:s', (int) $attempt->duration_seconds) }} menit
                    </p>
                </div>

                <div class="text-left md:text-right">
                    @if($attempt->is_passed)
                        <span class="inline-flex items-center gap-2 bg-emerald-100 text-emerald-800 px-4 py-2 rounded-full text-sm font-extrabold border border-emerald-200">
                            <i class="fa-solid fa-circle-check"></i> LULUS PASSING GRADE
                        </span>
                    @else
                        <span class="inline-flex items-center gap-2 bg-red-100 text-red-800 px-4 py-2 rounded-full text-sm font-extrabold border border-red-200">
                            <i class="fa-solid fa-circle-xmark"></i> BELUM LULUS PASSING GRADE
                        </span>
                    @endif
                    <p class="text-xs text-slate-500 mt-2">Total Skor: <strong class="text-xl text-blue-800">{{ $attempt->total_score }}</strong> / {{ array_sum($maxScores) }}</p>
                </div>
            </div>

            <!-- KARTU PER KATEGORI -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
                @foreach([
                    ['key' => 'TWK', 'label' => 'Wawasan Kebangsaan', 'score' => $attempt->score_twk, 'color' => 'blue'],
                    ['key' => 'TIU', 'label' => 'Intelegensia Umum', 'score' => $attempt->score_tiu, 'color' => 'indigo'],
                    ['key' => 'TKP', 'label' => 'Karakteristik Pribadi', 'score' => $attempt->score_tkp, 'color' => 'cyan'],
                ] as $cat)
                    @php
                        $max = $maxScores[$cat['key']] ?? 0;
                        $pg = $passingGrades[$cat['key']] ?? 0;
                        $passedCat = $max === 0 || $cat['score'] >= $pg;
                    @endphp
                    @if($max > 0)
                        <div class="rounded-xl border {{ $passedCat ? 'border-emerald-200 bg-emerald-50/40' : 'border-red-200 bg-red-50/40' }} p-4">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-sm font-black text-slate-900">{{ $cat['key'] }}</span>
                                <span class="text-[11px] font-bold px-2 py-0.5 rounded {{ $passedCat ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                    {{ $passedCat ? 'Aman' : 'Di Bawah PG' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500">{{ $cat['label'] }}</p>
                            <div class="flex items-baseline justify-between mt-3">
                                <span class="text-3xl font-black text-slate-900">{{ $cat['score'] }} <span class="text-sm font-semibold text-slate-400">/ {{ $max }}</span></span>
                                <span class="text-xs font-bold text-slate-600">PG: {{ $pg }}</span>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- GRAFIK SKOR (CHART.JS) -->
            <div class="mt-8 bg-slate-50 border border-slate-200 rounded-xl p-5">
                <h2 class="text-sm font-extrabold text-slate-800 uppercase tracking-wider mb-4">
                    <i class="fa-solid fa-chart-column text-blue-600 mr-1.5"></i> Grafik Perbandingan Skor vs Passing Grade
                </h2>
                <div class="h-64">
                    <canvas id="scoreChart"></canvas>
                </div>
            </div>
        </div>

        <!-- PEMBAHASAN SOAL -->
        <div class="space-y-4">
            <h2 class="text-xl font-extrabold text-slate-900">Pembahasan & Kunci Jawaban ({{ $questions->count() }} Soal)</h2>

            @foreach($questions as $index => $q)
                @php
                    $ans = $answerMap[$q->id] ?? ['selected' => null, 'score' => 0];
                    $selected = $ans['selected'] ?? null;
                    $earned = (int) ($ans['score'] ?? 0);
                @endphp
                <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2">
                            <span class="bg-slate-900 text-white text-xs font-bold px-2.5 py-1 rounded-lg">No. {{ $index + 1 }}</span>
                            <span class="bg-blue-50 text-blue-800 text-xs font-bold px-2.5 py-1 rounded-lg">{{ $q->category }}</span>
                        </div>
                        <span class="text-xs font-extrabold px-3 py-1 rounded-full {{ $earned === 5 ? 'bg-emerald-100 text-emerald-800' : ($earned > 0 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800') }}">
                            Skor Anda: +{{ $earned }} ({{ $selected ? 'Pilih ' . $selected : 'Kosong' }})
                        </span>
                    </div>

                    <p class="text-slate-900 font-medium text-sm sm:text-base whitespace-pre-line mb-4">{{ $q->question }}</p>

                    @if($q->question_image)
                        <div class="mb-4 bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
                            <img src="/storage/{{ ltrim($q->question_image, '/') }}"
                                 alt="Gambar Soal {{ $index + 1 }}"
                                 class="max-h-72 w-auto mx-auto rounded-lg object-contain">
                        </div>
                    @endif

                    <div class="grid grid-cols-1 gap-2 mb-4">
                        @foreach(['A', 'B', 'C', 'D', 'E'] as $opt)
                            @php
                                $field = 'option_' . strtolower($opt);
                                $scoreOpt = $q->getScoreForOption($opt);
                                $isBest = ($opt === strtoupper((string) $q->correct_option));
                                $isChosen = ($opt === $selected);
                            @endphp
                            <div class="flex items-start justify-between gap-3 p-3 rounded-xl border text-sm {{ $isBest ? 'border-emerald-400 bg-emerald-50 text-emerald-950 font-semibold' : ($isChosen ? 'border-red-300 bg-red-50 text-red-900' : 'border-slate-200 bg-white text-slate-700') }}">
                                <div>
                                    <span class="font-extrabold mr-1.5">{{ $opt }}.</span>
                                    <span>{{ $q->$field }}</span>
                                    @if($isChosen)
                                        <span class="ml-2 text-[10px] font-bold px-1.5 py-0.5 rounded bg-slate-900 text-white">Jawaban Anda</span>
                                    @endif
                                </div>
                                <span class="text-xs font-bold shrink-0 px-2 py-0.5 rounded {{ $scoreOpt === 5 ? 'bg-emerald-200 text-emerald-900' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $scoreOpt }} poin
                                </span>
                            </div>
                        @endforeach
                    </div>

                    @if($q->keyword)
                        <div class="mb-3 p-3 bg-amber-50 border border-amber-200 rounded-xl text-xs sm:text-sm text-amber-900">
                            <strong><i class="fa-solid fa-key mr-1.5 text-amber-600"></i> Kata Kunci:</strong> {{ $q->keyword }}
                        </div>
                    @endif

                    @if($q->explanation)
                        <div class="p-3.5 bg-blue-50 border border-blue-200 rounded-xl text-xs sm:text-sm text-blue-950 leading-relaxed">
                            <strong><i class="fa-solid fa-lightbulb mr-1.5 text-blue-600"></i> Pembahasan:</strong> {{ $q->explanation }}
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

    </main>

    @php
        $chartLabels = [];
        $chartScores = [];
        $chartPg = [];
        foreach (['TWK' => $attempt->score_twk, 'TIU' => $attempt->score_tiu, 'TKP' => $attempt->score_tkp] as $label => $val) {
            if (($maxScores[$label] ?? 0) > 0) {
                $chartLabels[] = $label;
                $chartScores[] = $val;
                $chartPg[] = $passingGrades[$label] ?? 0;
            }
        }
    @endphp
    <script>
        new Chart(document.getElementById('scoreChart'), {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [
                    {
                        label: 'Skor Anda',
                        data: @json($chartScores),
                        backgroundColor: '#1d4ed8',
                        borderRadius: 8,
                    },
                    {
                        label: 'Passing Grade',
                        data: @json($chartPg),
                        backgroundColor: '#94a3b8',
                        borderRadius: 8,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>
</body>
</html>