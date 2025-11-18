<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIG Aset Desa Paloan</title>

    <!-- Stylesheets -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        #map {
            height: 480px;
            width: 100%;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .leaflet-popup-content {
            margin: 8px 12px;
            line-height: 1.4;
        }

        .nav-link {
            position: relative;
            padding: 8px 0;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: #4f46e5;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .stat-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
        }

        .hero-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .section-title {
            position: relative;
            padding-bottom: 10px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            width: 60px;
            height: 3px;
            bottom: 0;
            left: 0;
            background-color: #4f46e5;
        }
    </style>
</head>

<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-white shadow-md fixed w-full z-20 top-0 left-0">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo_kab.png') }}" alt="Logo" class="h-10 w-10">
                <div class="flex flex-col">
                <span class="font-bold text-lg text-gray-900 dark:text-white">Sistem Informasi Geografis</span>
                <span class="text-xs text-gray-500">Pemetaan dan Pengukuran luas lahan aset Desa Paloan</span>
            </div>
            </div>
            <div class="hidden md:flex gap-6 text-slate-600 font-medium">
                <a href="#home" class="nav-link hover:text-indigo-600">Beranda</a>
                <a href="#map-section" class="nav-link hover:text-indigo-600">Peta</a>
                <a href="#data-section" class="nav-link hover:text-indigo-600">Data</a>
                <a href="{{ route('login') }}"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors">Login</a>
            </div>
            <div class="md:hidden">
                <button id="mobile-menu-button" class="text-slate-700 hover:text-indigo-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white px-4 pt-2 pb-4 shadow-lg">
            <div class="flex flex-col space-y-3">
                <a href="#home" class="nav-link hover:text-indigo-600 py-2">Beranda</a>
                <a href="#map-section" class="nav-link hover:text-indigo-600 py-2">Peta</a>
                <a href="#data-section" class="nav-link hover:text-indigo-600 py-2">Data</a>
                <a href="{{ route('login') }}"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition-colors text-center">Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="pt-24 pb-16 hero-bg text-white">
        <div class="max-w-6xl mx-auto px-4 flex flex-col md:flex-row items-center gap-10">
            <div class="flex-1 space-y-6">
                <h2 class="text-4xl md:text-5xl font-extrabold leading-tight">
                    Sistem Informasi Geografis<br>
                    <span class="text-yellow-300">Pemetaan & Pengukuran Luas Lahan</span>
                </h2>
                <p class="text-blue-100 text-lg max-w-xl">
                    Sistem ini menampilkan data aset desa dalam bentuk peta interaktif, dengan perhitungan luas lahan
                    otomatis menggunakan <strong class="text-yellow-300">Shoelace Formula</strong>.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#map-section"
                        class="px-6 py-3 bg-white text-indigo-600 font-semibold rounded-lg hover:bg-gray-100 shadow-lg text-center">Lihat
                        Peta</a>
                    <a href="{{ route('login') }}"
                        class="px-6 py-3 bg-yellow-400 text-indigo-800 font-semibold rounded-lg hover:bg-yellow-500 shadow-lg text-center">Masuk
                        ke Sistem</a>
                </div>
            </div>
            <div class="flex-1">
                <div class="bg-white/20 backdrop-blur-sm rounded-2xl p-4 shadow-xl">
                    <img src="{{ asset('images/kantor_desa.png') }}" alt="GIS Illustration" class="w-full rounded-xl">
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section id="map-section" class="max-w-6xl mx-auto px-4 py-16">
        <div class="text-center mb-10">
            <h3 class="text-3xl font-bold text-slate-800 mb-4 section-title inline-block">Peta Aset Desa</h3>
            <p class="text-slate-600 max-w-2xl mx-auto">Klik setiap elemen pada peta untuk melihat informasi detail
                bangunan, area, dan jalan desa.</p>
        </div>

        <div id="map"></div>
    </section>

    <!-- Statistik Section -->
    <section id="data-section" class="bg-gradient-to-br from-slate-50 to-blue-50 py-16">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-12">
                <h3 class="text-3xl font-bold text-slate-800 mb-4 section-title inline-block">Data Statistik</h3>
                <p class="text-slate-600 max-w-2xl mx-auto">Ringkasan jumlah data aset yang terdaftar di sistem SIG Desa
                    Paloan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="stat-card bg-white rounded-xl shadow p-6 text-center border-t-4 border-indigo-500">
                    <div class="bg-indigo-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-building text-indigo-600 text-2xl"></i>
                    </div>
                    <h4 class="text-4xl font-extrabold text-slate-800">{{ count($bangunans) }}</h4>
                    <p class="text-slate-500 text-sm uppercase tracking-wider font-medium">Bangunan</p>
                </div>

                <div class="stat-card bg-white rounded-xl shadow p-6 text-center border-t-4 border-green-500">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-map text-green-600 text-2xl"></i>
                    </div>
                    <h4 class="text-4xl font-extrabold text-slate-800">{{ count($areas) }}</h4>
                    <p class="text-slate-500 text-sm uppercase tracking-wider font-medium">Area / Lahan</p>
                </div>

                <div class="stat-card bg-white rounded-xl shadow p-6 text-center border-t-4 border-orange-500">
                    <div class="bg-orange-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fa-solid fa-road text-orange-600 text-2xl"></i>
                    </div>
                    <h4 class="text-4xl font-extrabold text-slate-800">{{ count($jalans) }}</h4>
                    <p class="text-slate-500 text-sm uppercase tracking-wider font-medium">Jalan</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-slate-900 text-white py-8">
        <div class="max-w-6xl mx-auto px-4 text-center text-slate-400 text-sm">
            © {{ date('Y') }} Sistem Informasi Geografis Desa Paloan — Semua hak dilindungi.
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Toggle mobile menu
            const btn = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');
            btn.addEventListener('click', () => menu.classList.toggle('hidden'));

            // Data dari Controller
            const bangunans = @json($bangunans);
            const areas = @json($areas);
            const jalans = @json($jalans);

            const map = L.map('map').setView([{{ $centerLat }}, {{ $centerLng }}], 15);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const allLayers = [];

            // 🔸 Marker Bangunan
            bangunans.forEach(b => {
                if (!b.lat || !b.lng) return;
                const m = L.marker([b.lat, b.lng]).addTo(map);
                m.bindPopup(
                    `<b>${b.name}</b><br>${b.alamat || '-'}<br>${b.foto ? `<img src="${b.foto}" class="mt-2 rounded" style="width:100px;">` : ''}`
                    );
                allLayers.push(m);
            });

            // 🔸 Polygon Area
            areas.forEach(a => {
                if (!a.coords || a.coords.length < 3) return;
                const p = L.polygon(a.coords, {
                    color: '#16a34a',
                    fillOpacity: 0.3
                }).addTo(map);
                p.bindPopup(
                    `<b>${a.nama}</b><br>${a.alamat || '-'}<br>Luas: ${a.luas} m²<br>${a.foto ? `<img src="${a.foto}" class="mt-2 rounded" style="width:100px;">` : ''}`
                    );
                allLayers.push(p);
            });

            // 🔸 Polyline Jalan
            jalans.forEach(j => {
                if (!j.coords || j.coords.length < 2) return;
                const l = L.polyline(j.coords, {
                    color: '#f97316',
                    weight: 4
                }).addTo(map);
                l.bindPopup(
                    `<b>${j.name}</b><br>Panjang: ${j.panjang} m<br>${j.foto ? `<img src="${j.foto}" class="mt-2 rounded" style="width:100px;">` : ''}`
                    );
                allLayers.push(l);
            });

            // 🔸 Fit map ke semua layer
            if (allLayers.length) {
                const group = L.featureGroup(allLayers);
                map.fitBounds(group.getBounds(), {
                    padding: [30, 30]
                });
            }

            // Tambahkan legenda
            const legend = L.control({
                position: 'bottomright'
            });
            legend.onAdd = () => {
                const div = L.DomUtil.create('div', 'bg-white p-3 rounded-lg shadow text-sm');
                div.innerHTML = `
                    <b>Legenda</b><br>
                    <div class="flex items-center gap-2 mt-1"><span class="w-3 h-3 bg-red-500 inline-block rounded-full"></span> Bangunan</div>
                    <div class="flex items-center gap-2 mt-1"><span class="w-3 h-3 bg-green-500 inline-block rounded-full"></span> Area / Lahan</div>
                    <div class="flex items-center gap-2 mt-1"><span class="w-3 h-3 bg-orange-500 inline-block rounded-full"></span> Jalan Desa</div>
                `;
                return div;
            };
            legend.addTo(map);
        });
    </script>
</body>

</html>
