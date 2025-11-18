<header
    class="fixed top-0 inset-x-0 z-40 bg-white/90 dark:bg-gray-900/80 backdrop-blur border-b border-gray-200 dark:border-gray-800 md:pl-72 shadow-sm">
    <div class="h-16 px-4 flex items-center gap-4">
        {{-- hamburger mobile --}}
        <button @click="drawer = !drawer"
            class="md:hidden inline-flex h-10 w-10 items-center justify-center rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800">
            <i class="fa-solid fa-bars"></i>
        </button>

        {{-- logo + nama sistem --}}
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <img src="{{ asset('images/logo_kab.png') }}" alt="Logo Aset Desa" class="h-10 w-10 rounded-md shadow">
            <div class="flex flex-col">
                <span class="font-bold text-lg text-gray-900 dark:text-white">Sistem Informasi Geografis</span>
                <span class="text-xs text-gray-500">Pemetaan dan Pengukuran luas lahan aset Desa Paloan</span>
            </div>
        </a>

        {{-- spacer --}}
        <div class="flex-1"></div>

        {{-- tanggal --}}
        <div class="ml-auto text-sm font-medium text-gray-600 dark:text-gray-300">
            <i class="fa-regular fa-calendar mr-1"></i>{{ now()->format('d M Y') }}
        </div>
    </div>
</header>
