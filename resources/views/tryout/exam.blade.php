<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian CAT {{ $mode }} - Asterisk Bimbel CPNS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-100 text-slate-800 font-sans min-h-screen">

    <!-- HEADER UJIAN -->
    <header class="bg-slate-900 text-white sticky top-0 z-50 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="min-w-0">
                <p class="text-xs text-blue-300 font-semibold uppercase tracking-wider">Simulasi CAT · Mode {{ $mode }}</p>
                <p class="text-sm font-bold truncate">{{ $participantName }}</p>
            </div>

            <div class="flex items-center gap-3">
                <div id="timerBox" class="bg-blue-950 border border-blue-700 px-4 py-1.5 rounded-xl font-mono text-lg font-extrabold tracking-widest flex items-center gap-2">
                    <i class="fa-solid fa-clock text-blue-400 text-sm"></i>
                    <span id="timerDisplay">00:00</span>
                </div>

                <button type="button" onclick="confirmSubmit()"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-4 py-2 rounded-xl text-xs sm:text-sm transition shadow">
                    <i class="fa-solid fa-paper-plane mr-1"></i> Selesai
                </button>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <form id="examForm" action="{{ route('tryout.submit') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- AREA SOAL -->
                <div class="lg:col-span-8 space-y-4">
                    @foreach($questions as $index => $q)
                        <div class="question-slide bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 shadow-sm {{ $index === 0 ? '' : 'hidden' }}"
                             data-index="{{ $index }}" data-qid="{{ $q->id }}">

                            <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-5 border-b border-slate-100">
                                <div class="flex items-center gap-2.5">
                                    <span class="bg-blue-700 text-white text-xs font-extrabold px-3 py-1 rounded-lg">
                                        Soal {{ $index + 1 }} / {{ $questions->count() }}
                                    </span>
                                    <span class="bg-slate-100 text-slate-700 text-xs font-bold px-2.5 py-1 rounded-lg">
                                        {{ $q->category }}
                                    </span>
                                </div>

                                <button type="button" onclick="toggleFlag({{ $index }})"
                                        id="flagBtn-{{ $index }}"
                                        class="text-xs font-bold px-3 py-1.5 rounded-lg border border-amber-300 text-amber-700 bg-amber-50 hover:bg-amber-100 transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-flag"></i>
                                    <span id="flagText-{{ $index }}">Tandai Ragu-ragu</span>
                                </button>
                            </div>

                            <!-- TEKS SOAL -->
                            <div class="text-slate-900 text-base leading-relaxed whitespace-pre-line font-medium mb-5">
                                {{ $q->question }}
                            </div>

                            <!-- GAMBAR SOAL (TIU FIGURAL) -->
                            @if($q->question_image)
                                <div class="mb-6 bg-slate-50 border border-slate-200 rounded-xl p-3 text-center">
                                    <img src="/storage/{{ ltrim($q->question_image, '/') }}"
                                         alt="Gambar Soal {{ $index + 1 }}"
                                         class="max-h-80 w-auto mx-auto rounded-lg object-contain">
                                </div>
                            @endif

                            <!-- OPSI A–E -->
                            <div class="space-y-3">
                                @foreach(['A', 'B', 'C', 'D', 'E'] as $opt)
                                    @php $field = 'option_' . strtolower($opt); @endphp
                                    <label class="option-label flex items-start gap-3 p-3.5 rounded-xl border-2 border-slate-200 hover:border-blue-400 hover:bg-blue-50/40 cursor-pointer transition"
                                           data-qindex="{{ $index }}">
                                        <input type="radio"
                                               name="answers[{{ $q->id }}]"
                                               value="{{ $opt }}"
                                               class="mt-1 h-4 w-4 text-blue-700 focus:ring-blue-500"
                                               onchange="markAnswered({{ $index }}, this)">
                                        <span class="font-extrabold text-slate-700 w-5 shrink-0">{{ $opt }}.</span>
                                        <span class="text-sm text-slate-800 leading-relaxed">{{ $q->$field }}</span>
                                    </label>
                                @endforeach
                            </div>

                            <!-- NAVIGASI BAWAH -->
                            <div class="flex items-center justify-between pt-6 mt-6 border-t border-slate-100">
                                <button type="button"
                                        onclick="goToQuestion({{ $index - 1 }})"
                                        {{ $index === 0 ? 'disabled' : '' }}
                                        class="px-4 py-2.5 rounded-xl text-sm font-bold border border-slate-300 text-slate-700 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed transition">
                                    &larr; Sebelumnya
                                </button>

                                @if($index < $questions->count() - 1)
                                    <button type="button"
                                            onclick="goToQuestion({{ $index + 1 }})"
                                            class="px-5 py-2.5 rounded-xl text-sm font-bold bg-blue-700 hover:bg-blue-800 text-white transition shadow-sm">
                                        Selanjutnya &rarr;
                                    </button>
                                @else
                                    <button type="button"
                                            onclick="confirmSubmit()"
                                            class="px-5 py-2.5 rounded-xl text-sm font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition shadow-sm">
                                        <i class="fa-solid fa-check mr-1"></i> Selesai & Lihat Skor
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- PANEL NAVIGASI NOMOR SOAL -->
                <aside class="lg:col-span-4 bg-white border border-slate-200 rounded-2xl p-5 shadow-sm lg:sticky lg:top-24">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wider">Navigasi Soal</h2>
                        <span class="text-xs font-bold text-slate-600">
                            Terjawab: <span id="answeredCount" class="text-emerald-600">0</span>/{{ $questions->count() }}
                        </span>
                    </div>

                    <div class="grid grid-cols-5 sm:grid-cols-6 lg:grid-cols-5 gap-2 mb-5">
                        @foreach($questions as $index => $q)
                            <button type="button"
                                    id="navBtn-{{ $index }}"
                                    onclick="goToQuestion({{ $index }})"
                                    class="h-10 rounded-lg text-xs font-extrabold border transition {{ $index === 0 ? 'ring-2 ring-blue-600 ring-offset-1' : '' }} bg-slate-100 border-slate-300 text-slate-700">
                                {{ $index + 1 }}
                            </button>
                        @endforeach
                    </div>

                    <div class="flex flex-wrap gap-3 text-[11px] font-semibold text-slate-600 pt-4 border-t border-slate-100">
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-emerald-500 inline-block"></span> Terjawab</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-amber-400 inline-block"></span> Ragu-ragu</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded bg-slate-200 border border-slate-300 inline-block"></span> Belum</span>
                    </div>

                    <button type="button" onclick="confirmSubmit()"
                            class="w-full mt-5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl text-sm transition shadow">
                        Kumpulkan Jawaban
                    </button>
                </aside>

            </div>
        </form>
    </main>

    <script>
        const totalQuestions = {{ $questions->count() }};
        let currentIndex = 0;
        let remainingSeconds = {{ $durationSeconds }};
        let isSubmitting = false;

        const answeredSet = new Set();
        const flaggedSet = new Set();

        function formatTime(sec) {
            const m = Math.floor(sec / 60);
            const s = sec % 60;
            return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
        }

        function updateTimer() {
            const display = document.getElementById('timerDisplay');
            const box = document.getElementById('timerBox');
            display.textContent = formatTime(Math.max(0, remainingSeconds));

            if (remainingSeconds <= 300) {
                box.classList.remove('bg-blue-950', 'border-blue-700');
                box.classList.add('bg-red-700', 'border-red-400', 'animate-pulse');
            }

            if (remainingSeconds <= 0) {
                isSubmitting = true;
                alert('Waktu ujian telah habis! Jawaban Anda akan dikumpulkan otomatis.');
                document.getElementById('examForm').submit();
                return;
            }
            remainingSeconds--;
        }

        updateTimer();
        setInterval(updateTimer, 1000);

        function refreshNavStyle(idx) {
            const btn = document.getElementById('navBtn-' + idx);
            if (!btn) return;

            btn.className = 'h-10 rounded-lg text-xs font-extrabold border transition ';
            if (flaggedSet.has(idx)) {
                btn.className += 'bg-amber-400 border-amber-500 text-amber-950 ';
            } else if (answeredSet.has(idx)) {
                btn.className += 'bg-emerald-500 border-emerald-600 text-white ';
            } else {
                btn.className += 'bg-slate-100 border-slate-300 text-slate-700 ';
            }

            if (idx === currentIndex) {
                btn.className += 'ring-2 ring-blue-600 ring-offset-1 ';
            }
        }

        function goToQuestion(idx) {
            if (idx < 0 || idx >= totalQuestions) return;
            const prev = currentIndex;
            document.querySelectorAll('.question-slide')[prev].classList.add('hidden');
            currentIndex = idx;
            document.querySelectorAll('.question-slide')[currentIndex].classList.remove('hidden');

            refreshNavStyle(prev);
            refreshNavStyle(currentIndex);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function markAnswered(idx, radio) {
            answeredSet.add(idx);
            document.getElementById('answeredCount').textContent = answeredSet.size;

            document.querySelectorAll('.option-label[data-qindex="' + idx + '"]').forEach(lbl => {
                lbl.classList.remove('border-blue-600', 'bg-blue-50');
                lbl.classList.add('border-slate-200');
            });
            const parentLabel = radio.closest('.option-label');
            if (parentLabel) {
                parentLabel.classList.remove('border-slate-200');
                parentLabel.classList.add('border-blue-600', 'bg-blue-50');
            }
            refreshNavStyle(idx);
        }

        function toggleFlag(idx) {
            const textEl = document.getElementById('flagText-' + idx);
            if (flaggedSet.has(idx)) {
                flaggedSet.delete(idx);
                textEl.textContent = 'Tandai Ragu-ragu';
            } else {
                flaggedSet.add(idx);
                textEl.textContent = 'Batalkan Ragu-ragu';
            }
            refreshNavStyle(idx);
        }

        function confirmSubmit() {
            const unanswered = totalQuestions - answeredSet.size;
            let msg = 'Yakin ingin mengumpulkan jawaban sekarang?';
            if (unanswered > 0) {
                msg = `Masih ada ${unanswered} soal belum terjawab. Tetap kumpulkan jawaban?`;
            }
            if (confirm(msg)) {
                isSubmitting = true;
                document.getElementById('examForm').submit();
            }
        }

        window.addEventListener('beforeunload', function (e) {
            if (!isSubmitting) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    </script>
</body>
</html>