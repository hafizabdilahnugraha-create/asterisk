<header class="bg-purple-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 min-h-16 py-2.5 flex flex-wrap items-center justify-between gap-3">
        <!-- LOGO & JUDUL -->
        <div class="flex items-center space-x-3">
            <div class="bg-purple-700 p-2 rounded-lg">
                <i class="fa-solid fa-user-shield text-xl"></i>
            </div>
            <div>
                <h1 class="text-lg font-bold leading-tight">Asterisk Admin Control</h1>
                <p class="text-xs text-purple-200">Panel Verifikasi & Aktivasi Akses WA</p>
            </div>
        </div>

        <!-- MENU NAVIGASI -->
        <nav class="flex items-center space-x-1.5 order-3 w-full md:order-2 md:w-auto border-t border-purple-800 pt-2 md:border-t-0 md:pt-0">
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-medium transition whitespace-nowrap {{ request()->routeIs('admin.dashboard') ? 'bg-purple-700 text-white shadow-sm' : 'text-purple-200 hover:bg-purple-800 hover:text-white' }}">
                <i class="fa-solid fa-receipt mr-1.5"></i> Transaksi
            </a>
            <a href="{{ route('admin.courses.index') }}"
               class="inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-medium transition whitespace-nowrap {{ request()->routeIs('admin.courses.*') ? 'bg-purple-700 text-white shadow-sm' : 'text-purple-200 hover:bg-purple-800 hover:text-white' }}">
                <i class="fa-solid fa-layer-group mr-1.5"></i> Kelola Kuota & WA
            </a>
        </nav>

        <!-- USER & LOGOUT -->
        <div class="flex items-center space-x-4 order-2 md:order-3">
            <span class="hidden sm:inline text-sm font-medium">
                <i class="fa-solid fa-circle-user mr-1 text-purple-300"></i> {{ auth()->user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="bg-purple-800 hover:bg-red-600 text-white px-3.5 py-1.5 rounded-lg text-sm font-medium transition flex items-center whitespace-nowrap">
                    <i class="fa-solid fa-right-from-bracket mr-1.5"></i> Keluar
                </button>
            </form>
        </div>
    </div>
</header>