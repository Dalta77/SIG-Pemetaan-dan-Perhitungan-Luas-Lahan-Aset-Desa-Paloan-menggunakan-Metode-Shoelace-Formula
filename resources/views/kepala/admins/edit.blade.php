@extends('layouts.app')

@section('title', 'Edit Admin')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="mx-auto h-12 w-12 bg-emerald-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-edit text-emerald-600 text-xl"></i>
                </div>
                <h2 class="mt-6 text-3xl font-bold text-gray-900">
                    Edit Admin
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Perbarui informasi akun administrator
                </p>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-xl shadow-md overflow-hidden transition-all duration-300 hover:shadow-lg">
                <div class="p-6">
                    <form action="{{ route('kepala.admins.update', $admin->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Nama Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-user text-emerald-600 mr-1"></i>Nama Lengkap
                            </label>
                            <div class="relative">
                                <input type="text" name="name" value="{{ old('name', $admin->name) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition duration-200"
                                    placeholder="Masukkan nama lengkap" required>
                            </div>
                        </div>

                        <!-- Email Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-envelope text-emerald-600 mr-1"></i>Alamat Email
                            </label>
                            <div class="relative">
                                <input type="email" name="email" value="{{ old('email', $admin->email) }}"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition duration-200"
                                    placeholder="Masukkan alamat email" required>
                            </div>
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-lock text-emerald-600 mr-1"></i>Password Baru
                            </label>
                            <div class="relative">
                                <input type="password" name="password"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 transition duration-200"
                                    placeholder="Kosongkan jika tidak ingin mengubah password">
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter dengan kombinasi huruf dan angka</p>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col sm:flex-row gap-3 pt-2">
                            <a href="{{ route('kepala.admins.index') }}"
                                class="px-5 py-3 bg-gray-100 text-gray-700 rounded-lg text-center font-medium hover:bg-gray-200 transition duration-200">
                                <i class="fas fa-arrow-left mr-2"></i>Kembali
                            </a>
                            <button type="submit"
                                class="flex-1 px-5 py-3 bg-emerald-500 text-white rounded-lg font-medium hover:bg-emerald-600 transition duration-200">
                                <i class="fas fa-save mr-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Info Box -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <div class="flex items-start">
                    <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                    <div>
                        <h3 class="font-medium text-blue-800">Tips</h3>
                        <p class="text-sm text-blue-700 mt-1">Pastikan email yang dimasukkan valid dan dapat diakses untuk
                            keperluan reset password.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
