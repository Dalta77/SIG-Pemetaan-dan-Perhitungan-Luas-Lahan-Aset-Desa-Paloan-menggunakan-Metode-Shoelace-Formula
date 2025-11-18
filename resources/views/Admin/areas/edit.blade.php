@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto p-6 bg-white shadow-md rounded-lg">
        <h2 class="text-2xl font-bold mb-4">
            <i class="fa-solid fa-pen-to-square text-blue-600"></i> Edit Area {{ $area->nama }}
        </h2>

        {{-- Validasi Error --}}
        @if ($errors->any())
            <div class="mb-4 p-3 rounded border border-red-200 bg-red-50 text-red-700">
                <b><i class="fa-solid fa-circle-exclamation"></i> Periksa input:</b>
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="form-area" action="{{ route('admin.areas.update', $area) }}" method="POST" onsubmit="return handleSubmit()"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Nama Area --}}
            <label class="block text-gray-700 font-medium mb-1">
                Nama Area <span class="text-red-500">*</span>
            </label>
            <input type="text" name="nama" class="w-full border-gray-300 rounded-lg px-3 py-2"
                value="{{ old('nama', $area->nama) }}" required>

            {{-- Alamat --}}
            <label class="block text-gray-700 font-medium mb-1 mt-3">Alamat</label>
            <input type="text" name="alamat" class="w-full border-gray-300 rounded-lg px-3 py-2"
                value="{{ old('alamat', $area->alamat) }}">

            {{-- Titik Koordinat --}}
            <div class="mt-4">
                <label class="block text-gray-700 font-medium mb-2">Titik Koordinat (Lat,Lng)</label>

                <div id="coordinate-fields" class="space-y-2"></div>

                {{-- Hidden input untuk JSON koordinat (dikirim ke controller) --}}
                @php
                    // 1) Ambil koordinat dari DB -> bentuknya string JSON (hasil json_encode di controller)
                    $dbCoords = $area->coordinates;

                    // Bisa dua kemungkinan:
                    // - kalau pakai casts 'array', $area->coordinates bisa berupa array
                    // - kalau langsung simpan json_encode, bisa berupa string JSON
                    if (is_string($dbCoords)) {
                        $decoded = json_decode($dbCoords, true);
                        $initialCoords = is_array($decoded) ? $decoded : [];
                    } elseif (is_array($dbCoords)) {
                        $initialCoords = $dbCoords;
                    } else {
                        $initialCoords = [];
                    }

                    // 2) Kalau habis validasi gagal, pakai old('coordinates') (string JSON dari request)
                    if (old('coordinates')) {
                        $oldDecoded = json_decode(old('coordinates'), true);
                        if (is_array($oldDecoded)) {
                            $initialCoords = $oldDecoded;
                        }
                    }
                @endphp

                {{-- Hidden yang akan DIISI ulang oleh JS sebelum submit --}}
                <input type="hidden" name="coordinates" id="coordinates_json" value="">

                <div class="flex flex-wrap gap-3 mt-3">
                    <button type="button" id="btnAdd"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-3 py-1.5 rounded transition inline-flex items-center gap-2">
                        <i class="fa-solid fa-plus-circle"></i> Tambah Titik
                    </button>

                    <button type="button" id="btnPreview"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-3 py-1.5 rounded transition inline-flex items-center gap-2">
                        <i class="fa-solid fa-eye"></i> Preview Area
                    </button>

                    <button type="button" id="btnClear"
                        class="bg-gray-200 hover:bg-gray-300 text-sm px-3 py-1.5 rounded transition inline-flex items-center gap-2">
                        <i class="fa-solid fa-trash"></i> Hapus Semua
                    </button>
                </div>
            </div>

            {{-- Peta --}}
            <div class="mb-6 mt-4">
                <div id="map" style="height: 380px;" class="rounded-lg border"></div>
            </div>

            {{-- Luas --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-1">Luas (m²)</label>
                <input type="text" id="luas_hasil" value="{{ $area->luas }}"
                    class="w-full border-gray-300 rounded px-3 py-2 bg-gray-100" readonly>
            </div>

            {{-- Foto --}}
            <label class="block text-gray-700 font-medium mb-1">Ganti Foto (opsional)</label>
            <input type="file" name="foto_aset" accept="image/*" class="w-full border-gray-300 rounded-lg px-3 py-2">
            @if ($area->foto_aset ?? false)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $area->foto_aset) }}" class="h-20 rounded shadow">
                </div>
            @endif

            {{-- Tombol Aksi --}}
            <div class="mt-5 flex items-center gap-3">
                <button
                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2.5 rounded-lg inline-flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan
                </button>
                <a href="{{ route('admin.areas.index') }}"
                    class="px-4 py-2 rounded border hover:bg-gray-100 inline-flex items-center gap-2">
                    <i class="fa-solid fa-xmark"></i> Batal
                </a>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const DEFAULT_CENTER = [0.3332294286137364, 109.63039335458583];

        const map = L.map('map').setView(DEFAULT_CENTER, 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        let polygonLayer = L.polygon([], {
            color: 'blue'
        }).addTo(map);

        const fieldsWrap = document.getElementById('coordinate-fields');
        const btnAdd = document.getElementById('btnAdd');
        const btnPreview = document.getElementById('btnPreview');
        const btnClear = document.getElementById('btnClear');
        const hiddenJson = document.getElementById('coordinates_json');
        const luasOut = document.getElementById('luas_hasil');

        // Ambil koordinat awal dari PHP (sudah dinormalisasi di atas)
        let rawInitial = @json($initialCoords);
        let points = [];

        if (Array.isArray(rawInitial)) {
            rawInitial.forEach(p => {
                // Format 1: [lat, lng]
                if (Array.isArray(p) && p.length === 2) {
                    const lat = parseFloat(p[0]);
                    const lng = parseFloat(p[1]);
                    if (!isNaN(lat) && !isNaN(lng)) {
                        points.push([lat, lng]);
                    }
                }
                // Format 2: {lat: ..., lng: ...}
                else if (p && typeof p === 'object' && 'lat' in p && 'lng' in p) {
                    const lat = parseFloat(p.lat);
                    const lng = parseFloat(p.lng);
                    if (!isNaN(lat) && !isNaN(lng)) {
                        points.push([lat, lng]);
                    }
                }
            });
        }

        // Set hidden dengan format yang dipakai controller (JSON string array-of-[lat,lng])
        hiddenJson.value = JSON.stringify(points);

        function makeRow(lat = '', lng = '') {
            const row = document.createElement('div');
            row.className = "flex gap-2 items-center";
            row.innerHTML = `
                <input type="text" class="flex-1 border-gray-300 rounded px-3 py-2 latlng-input"
                       placeholder="Masukan koordinat titik sudut lahan"
                       value="${lat!=='' && lng!=='' ? `${lat},${lng}` : ''}" required>
                <button type="button"
                        class="text-red-600 hover:text-red-800 text-lg font-bold px-2 btn-del">
                    <i class="fa-solid fa-trash"></i>
                </button>
            `;
            row.querySelector('.btn-del').addEventListener('click', () => {
                row.remove();
                rebuildFromInputs();
                drawAndMeasure();
            });
            row.querySelector('.latlng-input').addEventListener('input', () => {
                rebuildFromInputs();
                drawAndMeasure();
            });
            fieldsWrap.appendChild(row);
        }

        function rebuildFromInputs() {
            const inputs = fieldsWrap.querySelectorAll('.latlng-input');
            const arr = [];
            inputs.forEach(i => {
                const txt = (i.value || '').trim();
                if (!txt) return;
                const [a, b] = txt.split(',');
                const lat = parseFloat(a);
                const lng = parseFloat(b);
                if (!isNaN(lat) && !isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
                    arr.push([lat, lng]);
                }
            });
            points = arr;
            hiddenJson.value = JSON.stringify(points); // ini yang dibaca controller (required|json)
        }

        function drawAndMeasure() {
            polygonLayer.setLatLngs(points.length ? points : []);
            if (points.length >= 3) {
                map.fitBounds(polygonLayer.getBounds(), {
                    padding: [20, 20]
                });

                const rad = Math.PI / 180,
                    R = 6371000;
                const lat0 = points.reduce((s, p) => s + p[0], 0) / points.length;
                const lng0 = points.reduce((s, p) => s + p[1], 0) / points.length;
                const cos0 = Math.cos(lat0 * rad);

                const xy = points.map(p => [
                    R * (p[1] - lng0) * rad * cos0,
                    R * (p[0] - lat0) * rad
                ]);
                xy.push(xy[0]);

                let sum = 0;
                for (let i = 0; i < xy.length - 1; i++) {
                    sum += xy[i][0] * xy[i + 1][1] - xy[i + 1][0] * xy[i][1];
                }
                luasOut.value = Math.abs(sum * 0.5).toFixed(2);
            } else {
                luasOut.value = '';
            }
        }

        btnAdd.addEventListener('click', () => makeRow());
        btnPreview.addEventListener('click', () => {
            rebuildFromInputs();
            drawAndMeasure();
        });
        btnClear.addEventListener('click', () => {
            if (!confirm('Hapus semua titik?')) return;
            fieldsWrap.innerHTML = '';
            points = [];
            hiddenJson.value = '[]';
            polygonLayer.setLatLngs([]);
            luasOut.value = '';
        });

        map.on('click', e => {
            makeRow(e.latlng.lat.toFixed(6), e.latlng.lng.toFixed(6));
            rebuildFromInputs();
            drawAndMeasure();
        });

        // Inisialisasi form dari data yang ada
        if (points.length) {
            points.forEach(([lat, lng]) => makeRow(lat, lng));
        } else {
            makeRow();
        }

        rebuildFromInputs();
        drawAndMeasure();

        window.handleSubmit = function() {
            rebuildFromInputs();
            if (!Array.isArray(points) || points.length < 3) {
                alert('Minimal 3 titik diperlukan untuk membuat area.');
                return false;
            }
            return true;
        }
    </script>
@endpush
