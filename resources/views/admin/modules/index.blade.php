<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Modul PDF - Admin Asterisk Bimbel</title>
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
                    <h1 class="text-lg font-bold leading-tight">Kelola Modul Belajar & PDF</h1>
                    <p class="text-xs text-purple-200">Unggah PDF soal prediksi, pembahasan, atau tautan Drive/YouTube</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ route('modules.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition flex items-center gap-1.5">
                    <i class="fa-solid fa-eye"></i> Lihat Halaman Modul
                </a>
                <a href="{{ route('admin.questions.index') }}" class="bg-purple-700 hover:bg-purple-600 text-white px-3.5 py-1.5 rounded-lg text-xs font-bold transition">
                    Bank Soal CAT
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

        <!-- FORM UNGGAH MODUL BARU -->
        <div class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm">
            <h2 class="text-base font-extrabold text-gray-900 mb-4 flex items-center gap-2">
                <i class="fa-solid fa-file-circle-plus text-indigo-600"></i> Tambah Modul Belajar Baru
            </h2>

            <form action="{{ route('admin.modules.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-600 mb-1">Judul Modul</label>
                        <input type="text" name="title" required value="{{ old('title') }}"
                               placeholder="Contoh: Soal Prediksi SKD 2026 & Pembahasan Lengkap"
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-600 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Kategori</label>
                        <select name="category" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                            <option value="SKD">SKD (Umum)</option>
                            <option value="TWK">TWK</option>
                            <option value="TIU">TIU</option>
                            <option value="TKP">TKP</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="2" placeholder="Ringkasan isi modul atau panduan belajar..."
                              class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Upload File PDF (Maks. 15 MB)</label>
                        <input type="file" name="pdf_file" accept="application/pdf"
                               class="w-full text-xs border border-gray-300 rounded-lg p-2 bg-gray-50">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">Atau Tautan Eksternal (Google Drive / YouTube)</label>
                        <input type="url" name="external_url" value="{{ old('external_url') }}"
                               placeholder="https://drive.google.com/..."
                               class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm">
                    </div>
                </div>

                <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700 cursor-pointer">
                    <input type="checkbox" name="is_free" value="1" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Izinkan diunduh secara <strong>GRATIS</strong> oleh pengunjung umum (tanpa verifikasi email Approved)</span>
                </label>

                <div>
                    <button type="submit" class="bg-indigo-700 hover:bg-indigo-800 text-white font-bold px-5 py-2.5 rounded-lg text-sm transition">
                        <i class="fa-solid fa-upload mr-1"></i> Simpan Modul
                    </button>
                </div>
            </form>
        </div>

        <!-- TABEL DAFTAR MODUL -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-600 font-semibold">
                            <th class="py-3 px-4">Judul Modul</th>
                            <th class="py-3 px-4">Kategori</th>
                            <th class="py-3 px-4">Sumber</th>
                            <th class="py-3 px-4">Akses</th>
                            <th class="py-3 px-4">Unduhan</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($modules as $m)
                            <tr class="hover:bg-gray-50">
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-gray-900">{{ $m->title }}</p>
                                    @if($m->description)
                                        <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($m->description, 80) }}</p>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="text-xs font-bold px-2 py-0.5 rounded bg-blue-50 text-blue-800 border border-blue-200">{{ $m->category }}</span>
                                </td>
                                <td class="py-3.5 px-4 text-xs text-gray-600">
                                    @if($m->file_path)
                                        <i class="fa-solid fa-file-pdf text-red-500 mr-1"></i> {{ $m->original_filename ?: 'File PDF' }}
                                    @else
                                        <i class="fa-solid fa-link text-blue-500 mr-1"></i> Tautan Eksternal
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    @if($m->is_free)
                                        <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700">Gratis</span>
                                    @else
                                        <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-amber-100 text-amber-800">Peserta</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-gray-700">{{ $m->download_count }}x</td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-3">
                                    <a href="{{ route('modules.download', $m->id) }}" class="text-blue-600 hover:underline text-xs font-bold">Unduh</a>
                                    <form action="{{ route('admin.modules.destroy', $m->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus modul {{ $m->title }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-bold">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 px-4 text-center text-gray-500 text-sm">
                                    Belum ada modul PDF yang diunggah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</body>
</html>