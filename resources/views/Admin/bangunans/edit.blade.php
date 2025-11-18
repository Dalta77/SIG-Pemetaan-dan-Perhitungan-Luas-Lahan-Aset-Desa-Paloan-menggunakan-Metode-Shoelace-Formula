@extends('layouts.app')

@section('content')
    <div class="max-w-5xl mx-auto p-6">
        {{-- Header --}}
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-slate-800 flex items-center gap-2">
                <i class="fa-solid fa-building text-emerald-600"></i>
                Edit Bangunan
            </h2>
            <p class="text-slate-500 mt-1">Perbarui detail informasi bangunan yang tercatat dalam sistem.</p>
        </div>

        {{-- Form --}}
        <form method="POST" action="{{ route('admin.bangunans.update', $bangunan) }}" enctype="multipart/form-data"
            class="space-y-6 bg-white shadow-lg rounded-2xl p-6 border border-slate-200">
            @csrf
            @method('PUT')

            {{-- Nama --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Bangunan</label>
                <input name="name" value="{{ old('name', $bangunan->name) }}"
                    class="w-full border rounded-xl px-3 py-2 focus:ring-2 focus:ring-emerald-300 focus:outline-none"
                    required>
            </div>

            {{-- Foto --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Foto Bangunan</label>
                <div class="flex items-center gap-4">
                    @if ($bangunan->foto_aset)
                        <img src="{{ asset('storage/' . $bangunan->foto_aset) }}" alt="foto"
                            class="w-32 h-32 object-cover rounded-xl border shadow">
                    @else
                        <div
                            class="w-32 h-32 flex items-center justify-center rounded-xl border bg-slate-100 text-slate-400">
                            <i class="fa-solid fa-image text-2xl"></i>
                        </div>
                    @endif
                    <input type="file" name="foto_aset" accept="image/*"
                        class="block w-full border rounded-xl px-3 py-2 text-sm file:mr-3 file:py-2 file:px-4 file:rounded-lg
                        file:border-0 file:bg-emerald-600 file:text-white hover:file:bg-emerald-700 focus:outline-none">
                </div>
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Bangunan</label>
                <textarea name="alamat_bangunan" rows="3"
                    class="w-full border rounded-xl px-3 py-2 focus:ring-2 focus:ring-emerald-300 focus:outline-none">{{ old('alamat_bangunan', $bangunan->alamat_bangunan) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Latitude</label>
                    <input type="text" name="latitude" step="0.0000001"
                        value="{{ old('latitude', $bangunan->latitude) }}"
                        class="w-full border rounded-xl px-3 py-2 focus:ring-2 focus:ring-emerald-300 focus:outline-none"
                        required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Longitude</label>
                    <input type="text" name="longitude" step="0.0000001"
                        value="{{ old('longitude', $bangunan->longitude) }}"
                        class="w-full border rounded-xl px-3 py-2 focus:ring-2 focus:ring-emerald-300 focus:outline-none"
                        required>
                </div>
            </div>

            {{-- Peta + Koordinat --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Lokasi Bangunan</label>
                <div id="map" class="w-full h-80 rounded-xl border shadow-inner"></div>

                <p class="text-xs text-slate-500 mt-2">Geser marker atau klik peta untuk memperbarui koordinat.</p>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('admin.bangunans.index') }}"
                    class="px-4 py-2 rounded-xl border text-slate-600 hover:bg-slate-100 transition">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Batal
                </a>
                <button type="submit"
                    class="px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 shadow transition">
                    <i class="fa-solid fa-save mr-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        .leaflet-container img,
        .leaflet-container canvas {
            max-width: none !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const lat = {{ $bangunan->latitude ?? -0.02197 }};
            const lng = {{ $bangunan->longitude ?? 109.3302 }};
            const map = L.map('map').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            let marker = L.marker([lat, lng], {
                draggable: true
            }).addTo(map);

            // update field kalau marker digeser
            marker.on("dragend", function(e) {
                const {
                    lat,
                    lng
                } = e.target.getLatLng();
                document.querySelector("input[name='latitude']").value = lat.toFixed(7);
                document.querySelector("input[name='longitude']").value = lng.toFixed(7);
            });

            // update field kalau klik peta
            map.on('click', function(e) {
                const lat = e.latlng.lat.toFixed(7);
                const lng = e.latlng.lng.toFixed(7);
                marker.setLatLng([lat, lng]);
                document.querySelector("input[name='latitude']").value = lat;
                document.querySelector("input[name='longitude']").value = lng;
            });
        });
    </script>
@endpush
