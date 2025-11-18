<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Dashboard Pengguna</h2>
    </x-slot>

    <div class="p-6">
        <h3 class="text-lg font-semibold mb-4">Selamat datang, {{ Auth::user()->name }}!</h3>

        <!-- Leaflet CSS langsung disisipkan -->
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

        <!-- Peta -->
        <div id="map" class="rounded shadow" style="height: 500px; width: 100%;"></div>

        <!-- Leaflet JS langsung disisipkan -->
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    </div>
    @push('scripts')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                var map = L.map('map').setView([0.3332, 109.6300], 14);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors'
                }).addTo(map);

                const assets = @json($assets);
                assets.forEach(asset => {
                    if (asset.latitude && asset.longitude) {
                        L.marker([asset.latitude, asset.longitude])
                            .addTo(map)
                            .bindPopup(
                                `<strong>${asset.nama}</strong><br>Lat: ${asset.latitude}<br>Lng: ${asset.longitude}`
                                );
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>
