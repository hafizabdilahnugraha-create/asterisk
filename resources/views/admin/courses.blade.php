<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pendaftaran, Kuota & Link WA - Asterisk Bimbel CPNS</title>

    <!-- CDN Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- CDN FontAwesome Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 text-gray-800 font-sans min-h-screen">

    @include('admin.partials.header')

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-900">Kelola Pendaftaran, Kuota & Link Grup WA</h2>
            <p class="text-sm text-gray-600 mt-0.5">Atur jadwal berakhir dan status pendaftaran utama, serta kelola kuota dan link grup WA tiap kelas.</p>
        </div>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-r shadow-sm flex items-center">
                <i class="fa-solid fa-circle-check mr-2 text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-r shadow-sm flex items-center">
                <i class="fa-solid fa-circle-exclamation mr-2 text-lg"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded-r shadow-sm">
                <div class="font-semibold mb-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i> Gagal memperbarui data:</div>
                <ul class="list-disc list-inside text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- PANEL PENGATURAN PENDAFTARAN GLOBAL -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-8">
            <div class="px-4 py-3.5 bg-gray-50 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider">
                        <i class="fa-solid fa-calendar-xmark mr-1.5 text-purple-700"></i> Pengaturan Pendaftaran Utama
                    </h3>
                    <p class="text-xs text-gray-500 mt-0.5">Tutup semua menu pendaftaran secara manual atau atur tanggal berakhir yang tampil di halaman utama.</p>
                </div>

                @if($registrationSettings['effective_open'])
                    <span class="inline-flex items-center self-start sm:self-auto px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800 whitespace-nowrap">
                        <i class="fa-solid fa-circle-check mr-1.5"></i> PENDAFTARAN AKTIF
                    </span>
                @elseif($registrationSettings['is_open'] && $registrationSettings['is_expired'])
                    <span class="inline-flex items-center self-start sm:self-auto px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 whitespace-nowrap">
                        <i class="fa-solid fa-clock mr-1.5"></i> TERTUTUP (TANGGAL HABIS)
                    </span>
                @else
                    <span class="inline-flex items-center self-start sm:self-auto px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800 whitespace-nowrap">
                        <i class="fa-solid fa-lock mr-1.5"></i> DITUTUP OLEH ADMIN
                    </span>
                @endif
            </div>

            <form action="{{ route('admin.settings.registration.update') }}"
                  method="POST"
                  class="p-4 flex flex-col md:flex-row md:items-end gap-4">
                @csrf
                @method('PATCH')

                <div class="md:w-64">
                    <label class="block text-xs font-medium text-gray-600 mb-1">Status Menu Pendaftaran</label>
                    <select name="registration_is_open"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm bg-white focus:border-purple-500 focus:ring-purple-500 focus:outline-none">
                        <option value="1" {{ $registrationSettings['is_open'] ? 'selected' : '' }}>Buka Pendaftaran</option>
                        <option value="0" {{ ! $registrationSettings['is_open'] ? 'selected' : '' }}>Tutup Semua Pendaftaran</option>
                    </select>
                </div>

                <div class="md:w-72">
                    <label class="block text-xs font-medium text-gray-600 mb-1">
                        Tanggal Berakhir <span class="text-gray-400">(opsional, s.d. 23:59 WIB)</span>
                    </label>
                    <input type="date"
                           name="registration_end_date"
                           value="{{ $registrationSettings['end_date'] }}"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-purple-500 focus:ring-purple-500 focus:outline-none">
                </div>

                <div class="md:w-auto">
                    <button type="submit"
                            onclick="return confirm('Simpan pengaturan pendaftaran utama? Perubahan langsung berlaku di web utama.')"
                            class="w-full md:w-auto inline-flex items-center justify-center whitespace-nowrap bg-purple-700 hover:bg-purple-800 text-white px-5 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
                        <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Pengaturan
                    </button>
                </div>
            </form>

            @if($registrationSettings['end_date_formatted'])
                <div class="px-4 py-2.5 bg-purple-50 border-t border-purple-100 text-xs text-purple-800">
                    <i class="fa-regular fa-calendar mr-1"></i>
                    Batas aktif saat ini di web utama: <strong>{{ $registrationSettings['end_date_formatted'] }} (23:59 WIB)</strong>.
                </div>
            @endif
        </div>

        <!-- PANEL KELOLA KUOTA & LINK GRUP WA (MANUAL) -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-4 py-3.5 bg-gray-50 border-b border-gray-200">
                <h3 class="text-sm font-bold text-gray-800 uppercase tracking-wider">
                    <i class="fa-solid fa-layer-group mr-1.5 text-purple-700"></i> Kelola Kuota & Link Grup WA (Manual)
                </h3>
                <p class="text-xs text-gray-500 mt-0.5">Ubah sisa kuota (isi 0 untuk menutup kelas sementara) dan perbarui link grup WA saat membuka batch baru.</p>
            </div>

            <div class="divide-y divide-gray-200">
                @forelse($courses as $course)
                    <form action="{{ route('admin.courses.reset-quota', $course->id) }}"
                          method="POST"
                          class="p-4 flex flex-col lg:flex-row lg:items-end gap-3 hover:bg-gray-50 transition">
                        @csrf
                        @method('PATCH')

                        <div class="lg:w-1/4">
                            <div class="font-semibold text-purple-900 text-sm">{{ $course->title }}</div>
                            <div class="mt-1">
                                @if($course->remaining_quota > 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">
                                        Sisa saat ini: {{ $course->remaining_quota }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                                        Kuota Habis (0)
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="lg:w-36">
                            <label class="block text-xs font-medium text-gray-600 mb-1">Kuota Baru</label>
                            <input type="number"
                                   name="remaining_quota"
                                   min="0"
                                   max="10000"
                                   value="{{ $course->remaining_quota }}"
                                   required
                                   class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:border-purple-500 focus:ring-purple-500 focus:outline-none">
                        </div>

                        <div class="flex-1">
                            <label class="block text-xs font-medium text-gray-600 mb-1">
                                Link Grup WA <span class="text-gray-400">(kosongkan jika tidak diganti)</span>
                            </label>
                            <input type="url"
                                   name="wa_group_link"
                                   value="{{ $course->wa_group_link }}"
                                   placeholder="https://chat.whatsapp.com/..."
                                   class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-mono focus:border-purple-500 focus:ring-purple-500 focus:outline-none">
                        </div>

                        <div class="lg:w-auto">
                            <button type="submit"
                                    onclick="return confirm('Perbarui kuota dan link grup WA untuk kelas ini?')"
                                    class="w-full lg:w-auto inline-flex items-center justify-center whitespace-nowrap bg-purple-700 hover:bg-purple-800 text-white px-4 py-1.5 rounded-lg text-sm font-semibold shadow-sm transition">
                                <i class="fa-solid fa-rotate mr-1.5"></i> Reset / Simpan
                            </button>
                        </div>
                    </form>
                @empty
                    <div class="p-6 text-center text-sm text-gray-500">Belum ada data kelas.</div>
                @endforelse
            </div>
        </div>

    </main>

</body>
</html>