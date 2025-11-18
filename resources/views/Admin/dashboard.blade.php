@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto p-6 space-y-6">

        {{-- Flash message --}}
        @if (session('status'))
            <div class="p-3 rounded-lg border border-emerald-300 bg-emerald-50 text-emerald-700 flex items-center gap-2">
                <i class="fas fa-check-circle"></i> {{ session('status') }}
            </div>
        @endif

        {{-- Header --}}
        <div class="rounded-2xl overflow-hidden shadow bg-white">
            <div class="bg-gradient-to-r from-gray-700 to-gray-900 text-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold flex items-center gap-2">
                            <i class="fas fa-tachometer-alt"></i> Dashboard Admin
                        </h1>
                        <p class="opacity-80 text-sm">Ringkasan aset & aktivitas terbaru</p>
                    </div>
                    <div class="hidden sm:flex items-center gap-2">
                        <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs">
                            <i class="fas fa-map"></i> SIG Aset Desa
                        </span>
                    </div>
                </div>
            </div>

            {{-- Statistik --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 bg-white p-4">
                <div class="p-4 rounded-xl border border-gray-200 flex flex-col gap-1">
                    <span class="text-xs text-gray-500"><i class="fas fa-cubes mr-1 text-gray-400"></i>Total Aset</span>
                    <span class="text-2xl font-semibold">{{ $totalAssets }}</span>
                </div>
                <div class="p-4 rounded-xl border border-gray-200 flex flex-col gap-1">
                    <span class="text-xs text-gray-500"><i class="fas fa-check-circle mr-1 text-green-500"></i>Aktif</span>
                    <span class="text-2xl font-semibold text-green-600">{{ $activeAssets }}</span>
                </div>
                <div class="p-4 rounded-xl border border-gray-200 flex flex-col gap-1">
                    <span class="text-xs text-gray-500"><i class="fas fa-file-alt mr-1 text-yellow-500"></i>Draft</span>
                    <span class="text-2xl font-semibold text-yellow-600">{{ $draftAssets }}</span>
                </div>
                <div class="p-4 rounded-xl border border-gray-200 flex flex-col gap-1">
                    <span class="text-xs text-gray-500"><i class="fas fa-hourglass-half mr-1 text-blue-500"></i>Menunggu
                        Approval</span>
                    <span class="text-2xl font-semibold text-blue-600">{{ $waitingAppr }}</span>
                </div>
            </div>
        </div>

        {{-- Kategori --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Kartu: Tanah / Area --}}
            <a href="{{ route('admin.areas.index') }}"
                class="group p-6 rounded-2xl bg-white border border-gray-200 hover:border-sky-300 hover:shadow-lg transition transform hover:-translate-y-1 flex flex-col">
                {{-- Header --}}
                <div class="flex items-center gap-2 text-gray-700 text-base font-medium mb-4">
                    <i class="fas fa-draw-polygon text-sky-500 text-lg"></i>
                    Tanah / Area
                </div>
                {{-- Jumlah --}}
                <div class="text-4xl font-extrabold text-gray-900 mb-3">
                    {{ $countArea }}
                </div>
                {{-- Deskripsi --}}
                <p class="text-sm text-gray-600 leading-relaxed mb-5">
                    Kelola data bidang tanah desa dan lakukan
                    <span class="font-semibold text-sky-600">pengukuran luas lahan</span>
                     menggunakan metode shoelace formula
                </p>
                {{-- Aksi --}}
                <div class="mt-auto text-sm font-medium text-sky-600 group-hover:underline">
                    Lihat & Kelola →
                </div>
            </a>

            {{-- Kartu: Bangunan --}}
            <a href="{{ route('admin.bangunans.index') }}"
                class="group p-6 rounded-2xl bg-white border border-gray-200 hover:border-indigo-300 hover:shadow-lg transition transform hover:-translate-y-1 flex flex-col">
                <div class="flex items-center gap-2 text-gray-700 text-base font-medium mb-4">
                    <i class="fas fa-building text-indigo-500 text-lg"></i>
                    Bangunan
                </div>
                <div class="text-4xl font-extrabold text-gray-900 mb-3">
                    {{ $countBangunan }}
                </div>
                <p class="text-sm text-gray-600 leading-relaxed mb-5">
                    Kelola data bangunan desa beserta detail lokasi, kondisi, dan status penggunaannya.
                </p>
                <div class="mt-auto text-sm font-medium text-indigo-600 group-hover:underline">
                    Lihat & Kelola →
                </div>
            </a>

            {{-- Kartu: Jalan --}}
            <a href="{{ route('admin.jalans.index') }}"
                class="group p-6 rounded-2xl bg-white border border-gray-200 hover:border-emerald-300 hover:shadow-lg transition transform hover:-translate-y-1 flex flex-col">
                <div class="flex items-center gap-2 text-gray-700 text-base font-medium mb-4">
                    <i class="fas fa-road text-emerald-500 text-lg"></i>
                    Jalan
                </div>
                <div class="text-4xl font-extrabold text-gray-900 mb-3">
                    {{ $countJalan }}
                </div>
                <p class="text-sm text-gray-600 leading-relaxed mb-5">
                    Kelola data jalan desa untuk pemetaan, perencanaan, dan pemeliharaan infrastruktur.
                </p>
                <div class="mt-auto text-sm font-medium text-emerald-600 group-hover:underline">
                    Lihat & Kelola →
                </div>
            </a>
        </div>


        {{-- Aset terbaru --}}
        <div class="rounded-xl overflow-hidden border border-gray-200 bg-white">
            <div class="p-4 border-b flex items-center gap-2">
                <i class="fas fa-clock text-gray-500"></i>
                <h3 class="font-semibold">Aset Terbaru</h3>
            </div>
            <div class="p-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b">
                            <th class="py-2 pr-2">No</th>
                            <th class="py-2 pr-2">Nama</th>
                            <th class="py-2 pr-2">Kategori</th>
                            <th class="py-2 pr-2">Status</th>
                            <th class="py-2 pr-2">Dibuat</th>
                            <th class="py-2 pr-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestAssets as $a)
                            @php
                                $base = method_exists($latestAssets, 'currentPage')
                                    ? ($latestAssets->currentPage() - 1) * $latestAssets->perPage()
                                    : 0;
                                $rowNumber = $base + $loop->iteration;
                                $statusColor = match ($a->status) {
                                    'aktif' => 'bg-green-100 text-green-700 border-green-200',
                                    'draft' => 'bg-yellow-100 text-yellow-700 border-yellow-200',
                                    default => 'bg-blue-100 text-blue-700 border-blue-200',
                                };
                            @endphp
                            <tr class="border-b last:border-0">
                                <td class="py-2 pr-2">{{ $rowNumber }}</td>
                                <td class="py-2 pr-2 font-medium">{{ $a->nama }}</td>
                                <td class="py-2 pr-2 capitalize"><i
                                        class="fas fa-tag text-gray-400 mr-1"></i>{{ $a->kategori }}</td>
                                <td class="py-2 pr-2">
                                    <span
                                        class="px-2 py-0.5 text-xs rounded-full border {{ $statusColor }}">{{ ucfirst($a->status) }}</span>
                                </td>
                                <td class="py-2 pr-2 whitespace-nowrap"><i
                                        class="fas fa-calendar-alt text-gray-400 mr-1"></i>{{ $a->created_at?->format('d M Y H:i') }}
                                </td>
                                <td class="py-2 pr-2">
                                    @if ($a->kategori === 'area' && $a->area)
                                        <a href="{{ route('admin.areas.edit', $a->area) }}"
                                            class="text-sky-700 hover:underline"><i class="fas fa-edit mr-1"></i>Edit</a>
                                    @elseif($a->kategori === 'bangunan' && $a->bangunan)
                                        <a href="{{ route('admin.bangunans.edit', $a->bangunan) }}"
                                            class="text-sky-700 hover:underline"><i class="fas fa-edit mr-1"></i>Edit</a>
                                    @elseif($a->kategori === 'jalan' && $a->jalan)
                                        <a href="{{ route('admin.jalans.edit', $a->jalan) }}"
                                            class="text-sky-700 hover:underline"><i class="fas fa-edit mr-1"></i>Edit</a>
                                    @else
                                        <span class="text-gray-400">Belum ada detail</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td class="py-3 text-center text-gray-500" colspan="6">Belum ada data.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if (method_exists($latestAssets, 'links'))
                    <div class="mt-4">{{ $latestAssets->links() }}</div>
                @endif
            </div>
        </div>

    </div>
@endsection
