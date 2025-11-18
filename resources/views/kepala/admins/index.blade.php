@extends('layouts.app')

@section('title', 'Kelola Admin')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Kelola Admin</h1>
            <p class="text-gray-600 mt-1">Kelola akun administrator sistem Aset Desa</p>
        </div>
        <a href="{{ route('kepala.admins.create') }}"
            class="flex items-center gap-2 px-5 py-3 bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white font-semibold rounded-xl shadow-lg transition-all duration-300 hover:shadow-xl">
            <i class="fas fa-user-plus"></i>
            <span>Tambah Admin</span>
        </a>
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto px-6 py-6">
        <!-- Statistik Cepat -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Total Admin</p>
                        <p class="text-2xl font-bold text-gray-900 mt-1">{{ $admins->count() }}</p>
                    </div>
                    <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-users text-emerald-600 text-xl"></i>
                    </div>
                </div>
            </div>

        </div>

        <a href="{{ route('kepala.admins.create') }}"
            class="flex items-center gap-1 px-3 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-lg transition-colors duration-200 text-sm font-medium">
            <i class="fas fa-edit text-xs"></i>
            tambah admin
        </a>
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-list"></i>
                    Daftar Administrator
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Admin
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Kontak</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role
                            </th>

                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($admins as $admin)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        @if ($admin->profile_photo)
                                            <img src="{{ asset('storage/' . $admin->profile_photo) }}"
                                                alt="Foto {{ $admin->name }}"
                                                class="w-10 h-10 rounded-xl object-cover border shadow-sm">
                                        @else
                                            <div
                                                class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white font-bold text-sm">
                                                {{ strtoupper(substr($admin->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="font-semibold text-gray-900">{{ $admin->name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $admin->email }}</div>
                                    <div class="text-xs text-gray-500">Email</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        <i class="fas fa-user-tie mr-1"></i>
                                        {{ ucfirst(str_replace('_', ' ', $admin->role)) }}
                                    </span>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('kepala.admins.edit', $admin->id) }}"
                                            class="flex items-center gap-1 px-3 py-2 bg-indigo-100 hover:bg-indigo-200 text-indigo-700 rounded-lg transition-colors duration-200 text-sm font-medium">
                                            <i class="fas fa-edit text-xs"></i>
                                            Edit
                                        </a>
                                        <form action="{{ route('kepala.admins.destroy', $admin->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus admin ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="flex items-center gap-1 px-3 py-2 bg-red-100 hover:bg-red-200 text-red-700 rounded-lg transition-colors duration-200 text-sm font-medium">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center text-gray-400">
                                        <i class="fas fa-users text-4xl mb-3"></i>
                                        <p class="text-lg font-medium">Belum ada admin</p>
                                        <p class="text-sm mt-1">Mulai dengan menambahkan admin pertama</p>
                                        <a href="{{ route('kepala.admins.create') }}"
                                            class="mt-3 px-4 py-2 bg-emerald-100 text-emerald-700 rounded-lg hover:bg-emerald-200 transition-colors text-sm font-medium">
                                            Tambah Admin
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($admins->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-700">
                            Menampilkan {{ $admins->firstItem() }} hingga {{ $admins->lastItem() }} dari
                            {{ $admins->total() }} admin
                        </div>
                        <div class="flex items-center gap-2">
                            {{ $admins->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Informasi Tambahan -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
                <h3 class="font-semibold text-gray-900 mb-3 flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-600"></i>
                    Informasi Penting
                </h3>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-green-500 text-xs"></i>
                        Pastikan admin memiliki akses yang sesuai
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-green-500 text-xs"></i>
                        Verifikasi data sebelum memberikan akses
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-check text-green-500 text-xs"></i>
                        Pantau aktivitas admin secara berkala
                    </li>
                </ul>
            </div>

            <div class="bg-gradient-to-r from-emerald-50 to-teal-50 rounded-xl p-6 border border-emerald-200">
                <h3 class="font-semibold text-gray-900 mb-3 flex items-center gap-2">
                    <i class="fas fa-shield-alt text-emerald-600"></i>
                    Keamanan Akses
                </h3>
                <ul class="text-sm text-gray-600 space-y-2">
                    <li class="flex items-center gap-2">
                        <i class="fas fa-lock text-amber-500 text-xs"></i>
                        Hanya berikan akses kepada yang berwenang
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-key text-amber-500 text-xs"></i>
                        Pastikan password selalu kuat dan aman
                    </li>
                    <li class="flex items-center gap-2">
                        <i class="fas fa-history text-amber-500 text-xs"></i>
                        Update hak akses secara berkala
                    </li>
                </ul>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .hover\:shadow-xl {
            transition: all 0.3s ease;
        }

        .hover\:shadow-xl:hover {
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        tr {
            transition: all 0.2s ease;
        }

        .rounded-xl {
            border-radius: 12px;
        }
    </style>
@endpush
