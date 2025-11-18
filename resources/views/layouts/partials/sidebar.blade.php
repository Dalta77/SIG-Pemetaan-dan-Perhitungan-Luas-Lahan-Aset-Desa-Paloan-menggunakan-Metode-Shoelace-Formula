@php
    $user = auth()->user();
    $avatar = $user?->profile_photo
        ? asset('storage/' . $user->profile_photo)
        : 'https://ui-avatars.com/api/?name=' . urlencode($user?->name ?? 'User') . '&background=0D8ABC&color=fff';

    $baseClass =
        $variant === 'desktop'
            ? 'fixed inset-y-0 left-0 w-80 z-30 bg-gradient-to-b from-white to-gray-50/80 backdrop-blur-xl border-r border-gray-100 shadow-lg hidden md:flex flex-col'
            : 'h-full w-80 bg-gradient-to-b from-white to-gray-50 border-r border-gray-100 flex flex-col';
@endphp

<aside class="{{ $baseClass }}">

    {{-- Search Section --}}
    <div class="px-6 py-4 border-b border-gray-100">
        <div class="relative">
            <input type="text" placeholder="Cari menu…"
                class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-white/80 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none text-sm shadow-sm transition-all duration-200">
            <i class="fa fa-search absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
        </div>
    </div>

    {{-- Navigation --}}
    <nav class="mt-2 px-3 flex-1 overflow-y-auto space-y-1 py-4">
        {{-- Peta Publik --}}
        @php
            $isActive = request()->routeIs('welcome');
        @endphp
        <a href="{{ route('welcome') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 mx-2
          {{ $isActive ? 'bg-gradient-to-r from-blue-500 to-blue-600 text-white shadow-lg shadow-blue-500/25' : 'text-gray-700 hover:bg-blue-50 hover:text-blue-700 hover:shadow-md' }}">
            <i class="fa-solid fa-map {{ $isActive ? 'text-white' : 'text-blue-600' }} text-lg w-6 text-center"></i>
            <span class="font-medium">Peta Publik</span>
            @if ($isActive)
                <div class="ml-auto w-2 h-2 bg-white rounded-full"></div>
            @endif
        </a>

        {{-- Admin Menu --}}
        @if ($user && $user->role === 'admin')
            <div class="px-4 pt-6 pb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Administrator</div>

            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl mx-2 transition-all duration-200
                {{ request()->routeIs('admin.dashboard') ? 'bg-gradient-to-r from-emerald-500 to-emerald-600 text-white shadow-lg shadow-emerald-500/25' : 'text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 hover:shadow-md' }}">
                <i
                    class="fa-solid fa-gauge-high {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-emerald-600' }} text-lg w-6 text-center"></i>
                <span>Dashboard</span>
                @if (request()->routeIs('admin.dashboard'))
                    <div class="ml-auto w-2 h-2 bg-white rounded-full"></div>
                @endif
            </a>

            {{-- Daftar Aset --}}
            <a href="{{ route('admin.assets.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl mx-2 transition-all duration-200
                {{ request()->routeIs('admin.assets.*') ? 'bg-gradient-to-r from-purple-500 to-purple-600 text-white shadow-lg shadow-purple-500/25' : 'text-gray-700 hover:bg-purple-50 hover:text-purple-700 hover:shadow-md' }}">
                <i
                    class="fa-solid fa-box-archive {{ request()->routeIs('admin.assets.*') ? 'text-white' : 'text-purple-600' }} text-lg w-6 text-center"></i>
                <span>Daftar Aset</span>
                @if (request()->routeIs('admin.assets.*'))
                    <div class="ml-auto w-2 h-2 bg-white rounded-full"></div>
                @endif
            </a>

            {{-- Asset Management Dropdown --}}
            <div x-data="{ open: {{ request()->routeIs('admin.areas.*') || request()->routeIs('admin.bangunans.*') || request()->routeIs('admin.jalans.*') ? 'true' : 'false' }} }" class="relative">
                <button @click="open = !open"
                    class="flex items-center justify-between w-full gap-3 px-4 py-3 rounded-xl mx-2 transition-all duration-200
                    {{ request()->routeIs('admin.areas.*') || request()->routeIs('admin.bangunans.*') || request()->routeIs('admin.jalans.*') ? 'bg-gradient-to-r from-orange-500 to-orange-600 text-white shadow-lg shadow-orange-500/25' : 'text-gray-700 hover:bg-orange-50 hover:text-orange-700 hover:shadow-md' }}">
                    <div class="flex items-center gap-3">
                        <i
                            class="fa-solid fa-layer-group {{ request()->routeIs('admin.areas.*') || request()->routeIs('admin.bangunans.*') || request()->routeIs('admin.jalans.*') ? 'text-white' : 'text-orange-600' }} text-lg w-6 text-center"></i>
                        <span>Kelola Aset</span>
                    </div>
                    <i class="fa-solid fa-chevron-down text-xs transition-transform duration-200"
                        :class="{ 'rotate-180': open }"></i>
                </button>

                <div x-show="open" x-transition class="mt-2 ml-8 flex flex-col space-y-2 text-sm"
                    style="display:none;">
                    <a href="{{ route('admin.areas.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-200
                        {{ request()->routeIs('admin.areas.*') ? 'bg-orange-100 text-orange-700 font-medium' : 'text-gray-600 hover:bg-orange-50 hover:text-orange-600' }}">
                        <i class="fa-solid fa-vector-square text-sm w-4 text-center"></i>
                        <span>Tanah / Area</span>
                    </a>
                    <a href="{{ route('admin.bangunans.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-200
                        {{ request()->routeIs('admin.bangunans.*') ? 'bg-orange-100 text-orange-700 font-medium' : 'text-gray-600 hover:bg-orange-50 hover:text-orange-600' }}">
                        <i class="fa-solid fa-building text-sm w-4 text-center"></i>
                        <span>Bangunan</span>
                    </a>
                    <a href="{{ route('admin.jalans.index') }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-200
                        {{ request()->routeIs('admin.jalans.*') ? 'bg-orange-100 text-orange-700 font-medium' : 'text-gray-600 hover:bg-orange-50 hover:text-orange-600' }}">
                        <i class="fa-solid fa-road text-sm w-4 text-center"></i>
                        <span>Jalan</span>
                    </a>
                </div>
            </div>
        @endif

        {{-- Kepala Desa Menu --}}
        @if ($user && $user->role === 'kepala_desa')
            <div class="px-4 pt-6 pb-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kepala Desa</div>

            <a href="{{ route('kepala.dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl mx-2 transition-all duration-200
                {{ request()->routeIs('kepala.dashboard') ? 'bg-gradient-to-r from-cyan-500 to-cyan-600 text-white shadow-lg shadow-cyan-500/25' : 'text-gray-700 hover:bg-cyan-50 hover:text-cyan-700 hover:shadow-md' }}">
                <i
                    class="fa-solid fa-house-user {{ request()->routeIs('kepala.dashboard') ? 'text-white' : 'text-cyan-600' }} text-lg w-6 text-center"></i>
                <span>Dashboard</span>
                @if (request()->routeIs('kepala.dashboard'))
                    <div class="ml-auto w-2 h-2 bg-white rounded-full"></div>
                @endif
            </a>

            <a href="{{ route('kepala.approval.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl mx-2 transition-all duration-200
                {{ request()->routeIs('kepala.approval.*') ? 'bg-gradient-to-r from-amber-500 to-amber-600 text-white shadow-lg shadow-amber-500/25' : 'text-gray-700 hover:bg-amber-50 hover:text-amber-700 hover:shadow-md' }}">
                <i
                    class="fa-solid fa-check-circle {{ request()->routeIs('kepala.approval.*') ? 'text-white' : 'text-amber-600' }} text-lg w-6 text-center"></i>
                <span>Approval Aset</span>
                @if (request()->routeIs('kepala.approval.*'))
                    <div class="ml-auto w-2 h-2 bg-white rounded-full"></div>
                @endif
            </a>

            <a href="{{ route('kepala.admins.index') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-xl mx-2 transition-all duration-200
                {{ request()->routeIs('kepala.admins.*') ? 'bg-gradient-to-r from-violet-500 to-violet-600 text-white shadow-lg shadow-violet-500/25' : 'text-gray-700 hover:bg-violet-50 hover:text-violet-700 hover:shadow-md' }}">
                <i
                    class="fa-solid fa-user-gear {{ request()->routeIs('kepala.admins.*') ? 'text-white' : 'text-violet-600' }} text-lg w-6 text-center"></i>
                <span>Kelola Admin</span>
                @if (request()->routeIs('kepala.admins.*'))
                    <div class="ml-auto w-2 h-2 bg-white rounded-full"></div>
                @endif
            </a>
        @endif
    </nav>

    {{-- User Profile Section --}}
    <div class="p-4 border-t border-gray-100 bg-white/50">
        <div x-data="{ open: false }" class="relative">
            <button @click="open=!open"
                class="w-full flex items-center gap-3 p-3 rounded-xl transition-all duration-200 hover:bg-gray-100 group">
                <img src="{{ $avatar }}"
                    class="h-12 w-12 rounded-xl object-cover shadow-sm border-2 border-white group-hover:border-blue-200 transition-all"
                    alt="avatar">
                <div class="text-left flex-1 min-w-0">
                    <div class="text-sm font-semibold text-gray-900 truncate">{{ $user?->name }}</div>
                    <div class="text-xs text-gray-500 capitalize">{{ str_replace('_', ' ', $user?->role) }}</div>
                </div>
                <i class="fa fa-chevron-down text-gray-400 group-hover:text-gray-600 transition-colors"
                    :class="{ 'rotate-180': open }"></i>
            </button>

            {{-- Dropdown Menu --}}
            <div x-cloak x-show="open" @click.outside="open=false" x-transition
                class="absolute bottom-16 left-2 right-2 bg-white rounded-xl shadow-xl border border-gray-200 overflow-hidden z-40">
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 px-4 py-3 hover:bg-gray-50 transition-colors border-b border-gray-100">
                    <i class="fa-solid fa-user-pen text-blue-600 w-5 text-center"></i>
                    <span class="text-sm font-medium">Edit Profil</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 text-left hover:bg-gray-50 transition-colors">
                        <i class="fa-solid fa-right-from-bracket text-red-600 w-5 text-center"></i>
                        <span class="text-sm font-medium">Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>

@push('styles')
    <style>
        [x-cloak] {
            display: none !important;
        }

        /* Smooth scrolling */
        nav {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        nav::-webkit-scrollbar {
            width: 4px;
        }

        nav::-webkit-scrollbar-track {
            background: transparent;
        }

        nav::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        nav::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Smooth transitions */
        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 300ms;
        }
    </style>
@endpush
