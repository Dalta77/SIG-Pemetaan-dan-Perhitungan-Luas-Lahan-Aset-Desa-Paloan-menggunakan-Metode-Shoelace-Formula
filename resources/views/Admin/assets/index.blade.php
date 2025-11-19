@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        /* Fix agar tile Leaflet tidak terpengaruh tailwind reset */
        .leaflet-container img,
        .leaflet-container canvas {
            max-width: none !important;
        }

        body {
            background: #f9fafb;
        }

        #map {
            height: 420px;
            min-height: 420px;
            width: 100%;
            border-radius: 0.75rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
            margin-bottom: 1.5rem;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 14px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, .15);
            font-size: 0.95rem;
        }

        .leaflet-popup-content {
            margin: 1rem 1.2rem;
            line-height: 1.5;
        }

        .leaflet-popup-tip {
            background: white;
        }

        .map-chip {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            background: #eef2ff;
            color: #3730a3;
        }
    </style>
@endpush

@section('content')
    <div class="max-w-7xl mx-auto p-6">
        {{-- header --}}
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-database text-indigo-600"></i>
                    Daftar Aset
                </h2>
                <p class="text-sm text-slate-500">Rekap aset desa yang tampil di peta interaktif.</p>
            </div>
        </div>

        {{-- flash status (SweetAlert) --}}
        @if (session('status'))
            <div id="flash-status" class="hidden">{{ session('status') }}</div>
        @endif

        {{-- peta --}}
        <div id="map" style="height: 500px; width: 100%; border-radius: 12px; border: 1px solid #e5e7eb;"></div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between gap-3">
                <div class="text-slate-700 font-semibold">Tabel Aset</div>

                {{-- FORM SEARCH --}}
                <form method="GET" class="flex items-center gap-2">
                    <div class="relative">
                        <input type="text" name="q" value="{{ request('q') }}"
                            placeholder="Cari nama / kategori / alamat..."
                            class="pl-8 pr-3 py-1.5 rounded-lg border border-slate-300 text-xs focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-2 text-slate-400 text-xs">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                    </div>
                    <button type="submit"
                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-800 text-white text-xs hover:bg-slate-900">
                        Cari
                    </button>
                </form>

                {{-- DROPDOWN TAMBAH DATA --}}
                <div x-data="{ open: false }" class="relative inline-block text-left">
                    <button @click="open = !open"
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm text-xs">
                        <i class="fa-solid fa-plus"></i>
                        Tambah Data
                        <i class="fa-solid fa-caret-down ml-1"></i>
                    </button>

                    <div x-show="open" @click.outside="open = false"
                        class="absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg border border-slate-200 z-20">

                        <a href="{{ route('admin.bangunans.create') }}"
                            class="flex items-center gap-2 px-3 py-2 hover:bg-slate-100 text-sm text-slate-700">
                            <i class="fa-solid fa-building text-indigo-500"></i> Bangunan
                        </a>

                        <a href="{{ route('admin.areas.create') }}"
                            class="flex items-center gap-2 px-3 py-2 hover:bg-slate-100 text-sm text-slate-700">
                            <i class="fa-solid fa-draw-polygon text-emerald-500"></i> Area / Tanah
                        </a>

                        <a href="{{ route('admin.jalans.create') }}"
                            class="flex items-center gap-2 px-3 py-2 hover:bg-slate-100 text-sm text-slate-700">
                            <i class="fa-solid fa-road text-blue-500"></i> Jalan
                        </a>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="p-3 text-left w-16">No</th>
                            <th class="p-3 text-left">Nama</th>
                            <th class="p-3 text-left">Kategori</th>
                            <th class="p-3 text-left">Status</th>
                            <th class="p-3 text-center w-64">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($items as $a)
                            <tr class="hover:bg-slate-50/60 cursor-pointer asset-row" data-asset-id="{{ $a->id }}"
                                data-asset-kategori="{{ $a->kategori }}">
                                <td class="p-3 text-slate-700">{{ $loop->iteration }}</td>
                                <td class="p-3 font-medium text-slate-800">{{ $a->nama }}</td>
                                <td class="p-3 capitalize">
                                    @php
                                        $catIcon = match ($a->kategori) {
                                            'bangunan' => 'fa-building',
                                            'area' => 'fa-draw-polygon',
                                            'jalan' => 'fa-road',
                                            default => 'fa-box',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center gap-2">
                                        <i class="fa-solid {{ $catIcon }} text-slate-500"></i>{{ $a->kategori }}
                                    </span>
                                </td>
                                <td class="p-3">
                                    @php
                                        $badge = match ($a->status) {
                                            'draft' => 'bg-slate-100 text-slate-800 ring-1 ring-slate-200',
                                            'menunggu' => 'bg-amber-100 text-amber-800 ring-1 ring-amber-200',
                                            'aktif' => 'bg-emerald-100 text-emerald-800 ring-1 ring-emerald-200',
                                            default => 'bg-slate-100 text-slate-800 ring-1 ring-slate-200',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                                        {{ ucfirst($a->status) }}
                                    </span>
                                </td>
                                <td class="p-3">
                                    <div class="flex items-center gap-2 justify-center">
                                        @if ($a->status === 'draft')
                                            <form method="POST"
                                                action="{{ route('admin.assets.submitApproval', ['asset' => $a->getKey()]) }}"
                                                class="inline approval-form">
                                                @csrf
                                                <button type="submit"
                                                    class="btn-approval inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 shadow-sm text-xs"
                                                    data-wait-text="Menunggu…" title="Ajukan Approval">
                                                    <i class="fa-solid fa-paper-plane"></i>
                                                    <span class="btn-label">Ajukan Approval</span>
                                                </button>
                                            </form>
                                        @elseif ($a->status === 'menunggu')
                                            <span
                                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-amber-50 text-amber-700 ring-1 ring-amber-200 text-xs">
                                                <i class="fa-solid fa-hourglass-half"></i> Menunggu
                                            </span>
                                        @else
                                            <span class="text-slate-400 text-xs">—</span>
                                        @endif

                                        {{-- Tombol hapus aset --}}
                                        <form action="{{ route('admin.assets.destroy', $a) }}" method="POST"
                                            onsubmit="return confirm('Hapus aset ini beserta relasi terkait?')"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                class="inline-flex items-center justify-center px-3 py-1.5 rounded-lg bg-rose-600 text-white hover:bg-rose-700 shadow-sm text-xs"
                                                title="Hapus">
                                                <i class="fa-solid fa-trash-can"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                        @if ($items->isEmpty())
                            <tr>
                                <td colspan="5" class="p-6 text-center text-slate-500">Belum ada data aset.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3 border-t border-slate-200 bg-slate-50">
                {{ $items->links() }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const hasSearch = @json(request()->filled('q'));
            const focusedAssetId = @json($focusedAssetId ?? null);

            const center = [0.3332294286137364, 109.63039335458583];
            const map = L.map('map', {
                scrollWheelZoom: true
            }).setView(center, 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 20
            }).addTo(map);

            const points = @json($points);
            const polygons = @json($polygons);
            const polylines = @json($polylines);

            const group = L.featureGroup();
            const layerByAssetId = {}; 

            const safe = s => (s ?? '').toString().replace(/</g, '&lt;').replace(/>/g, '&gt;');

            // === Marker (Bangunan) ===
            (points || []).forEach(m => {
                if (isNaN(m.lat) || isNaN(m.lng)) return;

                let html = `
                    <div style="min-width:230px">
                        <div class="text-slate-900 font-bold text-lg flex items-center gap-2">
                            <i class="fa-solid fa-building text-indigo-600"></i> ${safe(m.name)}
                        </div>
                        <div class="mt-1">
                            <span class="map-chip">
                                <i class="fa-solid fa-city"></i> Bangunan
                            </span>
                        </div>
                        ${m.alamat ? `<div class="text-slate-600 mt-1"><i class="fa-solid fa-location-dot text-rose-500"></i> ${safe(m.alamat)}</div>` : ``}
                        ${m.foto ? `<img src="${m.foto}" class="mt-3 w-full rounded-md border">` : ``}
                    </div>`;

                const marker = L.marker([m.lat, m.lng]).bindPopup(html, {
                    maxWidth: 260
                });
                group.addLayer(marker);

                if (m.asset_id) {
                    layerByAssetId[m.asset_id] = marker;
                }
            });

            // === Polygon (Area) ===
            (polygons || []).forEach(a => {
                if (!Array.isArray(a.coords) || a.coords.length < 3) return;

                const poly = L.polygon(a.coords, {
                    color: '#10b981',
                    weight: 2,
                    fillOpacity: .22
                });

                let html = `
                    <div style="min-width:230px">
                        <div class="text-slate-900 font-bold text-lg flex items-center gap-2">
                            <i class="fa-solid fa-draw-polygon text-emerald-600"></i> ${safe(a.asset ?? 'Area')}
                        </div>
                        <div class="mt-1">
                            <span class="map-chip" style="background:#ecfdf5;color:#065f46">
                                <i class="fa-solid fa-leaf"></i> Area
                            </span>
                        </div>
                        ${a.alamat ? `<div class="mt-2 text-slate-700"><i class="fa-solid fa-location-dot text-rose-500"></i> ${safe(a.alamat)}</div>` : ``}
                        ${a.luas ? `<div class="text-slate-700"><i class="fa-solid fa-ruler-combined text-emerald-500"></i> ${Number(a.luas).toFixed(2)} m²</div>` : ``}
                        ${a.foto ? `<img src="${a.foto}" class="mt-3 w-full rounded-md border">` : ``}
                    </div>`;

                poly.bindPopup(html, {
                    maxWidth: 260
                });
                group.addLayer(poly);

                if (a.asset_id) {
                    layerByAssetId[a.asset_id] = poly;
                }
            });

            // === Polyline (Jalan) ===
            (polylines || []).forEach(j => {
                if (!Array.isArray(j.coords) || j.coords.length < 2) return;

                const line = L.polyline(j.coords, {
                    color: '#2563eb',
                    weight: 3
                });

                let html = `
                    <div style="min-width:230px">
                        <div class="text-slate-900 font-bold text-lg flex items-center gap-2">
                            <i class="fa-solid fa-road text-blue-600"></i> ${safe(j.nama ?? j.name ?? 'Jalan')}
                        </div>
                        <div class="mt-1">
                            <span class="map-chip" style="background:#eff6ff;color:#1e3a8a">
                                <i class="fa-solid fa-route"></i> Jalan
                            </span>
                        </div>
                        ${j.asset ? `<div class="mt-2 text-slate-700"><i class="fa-solid fa-database text-gray-500"></i> ${safe(j.asset)}</div>` : ``}
                        ${j.panjang ? `<div class="text-slate-700"><i class="fa-solid fa-ruler-horizontal text-blue-500"></i> ${Number(j.panjang).toFixed(2)} m</div>` : ``}
                        ${j.foto ? `<img src="${j.foto}" class="mt-3 w-full rounded-md border">` : ``}
                    </div>`;

                line.bindPopup(html, {
                    maxWidth: 260
                });
                group.addLayer(line);

                if (j.asset_id) {
                    layerByAssetId[j.asset_id] = line;
                }
            });

            if (group.getLayers().length) {
                group.addTo(map);
                map.fitBounds(group.getBounds(), {
                    padding: [20, 20]
                });
            }

            document.querySelectorAll('tr.asset-row').forEach(row => {
                row.addEventListener('click', e => {
                    // Kalau kliknya di button/form/link, jangan geser map
                    if (e.target.closest('button, form, a')) return;

                    const assetId = row.dataset.assetId;
                    if (!assetId) return;

                    const layer = layerByAssetId[assetId];
                    if (!layer) return;

                    // highlight baris terpilih
                    document.querySelectorAll('tr.asset-row').forEach(r => r.classList.remove(
                        'bg-slate-100'));
                    row.classList.add('bg-slate-100');

                    // polygon / polyline → fitBounds
                    if (typeof layer.getBounds === 'function') {
                        map.fitBounds(layer.getBounds(), {
                            padding: [30, 30]
                        });
                    }
                    // marker → setView
                    else if (typeof layer.getLatLng === 'function') {
                        map.setView(layer.getLatLng(), 18);
                    }

                    if (typeof layer.openPopup === 'function') {
                        layer.openPopup();
                    }
                });
            });

            // Handling tombol Ajukan Approval
            document.querySelectorAll('.approval-form').forEach(form => {
                form.addEventListener('submit', () => {
                    const btn = form.querySelector('.btn-approval');
                    const wait = btn?.getAttribute('data-wait-text') || 'Menunggu…';
                    const label = btn?.querySelector('.btn-label');

                    if (btn) {
                        btn.disabled = true;
                        if (label) label.textContent = wait;
                        btn.classList.remove('bg-indigo-600', 'hover:bg-indigo-700');
                        btn.classList.add('bg-indigo-400', 'cursor-not-allowed');
                    }
                });
            });

            // === Jika ada pencarian, fokus otomatis ke aset pertama di hasil ===
            if (hasSearch && focusedAssetId && layerByAssetId[focusedAssetId]) {
                const layer = layerByAssetId[focusedAssetId];

                // highlight baris di tabel
                const row = document.querySelector(`tr.asset-row[data-asset-id="${focusedAssetId}"]`);
                if (row) {
                    document.querySelectorAll('tr.asset-row').forEach(r => r.classList.remove('bg-slate-100'));
                    row.classList.add('bg-slate-100');
                }

                // atur view peta
                if (typeof layer.getBounds === 'function') {
                    map.fitBounds(layer.getBounds(), {
                        padding: [30, 30]
                    });
                } else if (typeof layer.getLatLng === 'function') {
                    map.setView(layer.getLatLng(), 18);
                }

                if (typeof layer.openPopup === 'function') {
                    layer.openPopup();
                }
            }
        });
    </script>
@endpush
