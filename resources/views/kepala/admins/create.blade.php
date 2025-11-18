@extends('layouts.app')

@section('title', 'Tambah Admin')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Tambah Admin Baru</h1>
            <p class="text-gray-600 mt-1">Buat akun administrator baru untuk sistem Aset Desa</p>
        </div>
        <a href="{{ route('kepala.admins.index') }}"
            class="flex items-center gap-2 px-4 py-2.5 text-gray-600 hover:text-gray-800 font-medium rounded-lg border border-gray-300 hover:border-gray-400 transition-all duration-200">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali ke Daftar</span>
        </a>
    </div>
@endsection

@section('content')
    <div class="max-w-md mx-auto px-4 py-6">
        <!-- Notifikasi Error -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                <div class="flex items-center gap-2 text-red-800 font-medium mb-2">
                    <i class="fas fa-exclamation-triangle"></i>
                    Terdapat kesalahan input
                </div>
                <ul class="text-sm text-red-600 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li class="flex items-center gap-2">
                            <i class="fas fa-circle text-xs"></i> {{ $error }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Card Form -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-100 overflow-hidden">
            <div class="bg-gradient-to-r from-emerald-500 to-teal-600 px-6 py-4">
                <h2 class="text-lg font-semibold text-white flex items-center gap-2">
                    <i class="fas fa-user-plus"></i>
                    Formulir Tambah Admin
                </h2>
            </div>

            <form action="{{ route('kepala.admins.store') }}" method="POST" class="p-6 space-y-6">
                @csrf

                <!-- Nama Field -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3 items-center gap-2">
                        <i class="fas fa-user text-emerald-600"></i>
                        Nama Lengkap
                    </label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent outline-none transition-all duration-200
                       @error('name') @enderror"
                        placeholder="Masukkan nama lengkap admin" required>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Email Field -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3 items-center gap-2">
                        <i class="fas fa-envelope text-emerald-600"></i>
                        Alamat Email
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent outline-none transition-all duration-200
                       @error('email') @enderror"
                        placeholder="contoh@email.com" required>
                    @error('email')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password Field -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3 items-center gap-2">
                        <i class="fas fa-lock text-emerald-600"></i>
                        Password
                    </label>
                    <input type="password" name="password" id="password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent outline-none transition-all duration-200
                       @error('password') @enderror"
                        placeholder="Minimal 8 karakter" required>
                    <div id="password-strength" class="mt-2"></div>
                    @error('password')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-2">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Konfirmasi Password Field -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3 items-center gap-2">
                        <i class="fas fa-lock text-emerald-600"></i>
                        Konfirmasi Password
                    </label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-transparent outline-none transition-all duration-200"
                        placeholder="Ketik ulang password" required>
                    <div id="password-match" class="mt-2"></div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('kepala.admins.index') }}"
                        class="flex items-center justify-center gap-2 px-6 py-3 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-all duration-200 order-2 sm:order-1">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                    <button type="submit"
                        class="flex items-center justify-center gap-2 px-6 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white rounded-lg font-medium shadow-lg hover:shadow-xl transition-all duration-200 order-1 sm:order-2">
                        <i class="fas fa-save"></i>
                        Simpan Admin
                    </button>
                </div>
            </form>
        </div>

        <!-- Informasi Tambahan -->
        <div class="mt-8 bg-blue-50 rounded-xl p-5 border border-blue-200">
            <h3 class="font-semibold text-gray-900 mb-3 flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-600"></i>
                Panduan Tambah Admin
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check text-green-500 text-xs"></i>
                        <span>Gunakan nama lengkap yang jelas</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check text-green-500 text-xs"></i>
                        <span>Email harus valid dan aktif</span>
                    </div>
                </div>
                <div class="space-y-2">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check text-green-500 text-xs"></i>
                        <span>Password minimal 8 karakter</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-check text-green-500 text-xs"></i>
                        <span>Kombinasikan huruf, angka, simbol</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        input:focus {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px -5px rgba(16, 185, 129, 0.15);
        }

        .transition-all {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .rounded-xl {
            border-radius: 12px;
        }

        /* Password strength indicator styles */
        .password-weak {
            color: #dc2626;
        }

        .password-medium {
            color: #d97706;
        }

        .password-strong {
            color: #059669;
        }

        .password-match {
            color: #059669;
        }

        .password-mismatch {
            color: #dc2626;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Password strength indicator
        document.getElementById('password').addEventListener('input', function(e) {
            const password = e.target.value;
            const indicator = document.getElementById('password-strength');

            if (password.length === 0) {
                indicator.innerHTML = '';
                return;
            }

            const strength = checkPasswordStrength(password);
            let message = '';
            let className = '';

            switch (strength) {
                case 'weak':
                    message = '<i class="fas fa-times-circle mr-2"></i>Password terlalu lemah';
                    className = 'password-weak';
                    break;
                case 'medium':
                    message = '<i class="fas fa-exclamation-triangle mr-2"></i>Password cukup kuat';
                    className = 'password-medium';
                    break;
                case 'strong':
                    message = '<i class="fas fa-check-circle mr-2"></i>Password sangat kuat';
                    className = 'password-strong';
                    break;
            }

            indicator.innerHTML = `<span class="text-sm font-medium ${className}">${message}</span>`;
        });

        // Password match checker
        document.getElementById('password_confirmation').addEventListener('input', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = e.target.value;
            const indicator = document.getElementById('password-match');

            if (confirmPassword.length === 0) {
                indicator.innerHTML = '';
                return;
            }

            if (password === confirmPassword) {
                indicator.innerHTML =
                    '<span class="text-sm font-medium password-match"><i class="fas fa-check-circle mr-2"></i>Password cocok</span>';
            } else {
                indicator.innerHTML =
                    '<span class="text-sm font-medium password-mismatch"><i class="fas fa-times-circle mr-2"></i>Password tidak cocok</span>';
            }
        });

        function checkPasswordStrength(password) {
            let strength = 0;

            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;

            if (strength < 3) return 'weak';
            if (strength < 5) return 'medium';
            return 'strong';
        }
    </script>
@endpush
