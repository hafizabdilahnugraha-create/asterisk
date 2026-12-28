<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Asterisk Bimbel CPNS</title>

    <!-- CDN Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- CDN FontAwesome Ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 text-gray-800 font-sans min-h-screen">

    @include('admin.partials.header')

    <!-- KONTEN UTAMA -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="flex justify-between items-center mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Daftar Pendaftaran & Verifikasi Transaksi</h2>
                <p class="text-sm text-gray-600 mt-0.5">Pantau pembayaran otomatis QRIS dan bersihkan transaksi yang tidak terpakai.</p>
            </div>
        </div>

        <!-- NOTIFIKASI -->
        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-r shadow-sm flex items-center">
                <i class="fa-solid fa-circle-check mr-2 text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('info'))
            <div class="mb-6 p-4 bg-blue-100 border-l-4 border-blue-500 text-blue-700 rounded-r shadow-sm flex items-center">
                <i class="fa-solid fa-circle-info mr-2 text-lg"></i>
                <span>{{ session('info') }}</span>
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

        <!-- TABEL TRANSAKSI -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 uppercase font-semibold text-xs tracking-wider">
                            <th class="py-3.5 px-4">No</th>
                            <th class="py-3.5 px-4">Nama Peserta</th>
                            <th class="py-3.5 px-4">Email</th>
                            <th class="py-3.5 px-4">No. WhatsApp</th>
                            <th class="py-3.5 px-4">Paket Kelas</th>
                            <th class="py-3.5 px-4">Metode</th>
                            <th class="py-3.5 px-4">Ref. Bayar / Lunas</th>
                            <th class="py-3.5 px-4">Status Transaksi</th>
                            <th class="py-3.5 px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($transactions as $index => $tx)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-4 font-medium text-gray-900">{{ $index + 1 }}</td>

                                <td class="py-4 px-4 font-semibold text-gray-900">
                                    {{ $tx->name ?? 'Guest / Tanpa Nama' }}
                                </td>
                                <td class="py-4 px-4 text-gray-600">
                                    {{ $tx->email ?? '-' }}
                                </td>
                                <td class="py-4 px-4 text-gray-600 font-mono">
                                    {{ $tx->whatsapp_number ?? '-' }}
                                </td>

                                <td class="py-4 px-4 font-medium text-purple-900">
                                    {{ $tx->course->title ?? 'Kelas Tidak Ditemukan' }}
                                </td>
                                <td class="py-4 px-4">
                                    <span class="uppercase text-xs font-bold px-2 py-1 bg-gray-100 text-gray-700 rounded border">
                                        {{ $tx->payment_method }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 align-middle">
                                    @php
                                        $gateway = strtolower((string) ($tx->payment_gateway ?? ''));
                                        $paymentRef = $tx->payment_reference ?? null;
                                        $isGateway = !empty($paymentRef)
                                            || ($gateway !== '' && $gateway !== 'manual')
                                            || strtolower((string) ($tx->payment_method ?? '')) === 'qris';
                                    @endphp

                                    @if($isGateway)
                                        <div class="space-y-1">
                                            @if($paymentRef)
                                                <div class="inline-flex items-center font-mono text-xs font-medium text-gray-800 bg-purple-50 border border-purple-200 px-2 py-0.5 rounded select-all whitespace-nowrap" title="Klik untuk blok & salin kode referensi">
                                                    <i class="fa-solid fa-receipt mr-1.5 text-purple-600 text-[10px]"></i>{{ $paymentRef }}
                                                </div>
                                            @endif

                                            @if($tx->paid_at)
                                                <div class="text-xs text-green-700 font-medium whitespace-nowrap">
                                                    <i class="fa-regular fa-clock mr-1"></i>Lunas: {{ \Illuminate\Support\Carbon::parse($tx->paid_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                                </div>
                                            @elseif($tx->status === 'approved')
                                                <span class="text-xs text-green-700 font-medium whitespace-nowrap">Terverifikasi</span>
                                            @elseif($tx->status === 'rejected')
                                                <span class="text-xs text-red-500 italic">Tidak dibayar</span>
                                            @elseif($tx->status === 'expired')
                                                <span class="text-xs text-gray-500 italic">Kedaluwarsa</span>
                                            @else
                                                <span class="text-xs text-amber-600 italic whitespace-nowrap">Menunggu pembayaran</span>
                                            @endif
                                        </div>
                                    @elseif($tx->proof_image)
                                        <div class="space-y-1">
                                            <a href="{{ asset('storage/' . $tx->proof_image) }}" target="_blank" class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium whitespace-nowrap">
                                                <i class="fa-solid fa-image mr-1"></i> Lihat Bukti
                                            </a>
                                            @if($tx->paid_at)
                                                <div class="text-xs text-green-700 whitespace-nowrap">
                                                    {{ \Illuminate\Support\Carbon::parse($tx->paid_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                                </div>
                                            @endif
                                        </div>
                                    @elseif($tx->paid_at)
                                        <div class="text-xs text-green-700 font-medium whitespace-nowrap">
                                            <i class="fa-regular fa-clock mr-1"></i>Lunas: {{ \Illuminate\Support\Carbon::parse($tx->paid_at)->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                        </div>
                                    @elseif($tx->status === 'approved')
                                        <span class="text-xs text-gray-500 italic">Terverifikasi manual</span>
                                    @elseif($tx->status === 'rejected')
                                        <span class="text-xs text-red-500 italic">Tidak dibayar</span>
                                    @elseif($tx->status === 'expired')
                                        <span class="text-xs text-gray-500 italic">Kedaluwarsa</span>
                                    @else
                                        <span class="text-xs text-gray-400 italic whitespace-nowrap">Menunggu pembayaran</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    @if($tx->status === 'approved')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">
                                            <i class="fa-solid fa-check-circle mr-1"></i> APPROVED
                                        </span>
                                    @elseif($tx->status === 'rejected')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">
                                            <i class="fa-solid fa-xmark-circle mr-1"></i> REJECTED
                                        </span>
                                    @elseif($tx->status === 'expired')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-gray-200 text-gray-700">
                                            <i class="fa-solid fa-hourglass-end mr-1"></i> EXPIRED
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                            <i class="fa-solid fa-clock mr-1"></i> PENDING
                                        </span>
                                    @endif
                                </td>
                                <td class="py-4 px-4">
                                    @if($tx->status !== 'approved')
                                        @php
                                            $confirmMsg = $tx->status === 'pending'
                                                ? 'Yakin ingin menghapus transaksi PENDING ini? Kuota kelas akan otomatis dikembalikan (+1).'
                                                : 'Yakin ingin menghapus transaksi ini? Data yang dihapus tidak bisa dikembalikan.';
                                        @endphp
                                        <form action="{{ route('admin.transactions.destroy', $tx->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('{{ $confirmMsg }}')"
                                                    class="inline-flex items-center whitespace-nowrap bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded text-xs font-semibold shadow-sm transition">
                                                <i class="fa-solid fa-trash mr-1.5"></i> Hapus
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400 font-medium whitespace-nowrap">Lunas (Terkunci)</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-8 px-4 text-center text-gray-500">
                                    <i class="fa-solid fa-inbox text-3xl mb-2 text-gray-300 block"></i>
                                    Belum ada transaksi pendaftaran masuk.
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