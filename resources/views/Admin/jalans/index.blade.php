@extends('layouts.app')

@section('content')
    @push('styles')
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
        <style>
            /* Layout */
            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 20px;
            }

            /* Header */
            .header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 30px;
            }

            .header-content h1 {
                font-size: 2rem;
                color: #2d3748;
                margin: 0 0 5px 0;
            }

            .header-content p {
                color: #718096;
                margin: 0;
            }

            /* Stats */
            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
                margin-bottom: 30px;
            }

            .stat-card {
                background: white;
                border-radius: 10px;
                padding: 20px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            .stat-card.primary {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
            }

            .stat-content {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .stat-text p {
                margin: 0;
                font-size: 0.9rem;
                opacity: 0.9;
            }

            .stat-text h3 {
                margin: 5px 0 0 0;
                font-size: 1.5rem;
            }

            .stat-icon {
                background: rgba(255, 255, 255, 0.2);
                width: 40px;
                height: 40px;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            /* Cards */
            .card {
                background: white;
                border-radius: 10px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                margin-bottom: 20px;
                overflow: hidden;
            }

            .card-header {
                padding: 15px 20px;
                border-bottom: 1px solid #e2e8f0;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .card-title {
                display: flex;
                align-items: center;
                gap: 10px;
                margin: 0;
                font-size: 1.1rem;
                color: #2d3748;
            }

            .card-body {
                padding: 20px;
            }

            /* Map */
            #map {
                height: 400px;
                width: 100%;
                border-radius: 8px;
            }

            /* Buttons */
            .btn {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 10px 15px;
                border-radius: 6px;
                text-decoration: none;
                font-weight: 500;
                border: none;
                cursor: pointer;
                transition: all 0.2s;
            }

            .btn-primary {
                background: #4299e1;
                color: white;
            }

            .btn-primary:hover {
                background: #3182ce;
            }

            .btn-success {
                background: #48bb78;
                color: white;
            }

            .btn-success:hover {
                background: #38a169;
            }

            .btn-warning {
                background: #ed8936;
                color: white;
            }

            .btn-warning:hover {
                background: #dd6b20;
            }

            .btn-danger {
                background: #f56565;
                color: white;
            }

            .btn-danger:hover {
                background: #e53e3e;
            }

            .btn-sm {
                padding: 6px 10px;
                font-size: 0.85rem;
            }

            /* Alert */
            .alert {
                padding: 12px 15px;
                border-radius: 6px;
                margin-bottom: 20px;
                display: flex;
                align-items: center;
                gap: 10px;
            }

            .alert-success {
                background: #f0fff4;
                color: #276749;
                border: 1px solid #9ae6b4;
            }

            /* Search */
            .search-box {
                position: relative;
            }

            .search-box input {
                padding: 8px 12px 8px 35px;
                border: 1px solid #cbd5e0;
                border-radius: 6px;
                width: 250px;
            }

            .search-box i {
                position: absolute;
                left: 12px;
                top: 50%;
                transform: translateY(-50%);
                color: #a0aec0;
            }

            /* Table */
            .table-container {
                overflow-x: auto;
            }

            .table {
                width: 100%;
                border-collapse: collapse;
            }

            .table th {
                background: #f7fafc;
                padding: 12px 15px;
                text-align: left;
                font-weight: 600;
                color: #4a5568;
                border-bottom: 1px solid #e2e8f0;
            }

            .table td {
                padding: 12px 15px;
                border-bottom: 1px solid #edf2f7;
            }

            .table tr:hover {
                background: #f7fafc;
            }

            /* Image */
            .thumbnail {
                width: 50px;
                height: 35px;
                object-fit: cover;
                border-radius: 4px;
                cursor: pointer;
            }

            .no-photo {
                color: #a0aec0;
                font-size: 0.8rem;
                background: #f7fafc;
                padding: 4px 8px;
                border-radius: 4px;
            }

            /* Actions */
            .actions {
                display: flex;
                gap: 5px;
            }

            /* Pagination */
            .pagination {
                display: flex;
                list-style: none;
                padding: 0;
                margin: 20px 0 0 0;
                gap: 5px;
            }

            .pagination li a,
            .pagination li span {
                padding: 6px 10px;
                border: 1px solid #e2e8f0;
                border-radius: 4px;
                text-decoration: none;
                color: #4a5568;
            }

            .pagination li.active span {
                background: #4299e1;
                color: white;
                border-color: #4299e1;
            }

            /* Modal */
            .modal {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 1000;
                align-items: center;
                justify-content: center;
            }

            .modal-content {
                background: white;
                border-radius: 8px;
                max-width: 600px;
                width: 90%;
                padding: 20px;
            }

            .modal-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 15px;
            }

            .modal-body img {
                max-width: 100%;
                max-height: 400px;
                border-radius: 4px;
            }

            /* Empty State */
            .empty-state {
                text-align: center;
                padding: 40px 20px;
                color: #718096;
            }

            .empty-state i {
                font-size: 3rem;
                margin-bottom: 15px;
                color: #cbd5e0;
            }

            /* Responsive */
            @media (max-width: 768px) {
                .header {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 15px;
                }

                .card-header {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 10px;
                }

                .search-box input {
                    width: 100%;
                }

                .actions {
                    flex-direction: column;
                }
            }
        </style>
    @endpush

    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-content">
                <h1>Data Jalan</h1>
                <p>Kelola informasi jalan dengan mudah</p>
            </div>
            <a href="{{ route('admin.jalans.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i>
                Tambah Jalan
            </a>
        </div>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card primary">
                <div class="stat-content">
                    <div class="stat-text">
                        <p>Total Jalan</p>
                        <h3>{{ $items->total() }}</h3>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-road"></i>
                    </div>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-content">
                    <div class="stat-text">
                        <p>Total Panjang</p>
                        <h3>{{ number_format($items->sum('panjang'), 2) }} m</h3>
                    </div>
                    <div class="stat-icon">
                        <i class="fas fa-ruler"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert -->
        @if (session('status'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('status') }}
            </div>
        @endif

        <!-- Map -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-map"></i>
                    Peta Jalan
                </h3>
                <button id="reset-map" class="btn btn-primary btn-sm">
                    <i class="fas fa-sync"></i>
                    Reset
                </button>
            </div>
            <div class="card-body">
                <div id="map"></div>
            </div>
        </div>

        <!-- Table -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-list"></i>
                    Daftar Jalan
                </h3>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari jalan...">
                </div>
            </div>
            <div class="card-body">
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Jalan</th>
                                <th>Alamat</th>
                                <th>Panjang</th>
                                <th>Foto</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $i => $j)
                                <tr>
                                    <td>{{ $items->firstItem() + $i }}</td>
                                    <td>
                                        <div><strong>{{ $j->name }}</strong></div>
                                        <small>ID: {{ $j->id }}</small>
                                    </td>
                                    <td>{{ $j->alamat }}</td>
                                    <td>{{ number_format($j->panjang ?? 0, 2) }} m</td>
                                    <td>
                                        @if ($j->foto_jalan)
                                            <img src="{{ Storage::url($j->foto_jalan) }}" alt="Foto {{ $j->name }}"
                                                class="thumbnail"
                                                onclick="openModal('{{ Storage::url($j->foto_jalan) }}', '{{ $j->name }}')">
                                        @else
                                            <span class="no-photo">No photo</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('admin.jalans.edit', $j) }}" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.jalans.destroy', $j) }}" method="POST"
                                                onsubmit="return confirm('Hapus data ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <i class="fas fa-road"></i>
                                            <h3>Belum ada data jalan</h3>
                                            <p>Mulai dengan menambahkan data jalan pertama</p>
                                            <a href="{{ route('admin.jalans.create') }}" class="btn btn-primary">
                                                Tambah Jalan
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($items->hasPages())
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
                        <div style="color: #718096; font-size: 0.9rem;">
                            Menampilkan {{ $items->firstItem() }} - {{ $items->lastItem() }} dari {{ $items->total() }}
                        </div>
                        {{ $items->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="imageModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle"></h3>
                <button onclick="closeModal()" class="btn btn-danger btn-sm">
                    <i class="fas fa-times"></i>
                    Tutup
                </button>
            </div>
            <div class="modal-body">
                <img id="modalImage" src="" alt="">
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        // Initialize map
        const map = L.map('map').setView([0.333229, 109.630393], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        // Add data to map
        const data = @json($polylines ?? []);
        const bounds = [];

        data.forEach(j => {
            if (!j.coords || j.coords.length < 2) return;

            const line = L.polyline(j.coords, {
                color: '#f97316',
                weight: 4
            }).addTo(map);

            const popupContent = `
                <div style="min-width: 200px;">
                    <h4 style="margin: 0 0 10px 0;">${j.name || 'Jalan'}</h4>
                    <p><strong>Alamat:</strong> ${j.alamat || '-'}</p>
                    <p><strong>Panjang:</strong> ${j.panjang ? j.panjang + ' m' : '-'}</p>
                    ${j.foto ? `<img src="${j.foto}" style="width:100%; margin-top:10px; border-radius:4px;">` : ''}
                </div>
            `;

            line.bindPopup(popupContent);
            j.coords.forEach(p => bounds.push(p));
        });

        if (bounds.length) {
            map.fitBounds(bounds);
        }

        // Reset map
        document.getElementById('reset-map').addEventListener('click', () => {
            if (bounds.length) {
                map.fitBounds(bounds);
            }
        });

        // Modal functions
        function openModal(src, title) {
            document.getElementById('modalImage').src = src;
            document.getElementById('modalTitle').textContent = title;
            document.getElementById('imageModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('imageModal').style.display = 'none';
        }

        // Search
        document.querySelector('.search-box input').addEventListener('input', function(e) {
            const term = e.target.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
            });
        });

        // Close modal on outside click
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
@endpush
