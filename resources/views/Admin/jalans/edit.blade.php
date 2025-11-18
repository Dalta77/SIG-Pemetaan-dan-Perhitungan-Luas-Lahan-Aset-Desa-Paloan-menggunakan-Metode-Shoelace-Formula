@extends('layouts.app')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <style>
            #map {
                min-height: 500px;
                border-radius: 14px;
                border: 1px solid #e5e7eb;
                box-shadow: 0 1px 6px rgba(2, 6, 23, .06);
            }

            /* Hindari img di popup ikut ter-scale Tailwind */
            .leaflet-container img,
            .leaflet-container canvas {
                max-width: none !important;
            }

            /* Vertex icon (untuk marker draggable) */
            .vtx {
                width: 14px;
                height: 14px;
                border-radius: 9999px;
                border: 2px solid #0ea5e9;
                background: #38bdf8;
                box-shadow: 0 1px 3px rgba(0, 0, 0, .25);
            }

            .tooltip-dot {
                background: rgba(255, 255, 255, .9);
                border: 1px solid #e5e7eb;
                border-radius: 6px;
                padding: 0 4px;
                font-size: 11px;
                color: #0f172a;
            }

            .coords-table td,
            .coords-table th {
                border: 1px solid #e5e7eb;
                padding: 6px 8px;
                font-size: 12px;
            }

            .coords-table th {
                background: #f8fafc;
                text-align: left;
            }
        </style>
    @endpush

    <div class="max-w-5xl mx-auto p-6 space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900">Edit Jalan</h2>
                <p class="text-slate-500 text-sm">Perbarui nama, alamat, garis, dan foto.</p>
            </div>
            <a href="{{ route('admin.jalans.index') }}"
                class="px-3 py-2 rounded-lg border border-slate-200 hover:bg-slate-50">Kembali</a>
        </div>

        @if ($errors->any())
            <div class="p-3 rounded-lg bg-rose-50 text-rose-700 ring-1 ring-rose-200">
                <b>Periksa input:</b>
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow ring-1 ring-slate-100 overflow-hidden">
            <form action="{{ route('admin.jalans.update', $jalan) }}" method="POST" enctype="multipart/form-data"
                onsubmit="return onSubmitForm()">
                @csrf @method('PUT')

                <div class="grid md:grid-cols-2 gap-5 p-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Jalan *</label>
                        <input type="text" name="name" value="{{ old('name', $jalan->name) }}" required
                            class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat</label>
                        <input type="text" name="alamat" value="{{ old('alamat', $jalan->alamat) }}"
                            class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                </div>

                <div class="px-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Gambar di Peta</label>
                    <div class="flex flex-wrap gap-2 mb-2">
                        <button type="button" id="btnUndo"
                            class="px-3 py-2 rounded bg-slate-100 hover:bg-slate-200">Undo</button>
                        <button type="button" id="btnClear"
                            class="px-3 py-2 rounded bg-slate-100 hover:bg-slate-200">Bersihkan</button>
                    </div>
                    <p class="text-xs text-slate-500">Klik peta untuk menambah titik. Klik kanan pada peta = undo. <span
                            class="font-medium">Alt+Klik</span> pada titik = hapus titik.</p>
                </div>

                <div id="map" style="height:500px; width:100%"></div>

                <div class="grid md:grid-cols-3 gap-5 p-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Panjang (m)</label>
                        <input type="number" step="0.01" name="panjang" id="inpPanjang"
                            value="{{ old('panjang', $jalan->panjang) }}"
                            class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2"
                            placeholder="otomatis jika dikosongkan">
                        <p class="text-[11px] text-slate-500 mt-1">Jika dikosongkan, akan diisi otomatis dari hasil
                            perhitungan.</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Foto Jalan</label>
                        <input type="file" name="foto_jalan" accept="image/*"
                            class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                        @if ($jalan->foto_jalan)
                            <div class="mt-2">
                                <img src="{{ Storage::url($jalan->foto_jalan) }}" alt="foto"
                                    class="h-24 w-32 object-cover rounded border">
                            </div>
                        @endif
                    </div>
                </div>

                {{-- TABEL KOORDINAT (data jalan tampil) --}}
                <div class="px-5">
                    <h3 class="text-sm font-semibold text-slate-700 mb-2">Koordinat Garis</h3>
                    <div class="overflow-x-auto rounded border">
                        <table class="min-w-full coords-table" id="coordsTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Latitude</th>
                                    <th>Longitude</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>

                <input type="hidden" name="coordinates" id="coordsJson" value='@json(old('coordinates', $jalan->coordinates ?? []))'>

                <div class="px-5 pb-6 border-t pt-5 flex justify-end gap-3">
                    <a href="{{ route('admin.jalans.index') }}"
                        class="px-4 py-2 rounded-lg border border-slate-200 hover:bg-slate-50">Batal</a>
                    <button
                        class="px-5 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-semibold shadow-sm">Update</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // --- Map base
            const DEFAULT_CENTER = [0.333229, 109.630393];
            const map = L.map('map', {
                zoomControl: true
            }).setView(DEFAULT_CENTER, 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 20,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            // --- Model data
            let pts = []; // Array<L.LatLng>
            const vtxLayer = L.layerGroup().addTo(map);
            const line = L.polyline([], {
                color: '#f97316',
                weight: 4,
                opacity: .95
            }).addTo(map);

            // DOM
            const $len = document.getElementById('inpPanjang');
            const $coords = document.getElementById('coordsJson');
            const $table = document.querySelector('#coordsTable tbody');

            // Haversine (meter)
            const R = 6371000,
                RAD = Math.PI / 180;

            function totalLength(latlngs) {
                let Lm = 0;
                for (let i = 0; i < latlngs.length - 1; i++) {
                    const a = latlngs[i],
                        b = latlngs[i + 1];
                    const dLat = (b.lat - a.lat) * RAD;
                    const dLng = (b.lng - a.lng) * RAD;
                    const s = Math.sin(dLat / 2) ** 2 + Math.cos(a.lat * RAD) * Math.cos(b.lat * RAD) * Math.sin(
                        dLng / 2) ** 2;
                    Lm += 2 * R * Math.atan2(Math.sqrt(s), Math.sqrt(1 - s));
                }
                return Lm;
            }

            // Utility: buat marker draggable dengan icon bulat
            function makeVertex(ll, idx) {
                const m = L.marker(ll, {
                    draggable: true,
                    icon: L.divIcon({
                        className: 'vtx',
                        iconSize: [14, 14]
                    })
                }).addTo(vtxLayer);

                m.bindTooltip(String(idx + 1), {
                    permanent: true,
                    direction: 'top',
                    className: 'tooltip-dot'
                });

                // Drag update
                m.on('drag', (e) => {
                    const newLL = e.target.getLatLng();
                    pts[idx] = L.latLng(newLL.lat, newLL.lng);
                    line.setLatLngs(pts);
                    updateFormAndTable();
                });

                // Alt+Click -> hapus titik
                m.on('click', (e) => {
                    if (e.originalEvent && (e.originalEvent.altKey || e.originalEvent.metaKey)) {
                        pts.splice(idx, 1);
                        redraw({
                            fit: false
                        });
                    }
                });

                return m;
            }

            // Render ulang polyline + vertex + form + tabel
            function redraw({
                fit = false
            } = {}) {
                // garis
                line.setLatLngs(pts);
                // vertex
                vtxLayer.clearLayers();
                pts.forEach((p, i) => makeVertex(p, i));
                // form + tabel
                updateFormAndTable();
                // fit
                if (fit && pts.length) {
                    try {
                        map.fitBounds(line.getBounds(), {
                            padding: [18, 18]
                        });
                    } catch (_) {}
                }
            }

            function updateFormAndTable() {
                const lm = totalLength(pts);
                $len.placeholder = pts.length >= 2 ? lm.toFixed(2) : 'otomatis jika dikosongkan';
                $coords.value = JSON.stringify(pts.map(p => [p.lat, p.lng]));

                // tabel: input editable
                $table.innerHTML = pts.map((p, i) =>
                    `<tr>
            <td class="text-slate-700">${i+1}</td>
            <td><input type="text" step="0.000001" data-idx="${i}" data-type="lat"
                value="${p.lat.toFixed(6)}" class="coord-input w-28 px-2 py-1 border rounded"></td>
            <td><input type="text" step="0.000001" data-idx="${i}" data-type="lng"
                value="${p.lng.toFixed(6)}" class="coord-input w-28 px-2 py-1 border rounded"></td>
         </tr>`
                ).join('') || `<tr><td colspan="3" class="text-slate-400">Belum ada titik.</td></tr>`;

                // tambahkan event ke input koordinat
                document.querySelectorAll('.coord-input').forEach(inp => {
                    inp.addEventListener('change', (e) => {
                        const idx = parseInt(e.target.dataset.idx);
                        const type = e.target.dataset.type;
                        const val = parseFloat(e.target.value);
                        if (!isNaN(val) && pts[idx]) {
                            if (type === "lat") pts[idx].lat = val;
                            if (type === "lng") pts[idx].lng = val;
                            redraw(); // refresh polyline + markers
                        }
                    });
                });
            }

            // Interaksi peta
            map.on('click', (e) => {
                pts.push(e.latlng);
                redraw();
            });
            map.on('contextmenu', () => {
                if (pts.length) {
                    pts.pop();
                    redraw();
                }
            });

            // Tombol
            document.getElementById('btnUndo')?.addEventListener('click', () => {
                if (pts.length) {
                    pts.pop();
                    redraw();
                }
            });
            document.getElementById('btnClear')?.addEventListener('click', () => {
                pts = [];
                redraw();
                map.setView(DEFAULT_CENTER, 16);
            });

            // Seed dari data existing
            try {
                const seed = JSON.parse($coords.value || '[]');
                if (Array.isArray(seed) && seed.length) {
                    pts = seed
                        .map(([la, lo]) => L.latLng(Number(la), Number(lo)))
                        .filter(ll => !isNaN(ll.lat) && !isNaN(ll.lng));
                    redraw({
                        fit: true
                    });
                } else {
                    updateFormAndTable();
                }
            } catch (_) {
                updateFormAndTable();
            }

            // Submit guard
            window.onSubmitForm = function() {
                if (pts.length < 2) {
                    alert('Minimal 2 titik untuk garis jalan.');
                    return false;
                }
                if (!$len.value && pts.length >= 2) {
                    $len.value = totalLength(pts).toFixed(2);
                }
                return true;
            }
        });
    </script>
@endpush
