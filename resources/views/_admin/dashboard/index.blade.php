@extends('layout.layout')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid py-4 dashboard-container">

    {{-- ================= Header ================= --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-primary mb-0">Dashboard</h3>
        <div class="input-group" style="width: 280px;">
            <span class="input-group-text bg-white border-end-0">
                <i class="bi bi-search text-muted"></i>
            </span>
            <input type="text" class="form-control border-start-0" placeholder="Cari disini...">
        </div>
    </div>

    {{-- ================= Top Section (Cards + Aktivitas) ================= --}}
<div class="row g-3 mb-4 align-items-stretch">
    {{-- Left cards --}}
    <div class="col-lg-8">
        <div class="row g-3">
            <!-- Baris 1 - 2 kartu -->
            <div class="col-6 col-lg-6">
                <div class="card summary-card" style="background-color: #28a745;">
                    <div class="card-body text-center">
                        <p class="mb-1 small text-white">Total Transaksi</p>
                        <h2 class="fw-bold mb-0">{{ number_format($totalTransaksi) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-6">
                <div class="card summary-card" style="background-color: #fd7e14;">
                    <div class="card-body text-center">
                        <p class="mb-1 small text-white">Total Titip Kirim</p>
                        <h2 class="fw-bold mb-0">{{ number_format($totalTitipKirim) }}</h2>
                    </div>
                </div>
            </div>
            
            <!-- Baris 2 - 2 kartu -->
            <div class="col-6 col-lg-6">
                <div class="card summary-card" style="background-color: #0dcaf0;">
                    <div class="card-body text-center">
                        <p class="mb-1 small text-white">Total Traveler</p>
                        <h2 class="fw-bold mb-0">{{ number_format($totalTraveler) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-6">
                <div class="card summary-card" style="background-color: #6f42c1;">
                    <div class="card-body text-center">
                        <p class="mb-1 small text-white">Total Penitip</p>
                        <h2 class="fw-bold mb-0">{{ number_format($totalPenitip) }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Right (Total Aktivitas) --}}
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-light fw-semibold">Total Aktivitas</div>
            <div class="card-body">
                <div class="small text-muted mb-1">Transaksi Selesai ({{ $transaksiSelesai }})</div>
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar bg-success"
                         style="width: {{ ($transaksiSelesai / max(1, $totalTransaksi)) * 100 }}%">
                    </div>
                </div>

                <div class="small text-muted mb-1">Transaksi Berjalan ({{ $transaksiBerjalan }})</div>
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar bg-warning"
                         style="width: {{ ($transaksiBerjalan / max(1, $totalTransaksi)) * 100 }}%">
                    </div>
                </div>

                <div class="small text-muted mb-1">Transaksi Dibatalkan ({{ $transaksiDibatalkan }})</div>
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar bg-danger"
                         style="width: {{ ($transaksiDibatalkan / max(1, $totalTransaksi)) * 100 }}%">
                    </div>
                </div>

                <div class="small text-muted mb-1">Titip Kirim ({{ $totalTitipKirim }})</div>
                <div class="progress" style="height: 8px;">
                    <div class="progress-bar bg-info"
                         style="width: {{ ($totalTitipKirim / max(1, $totalTransaksi)) * 100 }}%">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    {{-- ================= Grafik & Tabel Transaksi ================= --}}
<div class="row g-4 mb-4">
    {{-- Grafik Section --}}
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 overflow-hidden">
            <div class="card-header bg-light fw-semibold d-flex justify-content-between align-items-center">
                <span>Total Transaksi</span>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" onclick="refreshChart('transaksi')">Refresh</a></li>
                        <li><a class="dropdown-item" href="#" onclick="downloadChart('transaksi')">Download</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body" style="height: 350px; padding: 20px;">
                <canvas id="chartTransaksi"></canvas>
            </div>
        </div>
    </div>
    
    {{-- Pengguna Section --}}
    <div class="col-lg-4">
        <div class="card shadow-sm border-0 overflow-hidden">
            <div class="card-header bg-light fw-semibold d-flex justify-content-between align-items-center">
                <span>Total Pengguna</span>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#" onclick="refreshChart('pengguna')">Refresh</a></li>
                        <li><a class="dropdown-item" href="#" onclick="downloadChart('pengguna')">Download</a></li>
                    </ul>
                </div>
            </div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center" style="height: 350px; padding: 20px;">
                <div style="width: 100%; max-width: 250px;">
                    <canvas id="chartPengguna"></canvas>
                </div>
                <div class="mt-3 text-center">
                    <div class="d-flex justify-content-around w-100">
                        <div>
                            <div class="fw-bold text-primary">{{ $totalTraveler }}</div>
                            <small class="text-muted">Traveler</small>
                        </div>
                        <div>
                            <div class="fw-bold text-purple">{{ $totalPenitip }}</div>
                            <small class="text-muted">Penitip</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ================= Tabel Transaksi Terbaru ================= --}}
<div class="card shadow-sm border-0 overflow-hidden">
    <div class="card-header bg-light fw-semibold d-flex justify-content-between align-items-center">
        <span>Transaksi Terbaru</span>
        <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" onclick="refreshTable()">
                <i class="bi bi-arrow-clockwise"></i> Refresh
            </button>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#" onclick="filterTable('all')">Semua</a></li>
                    <li><a class="dropdown-item" href="#" onclick="filterTable('approved')">Selesai</a></li>
                    <li><a class="dropdown-item" href="#" onclick="filterTable('pending')">Berjalan</a></li>
                    <li><a class="dropdown-item" href="#" onclick="filterTable('declined')">Dibatalkan</a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive" style="max-height: 400px; overflow: auto;">
            <table class="table table-hover table-striped mb-0" id="transaksiTable" style="min-width: 800px;">
                <thead class="table-primary sticky-top">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 100px;">Tanggal</th>
                        <th style="width: 150px;">Nama Pembeli</th>
                        <th style="width: 120px;">ID Transaksi</th>
                        <th style="width: 150px;">Layanan</th>
                        <th style="width: 150px;">Total Transaksi</th>
                        <th style="width: 120px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksiTerbaru as $key => $trx)
                        <tr class="animate-fade-in" style="animation-delay: {{ $key * 0.1 }}s">
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $trx->created_at->format('d/m/Y') }}</td>
                            <td>{{ $trx->buyer->name ?? '-' }}</td>
                            <td>#TRX{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>Titip Beli Barang</td>
                            <td>Rp{{ number_format($trx->total_price ?? 0, 0, ',', '.') }}</td>
                            <td>
                                @if($trx->payment_status === 'approved')
                                    <span class="badge bg-success animate-pulse">Selesai</span>
                                @elseif($trx->payment_status === 'pending')
                                    <span class="badge bg-warning text-dark animate-pulse">Sedang Berjalan</span>
                                @else
                                    <span class="badge bg-danger animate-pulse">Dibatalkan</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-3">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Animasi fade in */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in {
        animation: fadeIn 0.5s ease-out forwards;
        opacity: 0;
    }
    
    /* Animasi pulse untuk badge */
    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(0, 0, 0, 0.2);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(0, 0, 0, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(0, 0, 0, 0);
        }
    }
    
    .animate-pulse {
        animation: pulse 2s infinite;
    }
    
    /* Hover effects */
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }
    
    /* Table row hover effect */
    .table tbody tr {
        transition: all 0.2s ease;
    }
    
    .table tbody tr:hover {
        background-color: rgba(26, 86, 219, 0.05) !important;
        transform: scale(1.01);
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
    
    /* Badge animation */
    .badge {
        transition: all 0.3s ease;
    }
    
    .badge:hover {
        transform: scale(1.1);
    }
    
    /* Button hover effect */
    .btn {
        transition: all 0.2s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
    }
    
    /* Loading animation */
    .loading-spinner {
        display: inline-block;
        width: 20px;
        height: 20px;
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Custom scrollbar for table */
    .table-responsive::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    .table-responsive::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 4px;
    }
    
    .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
    
    /* Text color for stats */
    .text-primary {
        color: #0dcaf0 !important;
    }
    
    .text-purple {
        color: #6f42c1 !important;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize charts
        initializeCharts();
        
        // Add stagger animation to table rows
        const tableRows = document.querySelectorAll('#transaksiTable tbody tr');
        tableRows.forEach((row, index) => {
            row.style.animationDelay = `${index * 0.1}s`;
        });
    });
    
    function initializeCharts() {
        // Chart Transaksi
        const ctxTransaksi = document.getElementById('chartTransaksi').getContext('2d');
        new Chart(ctxTransaksi, {
            type: 'line',
            data: {
                labels: @json($bulan),
                datasets: [{
                    label: 'Titip Beli',
                    data: @json($titipBeliPerBulan),
                    borderColor: '#28a745',
                    backgroundColor: 'rgba(40, 167, 69, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Titip Kirim',
                    data: @json($titipKirimPerBulan),
                    borderColor: '#fd7e14',
                    backgroundColor: 'rgba(253, 126, 20, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeOutQuart'
                }
            }
        });
        
        // Chart Pengguna
        const ctxPengguna = document.getElementById('chartPengguna').getContext('2d');
        new Chart(ctxPengguna, {
            type: 'doughnut',
            data: {
                labels: ['Traveler', 'Penitip'],
                datasets: [{
                    data: [{{ $totalTraveler }}, {{ $totalPenitip }}],
                    backgroundColor: ['#0dcaf0', '#6f42c1'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    title: {
                        display: false
                    }
                },
                animation: {
                    animateRotate: true,
                    animateScale: true,
                    duration: 2000,
                    easing: 'easeOutQuart'
                }
            }
        });
    }
    
    function refreshChart(type) {
        // Show loading state
        const button = event.target.closest('button');
        const originalContent = button.innerHTML;
        button.innerHTML = '<span class="loading-spinner"></span>';
        button.disabled = true;
        
        // Simulate refresh
        setTimeout(() => {
            button.innerHTML = originalContent;
            button.disabled = false;
            
            // Show notification
            showNotification('Chart refreshed successfully', 'success');
        }, 1000);
    }
    
    function downloadChart(type) {
        showNotification('Chart download started', 'info');
    }
    
    function refreshTable() {
        // Show loading state
        const button = event.target.closest('button');
        const originalContent = button.innerHTML;
        button.innerHTML = '<span class="loading-spinner"></span> Loading...';
        button.disabled = true;
        
        // Simulate refresh
        setTimeout(() => {
            button.innerHTML = originalContent;
            button.disabled = false;
            
            // Show notification
            showNotification('Table refreshed successfully', 'success');
            
            // Re-animate rows
            const tableRows = document.querySelectorAll('#transaksiTable tbody tr');
            tableRows.forEach(row => {
                row.style.animation = 'none';
                setTimeout(() => {
                    row.style.animation = null;
                }, 10);
            });
        }, 1000);
    }
    
    function filterTable(status) {
        showNotification(`Filter applied: ${status}`, 'info');
    }
    
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type} position-fixed top-0 end-0 m-3`;
        notification.style.zIndex = '9999';
        notification.style.animation = 'fadeIn 0.3s ease-out';
        notification.innerHTML = message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'fadeIn 0.3s ease-out reverse';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }
</script>
@endpush
</div>

{{-- ================= Custom Styles ================= --}}
<style>
    body {
        background-color: #f6f8fc !important;
        font-family: 'Poppins', sans-serif;
    }

    .dashboard-container {
        margin-top: -10px;
    }

    .summary-card {
        border: none;
        border-radius: 10px;
        color: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        transition: transform 0.2s ease-in-out;
    }

    .summary-card:hover {
        transform: translateY(-3px);
    }

    .summary-card h2 {
        font-weight: 700;
        font-size: 2rem;
    }

    .progress {
        background-color: #e9ecef;
        border-radius: 4px;
    }

    .table thead th {
        background-color: #e9f1ff !important;
        color: #333;
        font-weight: 600;
    }

    .card-header {
        border-bottom: 1px solid #e0e0e0;
    }
</style>

{{-- ================= Scripts ================= --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const bulan = @json($bulan);
    const titipBeli = @json(array_values($titipBeliPerBulan));
    const titipKirim = @json(array_values($titipKirimPerBulan));
    const penitip = @json(array_values($penitipPerBulan));
    const traveler = @json(array_values($travelerPerBulan));

    new Chart(document.getElementById('chartTransaksi'), {
        type: 'line',
        data: {
            labels: bulan,
            datasets: [
                {
                    label: 'Titip Beli Barang',
                    data: titipBeli,
                    borderColor: '#9b59b6',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.3
                },
                {
                    label: 'Titip Kirim',
                    data: titipKirim,
                    borderColor: '#20c997',
                    borderWidth: 2,
                    fill: false,
                    tension: 0.3
                }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        }
    });

    new Chart(document.getElementById('chartPengguna'), {
        type: 'bar',
        data: {
            labels: bulan.slice(0, 6),
            datasets: [
                { label: 'Penitip', data: Object.values(penitip), backgroundColor: '#ffc107' },
                { label: 'Traveler', data: Object.values(traveler), backgroundColor: '#0dcaf0' }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true } }
        }
    });
</script>
@endsection
