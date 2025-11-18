<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daftar | SIG Aset Desa Paloan</title>

    @vite('resources/css/app.css')

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, Arial;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
        }

        .no-max img,
        .no-max svg,
        .no-max canvas {
            max-width: none !important
        }

        .form-container {
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.05);
            border-radius: 16px;
        }

        .form-input {
            transition: all 0.2s ease;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 10px 12px;
            width: 100%;
            font-size: 14px;
        }

        .form-input:focus {
            outline: none;
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        .form-input.error {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #4f46e5 0%, #7c73e6 100%);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(79, 70, 229, 0.3);
        }

        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, #e2e8f0 20%, #e2e8f0 80%, transparent 100%);
            margin: 24px 0;
        }

        .illustration-overlay {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.9) 0%, rgba(99, 102, 241, 0.8) 100%);
        }
    </style>
</head>

<body class="antialiased flex flex-col min-h-screen">

    {{-- Header --}}
    <header class="py-6">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div class="flex items-center justify-center gap-4">
                <img src="{{ asset('images/logo_kab.png') }}" alt="Logo Kabupaten" class="h-16 w-auto">
                <div class="text-left">
                    <h1 class="text-xl font-bold text-slate-800">Sistem Informasi Geografis</h1>
                    <p class="text-slate-600 text-sm">Pemetaan Aset & Pengukuran Luas Lahan Desa Paloan</p>
                </div>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 flex items-center justify-center py-8">
        <div class="max-w-6xl w-full mx-auto px-4">
            <div class="form-container grid grid-cols-1 lg:grid-cols-2 bg-white overflow-hidden">

                {{-- Ilustrasi Kiri --}}
                <div class="hidden lg:block relative">
                    <div class="absolute inset-0 illustration-overlay opacity-90"></div>
                    <img src="{{ asset('images/kantor_desa.png') }}" alt="Ilustrasi Peta Desa"
                        class="w-full h-full object-cover">

                    {{-- Overlay Content --}}
                    <div class="absolute inset-0 flex flex-col justify-end p-8 text-white">
                        <div class="mb-8">
                            <h2 class="text-2xl font-bold mb-4">Bergabung dengan Sistem Kami</h2>
                            <p class="text-white/90 leading-relaxed">
                                Dapatkan akses penuh ke sistem pemetaan aset desa dan pengukuran lahan dengan akun
                                terdaftar.
                            </p>
                        </div>

                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <span class="text-sm">Akses peta digital interaktif</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <span class="text-sm">Kelola data aset desa</span>
                            </div>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20"
                                        fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <span class="text-sm">Pengukuran lahan akurat</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Form Kanan --}}
                <div class="p-8 lg:p-10">
                    <div class="max-w-md mx-auto w-full">
                        {{-- Header Form --}}
                        <div class="text-center mb-8">
                            <h2 class="text-2xl font-bold text-slate-800">Buat Akun Baru</h2>
                            <p class="text-slate-600 mt-2">Isi data di bawah ini dengan benar</p>
                        </div>

                        {{-- Status Message --}}
                        @if (session('status'))
                            <div
                                class="mb-6 p-4 rounded-lg bg-emerald-50 text-emerald-700 text-sm border border-emerald-200 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                                {{ session('status') }}
                            </div>
                        @endif

                        {{-- Form --}}
                        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data"
                            class="space-y-6" novalidate>
                            @csrf

                            {{-- Foto Profil --}}
                            <div>
                                <label for="profile_photo" class="block text-sm font-medium text-slate-700 mb-2">
                                    Foto Profil <span class="text-red-500">*</span>
                                </label>
                                <input id="profile_photo" type="file" name="profile_photo" accept="image/*" required
                                    class="form-input @error('profile_photo') error @enderror">
                                <p class="text-xs text-slate-500 mt-2">Format: JPG, PNG, atau WEBP • Disarankan rasio
                                    1:1</p>
                                @error('profile_photo')
                                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Nama Lengkap --}}
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-700 mb-2">
                                    Nama Lengkap <span class="text-red-500">*</span>
                                </label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                    autofocus autocomplete="name" class="form-input @error('name') error @enderror"
                                    placeholder="Masukkan nama lengkap">
                                @error('name')
                                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                                    Email <span class="text-red-500">*</span>
                                </label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                    required autocomplete="username"
                                    class="form-input @error('email') error @enderror" placeholder="email@contoh.com">
                                @error('email')
                                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Password --}}
                            <div>
                                <label for="password" class="block text-sm font-medium text-slate-700 mb-2">
                                    Password <span class="text-red-500">*</span>
                                </label>
                                <input id="password" type="password" name="password" required
                                    autocomplete="new-password" class="form-input @error('password') error @enderror"
                                    placeholder="Minimal 8 karakter">
                                <p class="text-xs text-slate-500 mt-2">Gunakan kombinasi huruf, angka, dan simbol untuk
                                    keamanan lebih</p>
                                @error('password')
                                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Konfirmasi Password --}}
                            <div>
                                <label for="password_confirmation"
                                    class="block text-sm font-medium text-slate-700 mb-2">
                                    Konfirmasi Password <span class="text-red-500">*</span>
                                </label>
                                <input id="password_confirmation" type="password" name="password_confirmation"
                                    required autocomplete="new-password"
                                    class="form-input @error('password_confirmation') error @enderror"
                                    placeholder="Ulangi password Anda">
                                @error('password_confirmation')
                                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Submit Button --}}
                            <button type="submit" class="btn-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                    fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                                        clip-rule="evenodd" />
                                </svg>
                                Daftar Akun
                            </button>

                            {{-- Login Link --}}
                            <div class="text-center pt-4">
                                <p class="text-sm text-slate-600">
                                    Sudah punya akun?
                                    <a href="{{ route('login') }}"
                                        class="font-semibold text-indigo-600 hover:text-indigo-700 transition-colors">
                                        Masuk di sini
                                    </a>
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    {{-- Footer --}}
    <footer class="py-6 border-t border-slate-200 bg-white/50 mt-8">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <p class="text-sm text-slate-600">
                &copy; {{ date('Y') }} Pemerintah Desa Paloan • SIG Aset Desa Paloan
            </p>
        </div>
    </footer>

</body>

</html>
