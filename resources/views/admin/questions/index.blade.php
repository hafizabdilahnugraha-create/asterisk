<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Soal CAT - Admin Asterisk Bimbel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 text-gray-800 font-sans min-h-screen">

    <!-- HEADER ADMIN -->
    <header class="bg-purple-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.dashboard') }}" class="bg-purple-700 hover:bg-purple-600 p-2 rounded-lg transition">
                    <i class="fa-solid fa-arrow-left"></i>
                </a>
                <div>
                    <h1 class="text-lg font-bold leading-tight">Bank Soal Try Out CAT</h1>
                    <p class="text-xs text-purple-200">TWK ({{ $counts['TWK'] }}) · TIU ({{ $counts['TIU'] }}) · TKP ({{ $counts['TKP'] }}) · Total {{ $counts['ALL'] }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('tryout.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                    <i class="fa-solid fa-play"></i> Uji Try Out
                </a>
                <a href="{{ route('admin.modules.index') }}" class="bg-indigo-700 hover:bg-indigo-600 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                    <i class="fa-solid fa-file-pdf"></i> Modul PDF
                </a>
                <a href="{{ route('admin.dashboard') }}" class="bg-purple-800 hover:bg-purple-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition">
                    Dashboard
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        @if(session('success'))
            <div class="p-4 bg-green-100 border-l-4 border-green-500 text-green-800 rounded-r shadow-sm text-sm flex items-center">
                <i class="fa-solid fa-circle-check mr-2 text-lg"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 bg-red-100 border-l-4 border-red-500 text-red-800 rounded-r shadow-sm text-sm flex items-center">
                <i class="fa-solid fa-circle-exclamation mr-2 text-lg"></i> {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 bg-red-100 border-l-4 border-red-500 text-red-800 rounded-r shadow-sm text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- KOTAK IMPORT MASSAL CSV -->
        <div class="bg-white border border-blue-200 rounded-xl p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                <div>
                    <h2 class="text-base font-extrabold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-file-csv text-blue-600 text-lg"></i> Import Massal CSV (TWK / TIU / TKP)
                    </h2>
                    <p class="text-xs text-gray-500 mt-0.5">Unggah banyak soal sekaligus dari Excel/CSV. Mendukung pemisah koma (<code>,</code>) maupun titik koma (<code>;</code>).</p>
                </div>
                <a href="{{ route('admin.questions.template') }}" class="inline-flex items-center gap-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 px-4 py-2 rounded-lg text-xs font-bold transition whitespace-nowrap">
                    <i class="fa-solid fa-download"></i> Download Template CSV
                </a>
            </div>

            <form action="{{ route('admin.questions.import') }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                @csrf
                <input type="file" name="csv_file" accept=".csv,.txt" required
                       class="flex-1 text-xs border border-gray-300 rounded-lg p-2 bg-gray-50">
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-bold px-5 py-2.5 rounded-lg text-xs transition whitespace-nowrap">
                    <i class="fa-solid fa-upload mr-1"></i> Import CSV
                </button>
            </form>
        </div>

        <!-- FORM TAMBAH SOAL SATUAN -->
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <h2 class="text-base font-extrabold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-plus-circle text-purple-700"></i> Tambah Soal Baru
            </h2>

            <form action="{{ route('admin.questions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Kategori</label>
                        <select name="category" id="categorySelect" onchange="toggleScoreInputs()"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-purple-600 outline-none">
                            <option value="TWK">TWK (Benar 5 / Salah 0)</option>
                            <option value="TIU">TIU (Benar 5 / Salah 0)</option>
                            <option value="TKP">TKP (Bobot 1–5)</option>
                        </select>
                    </div>

                    <div id="correctOptionWrapper">
                        <label class="block text-xs font-bold text-gray-600 mb-1">Kunci Jawaban Benar</label>
                        <select name="correct_option" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                            @foreach(['A','B','C','D','E'] as $opt)
                                <option value="{{ $opt }}">{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Gambar Soal (Opsional - TIU Figural)</label>
                        <input type="file" name="question_image" accept="image/*"
                               class="w-full text-xs border border-gray-300 rounded-lg p-1.5 bg-gray-50">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Pertanyaan</label>
                    <textarea name="question" rows="3" required placeholder="Tulis teks soal di sini..."
                              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-purple-600 outline-none">{{ old('question') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach(['a','b','c','d','e'] as $idx => $opt)
                        <div>
                            <label class="block text-xs font-bold text-gray-600 mb-1">Opsi {{ strtoupper($opt) }}</label>
                            <input type="text" name="option_{{ $opt }}" required value="{{ old('option_' . $opt) }}"
                                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                        </div>
                    @endforeach
                </div>

                <!-- BOBOT KHUSUS TKP -->
                <div id="tkpScoresWrapper" class="hidden bg-cyan-50 border border-cyan-200 rounded-xl p-4">
                    <p class="text-xs font-bold text-cyan-900 mb-2">Bobot Skor TKP per Opsi (1 sampai 5)</p>
                    <div class="grid grid-cols-5 gap-3">
                        @foreach(['a'=>1,'b'=>2,'c'=>3,'d'=>4,'e'=>5] as $opt => $defaultVal)
                            <div>
                                <label class="block text-xs font-bold text-cyan-800 mb-1">Opsi {{ strtoupper($opt) }}</label>
                                <input type="number" name="score_{{ $opt }}" min="0" max="5" value="{{ $defaultVal }}"
                                       class="w-full rounded-lg border border-cyan-300 px-2 py-1.5 text-sm text-center">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Kata Kunci (Opsional)</label>
                        <input type="text" name="keyword" value="{{ old('keyword') }}"
                               placeholder="Contoh: Bela negara; UUD 1945 Pasal 27 ayat (3)"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Pembahasan (Opsional)</label>
                        <textarea name="explanation" rows="2" placeholder="Penjelasan singkat jawaban benar..."
                                  class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('explanation') }}</textarea>
                    </div>
                </div>

                <button type="submit" class="bg-purple-700 hover:bg-purple-800 text-white font-bold px-5 py-2.5 rounded-lg text-sm transition">
                    <i class="fa-solid fa-save mr-1"></i> Simpan Soal
                </button>
            </form>
        </div>

        <!-- FILTER & DAFTAR SOAL -->
        <div class="flex flex-wrap items-center gap-2">
            @foreach(['' => 'Semua (' . $counts['ALL'] . ')', 'TWK' => 'TWK (' . $counts['TWK'] . ')', 'TIU' => 'TIU (' . $counts['TIU'] . ')', 'TKP' => 'TKP (' . $counts['TKP'] . ')'] as $key => $label)
                <a href="{{ route('admin.questions.index', $key ? ['category' => $key] : []) }}"
                   class="px-4 py-1.5 rounded-full text-xs font-bold border transition {{ ($category ?? '') === $key ? 'bg-purple-700 border-purple-700 text-white' : 'bg-white border-gray-300 text-gray-700 hover:border-purple-400' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="space-y-4">
            @forelse($questions as $q)
                <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3 mb-3">
                        <div class="flex items-center gap-2">
                            <span class="bg-gray-900 text-white text-xs font-bold px-2.5 py-0.5 rounded">#{{ $q->id }}</span>
                            <span class="bg-purple-100 text-purple-800 text-xs font-bold px-2.5 py-0.5 rounded">{{ $q->category }}</span>
                            <span class="bg-emerald-100 text-emerald-800 text-xs font-bold px-2.5 py-0.5 rounded">Kunci: {{ $q->correct_option }}</span>
                        </div>

                        <form action="{{ route('admin.questions.destroy', $q->id) }}" method="POST" onsubmit="return confirm('Hapus soal #{{ $q->id }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-bold text-red-600 hover:text-red-800">
                                <i class="fa-solid fa-trash mr-1"></i> Hapus
                            </button>
                        </form>
                    </div>

                    <p class="text-sm font-medium text-gray-900 whitespace-pre-line mb-3">{{ $q->question }}</p>

                    @if($q->question_image)
                        <div class="mb-3">
                            <img src="/storage/{{ ltrim($q->question_image, '/') }}" alt="Gambar soal {{ $q->id }}"
                                 class="max-h-48 rounded-lg border border-gray-200 object-contain">
                        </div>
                    @endif

                    <!-- FORM TAMBAH / GANTI GAMBAR PER SOAL -->
                    <form action="{{ route('admin.questions.image', $q->id) }}" method="POST" enctype="multipart/form-data"
                          class="mb-3 flex flex-wrap items-center gap-2 bg-gray-50 p-2.5 rounded-lg border border-gray-200">
                        @csrf
                        <input type="file" name="question_image" accept="image/*" required class="text-xs">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-bold px-3 py-1 rounded">
                            <i class="fa-solid fa-image mr-1"></i> {{ $q->question_image ? 'Ganti Gambar' : 'Tambah Gambar' }}
                        </button>
                    </form>

                    @if($q->keyword)
                        <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded px-2.5 py-1.5 mb-2">
                            <strong>Kata Kunci:</strong> {{ $q->keyword }}
                        </p>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-1.5 text-xs text-gray-700">
                        @foreach(['A','B','C','D','E'] as $opt)
                            @php $field = 'option_' . strtolower($opt); @endphp
                            <div class="px-2.5 py-1 rounded {{ $q->correct_option === $opt ? 'bg-emerald-50 font-semibold text-emerald-900 border border-emerald-200' : 'bg-gray-50' }}">
                                <strong>{{ $opt }}.</strong> {{ $q->$field }}
                                <span class="text-gray-400">({{ $q->getScoreForOption($opt) }}p)</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="bg-white border border-dashed border-gray-300 rounded-xl p-10 text-center text-gray-500 text-sm">
                    Belum ada soal pada kategori ini.
                </div>
            @endforelse
        </div>

    </main>

    <script>
        function toggleScoreInputs() {
            const cat = document.getElementById('categorySelect').value;
            const tkpBox = document.getElementById('tkpScoresWrapper');
            const correctBox = document.getElementById('correctOptionWrapper');

            if (cat === 'TKP') {
                tkpBox.classList.remove('hidden');
                correctBox.classList.add('hidden');
            } else {
                tkpBox.classList.add('hidden');
                correctBox.classList.remove('hidden');
            }
        }
        toggleScoreInputs();
    </script>
</body>
</html>