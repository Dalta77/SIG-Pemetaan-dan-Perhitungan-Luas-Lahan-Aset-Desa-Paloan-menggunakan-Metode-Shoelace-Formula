<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Masuk | SIG Aset Desa Paloan</title>

    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Arial
        }

        .no-max img,
        .no-max svg,
        .no-max canvas {
            max-width: none !important
        }
    </style>
</head>

<body class="bg-gradient-to-b from-slate-50 to-white antialiased">

    <!-- Header mini -->
    <header class="py-6">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <img src="{{ asset('images/logo_kab.png') }}" alt="Logo Kabupaten" class="mx-auto h-14 w-auto">
            <h1 class="mt-2 text-xl font-extrabold text-slate-900 tracking-tight">Sistem Informasi Geografis</h1>
            <p class="text-slate-600 text-sm">Pemetaan Aset & Pengukuran Luas Lahan Desa Paloan</p>
        </div>
    </header>

    <!-- Card dua kolom -->
    <main class="max-w-4xl mx-auto px-4 pb-12">
        <div
            class="grid grid-cols-1 md:grid-cols-2 items-stretch overflow-hidden rounded-2xl
                bg-white/90 shadow-2xl ring-1 ring-slate-200 backdrop-blur min-h-[460px]">

            <!-- Kolom kiri (form) -->
            <section class="p-6 sm:p-8 flex flex-col justify-center">
                <div class="text-center">
                    <h2 class="text-2xl font-extrabold text-slate-900">Selamat Datang Kembali</h2>
                    <p class="text-xs text-slate-500 mt-1">Masuk untuk mengelola data SIG Aset Desa</p>
                </div>

                @if (session('status'))
                    <div
                        class="mt-4 rounded-lg bg-emerald-50 text-emerald-700 text-sm px-3 py-2 ring-1 ring-emerald-200">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                    @csrf

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                        <div class="mt-1 relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M20 4H4a2 2 0 0 0-2 2v.4l10 6.25L22 6.4V6a2 2 0 0 0-2-2Zm0 5.2-8 5-8-5V18a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9.2Z" />
                                </svg>
                            </span>
                            <input id="email" name="email" type="email" required autofocus
                                autocomplete="username" value="{{ old('email') }}"
                                class="w-full rounded-lg border-slate-300 pl-10 pr-3 py-2
                            focus:border-indigo-500 focus:ring-indigo-500" />
                        </div>
                        @error('email')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between">
                            <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                    class="text-xs text-indigo-600 hover:text-indigo-700">Lupa password?</a>
                            @endif
                        </div>
                        <div class="mt-1 relative">
                            <span
                                class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M12 1a5 5 0 0 1 5 5v3h1a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2h1V6a5 5 0 0 1 5-5Zm3 8V6a3 3 0 1 0-6 0v3h6Z" />
                                </svg>
                            </span>
                            <input id="password" name="password" type="password" required
                                autocomplete="current-password"
                                class="w-full rounded-lg border-slate-300 pl-10 pr-10 py-2
                            focus:border-indigo-500 focus:ring-indigo-500" />
                        </div>
                        @error('password')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember -->
                    <label class="inline-flex items-center gap-2 text-sm text-slate-600 select-none">
                        <input id="remember_me" name="remember" type="checkbox"
                            class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Ingat saya
                    </label>

                    <button type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600
                         hover:bg-indigo-700 active:bg-indigo-800 text-white font-semibold py-2.5 shadow-sm
                         transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor"
                            aria-hidden="true">
                            <path
                                d="M10 3a1 1 0 1 1 2 0v6h6a1 1 0 1 1 0 2h-6v6a1 1 0 1 1-2 0v-6H4a1 1 0 1 1 0-2h6V3z" />
                        </svg>
                        Masuk
                    </button>

                    <p class="text-center text-sm text-slate-600">
                        Belum punya akun?
                        <a href="{{ route('register') }}"
                            class="font-semibold text-indigo-700 hover:text-indigo-800">Daftar di sini</a>
                    </p>
                </form>
            </section>

            <!-- Kolom kanan (gambar cover) -->
            <aside class="relative hidden md:block">
                <!-- Gambar full cover & simetris -->
                <img src="{{ asset('images/kantor_desa.png') }}" alt="Ilustrasi Peta"
                    class="absolute inset-0 w-full h-full object-cover">
                <!-- Overlay gradient untuk kontras -->
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-black/10 to-transparent"></div>
                <!-- Caption kecil -->
                <div class="absolute bottom-3 left-0 right-0 text-center">
                    <p class="text-[11px] text-white/90 drop-shadow">
                        Ilustrasi peta • data geografis akan ditampilkan setelah Anda masuk
                    </p>
                </div>
            </aside>

        </div>
    </main>

    <!-- Footer mini -->
    <footer class="py-8">
        <p class="text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Pemerintah Desa Paloan • SIG Aset Desa Paloan
        </p>
    </footer>

</body>

</html>
