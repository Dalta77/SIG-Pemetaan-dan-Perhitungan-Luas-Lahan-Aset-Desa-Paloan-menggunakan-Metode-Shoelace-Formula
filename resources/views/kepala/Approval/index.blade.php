@extends('layouts.app')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Approval Aset</h1>
            <p class="text-gray-600 mt-1">Tinjau pengajuan dari Admin lalu setujui atau tolak.</p>
        </div>
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <i class="fas fa-history"></i>
            <span>Terakhir diperbarui:
                {{ \Carbon\Carbon::now()->setTimezone('Asia/Pontianak')->translatedFormat('d F Y H:i') }} WIB</span>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-6">
        {{-- Toast Notification --}}
        <div id="toast" class="fixed top-4 right-4 z-50 hidden">
            <div
                class="bg-white rounded-lg shadow-lg border border-gray-200 p-4 max-w-sm transform transition-all duration-300 translate-x-full">
                <div class="flex items-center gap-3">
                    <div id="toastIcon" class="flex-shrink-0"></div>
                    <div class="flex-1">
                        <h4 id="toastTitle" class="font-semibold text-gray-900"></h4>
                        <p id="toastMessage" class="text-sm text-gray-600 mt-1"></p>
                    </div>
                    <button onclick="hideToast()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Statistik Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div
                class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                <div class="absolute top-0 left-0 w-full h-1 bg-orange-500"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Menunggu</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $pendingCount ?? 0 }}</p>
                    </div>
                    <div
                        class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-clock text-orange-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                <div class="absolute top-0 left-0 w-full h-1 bg-green-500"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Disetujui</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $approvedCount ?? 0 }}</p>
                    </div>
                    <div
                        class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-check-circle text-green-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div
                class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 relative overflow-hidden group hover:shadow-md transition-all duration-300">
                <div class="absolute top-0 left-0 w-full h-1 bg-red-500"></div>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm font-medium">Ditolak</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $rejectedCount ?? 0 }}</p>
                    </div>
                    <div
                        class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                        <i class="fas fa-times-circle text-red-600 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tab Navigation --}}
        <div x-data="{ tab: 'menunggu' }" class="mb-8">
            <div class="flex flex-wrap gap-2 mb-6 bg-white rounded-xl shadow-sm border border-gray-200 p-2">
                <button @click="tab='menunggu'"
                    :class="tab === 'menunggu' ? 'bg-orange-100 text-orange-700 border-orange-300 shadow-sm' :
                        'text-gray-600 hover:bg-gray-50 border-transparent'"
                    class="px-4 py-2.5 rounded-lg border font-medium transition-all duration-200 flex items-center gap-2">
                    <i class="fas fa-clock"></i>
                    <span>Menunggu</span>
                    @if (($pendingCount ?? 0) > 0)
                        <span
                            class="bg-orange-500 text-white text-xs px-2 py-1 rounded-full min-w-6 h-6 flex items-center justify-center">{{ $pendingCount }}</span>
                    @endif
                </button>

                <button @click="tab='disetujui'"
                    :class="tab === 'disetujui' ? 'bg-green-100 text-green-700 border-green-300 shadow-sm' :
                        'text-gray-600 hover:bg-gray-50 border-transparent'"
                    class="px-4 py-2.5 rounded-lg border font-medium transition-all duration-200 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    <span>Disetujui</span>
                    @if (($approvedCount ?? 0) > 0)
                        <span
                            class="bg-green-500 text-white text-xs px-2 py-1 rounded-full min-w-6 h-6 flex items-center justify-center">{{ $approvedCount }}</span>
                    @endif
                </button>

                <button @click="tab='ditolak'"
                    :class="tab === 'ditolak' ? 'bg-red-100 text-red-700 border-red-300 shadow-sm' :
                        'text-gray-600 hover:bg-gray-50 border-transparent'"
                    class="px-4 py-2.5 rounded-lg border font-medium transition-all duration-200 flex items-center gap-2">
                    <i class="fas fa-times-circle"></i>
                    <span>Ditolak</span>
                    @if (($rejectedCount ?? 0) > 0)
                        <span
                            class="bg-red-500 text-white text-xs px-2 py-1 rounded-full min-w-6 h-6 flex items-center justify-center">{{ $rejectedCount }}</span>
                    @endif
                </button>
            </div>

            @php
                $listMenunggu = $menunggu ?? collect();
                $listSetuju = $disetujui ?? collect();
                $listTolak = $ditolak ?? collect();
            @endphp

            {{-- Tab: Menunggu --}}
            <div x-show="tab==='menunggu'" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform translate-y-4"
                x-transition:enter-end="opacity-100 transform translate-y-0">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                <i class="fas fa-list text-orange-600"></i>
                                Daftar Pengajuan Menunggu Approval
                            </h3>
                            <span class="text-sm text-gray-500">{{ $listMenunggu->count() }} pengajuan</span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-image mr-1"></i>
                                        Foto
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-cube mr-1"></i>
                                        Aset
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-map-marker-alt mr-1"></i>
                                        Alamat
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-tag mr-1"></i>
                                        Kategori
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-user mr-1"></i>
                                        Diajukan Oleh
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-calendar mr-1"></i>
                                        Tanggal
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-cog mr-1"></i>
                                        Aksi
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($listMenunggu as $ap)
                                    @php
                                        $asset = $ap->asset;

                                        // default
                                        $fotoAset = null;
                                        $alamatAset = null;

                                        if ($asset) {
                                            switch ($asset->kategori) {
                                                case 'bangunan':
                                                    $fotoAset =
                                                        optional($asset->bangunan)->foto_bangunan ??
                                                        (optional($asset->bangunan)->foto_aset ?? null);

                                                    $alamatAset =
                                                        optional($asset->bangunan)->alamat_bangunan ??
                                                        (optional($asset->bangunan)->alamat ?? null);
                                                    break;

                                                case 'area':
                                                case 'tanah':
                                                    $fotoAset =
                                                        optional($asset->area)->foto_area ??
                                                        (optional($asset->area)->foto_aset ?? null);

                                                    $alamatAset = optional($asset->area)->alamat ?? null;
                                                    break;

                                                case 'jalan':
                                                    $fotoAset =
                                                        optional($asset->jalan)->foto_jalan ??
                                                        (optional($asset->jalan)->foto_aset ?? null);

                                                    $alamatAset = optional($asset->jalan)->alamat ?? null;
                                                    break;

                                                default:
                                                    $fotoAset = $asset->foto ?? null;
                                                    $alamatAset = $asset->alamat ?? null;
                                                    break;
                                            }
                                        }
                                    @endphp

                                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                                        {{-- FOTO --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($fotoAset)
                                                <div class="relative group">
                                                    <img src="{{ \Storage::url($fotoAset) }}"
                                                        alt="Foto {{ $asset->nama ?? 'Aset' }}"
                                                        class="w-16 h-16 rounded-lg object-cover border border-gray-200 shadow-sm transition-all duration-300 group-hover:shadow-md">
                                                    <div
                                                        class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 rounded-lg transition-all duration-300 flex items-center justify-center">
                                                        <i
                                                            class="fas fa-search-plus text-white opacity-0 group-hover:opacity-100 transition-opacity duration-300"></i>
                                                    </div>
                                                </div>
                                            @else
                                                <div
                                                    class="w-16 h-16 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center">
                                                    <i class="fas fa-image text-gray-400 text-xl"></i>
                                                </div>
                                            @endif
                                        </td>

                                        {{-- NAMA ASET --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-semibold text-gray-900">{{ $asset->nama ?? 'N/A' }}</div>
                                            <div class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                                <i class="fas fa-hashtag text-gray-400"></i>
                                                ID: {{ $ap->id }}
                                            </div>
                                        </td>

                                        {{-- ALAMAT --}}
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900 flex items-start gap-2">
                                                <i class="fas fa-map-marker-alt text-gray-400 mt-0.5 flex-shrink-0"></i>
                                                <span>{{ $alamatAset ?? '-' }}</span>
                                            </div>
                                        </td>

                                        {{-- KATEGORI --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                                <i class="fas fa-tag mr-1"></i>
                                                {{ $asset->kategori ?? '-' }}
                                            </span>
                                        </td>

                                        {{-- DIAJUKAN OLEH --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center gap-2">
                                                {{-- Foto User Compact --}}
                                                <div class="flex-shrink-0">
                                                    @php
                                                        $user = $ap->submittedBy;
                                                        $userName = $user->name ?? 'Admin';

                                                        // kolom foto di User: profile_photo
                                                        $userPhoto = $user->profile_photo ?? null;
                                                        $userPhotoUrl = null;

                                                        if ($userPhoto) {
                                                            // kalau sudah URL penuh (misal dari sosmed)
                                                            if (
                                                                \Illuminate\Support\Str::startsWith($userPhoto, [
                                                                    'http://',
                                                                    'https://',
                                                                ])
                                                            ) {
                                                                $userPhotoUrl = $userPhoto;
                                                            } else {
                                                                // asumsi disimpan sebagai path di disk "public", misal: "profile-photos/xxx.jpg"
                                                                $userPhotoUrl = \Illuminate\Support\Facades\Storage::url(
                                                                    $userPhoto,
                                                                );
                                                                // kalau di DB kamu ternyata sudah "storage/profile-photos/...", ganti jadi:
                                                                // $userPhotoUrl = asset($userPhoto);
                                                            }
                                                        }
                                                    @endphp

                                                    @if ($userPhotoUrl)
                                                        <img src="{{ $userPhotoUrl }}" alt="Foto {{ $userName }}"
                                                            class="w-8 h-8 rounded-full object-cover border border-gray-200">
                                                    @else
                                                        <div
                                                            class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                                            <i class="fas fa-user text-white text-xs"></i>
                                                        </div>
                                                    @endif
                                                </div>

                                                {{-- Info User Compact --}}
                                                <div class="min-w-0">
                                                    <div class="text-sm font-medium text-gray-900 truncate"
                                                        title="{{ $userName }}">
                                                        {{ $userName }}
                                                    </div>
                                                    <div class="text-xs text-gray-500 truncate"
                                                        title="{{ $user->email ?? '-' }}">
                                                        {{ $user->email ?? '-' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- TANGGAL --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ $ap->created_at->setTimezone('Asia/Pontianak')->translatedFormat('d F Y') }}
                                            </div>
                                            <div class="text-xs text-gray-500 flex items-center gap-1 mt-1">
                                                <i class="fas fa-clock text-gray-400"></i>
                                                {{ $ap->created_at->setTimezone('Asia/Pontianak')->format('H:i') }} WIB
                                            </div>
                                        </td>

                                        {{-- AKSI (Setujui / Tolak) --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex flex-col gap-2 min-w-[120px]">
                                                {{-- APPROVE --}}
                                                <form action="{{ route('kepala.approval.approve', $ap) }}" method="POST"
                                                    onsubmit="return confirmApprove('{{ addslashes($asset->nama ?? 'N/A') }}')">
                                                    @csrf
                                                    <button type="submit"
                                                        class="w-full bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 flex items-center justify-center gap-2 shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                                                        <i class="fas fa-check-circle text-xs"></i>
                                                        <span>Setujui</span>
                                                    </button>
                                                </form>

                                                {{-- TOLAK --}}
                                                <button type="button"
                                                    onclick="openRejectModal(
                                                        {{ $ap->id }},
                                                        '{{ addslashes($asset->nama ?? 'N/A') }}',
                                                        '{{ route('kepala.approval.reject', $ap) }}'
                                                    )"
                                                    class="w-full bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 flex items-center justify-center gap-2 shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                                                    <i class="fas fa-times-circle text-xs"></i>
                                                    <span>Tolak</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center text-gray-400 py-8">
                                                <i class="fas fa-inbox text-5xl mb-4"></i>
                                                <p class="text-lg font-medium text-gray-500">Tidak ada pengajuan menunggu
                                                </p>
                                                <p class="text-sm text-gray-400 mt-1">Semua pengajuan telah diproses</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Tab: Disetujui --}}
            <div x-show="tab==='disetujui'" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform translate-y-4"
                x-transition:enter-end="opacity-100 transform translate-y-0">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                <i class="fas fa-check-circle text-green-600"></i>
                                Aset yang Telah Disetujui
                            </h3>
                            <span class="text-sm text-gray-500">{{ $listSetuju->count() }} aset</span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-cube mr-1"></i>
                                        Aset
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-tag mr-1"></i>
                                        Kategori
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-calendar-check mr-1"></i>
                                        Disetujui Pada
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-user-shield mr-1"></i>
                                        Oleh
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($listSetuju as $ap)
                                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-semibold text-gray-900 flex items-center gap-2">
                                                <i class="fas fa-cube text-green-600"></i>
                                                {{ $ap->asset->nama ?? 'N/A' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                                <i class="fas fa-tag mr-1"></i>
                                                {{ $ap->asset->kategori ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ $ap->updated_at->setTimezone('Asia/Pontianak')->translatedFormat('d F Y') }}
                                            </div>
                                            <div class="text-xs text-gray-500 flex items-center gap-1 mt-1">
                                                <i class="fas fa-clock text-gray-400"></i>
                                                {{ $ap->updated_at->setTimezone('Asia/Pontianak')->format('H:i') }} WIB
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 flex items-center gap-2">
                                                <i class="fas fa-user-shield text-blue-600"></i>
                                                {{ $ap->approvedBy->name ?? 'Kepala Desa' }}
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center text-gray-400 py-8">
                                                <i class="fas fa-check-circle text-5xl mb-4"></i>
                                                <p class="text-lg font-medium text-gray-500">Belum ada aset yang disetujui
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Tab: Ditolak --}}
            <div x-show="tab==='ditolak'" x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform translate-y-4"
                x-transition:enter-end="opacity-100 transform translate-y-0">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                                <i class="fas fa-times-circle text-red-600"></i>
                                Aset yang Ditolak
                            </h3>
                            <span class="text-sm text-gray-500">{{ $listTolak->count() }} aset</span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-cube mr-1"></i>
                                        Aset
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-tag mr-1"></i>
                                        Kategori
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-calendar-times mr-1"></i>
                                        Ditolak Pada
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-user-shield mr-1"></i>
                                        Oleh
                                    </th>
                                    <th
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <i class="fas fa-sticky-note mr-1"></i>
                                        Catatan
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($listTolak as $ap)
                                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-semibold text-gray-900 flex items-center gap-2">
                                                <i class="fas fa-cube text-red-600"></i>
                                                {{ $ap->asset->nama ?? 'N/A' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200">
                                                <i class="fas fa-tag mr-1"></i>
                                                {{ $ap->asset->kategori ?? '-' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                {{ $ap->updated_at->setTimezone('Asia/Pontianak')->translatedFormat('d F Y') }}
                                            </div>
                                            <div class="text-xs text-gray-500 flex items-center gap-1 mt-1">
                                                <i class="fas fa-clock text-gray-400"></i>
                                                {{ $ap->updated_at->setTimezone('Asia/Pontianak')->format('H:i') }} WIB
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900 flex items-center gap-2">
                                                <i class="fas fa-user-shield text-blue-600"></i>
                                                {{ $ap->approvedBy->name ?? 'Kepala Desa' }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if (!empty($ap->notes))
                                                <div
                                                    class="text-sm text-gray-700 bg-red-50 border border-red-200 rounded-lg p-3">
                                                    <div class="flex items-start gap-2">
                                                        <i
                                                            class="fas fa-comment-alt text-red-500 mt-0.5 flex-shrink-0"></i>
                                                        <span class="italic">{{ $ap->notes }}</span>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-sm text-gray-400 italic flex items-center gap-2">
                                                    <i class="fas fa-minus-circle"></i>
                                                    Tidak ada catatan
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center text-gray-400 py-8">
                                                <i class="fas fa-times-circle text-5xl mb-4"></i>
                                                <p class="text-lg font-medium text-gray-500">Tidak ada aset yang ditolak
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal untuk Tolak Aset --}}
    <div id="rejectModal"
        class="fixed inset-0 bg-black bg-opacity-50 items-center justify-center z-50 hidden transition-all duration-300">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 transform transition-all duration-300 scale-95 opacity-0"
            id="rejectModalContent">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                    Tolak Pengajuan Aset
                </h3>
                <p class="text-sm text-gray-600 mt-1" id="rejectAssetName"></p>
            </div>
            <form id="rejectForm" method="POST">
                @csrf
                <div class="p-6">
                    <p class="text-gray-600 mb-4">Berikan alasan penolakan (opsional):</p>
                    <textarea name="notes" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200 resize-none"
                        placeholder="Masukkan alasan penolakan..." maxlength="500"></textarea>
                    <p class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                        <i class="fas fa-info-circle"></i>
                        Maksimal 500 karakter
                    </p>
                </div>
                <div class="p-6 border-t border-gray-200 flex justify-end gap-3">
                    <button type="button" onclick="closeRejectModal()"
                        class="px-4 py-2 text-gray-600 hover:text-gray-800 font-medium transition-colors duration-200 flex items-center gap-2">
                        <i class="fas fa-times"></i>
                        Batal
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-all duration-200 flex items-center gap-2 shadow-sm hover:shadow-md">
                        <i class="fas fa-ban"></i>
                        Tolak Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        tr {
            transition: all 0.2s ease;
        }

        .toast-show {
            animation: slideInRight 0.3s ease-out forwards;
        }

        .toast-hide {
            animation: slideOutRight 0.3s ease-in forwards;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }

            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        .fa-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }

        .overflow-x-auto::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 3px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .overflow-x-auto::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        function showToast(type, title, message, duration = 4000) {
            const toast = document.getElementById('toast');
            const toastIcon = document.getElementById('toastIcon');
            const toastTitle = document.getElementById('toastTitle');
            const toastMessage = document.getElementById('toastMessage');

            let iconClass, borderColor;
            switch (type) {
                case 'success':
                    iconClass = 'fas fa-check-circle text-green-500 text-xl';
                    borderColor = 'border-l-green-500';
                    break;
                case 'error':
                    iconClass = 'fas fa-times-circle text-red-500 text-xl';
                    borderColor = 'border-l-red-500';
                    break;
                case 'warning':
                    iconClass = 'fas fa-exclamation-triangle text-yellow-500 text-xl';
                    borderColor = 'border-l-yellow-500';
                    break;
                default:
                    iconClass = 'fas fa-info-circle text-blue-500 text-xl';
                    borderColor = 'border-l-blue-500';
            }

            toastIcon.className = iconClass;
            toastTitle.textContent = title;
            toastMessage.textContent = message;

            const toastContent = toast.querySelector('.bg-white');
            toastContent.classList.add('border-l-4', borderColor);

            toast.classList.remove('hidden');
            setTimeout(() => {
                toast.classList.add('toast-show');
            }, 10);

            if (duration > 0) {
                setTimeout(() => {
                    hideToast();
                }, duration);
            }
        }

        function hideToast() {
            const toast = document.getElementById('toast');
            toast.classList.add('toast-hide');
            setTimeout(() => {
                toast.classList.remove('toast-show', 'toast-hide');
                toast.classList.add('hidden');
                const toastContent = toast.querySelector('.bg-white');
                toastContent.classList.remove('border-l-4', 'border-l-green-500', 'border-l-red-500',
                    'border-l-yellow-500', 'border-l-blue-500');
            }, 300);
        }

        function confirmApprove(assetName) {
            return confirm(`Setujui pengajuan aset "${assetName}"?`);
        }

        function openRejectModal(approvalId, assetName, rejectUrl) {
            const form = document.getElementById('rejectForm');
            form.action = rejectUrl;

            document.getElementById('rejectAssetName').textContent = `Aset: ${assetName}`;

            const modal = document.getElementById('rejectModal');
            const modalContent = document.getElementById('rejectModalContent');

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeRejectModal() {
            const modal = document.getElementById('rejectModal');
            const modalContent = document.getElementById('rejectModalContent');

            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');

                const form = document.getElementById('rejectForm');
                form.reset();
            }, 300);
        }

        document.addEventListener('DOMContentLoaded', function() {
            const rejectForm = document.getElementById('rejectForm');
            if (rejectForm) {
                rejectForm.addEventListener('submit', function(e) {
                    const assetNameText = document.getElementById('rejectAssetName')?.textContent || '';
                    const assetName = assetNameText.replace('Aset: ', '');

                    if (!confirm(`Tolak pengajuan aset "${assetName}"?`)) {
                        e.preventDefault();
                    }
                });
            }

            @if (session('status'))
                showToast('success', 'Berhasil!', '{{ session('status') }}');
            @endif

            @if (session('error'))
                showToast('error', 'Gagal!', '{{ session('error') }}');
            @endif

            document.getElementById('toast').addEventListener('click', function(e) {
                if (e.target.id === 'toast' || e.target.closest('button')) {
                    hideToast();
                }
            });

            document.getElementById('rejectModal').addEventListener('click', function(e) {
                if (e.target.id === 'rejectModal') {
                    closeRejectModal();
                }
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeRejectModal();
                }
            });
        });
    </script>
@endpush
