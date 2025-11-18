<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">

<head>
    <meta charset="utf-8">
    <title>SIG Aset Desa Paloan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Alpine & Font Awesome --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/logo_kab.png') }}">
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
</head>

<body class="h-full bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100" x-data="{ drawer: false }">

    @stack('styles')
    {{-- Sidebar desktop (fixed kiri) --}}
    @auth
        @include('layouts.partials.sidebar-desktop')
    @endauth

    {{-- Topbar (fixed atas) --}}
    @include('layouts.partials.topbar')

    {{-- Drawer mobile --}}
    <div class="md:hidden">
        {{-- overlay --}}
        <div x-show="drawer" x-cloak @click="drawer=false" class="fixed inset-0 bg-black/40 z-40"></div>

        {{-- panel --}}
        <div x-show="drawer" x-cloak x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="-translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-x-0 opacity-100"
            x-transition:leave-end="-translate-x-full opacity-0" class="fixed inset-y-0 left-0 w-72 z-50">
            @include('layouts.partials.sidebar-mobile')
        </div>
    </div>

    {{-- MAIN --}}
    <main class="pt-16 md:pl-72"> {{-- pt-16 = tinggi topbar; md:pl-72 = lebar sidebar --}}
        <div class="p-4">
            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </main>
    @stack('scripts')
</body>

</html>
