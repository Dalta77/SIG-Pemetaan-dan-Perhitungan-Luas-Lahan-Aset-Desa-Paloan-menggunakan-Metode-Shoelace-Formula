@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto p-6">
        {{-- Notifikasi --}}
        @if (session('status'))
            <div
                class="mb-4 p-3 bg-emerald-100 border border-emerald-300 text-emerald-800 rounded-lg shadow-md flex items-center gap-2">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        {{-- Header --}}
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-3">
            <div>
                <h1 class="text-3xl font-bold text-slate-800">Daftar Area</h1>
                <p class="text-sm text-slate-500 mt-1">Polygon lahan aset desa yang tercatat.</p>
            </div>
            <a href="{{ route('admin.areas.create') }}"
                class="inline-flex items-center gap-2 px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-medium rounded-full shadow-md hover:shadow-lg transform transition-all duration-200 hover:scale-105">
                <i class="fa-solid fa-plus-circle text-lg"></i>
                <span>Tambah Area</span>
            </a>
        </div>

        {{-- Peta --}}
        <div id="map" class="mb-8 w-full h-[420px] rounded-2xl border shadow-lg"></div>

        {{-- Tabel --}}
        <div class="overflow-hidden bg-white shadow-lg border rounded-2xl">
            <table class="w-full text-sm text-slate-700">
                <thead class="bg-slate-100">
                    <tr class="[&>th]:px-5 [&>th]:py-3 [&>th]:border-b text-left text-slate-600 font-semibold">
                        <th style="width:70px">No</th>
                        <th>Nama Area</th>
                        <th>Alamat</th>
                        <th style="width:120px">Luas (m²)</th>
                        <th style="width:120px">Foto</th>
                        <th class="text-center" style="width:140px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $a)
                        @php
                            $no = $loop->iteration + ($items->currentPage() - 1) * $items->perPage();
                            $fotoUrl = $a->foto_aset
                                ? asset('storage/' . ltrim($a->foto_aset, '/'))
                                : asset('images/default.jpg');
                        @endphp
                        <tr data-id="{{ $a->id }}"
                            class="{{ $loop->even ? 'bg-slate-50' : 'bg-white' }} hover:bg-slate-100 transition-colors cursor-pointer">
                            <td class="px-5 py-3 border-t">{{ $no }}</td>
                            <td class="px-5 py-3 border-t font-medium text-slate-800">{{ $a->nama }}</td>
                            <td class="px-5 py-3 border-t">{{ $a->alamat ?? '-' }}</td>
                            <td class="px-5 py-3 border-t text-emerald-700 font-semibold">
                                {{ number_format($a->luas ?? 0, 2) }}</td>
                            <td class="px-5 py-3 border-t">
                                <img src="{{ $fotoUrl }}" alt="Foto {{ $a->nama }}"
                                    class="w-16 h-16 object-cover rounded-lg border shadow-sm"
                                    onerror="this.onerror=null;this.src='{{ asset('images/default.jpg') }}'">
                            </td>
                            <td class="px-5 py-3 border-t">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('admin.areas.edit', $a) }}"
                                        class="p-2 rounded-full bg-amber-500 text-white hover:bg-amber-600 shadow-sm transition"
                                        title="Edit">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>
                                    <form action="{{ route('admin.areas.destroy', $a) }}" method="POST"
                                        onsubmit="return confirm('apakah anda yakin Hapus area ini?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button
                                            class="p-2 rounded-full bg-rose-600 text-white hover:bg-rose-700 shadow-sm transition"
                                            title="Hapus">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-6 text-center text-slate-500">Belum ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">{{ $items->links() }}</div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .popup-card {
            font: 13px/1.5 'Inter', system-ui, sans-serif;
            max-width: 260px;
            border-radius: 12px;
            overflow: hidden;
        }

        .popup-card-header {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
            font-size: 14px;
        }

        .popup-card .meta {
            color: #475569;
            margin-bottom: 6px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .popup-card .area {
            font-weight: 600;
            color: #059669;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
        }

        .popup-card img {
            display: block;
            width: 100%;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            margin-bottom: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .08);
        }

        .popup-card .no-foto {
            padding: 12px;
            background: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
            margin-bottom: 8px;
        }

        .popup-card .no-foto i {
            margin-right: 4px;
        }

        .popup-card-footer {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
        }

        .popup-card-footer a {
            font-size: 12px;
            padding: 5px 10px;
            border-radius: 6px;
            color: #fff;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .2);
            transition: all .2s;
        }

        .popup-card-footer a:hover {
            transform: scale(1.05);
        }

        .popup-card-footer .btn-detail {
            background: #3b82f6;
        }

        .popup-card-footer .btn-detail:hover {
            background: #2563eb;
        }

        .popup-card-footer .btn-edit {
            background: #f59e0b;
        }

        .popup-card-footer .btn-edit:hover {
            background: #d97706;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // --- Map base ---
            const center = [0.3332294286137364, 109.63039335458583];
            const map = L.map('map').setView(center, 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 20,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // --- Data dari server ---
            const polys = @json($polygons ?? []); // [{id, nama, alamat, luas, foto, coords:[[lat,lng],...]}]

            // --- Kumpulan layer & indeks id -> polygon ---
            const group = L.featureGroup();
            const mapLayers = {}; // { id: L.Polygon }

            const esc = (s) => (s ?? '').toString().replace(/</g, '&lt;').replace(/>/g, '&gt;');

            // Style dasar & highlight
            const baseStyle = {
                color: '#059669',
                weight: 3,
                fillOpacity: .25
            };
            const hiStyle = {
                color: '#22c55e',
                weight: 4,
                fillOpacity: .35
            };

            // --- Render polygon ---
            (polys || []).forEach(p => {
                const pts = Array.isArray(p.coords) ? p.coords : [];
                if (pts.length < 3) return;

                // pastikan [lat, lng] adalah angka
                const latlngs = pts
                    .map(([lat, lng]) => [Number(lat), Number(lng)])
                    .filter(([lat, lng]) => !Number.isNaN(lat) && !Number.isNaN(lng));

                if (latlngs.length < 3) return;

                const polygon = L.polygon(latlngs, baseStyle);

                const foto = p.foto ?
                    `<img src="${p.foto}" alt="foto ${esc(p.nama)}"
       style="max-width:200px; max-height:140px; object-fit:cover; border-radius:8px; border:1px solid #e2e8f0; margin-bottom:6px;">` :
                    `<div class="no-foto"><i class="fa-solid fa-image"></i> Tidak ada foto</div>`;


                const html = `
      <div class="popup-card">
        <div class="popup-card-header">
          <i class="fa-solid fa-vector-square text-emerald-600"></i> ${esc(p.nama || 'Area')}
        </div>
        <div class="meta">
          <i class="fa-solid fa-location-dot text-rose-600"></i> ${esc(p.alamat || '-')}
        </div>
        <div class="area">
          <i class="fa-solid fa-ruler-combined text-sky-600"></i> Luas: ${Number(p.luas||0).toFixed(2)} m²
        </div>
        ${foto}
      </div>
    `;
                polygon.bindPopup(html);

                group.addLayer(polygon);
                if (p.id != null) mapLayers[String(p.id)] = polygon;

                // simpan style awal untuk reset
                polygon._baseStyle = {
                    ...baseStyle
                };
            });

            if (group.getLayers().length) {
                group.addTo(map);
                map.fitBounds(group.getBounds(), {
                    padding: [20, 20]
                });
            }

            // --- Helper highlight/reset untuk polygon ---
            function highlight(layer) {
                if (!layer) return;
                layer.setStyle(hiStyle);
                try {
                    layer.bringToFront();
                } catch (_) {}
            }

            function resetHighlight(layer) {
                if (!layer) return;
                layer.setStyle(layer._baseStyle || baseStyle);
            }

            // --- Klik baris tabel -> fokus ke polygon & buka popup ---
            document.querySelectorAll('tbody tr[data-id]').forEach(row => {
                row.style.cursor = 'pointer';

                row.addEventListener('click', () => {
                    const id = row.dataset.id;
                    const layer = mapLayers[id];
                    if (!layer) return;
                    map.fitBounds(layer.getBounds(), {
                        padding: [20, 20]
                    });
                    layer.openPopup();
                    // highlight sementara
                    highlight(layer);
                    setTimeout(() => resetHighlight(layer), 1200);
                });

                // hover baris -> highlight polygon
                row.addEventListener('mouseenter', () => {
                    const layer = mapLayers[row.dataset.id];
                    highlight(layer);
                });
                row.addEventListener('mouseleave', () => {
                    const layer = mapLayers[row.dataset.id];
                    resetHighlight(layer);
                });
            });
        });
    </script>
@endpush
