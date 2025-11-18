<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Aset - Sistem Administrasi Desa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#1e40af',
                        secondary: '#0ea5e9',
                        success: '#10b981',
                        warning: '#f59e0b',
                        danger: '#ef4444',
                        dark: '#1f2937'
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <div class="bg-primary rounded-lg p-2">
                        <i class="fas fa-chart-line text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800">Sistem Administrasi Desa</h1>
                        <p class="text-sm text-gray-600">Laporan Data Aset</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="hidden md:flex items-center space-x-2 text-sm">
                        <i class="fas fa-user-circle text-gray-500"></i>
                        <span class="text-gray-700">Admin Desa</span>
                    </div>
                    <button class="p-2 rounded-full bg-gray-100 hover:bg-gray-200">
                        <i class="fas fa-bell text-gray-600"></i>
                    </button>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 py-6">
            <!-- Page Header dengan Statistik -->
            <div class="mb-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">Laporan Data Aset</h2>
                        <p class="text-gray-600 mt-1">Ringkasan dan detail semua aset yang tercatat dalam sistem</p>
                    </div>
                    <div class="mt-4 md:mt-0 flex space-x-3">
                        <button id="filterBtn" class="px-4 py-2 bg-white border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 flex items-center">
                            <i class="fas fa-filter mr-2"></i>
                            Filter
                        </button>
                        <a href="{{ route('reports.export.pdf') }}" class="px-4 py-2 bg-danger hover:bg-red-700 text-white rounded-lg flex items-center">
                            <i class="fas fa-file-pdf mr-2"></i>
                            Download PDF
                        </a>
                    </div>
                </div>

                <!-- Statistik Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-primary">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm text-gray-500">Total Aset</p>
                                <h3 class="text-2xl font-bold text-gray-800 mt-1">156</h3>
                            </div>
                            <div class="bg-blue-100 p-2 rounded-full">
                                <i class="fas fa-landmark text-primary"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2"><span class="text-success font-medium">+5.2%</span> dari bulan lalu</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-success">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm text-gray-500">Aset Aktif</p>
                                <h3 class="text-2xl font-bold text-gray-800 mt-1">142</h3>
                            </div>
                            <div class="bg-green-100 p-2 rounded-full">
                                <i class="fas fa-check-circle text-success"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">91% dari total aset</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-warning">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm text-gray-500">Perlu Perhatian</p>
                                <h3 class="text-2xl font-bold text-gray-800 mt-1">8</h3>
                            </div>
                            <div class="bg-yellow-100 p-2 rounded-full">
                                <i class="fas fa-exclamation-triangle text-warning"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">5% dari total aset</p>
                    </div>
                    <div class="bg-white rounded-lg shadow p-4 border-l-4 border-secondary">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-sm text-gray-500">Total Luas</p>
                                <h3 class="text-2xl font-bold text-gray-800 mt-1">2,450 m²</h3>
                            </div>
                            <div class="bg-cyan-100 p-2 rounded-full">
                                <i class="fas fa-ruler-combined text-secondary"></i>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">Rata-rata 15.7 m² per aset</p>
                    </div>
                </div>
            </div>

            <!-- Filter Section (Awalnya Tersembunyi) -->
            <div id="filterSection" class="bg-white rounded-lg shadow p-5 mb-6 hidden">
                <h3 class="text-lg font-medium text-gray-800 mb-4">Filter Laporan</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Aset</label>
                        <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Semua Kategori</option>
                            <option value="tanah">Tanah</option>
                            <option value="bangunan">Bangunan</option>
                            <option value="kendaraan">Kendaraan</option>
                            <option value="peralatan">Peralatan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status Aset</label>
                        <select class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="">Semua Status</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                            <option value="perbaikan">Perbaikan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                        <input type="date" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                </div>
                <div class="flex justify-end mt-4 space-x-3">
                    <button class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                        Reset
                    </button>
                    <button class="px-4 py-2 bg-primary text-white rounded-lg hover:bg-blue-700">
                        Terapkan Filter
                    </button>
                </div>
            </div>

            <!-- Tabel Data Aset -->
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="px-5 py-4 border-b border-gray-200 flex flex-col md:flex-row md:items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-800">Daftar Aset</h3>
                    <div class="mt-2 md:mt-0 flex items-center">
                        <div class="relative">
                            <input type="text" placeholder="Cari aset..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                        <button class="ml-3 p-2 border border-gray-300 rounded-lg text-gray-600 hover:bg-gray-50">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3 font-medium text-left">No</th>
                                <th class="px-4 py-3 font-medium text-left">Nama Aset</th>
                                <th class="px-4 py-3 font-medium text-left">Kategori</th>
                                <th class="px-4 py-3 font-medium text-left">Status</th>
                                <th class="px-4 py-3 font-medium text-left">Alamat</th>
                                <th class="px-4 py-3 font-medium text-left">Luas (m²)</th>
                                <th class="px-4 py-3 font-medium text-left">Dibuat</th>
                                <th class="px-4 py-3 font-medium text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3">1</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">Tanah Kas Desa</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 capitalize">Tanah</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Aktif</span>
                                </td>
                                <td class="px-4 py-3 text-gray-600">Jl. Raya Desa No. 123</td>
                                <td class="px-4 py-3 font-medium">500.00</td>
                                <td class="px-4 py-3 text-gray-500">2023-05-15</td>
                                <td class="px-4 py-3">
                                    <button class="text-primary hover:text-blue-700 mr-2">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="text-warning hover:text-amber-600">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3">2</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">Balai Desa</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 capitalize">Bangunan</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Aktif</span>
                                </td>
                                <td class="px-4 py-3 text-gray-600">Jl. Raya Desa No. 123</td>
                                <td class="px-4 py-3 font-medium">350.50</td>
                                <td class="px-4 py-3 text-gray-500">2023-03-22</td>
                                <td class="px-4 py-3">
                                    <button class="text-primary hover:text-blue-700 mr-2">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="text-warning hover:text-amber-600">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3">3</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">Mobil Operasional</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 capitalize">Kendaraan</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Perbaikan</span>
                                </td>
                                <td class="px-4 py-3 text-gray-600">-</td>
                                <td class="px-4 py-3 font-medium">-</td>
                                <td class="px-4 py-3 text-gray-500">2023-07-10</td>
                                <td class="px-4 py-3">
                                    <button class="text-primary hover:text-blue-700 mr-2">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="text-warning hover:text-amber-600">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3">4</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-gray-900">Komputer Kantor</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-cyan-100 text-cyan-800 capitalize">Peralatan</span>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Nonaktif</span>
                                </td>
                                <td class="px-4 py-3 text-gray-600">Kantor Desa</td>
                                <td class="px-4 py-3 font-medium">-</td>
                                <td class="px-4 py-3 text-gray-500">2023-01-05</td>
                                <td class="px-4 py-3">
                                    <button class="text-primary hover:text-blue-700 mr-2">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="text-warning hover:text-amber-600">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-5 py-4 border-t border-gray-200 flex flex-col md:flex-row items-center justify-between">
                    <div class="text-sm text-gray-700 mb-4 md:mb-0">
                        Menampilkan 1 sampai 4 dari 156 hasil
                    </div>
                    <div class="flex items-center space-x-2">
                        <button class="px-3 py-1 rounded border border-gray-300 text-gray-600 hover:bg-gray-50">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="px-3 py-1 rounded bg-primary text-white">1</button>
                        <button class="px-3 py-1 rounded border border-gray-300 text-gray-600 hover:bg-gray-50">2</button>
                        <button class="px-3 py-1 rounded border border-gray-300 text-gray-600 hover:bg-gray-50">3</button>
                        <span class="px-2 text-gray-500">...</span>
                        <button class="px-3 py-1 rounded border border-gray-300 text-gray-600 hover:bg-gray-50">10</button>
                        <button class="px-3 py-1 rounded border border-gray-300 text-gray-600 hover:bg-gray-50">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Info Tambahan -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-lg shadow p-5">
                    <h3 class="text-lg font-medium text-gray-800 mb-3">Distribusi Aset Berdasarkan Kategori</h3>
                    <div class="space-y-3">
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-600">Tanah</span>
                                <span class="font-medium">45%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-primary h-2 rounded-full" style="width: 45%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-600">Bangunan</span>
                                <span class="font-medium">30%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-purple-500 h-2 rounded-full" style="width: 30%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-600">Kendaraan</span>
                                <span class="font-medium">15%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-amber-500 h-2 rounded-full" style="width: 15%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="text-gray-600">Peralatan</span>
                                <span class="font-medium">10%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-cyan-500 h-2 rounded-full" style="width: 10%"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-5">
                    <h3 class="text-lg font-medium text-gray-800 mb-3">Status Aset Terbaru</h3>
                    <div class="space-y-3">
                        <div class="flex items-start">
                            <div class="bg-green-100 p-2 rounded-full mt-1 mr-3">
                                <i class="fas fa-check text-green-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium">Balai Desa telah diperbarui</p>
                                <p class="text-xs text-gray-500">2 jam yang lalu</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-yellow-100 p-2 rounded-full mt-1 mr-3">
                                <i class="fas fa-tools text-yellow-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium">Mobil operasional dalam perbaikan</p>
                                <p class="text-xs text-gray-500">1 hari yang lalu</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <div class="bg-blue-100 p-2 rounded-full mt-1 mr-3">
                                <i class="fas fa-plus text-blue-600 text-sm"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium">Aset baru ditambahkan: Tanah Kas Desa</p>
                                <p class="text-xs text-gray-500">3 hari yang lalu</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Toggle filter section
        document.getElementById('filterBtn').addEventListener('click', function() {
            const filterSection = document.getElementById('filterSection');
            filterSection.classList.toggle('hidden');
        });

        const assets = [
            {
                id: 1,
                nama: "Tanah Kas Desa",
                kategori: "tanah",
                status: "aktif",
                alamat: "Jl. Raya Desa No. 123",
                luas: 500.00,
                created_at: "2023-05-15"
            },
            {
                id: 2,
                nama: "Balai Desa",
                kategori: "bangunan",
                status: "aktif",
                alamat: "Jl. Raya Desa No. 123",
                luas: 350.50,
                created_at: "2023-03-22"
            },
            
        ];
    </script>
</body>
</html>
