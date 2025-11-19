@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto py-6 px-4 sm:px-6">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-slate-800 mb-2">
                Edit Data Jalan
            </h1>
            <p class="text-slate-600 text-sm">
                Perbarui informasi dan koordinat jalan yang sudah ada
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <div class="flex items-center mb-1">
                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="font-medium">Terdapat kesalahan dalam pengisian form</span>
                </div>
                <ul class="list-disc list-inside ml-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Container -->
        <form method="POST" action="{{ route('admin.jalans.update', $jalan) }}" enctype="multipart/form-data"
            class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            @csrf
            @method('PUT')

            <!-- Form Sections -->
            <div class="divide-y divide-slate-100">
                <!-- Informasi Dasar -->
                <div class="p-6">
                    <h2 class="text-lg font-medium text-slate-800 mb-4 pb-2 border-b border-slate-100">
                        Informasi Dasar
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Nama Jalan <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="name" value="{{ old('name', $jalan->name) }}"
                                class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm p-3 border shadow-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Panjang (m)
                            </label>
                            <input type="text" name="panjang" id="inpPanjang"
                                value="{{ old('panjang', $jalan->panjang) }}" placeholder="otomatis jika dikosongkan" readonly
                                class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm p-3 border shadow-sm">
                            <p class="text-xs text-slate-500 mt-2">
                                Nilai akan dihitung ulang dari garis pada peta jika dibiarkan kosong.
                            </p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <label class="block text-sm font-medium text-slate-700 mb-2">
                            Alamat / Keterangan
                        </label>
                        <textarea name="alamat" rows="3"
                            class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 text-sm p-3 border shadow-sm">{{ old('alamat', $jalan->alamat) }}</textarea>
                    </div>
                </div>

                <!-- Peta dan Foto -->
                <div class="p-6">
                    <h2 class="text-lg font-medium text-slate-800 mb-4 pb-2 border-b border-slate-100">
                        Peta dan Foto
                    </h2>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                        <div class="lg:col-span-2">
                            <div class="flex justify-between items-center mb-2">
                                <label class="block text-sm font-medium text-slate-700">
                                    Peta Jalan (klik untuk menambah titik)
                                </label>
                                <div class="flex space-x-2">
                                    <button type="button" id="btnClearPoints"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg border border-slate-300 text-xs font-medium text-slate-700 bg-white hover:bg-slate-50 shadow-sm transition-colors">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                        Hapus Titik
                                    </button>
                                    <button type="button" id="btnFitBounds"
                                        class="inline-flex items-center px-3 py-1.5 rounded-lg bg-indigo-600 text-xs font-medium text-white hover:bg-indigo-700 shadow-sm transition-colors">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4">
                                            </path>
                                        </svg>
                                        Fokus Garis
                                    </button>
                                </div>
                            </div>

                            <div class="map-container rounded-xl border border-slate-300 overflow-hidden shadow-sm">
                                <div id="map" class="w-full h-80"></div>
                                <div class="map-overlay">
                                    <span class="text-slate-700">Klik peta untuk menambah titik</span>
                                </div>
                            </div>

                            <p class="text-xs text-slate-500 mt-2">
                                Klik pada peta untuk menambah titik. Minimal 2 titik untuk membentuk jalan.
                            </p>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-2">
                                    Foto Jalan
                                </label>
                                @if ($jalan->foto_jalan)
                                    <div class="mb-3 rounded-lg border border-slate-200 overflow-hidden shadow-sm">
                                        <img src="{{ Storage::url($jalan->foto_jalan) }}" alt="Foto Jalan"
                                            class="w-full h-40 object-cover">
                                    </div>
                                @endif
                                <div class="flex items-center justify-center w-full">
                                    <label for="foto_jalan"
                                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed rounded-lg border-slate-300 bg-slate-50 hover:bg-slate-100 cursor-pointer transition-colors">
                                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                            <svg class="w-8 h-8 mb-2 text-slate-500" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12">
                                                </path>
                                            </svg>
                                            <p class="text-xs text-slate-500 text-center px-2">
                                                <span class="font-medium text-indigo-600">Unggah file</span> atau seret dan
                                                lepas
                                            </p>
                                            <p class="text-xs text-slate-400 mt-1">JPG, PNG (Maks. 2MB)</p>
                                        </div>
                                        <input id="foto_jalan" name="foto_jalan" type="file" class="hidden" />
                                    </label>
                                </div>
                            </div>

                            <div class="pt-2">
                                <h3 class="text-sm font-medium text-slate-700 mb-2">Koordinat Jalan</h3>
                                <div class="border border-slate-200 rounded-lg overflow-hidden shadow-sm">
                                    <div class="bg-slate-50 px-3 py-2 border-b border-slate-200">
                                        <span class="text-xs font-medium text-slate-700">Daftar Titik Koordinat</span>
                                    </div>
                                    <div class="coord-table max-h-40 overflow-y-auto">
                                        <table class="min-w-full text-xs" id="coordsTable">
                                            <thead class="bg-slate-50">
                                                <tr>
                                                    <th class="px-3 py-2 text-left font-medium text-slate-700 w-10">#</th>
                                                    <th class="px-3 py-2 text-left font-medium text-slate-700">Latitude
                                                    </th>
                                                    <th class="px-3 py-2 text-left font-medium text-slate-700">Longitude
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-slate-100">
                                                <tr>
                                                    <td colspan="3" class="px-3 py-4 text-center text-slate-400">
                                                        Belum ada titik.
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <p class="text-xs text-slate-500 mt-2">
                                    Koordinat di tabel otomatis mengikuti titik pada peta. Anda juga dapat mengubah nilai
                                    langsung di tabel untuk menggeser posisi titik.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hidden coordinates untuk dikirim ke server -->
            <input type="hidden" name="coordinates" id="coordsJson"
                value="{{ old('coordinates', $coordsJson ?? json_encode($jalan->coordinates ?? [])) }}">

            <!-- Action Buttons -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <a href="{{ route('admin.jalans.index') }}"
                    class="inline-flex items-center px-4 py-2 rounded-lg border border-slate-300 text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 shadow-sm transition-colors">
                    Batal
                </a>
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 text-sm font-medium text-white hover:bg-indigo-700 shadow-sm transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <style>
        .map-container {
            position: relative;
        }

        .map-overlay {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1000;
            background: white;
            padding: 8px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            font-size: 12px;
        }

        .coord-table table {
            min-width: 100%;
        }

        .coord-input {
            width: 100%;
            max-width: 140px;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mapEl = document.getElementById('map');
            const $len = document.getElementById('inpPanjang');
            const $coords = document.getElementById('coordsJson');
            const btnClear = document.getElementById('btnClearPoints');
            const btnFit = document.getElementById('btnFitBounds');

            if (!mapEl || !$coords) {
                return;
            }

            const map = L.map(mapEl).setView([{{ config('leaflet.center_lat', 0.3332) }},
                {{ config('leaflet.center_lng', 109.6303) }}
            ], {{ config('leaflet.zoom', 15) }});

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            let pts = [];
            const layerGroup = L.layerGroup().addTo(map);

            function totalLength(mPoints) {
                if (!mPoints || mPoints.length < 2) {
                    return 0;
                }
                let total = 0;
                for (let i = 0; i < mPoints.length - 1; i++) {
                    total += mPoints[i].distanceTo(mPoints[i + 1]); // meter
                }
                return total;
            }

            function updateFormAndTable() {
                const lm = totalLength(pts);

                if ($len) {
                    if (!$len.value) { // kalau user tidak isi manual
                        $len.placeholder = pts.length >= 2 ? lm.toFixed(2) : 'otomatis jika dikosongkan';
                    }
                }

                if ($coords) {
                    const arr = pts.map(p => [p.lat, p.lng]);
                    $coords.value = JSON.stringify(arr);
                }

                const $tableBody = document.querySelector('#coordsTable tbody');
                if (!$tableBody) {
                    return;
                }

                if (!pts.length) {
                    $tableBody.innerHTML = `<tr>
            <td colspan="3" class="px-3 py-4 text-center text-slate-400">Belum ada titik.</td>
        </tr>`;
                    return;
                }

                $tableBody.innerHTML = pts.map((p, i) =>
                    `<tr class="hover:bg-slate-50">
            <td class="px-3 py-2 text-slate-700 text-center">${i + 1}</td>
            <td class="px-3 py-2">
                <input type="text"
                       data-idx="${i}" data-type="lat"
                       value="${p.lat.toFixed(6)}"
                       class="coord-input px-2 py-1 border border-slate-300 rounded text-xs focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            </td>
            <td class="px-3 py-2">
                <input type="text"
                       data-idx="${i}" data-type="lng"
                       value="${p.lng.toFixed(6)}"
                       class="coord-input px-2 py-1 border border-slate-300 rounded text-xs focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            </td>
        </tr>`
                ).join('');

                document.querySelectorAll('.coord-input').forEach(inp => {
                    inp.addEventListener('change', (e) => {
                        const idx = parseInt(e.target.dataset.idx);
                        const type = e.target.dataset.type;
                        const val = parseFloat(e.target.value);
                        if (!isNaN(val) && pts[idx]) {
                            if (type === 'lat') pts[idx].lat = val;
                            if (type === 'lng') pts[idx].lng = val;
                            redraw(); // refresh polyline & tabel
                        }
                    });
                });
            }

            function redraw(options = {}) {
                layerGroup.clearLayers();

                if (!pts.length) {
                    updateFormAndTable();
                    return;
                }

                const poly = L.polyline(pts, {
                    weight: 5,
                    color: '#4f46e5',
                    opacity: 0.8
                }).addTo(layerGroup);

                pts.forEach(p => {
                    L.circleMarker(p, {
                        radius: 6,
                        color: '#4f46e5',
                        fillColor: '#ffffff',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.8
                    }).addTo(layerGroup);
                });

                if (options.fit) {
                    map.fitBounds(poly.getBounds(), {
                        padding: [20, 20]
                    });
                }

                updateFormAndTable();
            }

            // Klik peta untuk tambah titik
            map.on('click', function(e) {
                pts.push(e.latlng);
                redraw();
            });

            // Tombol hapus semua titik
            if (btnClear) {
                btnClear.addEventListener('click', function() {
                    if (pts.length > 0) {
                        if (confirm('Anda yakin ingin menghapus semua titik?')) {
                            pts = [];
                            redraw();
                        }
                    }
                });
            }

            // Tombol fokus garis
            if (btnFit) {
                btnFit.addEventListener('click', function() {
                    if (!pts.length) {
                        alert('Belum ada titik yang ditambahkan.');
                        return;
                    }
                    redraw({
                        fit: true
                    });
                });
            }

            // Seed dari data existing
            try {
                const seed = JSON.parse($coords.value || '[]');
                if (Array.isArray(seed) && seed.length) {
                    pts = seed
                        .map(function(pair) {
                            if (!Array.isArray(pair) || pair.length < 2) return null;
                            const la = Number(pair[0]);
                            const lo = Number(pair[1]);
                            if (isNaN(la) || isNaN(lo)) return null;
                            return L.latLng(la, lo);
                        })
                        .filter(Boolean);

                    if (pts.length) {
                        redraw({
                            fit: true
                        });
                    } else {
                        updateFormAndTable();
                    }
                } else {
                    updateFormAndTable();
                }
            } catch (err) {
                console.error('Gagal parse coordinates JSON:', err);
                updateFormAndTable();
            }
        });
    </script>
@endpush
