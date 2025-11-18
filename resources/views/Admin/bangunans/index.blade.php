@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto p-5">
        {{-- Header --}}
        <div class="flex items-center justify-between mb-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Daftar Bangunan</h1>
                <p class="text-sm text-slate-500">Aset bangunan yang tercatat pada sistem.</p>
            </div>
            <a href="{{ route('admin.bangunans.create') }}"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 shadow">
                <i class="fa-solid fa-plus-circle"></i> Tambah Bangunan
            </a>
        </div>

        {{-- Peta --}}
        <div id="map" class="my-5 w-full h-96 rounded-xl shadow border"></div>

        {{-- Tabel (paginate) --}}
        <div class="overflow-x-auto bg-white shadow border rounded-xl">
            <table class="w-full text-sm text-slate-700">
                <thead class="bg-slate-50 text-left">
                    <tr class="[&>th]:px-4 [&>th]:py-3 [&>th]:border-b">
                        <th style="width:70px">ID</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th style="width:110px">Foto</th>
                        <th style="min-width:210px">Koordinat</th>
                        <th class="text-center" style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($items as $b)
                        @php

                            $no = $loop->iteration + ($items->currentPage() - 1) * $items->perPage();
                            $fotoUrl = $b->foto_aset
                                ? asset('storage/' . ltrim($b->foto_aset, '/'))
                                : asset('images/default.jpg');
                        @endphp
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 border-t">{{ $no }}</td>
                            <td class="px-4 py-3 border-t font-medium">{{ $b->name }}</td>
                            <td class="px-4 py-3 border--t font-medium">{{ $b->alamat_bangunan }}</td>
                            <td class="px-4 py-3 border-t">
                                <img src="{{ $fotoUrl }}" alt="Foto {{ $b->name }}"
                                    class="w-16 h-16 object-cover rounded-md border"
                                    onerror="this.onerror=null;this.src='{{ asset('images/default.jpg') }}'">
                            </td>
                            <td class="px-4 py-3 border-t">
                                <div class="flex items-center gap-2">
                                    <span>{{ $b->latitude }}, {{ $b->longitude }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 border-t">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.bangunans.edit', $b) }}"
                                        class="px-3 py-1 rounded bg-amber-500 text-white hover:bg-amber-600 shadow"
                                        title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>

                                    <form action="{{ route('admin.bangunans.destroy', $b) }}" method="POST"
                                        onsubmit="return confirm('Hapus bangunan ini?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button class="px-3 py-1 rounded bg-rose-600 text-white hover:bg-rose-700 shadow"
                                            title="Hapus">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-5 text-center text-slate-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $items->links() }}</div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .leaflet-container img,
        .leaflet-container canvas {
            max-width: none !important;
        }

        #map {
            min-height: 380px;
        }

        .popup-card {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Inter, Arial, sans-serif;
            font-size: 13px;
            line-height: 1.4;
            color: #334155;
            max-width: 260px;
        }

        .popup-card .title {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .popup-card .addr {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .popup-card img {
            flex-shrink: 0;
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }

        .leaflet-popup-content-wrapper {
            border-radius: 12px;
            padding: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .leaflet-popup-tip {
            background: white;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const center = [0.3332294286137364, 109.63039335458583];
            const map = L.map('map').setView(center, 13);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 20,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const markersData = @json($markers); // [{name, alamat, foto, lat, lng}]
            const group = L.featureGroup();
            const esc = s => (s ?? '').toString().replace(/</g, '&lt;').replace(/>/g, '&gt;');

            (markersData || []).forEach(m => {
                if (!m || isNaN(m.lat) || isNaN(m.lng)) return;

                const foto = m.foto ? `<img src="${m.foto}" alt="foto ${esc(m.name)}">` : '';
                const html = `
                    <div class="popup-card">
                        <div class="title">${esc(m.name)}</div>
                        <div class="addr"><i class="fa-solid fa-location-dot mr-1 text-rose-500"></i>${esc(m.alamat || 'Alamat tidak tersedia')}</div>
                        ${foto}
                    </div>
                `;

                group.addLayer(
                    L.marker([m.lat, m.lng]).bindPopup(html, {
                        className: 'custom-popup'
                    })
                );
            });

            if (group.getLayers().length) {
                group.addTo(map);
                map.fitBounds(group.getBounds(), {
                    padding: [20, 20]
                });
            }
        });
    </script>
@endpush
