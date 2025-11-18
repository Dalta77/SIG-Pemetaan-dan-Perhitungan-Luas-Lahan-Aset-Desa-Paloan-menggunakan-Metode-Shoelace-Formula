@extends('layouts.app')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .leaflet-container img,
        .leaflet-container canvas {
            max-width: none !important;
        }

        /* Loading indicator untuk geolocation */
        .location-loading {
            display: none;
            color: #3b82f6;
        }

        .location-loading.active {
            display: inline-block;
        }
    </style>
@endpush

@section('content')
    <div class="max-w-6xl mx-auto p-6">
        <!-- Header -->
        <div class="mb-6 flex items-start gap-3">
            <div class="h-10 w-10 rounded-xl bg-blue-600 text-white grid place-items-center shadow">
                <i class="fas fa-building"></i>
            </div>
            <div>
                <h2 class="text-2xl font-bold text-slate-800 leading-tight">Tambah Bangunan</h2>
                <p class="text-sm text-slate-500">Klik peta atau seret marker untuk memilih koordinat.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                <div class="font-semibold mb-1">Periksa kembali input:</div>
                <ul class="list-disc ml-5 space-y-1">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow border border-slate-200">
            <form method="POST" action="{{ route('admin.bangunans.store') }}" enctype="multipart/form-data" class="p-6">
                @csrf

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- LEFT: Form -->
                    <div class="space-y-4">
                        {{-- Nama --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Nama Bangunan <span
                                    class="text-red-500">*</span></label>
                            <input name="name" value="{{ old('name') }}"
                                class="mt-1 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 px-3 py-2"
                                placeholder="Contoh: Balai Desa" required>
                            @error('name')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Alamat --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Alamat Bangunan</label>
                            <textarea name="alamat_bangunan" rows="3"
                                class="mt-1 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 px-3 py-2"
                                placeholder="Jalan / Dusun / RT/RW">{{ old('alamat_bangunan') }}</textarea>
                        </div>

                        {{-- Koordinat --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Latitude <span
                                        class="text-red-500">*</span></label>
                                <input id="lat" name="latitude" type="text" inputmode="decimal"
                                    value="{{ old('latitude') }}"
                                    class="mt-1 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 px-3 py-2"
                                    placeholder="-0.33" required>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700">Longitude <span
                                        class="text-red-500">*</span></label>
                                <input id="lng" name="longitude" type="text" inputmode="decimal"
                                    value="{{ old('longitude') }}"
                                    class="mt-1 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 px-3 py-2"
                                    placeholder="109.63" required>
                            </div>
                        </div>

                        {{-- Foto --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-700">Foto Bangunan (opsional)</label>
                            <input type="file" name="foto_aset" accept="storage/*"
                                class="mt-1 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('foto_aset')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror

                            <img id="preview"
                                class="hidden mt-3 w-40 h-28 object-cover rounded-lg border border-slate-200"
                                alt="Preview foto">
                            <p class="text-xs text-slate-500 mt-1">Maks 2MB. Format: JPG/PNG/GIF.</p>
                        </div>

                        {{-- Actions --}}
                        <div class="pt-2 flex flex-wrap gap-3">
                            <a href="{{ route('admin.bangunans.index') }}"
                                class="px-4 py-2 rounded-lg border border-slate-300 hover:bg-slate-50">Batal</a>
                            <button class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white shadow">
                                Simpan
                            </button>
                        </div>
                    </div>

                    <!-- RIGHT: Map -->
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <div class="text-sm font-semibold text-slate-700">Peta Lokasi</div>
                            <div class="text-xs text-slate-500">Klik peta / seret marker</div>
                        </div>

                        <div id="map" class="w-full h-80 rounded-xl border border-slate-200 shadow-inner"></div>

                        <div class="mt-3 flex flex-wrap gap-2">
                            <button type="button" id="btnUseCurrent"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-location-crosshairs text-blue-600"></i>
                                <span id="btnText">Lokasi Saya</span>
                                <i class="fas fa-spinner fa-spin location-loading" id="locationLoading"></i>
                            </button>
                            <button type="button" id="btnCenterLatLng"
                                class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50">
                                <i class="fas fa-crosshairs text-emerald-600"></i> Pusatkan ke Input
                            </button>
                        </div>

                        <!-- Status lokasi -->
                        <div id="locationStatus" class="mt-2 text-xs text-slate-500 hidden"></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const DEFAULT_LAT = 0.3332294286137364;
            const DEFAULT_LNG = 109.63039335458583;

            const latInput = document.getElementById('lat');
            const lngInput = document.getElementById('lng');
            const btnCenter = document.getElementById('btnCenterLatLng');
            const btnLocate = document.getElementById('btnUseCurrent');
            const btnText = document.getElementById('btnText');
            const locationLoading = document.getElementById('locationLoading');
            const locationStatus = document.getElementById('locationStatus');
            const preview = document.getElementById('preview');

            // Foto preview
            const foto = document.querySelector('input[name="foto_aset"]');
            if (foto) {
                foto.addEventListener('change', (e) => {
                    const file = e.target.files?.[0];
                    if (!file) {
                        preview.classList.add('hidden');
                        preview.src = '';
                        return;
                    }

                    // Validasi tipe file
                    const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                    if (!validTypes.includes(file.type)) {
                        alert('Format file tidak didukung. Gunakan JPG, PNG, atau GIF.');
                        e.target.value = '';
                        return;
                    }

                    // Validasi ukuran file (max 2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        alert('Ukuran file terlalu besar. Maksimal 2MB.');
                        e.target.value = '';
                        return;
                    }

                    const url = URL.createObjectURL(file);
                    preview.src = url;
                    preview.classList.remove('hidden');
                });
            }

            // Nilai awal
            const initLat = parseFloat("{{ old('latitude') ?? '' }}") || DEFAULT_LAT;
            const initLng = parseFloat("{{ old('longitude') ?? '' }}") || DEFAULT_LNG;

            // Map
            const map = L.map('map', {
                scrollWheelZoom: true,
                zoomControl: true
            }).setView([initLat, initLng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                maxZoom: 20
            }).addTo(map);

            // Marker dengan custom icon
            const markerIcon = L.divIcon({
                html: '<i class="fas fa-map-marker-alt text-2xl text-red-600"></i>',
                iconSize: [30, 30],
                iconAnchor: [15, 30],
                className: 'leaflet-marker-icon-custom'
            });

            const marker = L.marker([initLat, initLng], {
                draggable: true,
                icon: markerIcon
            }).addTo(map);

            // Circle untuk menunjukkan akurasi lokasi
            let accuracyCircle = null;

            // Marker drag → update input
            marker.on('drag', (e) => {
                const {
                    lat,
                    lng
                } = e.target.getLatLng();
                updateCoordinates(lat, lng);
            });

            marker.on('dragend', (e) => {
                const {
                    lat,
                    lng
                } = e.target.getLatLng();
                updateCoordinates(lat, lng);
                showStatus('Marker dipindahkan ke lokasi baru', 'success');
            });

            // Click map → pindah marker + update input
            map.on('click', (e) => {
                marker.setLatLng(e.latlng);
                updateCoordinates(e.latlng.lat, e.latlng.lng);
                showStatus('Lokasi dipilih melalui klik peta', 'success');
            });

            // Tombol pusatkan ke input
            btnCenter.addEventListener('click', () => {
                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);
                if (isFinite(lat) && isFinite(lng)) {
                    marker.setLatLng([lat, lng]);
                    map.setView([lat, lng], 18);
                    showStatus('Map dipusatkan ke koordinat input', 'info');
                } else {
                    showStatus('Isi dulu latitude & longitude yang valid.', 'error');
                }
            });

            // Tombol lokasi saya - PERBAIKAN UTAMA
            btnLocate.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    showStatus('Geolocation tidak didukung di browser ini.', 'error');
                    return;
                }

                // Tampilkan loading
                setLocateButtonState('loading');

                // Options untuk geolocation
                const options = {
                    enableHighAccuracy: true,
                    timeout: 10000, // 10 detik
                    maximumAge: 60000 // 1 menit
                };

                navigator.geolocation.getCurrentPosition(
                    // Success callback
                    (position) => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        const accuracy = position.coords.accuracy;

                        updateCoordinates(lat, lng);
                        marker.setLatLng([lat, lng]);
                        map.setView([lat, lng], 18);

                        // Tambahkan circle untuk menunjukkan akurasi
                        if (accuracyCircle) {
                            map.removeLayer(accuracyCircle);
                        }

                        accuracyCircle = L.circle([lat, lng], {
                            radius: accuracy,
                            color: '#3b82f6',
                            fillColor: '#3b82f6',
                            fillOpacity: 0.1,
                            weight: 1
                        }).addTo(map);

                        showStatus(`Lokasi ditemukan! Akurasi: ${Math.round(accuracy)} meter`,
                            'success');
                        setLocateButtonState('success');

                        // Hapus circle setelah 5 detik
                        setTimeout(() => {
                            if (accuracyCircle) {
                                map.removeLayer(accuracyCircle);
                                accuracyCircle = null;
                            }
                        }, 5000);
                    },
                    // Error callback
                    (error) => {
                        let errorMessage = 'Tidak bisa mendapatkan lokasi. ';

                        switch (error.code) {
                            case error.PERMISSION_DENIED:
                                errorMessage +=
                                    'Izin lokasi ditolak. Izinkan akses lokasi di browser settings.';
                                break;
                            case error.POSITION_UNAVAILABLE:
                                errorMessage += 'Informasi lokasi tidak tersedia.';
                                break;
                            case error.TIMEOUT:
                                errorMessage += 'Permintaan lokasi timeout. Coba lagi.';
                                break;
                            default:
                                errorMessage += 'Error tidak diketahui.';
                                break;
                        }

                        showStatus(errorMessage, 'error');
                        setLocateButtonState('error');
                    },
                    options
                );
            });

            // Ketik manual → geser marker
            ['change', 'blur'].forEach(evt => {
                latInput.addEventListener(evt, syncMarker);
                lngInput.addEventListener(evt, syncMarker);
            });

            function syncMarker() {
                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);
                if (isFinite(lat) && isFinite(lng)) {
                    marker.setLatLng([lat, lng]);
                    map.setView([lat, lng], map.getZoom());
                    showStatus('Marker disesuaikan dengan input koordinat', 'info');
                }
            }

            function updateCoordinates(lat, lng) {
                latInput.value = lat.toFixed(7);
                lngInput.value = lng.toFixed(7);
            }

            function setLocateButtonState(state) {
                switch (state) {
                    case 'loading':
                        btnLocate.disabled = true;
                        btnText.textContent = 'Mencari...';
                        locationLoading.classList.add('active');
                        break;
                    case 'success':
                        btnLocate.disabled = false;
                        btnText.textContent = 'Lokasi Ditemukan';
                        locationLoading.classList.remove('active');
                        setTimeout(() => {
                            btnText.textContent = 'Lokasi Saya';
                        }, 2000);
                        break;
                    case 'error':
                        btnLocate.disabled = false;
                        btnText.textContent = 'Gagal';
                        locationLoading.classList.remove('active');
                        setTimeout(() => {
                            btnText.textContent = 'Lokasi Saya';
                        }, 2000);
                        break;
                    default:
                        btnLocate.disabled = false;
                        btnText.textContent = 'Lokasi Saya';
                        locationLoading.classList.remove('active');
                }
            }

            function showStatus(message, type) {
                locationStatus.textContent = message;
                locationStatus.className = 'mt-2 text-xs ';

                switch (type) {
                    case 'success':
                        locationStatus.classList.add('text-green-600');
                        break;
                    case 'error':
                        locationStatus.classList.add('text-red-600');
                        break;
                    case 'info':
                        locationStatus.classList.add('text-blue-600');
                        break;
                    default:
                        locationStatus.classList.add('text-slate-500');
                }

                locationStatus.classList.remove('hidden');

                // Auto hide setelah 5 detik untuk pesan success/info
                if (type !== 'error') {
                    setTimeout(() => {
                        locationStatus.classList.add('hidden');
                    }, 5000);
                }
            }

            // Tambahkan event listener untuk menghilangkan status ketika berinteraksi dengan map
            map.on('click', () => {
                setTimeout(() => {
                    locationStatus.classList.add('hidden');
                }, 3000);
            });

            // Inisialisasi status
            showStatus('Klik peta atau gunakan "Lokasi Saya" untuk memilih koordinat', 'info');
        });
    </script>
@endpush
