@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        #map {
            min-height: 420px;
            height: 420px;
            width: 100%;
            border-radius: 0.75rem;
            /* 12px */
            border: 1px solid #e5e7eb;
        }

        .leaflet-container img,
        .leaflet-container canvas {
            max-width: none !important;
        }

        .row-pt {
            display: grid;
            grid-template-columns: 32px 1fr 1fr 36px;
            gap: 0.5rem;
            align-items: center;
        }
    </style>
@endpush

@section('content')
    <div class="max-w-5xl mx-auto px-4 py-6 space-y-6">
        {{-- Header --}}
        <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-400 mb-1">
                    Manajemen Aset &middot; Jalan
                </p>
                <h1 class="text-2xl md:text-3xl font-semibold text-slate-900">
                    Tambah Jalan
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Klik peta untuk menambah titik atau isi koordinat secara manual. Minimal dua titik untuk membentuk garis
                    jalan.
                </p>
            </div>
            <a href="{{ route('admin.jalans.index') }}"
                class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 hover:bg-slate-50">
                <span class="text-lg leading-none">&larr;</span>
                <span>Kembali ke Daftar Jalan</span>
            </a>
        </div>

        {{-- Alert error --}}
        @if ($errors->any())
            <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                <div class="flex items-start gap-2">
                    <div class="mt-0.5 h-2 w-2 rounded-full bg-rose-500"></div>
                    <div>
                        <p class="font-semibold mb-1">Periksa kembali isian Anda:</p>
                        <ul class="list-disc space-y-0.5 pl-5">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- Kartu utama --}}
        <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
            <form id="form-jalan" action="{{ route('admin.jalans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Bagian data umum --}}
                <div class="border-b border-slate-100 bg-slate-50/70 px-5 py-4">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wide text-slate-500 mb-1">
                                Nama Jalan <span class="text-rose-500">*</span>
                            </label>
                            <input name="name" value="{{ old('name') }}" required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
                                placeholder="Contoh: Jalan Utama Desa Paloan">
                        </div>
                        <div>
                            <label class="block text-xs font-medium uppercase tracking-wide text-slate-500 mb-1">
                                Alamat / Keterangan
                            </label>
                            <input name="alamat" value="{{ old('alamat') }}"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
                                placeholder="Opsional, contoh: Arah Balai Desa, dekat SD, dan sebagainya">
                        </div>
                    </div>
                </div>

                {{-- Peta & koordinat --}}
                <div class="grid gap-6 px-5 py-5 md:grid-cols-2">
                    {{-- Kolom kiri: Peta --}}
                    <div class="flex flex-col gap-3">
                        <div class="flex items-center justify-between">
                            <h2 class="text-sm font-semibold text-slate-800">
                                Peta Jalan
                            </h2>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" id="btnUndo"
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                    Undo Titik
                                </button>
                                <button type="button" id="btnClear"
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                    Bersihkan
                                </button>
                                <button type="button" id="btnLocate"
                                    class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                    Lokasi Saya
                                </button>
                            </div>
                        </div>

                        <div id="map" class="w-full"></div>

                        <p class="text-xs text-slate-500">
                            <span class="font-medium">Tips:</span>
                            Klik kiri pada peta untuk menambah titik. Klik kanan pada peta untuk undo cepat titik terakhir.
                        </p>
                    </div>

                    {{-- Kolom kanan: Koordinat manual & info tambahan --}}
                    <div class="flex flex-col gap-4">
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <h2 class="text-sm font-semibold text-slate-800">
                                    Koordinat (Lat, Lng)
                                </h2>
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" id="btnAddRow"
                                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
                                        Tambah Baris
                                    </button>
                                    <button type="button" id="btnPaste"
                                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                        title="Tempel daftar: lat,lng per baris">
                                        Tempel dari Clipboard
                                    </button>
                                </div>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50/40 p-2 max-h-64 overflow-y-auto">
                                <div id="rows" class="space-y-2"></div>
                            </div>

                            <p class="mt-2 text-xs text-slate-500">
                                Contoh baris:
                                <span class="font-mono bg-slate-100 px-1.5 py-0.5 rounded">
                                    0.333229, 109.630393
                                </span>
                            </p>
                        </div>

                        <div class="grid gap-4 md:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Panjang (meter)
                                </label>
                                <input id="inpPanjang" name="panjang" readonly value="{{ old('panjang') }}"
                                    placeholder="otomatis dari peta"
                                    class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                                <p class="mt-1 text-[11px] text-slate-400">
                                    Nilai panjang dihitung otomatis dari garis pada peta jika koordinat sudah terisi.
                                </p>
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-500">
                                    Foto Jalan
                                </label>
                                <input type="file" name="foto_jalan" accept="image/*"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                                <p class="mt-1 text-[11px] text-slate-400">
                                    Opsional. Format JPG/PNG, ukuran maksimal 2 MB.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Hidden untuk dikirim ke DB --}}
                <input type="hidden" id="coordsJson" name="coordinates" value="{{ old('coordinates') }}">

                {{-- Footer aksi --}}
                <div class="flex items-center justify-between gap-3 border-t border-slate-100 bg-slate-50/70 px-5 py-4">
                    <p class="text-xs text-slate-400">
                        Pastikan titik pada peta atau koordinat manual sudah sesuai dengan kondisi di lapangan.
                    </p>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.jalans.index') }}"
                            class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            Batal
                        </a>
                        <button
                            class="inline-flex items-center rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1">
                            Simpan Jalan
                        </button>
                    </div>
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
                    const s = Math.sin(dLat / 2) ** 2 +
                        Math.cos(a.lat * rad) * Math.cos(b.lat * rad) * Math.sin(dLng / 2) ** 2;
                    L += 2 * R * Math.atan2(Math.sqrt(s), Math.sqrt(1 - s));
                }
                return L;
            }

            function renumber() {
                [...rows.querySelectorAll('.num')].forEach((el, i) => {
                    el.textContent = String(i + 1).padStart(2, '0');
                });
            }

            function syncHidden() {
                coordsJson.value = JSON.stringify(
                    pts.map(p => [+p.lat.toFixed(6), +p.lng.toFixed(6)])
                );
            }

            function redraw() {
                line.setLatLngs(pts);

                if (pts.length) {
                    map.fitBounds(line.getBounds(), {
                        padding: [18, 18]
                    });
                }

                if (!inpPanjang.value) { // hanya isi placeholder (auto) kalau admin tidak override
                    if (pts.length >= 2) {
                        inpPanjang.placeholder = haversineLength(pts).toFixed(2);
                    } else {
                        inpPanjang.placeholder = 'otomatis dari peta';
                    }
                }

                syncHidden();
            }

            // ===== Baris koordinat (manual) =====
            function addRow(lat = '', lng = '') {
                const row = document.createElement('div');
                row.className = 'row-pt';

                row.innerHTML = `
                    <div class="num text-[11px] text-slate-500 font-mono px-2 py-2 bg-slate-50 border border-slate-200 rounded-lg text-center"></div>
                    <input type="text" inputmode="decimal"
                           class="lat w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
                           placeholder="Latitude"
                           value="${lat}">
                    <input type="text" inputmode="decimal"
                           class="lng w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
                           placeholder="Longitude"
                           value="${lng}">
                    <button type="button"
                            class="del inline-flex items-center justify-center rounded-lg bg-rose-50 px-2 py-1 text-sm font-semibold text-rose-600 hover:bg-rose-100"
                            title="Hapus baris">
                        &times;
                    </button>
                `;

                const latIn = row.querySelector('.lat');
                const lngIn = row.querySelector('.lng');

                function onChange() {
                    const arr = [];
                    rows.querySelectorAll('.row-pt').forEach(r => {
                        const la = parseFloat(r.querySelector('.lat').value);
                        const ln = parseFloat(r.querySelector('.lng').value);
                        if (
                            !Number.isNaN(la) &&
                            !Number.isNaN(ln) &&
                            la >= -90 &&
                            la <= 90 &&
                            ln >= -180 &&
                            ln <= 180
                        ) {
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
                inpPanjang.placeholder = 'otomatis dari peta';
            });

            document.getElementById('btnLocate').addEventListener('click', () => {
                if (!navigator.geolocation) {
                    return alert('Geolokasi tidak didukung di perangkat ini.');
                }
                navigator.geolocation.getCurrentPosition(
                    ({
                        coords: {
                            latitude,
                            longitude
                        }
                    }) => {
                        L.circleMarker([latitude, longitude], {
                                radius: 7,
                                color: '#0ea5e9',
                                fillColor: '#38bdf8',
                                fillOpacity: 0.9
                            })
                            .addTo(map)
                            .bindPopup('<b>Lokasi Anda</b>')
                            .openPopup();
                        map.setView([latitude, longitude], 17);
                    },
                    () => alert('Tidak dapat memperoleh lokasi. Coba aktifkan GPS.')
                );
            });

            document.getElementById('btnAddRow').addEventListener('click', () => addRow());

            document.getElementById('btnPaste').addEventListener('click', async () => {
                try {
                    const text = await navigator.clipboard.readText();
                    if (!text) return;

                    text.split(/\r?\n/)
                        .map(s => s.trim())
                        .filter(Boolean)
                        .forEach(line => {
                            const [a, b] = line.split(/[,\s]+/);
                            const la = parseFloat(a);
                            const ln = parseFloat(b);
                            if (!Number.isNaN(la) && !Number.isNaN(ln)) {
                                addRow(la, ln);
                            }
                        });

                    const ev = new Event('input');
                    rows.querySelector('.lat')?.dispatchEvent(ev);
                } catch {
                    alert('Clipboard tidak bisa diakses. Silakan tempel manual.');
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
                    alert('Minimal dua titik diperlukan untuk membentuk garis jalan.');
                }
            });
        })();
    </script>
@endpush
