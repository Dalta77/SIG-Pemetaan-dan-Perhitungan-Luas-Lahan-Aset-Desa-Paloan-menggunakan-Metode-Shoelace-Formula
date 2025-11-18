@extends('layouts.app')

@section('header')
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Kepala Desa</h1>
        <p class="text-gray-500">Kelola persetujuan aset dan admin desa.</p>
    </div>
@endsection

@section('content')
    <div class="max-w-6xl mx-auto p-6">
        <!-- Notifikasi -->
        @if (session('status'))
            <div class="mb-6 p-4 bg-green-100 border border-green-300 text-green-800 rounded-lg flex items-center">
                <i class="fas fa-check-circle mr-3 text-green-600"></i>
                {{ session('status') }}
            </div>
        @endif

        <!-- Welcome Section -->
        <div class="mb-8 p-6 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Selamat datang, {{ auth()->user()->name }}!</h2>
                    <p class="text-gray-600 mt-1">Anda login sebagai Kepala Desa. Kelola administrasi desa dengan mudah.</p>
                </div>
                <div class="bg-white px-4 py-2 rounded-lg border border-blue-200">
                    <span class="text-sm font-medium text-blue-700">
                        {{ str_replace('_', ' ', auth()->user()->role) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Menu Utama -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Approval Aset -->
            <a href="{{ route('kepala.approval.index') }}"
                class="p-6 bg-white rounded-xl shadow-sm hover:shadow-md border border-gray-200 transition-all duration-300 group hover:border-emerald-300">
                <div class="flex items-center gap-4">
                    <div
                        class="h-14 w-14 rounded-xl bg-emerald-100 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-check-to-slot text-emerald-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h2 class="font-semibold text-gray-900 group-hover:text-emerald-700">Approval Aset</h2>
                        <p class="text-sm text-gray-500 mt-1">Tinjau & setujui/tolak pengajuan aset</p>
                    </div>
                    <i
                        class="fas fa-chevron-right text-gray-400 group-hover:text-emerald-500 transform group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>

            <!-- Kelola Admin -->
            <a href="{{ route('kepala.admins.index') }}"
                class="p-6 bg-white rounded-xl shadow-sm hover:shadow-md border border-gray-200 transition-all duration-300 group hover:border-blue-300">
                <div class="flex items-center gap-4">
                    <div
                        class="h-14 w-14 rounded-xl bg-blue-100 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-user-shield text-blue-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h2 class="font-semibold text-gray-900 group-hover:text-blue-700">Kelola Admin</h2>
                        <p class="text-sm text-gray-500 mt-1">Buat dan kelola akun admin desa</p>
                    </div>
                    <i
                        class="fas fa-chevron-right text-gray-400 group-hover:text-blue-500 transform group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>

            <!-- Logout -->
            <div class="p-6 bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="flex items-center gap-4">
                    <div class="h-14 w-14 rounded-xl bg-rose-100 flex items-center justify-center">
                        <i class="fa-solid fa-arrow-right-from-bracket text-rose-600 text-xl"></i>
                    </div>
                    <div class="flex-1">
                        <h2 class="font-semibold text-gray-900">Keluar Sesi</h2>
                        <p class="text-sm text-gray-500 mt-1">Akhiri sesi dengan aman</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            class="px-4 py-2 text-sm bg-rose-600 hover:bg-rose-700 text-white rounded-lg transition-colors">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Menu Tambahan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Peta Publik -->
            <a href="{{ route('welcome') }}"
                class="p-5 bg-white rounded-lg border border-gray-200 hover:border-emerald-300 hover:shadow-md transition-all duration-300 group">
                <div class="flex items-center gap-4">
                    <div
                        class="h-12 w-12 rounded-lg bg-emerald-100 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-map-location-dot text-emerald-600 text-lg"></i>
                    </div>
                    <div>
                        <div class="font-medium text-gray-900 group-hover:text-emerald-700">Peta Publik Aset</div>
                        <div class="text-sm text-gray-500">Lihat distribusi aset di peta</div>
                    </div>
                    <i
                        class="fas fa-arrow-right text-gray-400 group-hover:text-emerald-500 ml-auto transform group-hover:translate-x-1 transition-transform"></i>
                </div>
            </a>
        </div>

        <!-- Informasi Tambahan -->
        <div class="mt-8 p-6 bg-gray-50 rounded-xl border border-gray-200">
            <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                <i class="fas fa-info-circle text-blue-600"></i>
                Informasi Penting
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600">
                <div class="flex items-center gap-2">
                    <i class="fas fa-circle text-xs text-emerald-500"></i>
                    <span>Periksa pengajuan aset secara berkala</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-circle text-xs text-blue-500"></i>
                    <span>Kelola akses admin dengan hati-hati</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-circle text-xs text-purple-500"></i>
                    <span>Gunakan laporan untuk monitoring</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-circle text-xs text-orange-500"></i>
                    <span>Pastikan data aset selalu update</span>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .group:hover {
            transform: translateY(-2px);
            transition: all 0.3s ease;
        }

        button:hover {
            transform: translateY(-1px);
            transition: all 0.2s ease;
        }

        .shadow-sm {
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        }

        .shadow-md {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
    </style>
@endpush
