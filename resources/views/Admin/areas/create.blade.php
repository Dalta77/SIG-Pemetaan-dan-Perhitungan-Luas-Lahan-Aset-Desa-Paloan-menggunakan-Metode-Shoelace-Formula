@extends('layouts.app')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <style>
            #map {
                height: 460px;
                border-radius: 12px;
                z-index: 1;
            }

            .leaflet-container img,
            .leaflet-container canvas {
                max-width: none !important;
            }
        </style>
    @endpush

    <div class="max-w-5xl mx-auto p-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-map-location-dot text-indigo-600"></i> Tambah Area
                </h2>
                <p class="text-slate-500 text-sm mt-1">
                    Masukkan titik koordinat lahan di peta. Sistem akan menghitung luas area secara otomatis
                    menggunakan <span class="font-semibold text-indigo-700">metode Shoelace Formula</span>.
                </p>
            </div>

            <a href="{{ route('admin.areas.index') }}"
                class="inline-flex items-center gap-2 text-sm px-3 py-2 rounded-lg border border-slate-200 hover:bg-slate-50">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-lg ring-1 ring-slate-100 overflow-hidden">
            <form id="form-area" action="{{ route('admin.areas.store') }}" method="POST" onsubmit="return handleSubmit()"
                enctype="multipart/form-data">
                @csrf

                <!-- Basic fields -->
                <div class="grid md:grid-cols-2 gap-5 px-5 pt-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Area <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nama" required value="{{ old('nama') }}"
                            class="w-full rounded-lg border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 px-3 py-2" />
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Lahan</label>
                        <input type="text" name="alamat" value="{{ old('alamat') }}"
                            class="w-full rounded-lg border-slate-300 focus:ring-indigo-500 focus:border-indigo-500 px-3 py-2" />
                    </div>
                </div>

                <!-- Coordinate editor -->
                <div class="px-5 mt-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Foto Lahan</label>
                        <input type="file" name="foto_aset" accept="storage/"
                            class="mt-1 mb-3 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        @error('foto_aset')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                        <img id="preview" class="hidden mt-3 w-40 h-28 object-cover rounded-lg border border-slate-200"
                            alt="Preview foto">
                        <p class="text-xs text-slate-500 mt-1">Maks 2MB. Format: JPG/PNG/GIF.</p>
                    </div>

                    <label class="block text-sm font-semibold text-slate-700 mb-2">Titik Koordinat (Lat,Lng)</label>
                    <div id="coordinate-fields" class="space-y-2"></div>
                     <p class="text-xs text-slate-500 mt-2">Minimal 3 titik. Urutkan titik agar hasil akurat.</p>
                    <div class="flex flex-wrap gap-2 mt-3">
                        <button type="button" id="btnAdd"
                            class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-3 py-2 rounded-lg">
                            <i class="fa-solid fa-plus"></i> Tambah Titik
                        </button>
                        <button type="button" id="btnPreview"
                            class="inline-flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white text-sm px-3 py-2 rounded-lg">
                            <i class="fa-solid fa-eye"></i> Preview Area
                        </button>
                        <button type="button" id="btnClear"
                            class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm px-3 py-2 rounded-lg">
                            <i class="fa-solid fa-eraser"></i> Hapus Semua
                        </button>
                    </div>
                </div>

                <!-- Map -->
                <div class="px-5 mt-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Klik peta untuk menambahkan titik</label>
                    <div id="map" class="w-full border border-slate-200"></div>
                </div>

                <!-- Luas hasil -->
                <div class="px-5 mt-6">
                    <div class="rounded-xl border border-slate-200 p-4">
                        <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Luas</div>
                        <div class="text-2xl font-extrabold mt-1">
                            <input id="luas_hasil" class="bg-transparent w-full" readonly>
                            <span class="text-sm text-slate-500">m²</span>
                        </div>
                    </div>
                </div>

                <!-- Hidden field -->
                <input type="hidden" name="coordinates" id="coordinates_json" value="{{ old('coordinates') }}">

                <!-- Footer -->
                <div class="px-5 pb-6 mt-6 flex items-center justify-end gap-3 border-t border-slate-100 pt-6">
                    <a href="{{ route('admin.areas.index') }}"
                        class="px-4 py-2 rounded-lg border border-slate-200 hover:bg-slate-50">Batal</a>
                    <button type="submit"
                        class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-5 py-2.5 rounded-lg shadow-sm">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const mapEl = document.getElementById('map');
            if (!mapEl) return;

            const DEFAULT_CENTER = [0.3332294, 109.6303933];
            const map = L.map(mapEl).setView(DEFAULT_CENTER, 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const polygonLayer = L.polygon([], {
                color: '#2563eb',
                weight: 2,
                fillOpacity: .3
            }).addTo(map);
            const fieldsWrap = document.getElementById('coordinate-fields');
            const hiddenJson = document.getElementById('coordinates_json');
            const luasOut = document.getElementById('luas_hasil');
            let points = [];

            function latLngsToLocalXY(latlngs) {
                const rad = Math.PI / 180,
                    R = 6371000;
                const lat0 = latlngs.reduce((s, p) => s + p[0], 0) / latlngs.length;
                const lng0 = latlngs.reduce((s, p) => s + p[1], 0) / latlngs.length;
                const cos0 = Math.cos(lat0 * rad);
                return latlngs.map(([lat, lng]) => [R * (lng - lng0) * rad * cos0, R * (lat - lat0) * rad]);
            }

            function areaShoelace(coords) {
                if (coords.length < 3) return 0;
                let s = 0;
                for (let i = 0; i < coords.length; i++) {
                    const [x1, y1] = coords[i], [x2, y2] = coords[(i + 1) % coords.length];
                    s += x1 * y2 - x2 * y1;
                }
                return Math.abs(s / 2);
            }

            function rebuildFromInputs() {
                points = [];
                fieldsWrap.querySelectorAll('.latlng-input').forEach(i => {
                    const [lat, lng] = i.value.split(',').map(Number);
                    if (!isNaN(lat) && !isNaN(lng)) points.push([lat, lng]);
                });
                hiddenJson.value = JSON.stringify(points);
            }

            function drawAndMeasure() {
                polygonLayer.setLatLngs(points);
                if (points.length >= 3) {
                    const xy = latLngsToLocalXY(points);
                    const A = areaShoelace(xy);
                    luasOut.value = A.toFixed(2);
                    map.fitBounds(polygonLayer.getBounds(), {
                        padding: [30, 30]
                    });
                } else luasOut.value = '';
            }

            function makeRow(lat = '', lng = '') {
                const row = document.createElement('div');
                row.className = "grid grid-cols-[32px_1fr_auto] gap-2 items-center";
                row.innerHTML = `
            <div class="text-xs text-slate-500 font-mono px-2 py-2 bg-slate-50 border border-slate-200 rounded count-cell"></div>
            <input type="text" class="flex-1 border-slate-300 rounded px-3 py-2 latlng-input"
                placeholder="Masukkan titik koordinat lahan" value="${lat && lng ? `${lat},${lng}` : ''}" required>
            <button type="button" class="text-red-600 hover:text-red-800 text-lg font-bold px-2 btn-del">×</button>`;
                row.querySelector('.btn-del').addEventListener('click', () => {
                    row.remove();
                    renumber();
                    rebuildFromInputs();
                    drawAndMeasure();
                });
                row.querySelector('.latlng-input').addEventListener('input', () => {
                    rebuildFromInputs();
                    drawAndMeasure();
                });
                fieldsWrap.appendChild(row);
                renumber();
            }

            function renumber() {
                [...fieldsWrap.querySelectorAll('.count-cell')].forEach((el, i) => el.textContent = String(i + 1)
                    .padStart(2, '0'));
            }

            // Tombol
            document.getElementById('btnAdd').onclick = () => makeRow();
            document.getElementById('btnPreview').onclick = () => {
                rebuildFromInputs();
                drawAndMeasure();
            };
            document.getElementById('btnClear').onclick = () => {
                fieldsWrap.innerHTML = '';
                points = [];
                hiddenJson.value = '[]';
                polygonLayer.setLatLngs([]);
                luasOut.value = '';
                map.setView(DEFAULT_CENTER, 15);
            };

            // Klik peta
            map.on('click', e => {
                makeRow(e.latlng.lat.toFixed(6), e.latlng.lng.toFixed(6));
                rebuildFromInputs();
                drawAndMeasure();
            });

            // Inisialisasi awal
            makeRow();
            rebuildFromInputs();
            drawAndMeasure();

            window.handleSubmit = () => {
                rebuildFromInputs();
                if (points.length < 3) {
                    alert('Minimal 3 titik diperlukan.');
                    return false;
                }
                return true;
            };
        });
    </script>
@endpush
