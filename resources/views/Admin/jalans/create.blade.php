@extends('layouts.app')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <style>
            #map {
                min-height: 420px;
                height: 420px;
                width: 100%;
                border-radius: 12px;
                border: 1px solid #e5e7eb
            }

            .leaflet-container img,
            .leaflet-container canvas {
                max-width: none !important
            }

            .row-pt {
                display: grid;
                grid-template-columns: 28px 1fr 1fr 34px;
                gap: .5rem;
                align-items: center
            }
        </style>
    @endpush

    <div class="max-w-5xl mx-auto p-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">Tambah Jalan</h1>
                <p class="text-slate-500 text-sm">Klik peta untuk menambah titik, atau isi koordinat manual. Minimal 2 titik.
                </p>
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

        <div class="bg-white rounded-2xl shadow ring-1 ring-slate-100">
            <form id="form-jalan" action="{{ route('admin.jalans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="grid md:grid-cols-2 gap-5 p-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Jalan <span
                                class="text-rose-500">*</span></label>
                        <input name="name" value="{{ old('name') }}" required
                            class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat</label>
                        <input name="alamat" value="{{ old('alamat') }}"
                            class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6 px-5 pb-5">
                    {{-- PETA --}}
                    <div>
                        <div class="flex items-center gap-2 mb-2">
                            <button type="button" id="btnUndo"
                                class="px-3 py-2 rounded bg-slate-100 hover:bg-slate-200">Undo</button>
                            <button type="button" id="btnClear"
                                class="px-3 py-2 rounded bg-slate-100 hover:bg-slate-200">Bersihkan</button>
                            <button type="button" id="btnLocate"
                                class="px-3 py-2 rounded bg-slate-100 hover:bg-slate-200">Lokasi Saya</button>
                        </div>
                        <div id="map" style="height: 450px; width: 100%;"></div>
                        <p class="text-xs text-slate-500 mt-2">Klik kiri = tambah titik, klik kanan = undo cepat.</p>
                    </div>

                    {{-- KOORDINAT MANUAL --}}
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-semibold text-slate-700">Koordinat (Lat, Lng)</label>
                            <div class="flex gap-2">
                                <button type="button" id="btnAddRow"
                                    class="px-3 py-2 rounded bg-slate-100 hover:bg-slate-200">Tambah Baris</button>
                                <button type="button" id="btnPaste"
                                    class="px-3 py-2 rounded bg-slate-100 hover:bg-slate-200"
                                    title="Tempel daftar: lat,lng per baris">Tempel</button>
                            </div>
                        </div>
                        <div id="rows" class="space-y-2"></div>
                        <p class="text-xs text-slate-500 mt-2">Contoh baris: <span class="font-mono">0.333229,
                                109.630393</span></p>

                        <div class="mt-4 grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Panjang (m)</label>
                                <input id="inpPanjang" name="panjang" value="{{ old('panjang') }}"
                                    placeholder="otomatis jika dikosongkan"
                                    class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-slate-700 mb-1">Foto Jalan</label>
                                <input type="file" name="foto_jalan" accept="image/*"
                                    class="w-full rounded-lg border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 px-3 py-2">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Hidden untuk dikirim ke DB --}}
                <input type="hidden" id="coordsJson" name="coordinates" value="{{ old('coordinates') }}">

                <div class="px-5 py-5 border-t flex justify-end gap-3">
                    <a href="{{ route('admin.jalans.index') }}"
                        class="px-4 py-2 rounded-lg border border-slate-200 hover:bg-slate-50">Batal</a>
                    <button
                        class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold shadow-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (function() {
            const DEFAULT_CENTER = [0.333229, 109.630393];

            // PETA
            const map = L.map('map', {
                scrollWheelZoom: true
            }).setView(DEFAULT_CENTER, 16);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 20
            }).addTo(map);
            const line = L.polyline([], {
                color: '#f97316',
                weight: 4
            }).addTo(map);

            // STATE
            let pts = []; // array of L.LatLng
            const rows = document.getElementById('rows');
            const coordsJson = document.getElementById('coordsJson');
            const inpPanjang = document.getElementById('inpPanjang');

            // ===== Helpers =====
            const toLatLng = (lat, lng) => L.latLng(Number(lat), Number(lng));

            function haversineLength(latlngs) {
                const R = 6371000,
                    rad = Math.PI / 180;
                let L = 0;
                for (let i = 0; i < latlngs.length - 1; i++) {
                    const a = latlngs[i],
                        b = latlngs[i + 1];
                    const dLat = (b.lat - a.lat) * rad,
                        dLng = (b.lng - a.lng) * rad;
                    const s = Math.sin(dLat / 2) ** 2 + Math.cos(a.lat * rad) * Math.cos(b.lat * rad) * Math.sin(dLng /
                        2) ** 2;
                    L += 2 * R * Math.atan2(Math.sqrt(s), Math.sqrt(1 - s));
                }
                return L;
            }

            function renumber() {
                [...rows.querySelectorAll('.num')].forEach((el, i) => el.textContent = String(i + 1).padStart(2, '0'));
            }

            function syncHidden() {
                coordsJson.value = JSON.stringify(pts.map(p => [+p.lat.toFixed(6), +p.lng.toFixed(6)]));
            }

            function redraw() {
                line.setLatLngs(pts);
                if (pts.length) map.fitBounds(line.getBounds(), {
                    padding: [18, 18]
                });
                if (!inpPanjang.value) { // hanya isi placeholder (auto) kalau admin tidak override
                    if (pts.length >= 2) inpPanjang.placeholder = haversineLength(pts).toFixed(2);
                    else inpPanjang.placeholder = 'otomatis jika dikosongkan';
                }
                syncHidden();
            }

            // ===== Baris koordinat (manual) =====
            function addRow(lat = '', lng = '') {
                const row = document.createElement('div');
                row.className = 'row-pt';
                row.innerHTML = `
                    <div class="num text-xs text-slate-500 font-mono px-2 py-2 bg-slate-50 border border-slate-200 rounded"></div>
                    <input type="text" inputmode="decimal" class="lat border rounded px-3 py-2 border-slate-300" placeholder="lat" value="${lat}">
                    <input type="text" inputmode="decimal" class="lng border rounded px-3 py-2 border-slate-300" placeholder="lng" value="${lng}">
                    <button type="button" class="del text-rose-600 hover:text-rose-800 text-lg font-bold">×</button>
                `;
                const latIn = row.querySelector('.lat'),
                    lngIn = row.querySelector('.lng');

                function onChange() {
                    // rebuild pts from all inputs
                    const arr = [];
                    rows.querySelectorAll('.row-pt').forEach(r => {
                        const la = parseFloat(r.querySelector('.lat').value);
                        const ln = parseFloat(r.querySelector('.lng').value);
                        if (!Number.isNaN(la) && !Number.isNaN(ln) && la >= -90 && la <= 90 && ln >= -180 &&
                            ln <= 180) {
                            arr.push(toLatLng(la, ln));
                        }
                    });
                    pts = arr;
                    redraw();
                }
                latIn.addEventListener('input', onChange);
                lngIn.addEventListener('input', onChange);

                row.querySelector('.del').addEventListener('click', () => {
                    row.remove();
                    renumber();
                    onChange();
                });

                rows.appendChild(row);
                renumber();
            }

            // ===== Interaksi peta <-> form =====
            map.on('click', e => {
                pts.push(e.latlng);
                addRow(e.latlng.lat.toFixed(6), e.latlng.lng.toFixed(6));
                redraw();
            });
            map.on('contextmenu', () => { // undo cepat
                if (pts.length) {
                    pts.pop();
                    rows.lastElementChild?.remove();
                    renumber();
                    redraw();
                }
            });

            document.getElementById('btnUndo').addEventListener('click', () => {
                if (pts.length) {
                    pts.pop();
                    rows.lastElementChild?.remove();
                    renumber();
                    redraw();
                }
            });
            document.getElementById('btnClear').addEventListener('click', () => {
                pts = [];
                rows.innerHTML = '';
                renumber();
                syncHidden();
                map.setView(DEFAULT_CENTER, 16);
                inpPanjang.placeholder = 'otomatis jika dikosongkan';
            });
            document.getElementById('btnLocate').addEventListener('click', () => {
                if (!navigator.geolocation) return alert('Geolokasi tidak didukung.');
                navigator.geolocation.getCurrentPosition(({
                    coords: {
                        latitude,
                        longitude
                    }
                }) => {
                    L.circleMarker([latitude, longitude], {
                            radius: 7,
                            color: '#0ea5e9',
                            fillColor: '#38bdf8',
                            fillOpacity: .9
                        })
                        .addTo(map).bindPopup('<b>Lokasi Anda</b>').openPopup();
                    map.setView([latitude, longitude], 17);
                }, () => alert('Tidak bisa mendapatkan lokasi.'));
            });

            document.getElementById('btnAddRow').addEventListener('click', () => addRow());
            document.getElementById('btnPaste').addEventListener('click', async () => {
                // tempel daftar baris "lat,lng" dari clipboard
                try {
                    const text = await navigator.clipboard.readText();
                    if (!text) return;
                    text.split(/\r?\n/).map(s => s.trim()).filter(Boolean).forEach(line => {
                        const [a, b] = line.split(/[,\s]+/);
                        const la = parseFloat(a),
                            ln = parseFloat(b);
                        if (!Number.isNaN(la) && !Number.isNaN(ln)) addRow(la, ln);
                    });
                    // trigger rebuild
                    const ev = new Event('input');
                    rows.querySelector('.lat')?.dispatchEvent(ev);
                } catch {
                    alert('Clipboard tidak bisa diakses. Tempel manual saja.');
                }
            });

            // Seed dari old('coordinates')
            try {
                const seed = JSON.parse(coordsJson.value || '[]');
                if (Array.isArray(seed) && seed.length) {
                    seed.forEach(([la, ln]) => {
                        pts.push(toLatLng(la, ln));
                        addRow(la, ln);
                    });
                    redraw();
                } else {
                    addRow(); // baris awal kosong
                }
            } catch {
                addRow();
            }

            // Validasi submit
            document.getElementById('form-jalan').addEventListener('submit', (ev) => {
                if (pts.length < 2) {
                    ev.preventDefault();
                    alert('Minimal 2 titik untuk garis jalan.');
                }
            });
        })();
    </script>
@endpush
