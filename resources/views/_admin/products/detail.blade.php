@extends('layout.layout')

@section('content')
<style>
    /* 🎨 Tema Warna Dashboard */
    :root {
        --primary-blue: #1A56DB;
        --dark-blue: #0F3460;
        --light-bg: #F4F7FC;
        --text-gray: #6B7280;
        --card-radius: 1rem;
        --success: #10B981;
        --warning: #F59E0B;
        --danger: #EF4444;
        --info: #3B82F6;
        --purple: #8B5CF6;
    }

    body {
        background-color: var(--light-bg);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    /* Main Container */
    .product-detail-container {
        padding: 1.5rem;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header Card */
    .detail-header-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        margin-bottom: 2rem;
        overflow: hidden;
        background: white;
        position: relative;
    }

    .detail-header-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 8px;
        background: linear-gradient(90deg, var(--primary-blue), var(--purple));
    }

    .detail-header-card .card-header {
        background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
        color: white;
        border: none;
        padding: 1.75rem 2rem;
        position: relative;
    }

    .detail-header-card .card-header::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 150px;
        height: 150px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(50%, -50%);
    }

    .detail-header-card h2 {
        font-weight: 700;
        font-size: 1.75rem;
        margin-bottom: 0.25rem;
    }

    .detail-header-card p {
        opacity: 0.85;
        margin-bottom: 0;
    }

    .detail-header-card .btn {
        border-radius: 8px;
        padding: 0.5rem 1.25rem;
        font-weight: 500;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .detail-header-card .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    /* Product Overview */
    .product-overview {
        display: flex;
        flex-wrap: wrap;
        gap: 2.5rem;
        padding: 2rem;
    }

    .product-image-container {
        flex: 0 0 250px;
        position: relative;
    }

    .product-image {
        width: 100%;
        height: 250px;
        border-radius: 16px;
        object-fit: cover;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        transition: all 0.4s ease;
        border: 4px solid white;
    }

    .product-image:hover {
        transform: scale(1.03);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    }

    .product-image-placeholder {
        width: 100%;
        height: 250px;
        border-radius: 16px;
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #6c757d;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        border: 4px solid white;
        transition: all 0.3s ease;
    }

    .product-image-placeholder:hover {
        background: linear-gradient(135deg, #e9ecef, #dee2e6);
    }

    .product-image-placeholder i {
        font-size: 4rem;
        margin-bottom: 1rem;
        color: var(--primary-blue);
        opacity: 0.7;
    }

    .product-image-placeholder span {
        font-size: 1rem;
        font-weight: 600;
        color: #495057;
    }

    .product-info {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .product-title-section {
        margin-bottom: 1.5rem;
    }

    .product-title {
        font-size: 2.25rem;
        font-weight: 800;
        color: #212529;
        margin-bottom: 0.75rem;
        line-height: 1.2;
    }

    .product-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        margin-bottom: 1.25rem;
    }

    .product-id, .product-category {
        display: inline-flex;
        align-items: center;
        color: #6c757d;
        font-size: 0.95rem;
        background: #f8f9fa;
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        transition: all 0.2s ease;
    }

    .product-id:hover, .product-category:hover {
        background: #e9ecef;
        color: #495057;
    }

    .product-status {
        margin-bottom: 1.75rem;
    }

    .product-status .badge {
        font-size: 0.9rem;
        padding: 0.5rem 1rem;
        border-radius: 30px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .product-price {
        display: flex;
        align-items: center;
        margin-bottom: 2.5rem;
        padding: 1.25rem;
        background: linear-gradient(135deg, rgba(26, 86, 219, 0.1), rgba(139, 92, 246, 0.1));
        border-radius: 12px;
        border-left: 4px solid var(--primary-blue);
    }

    .price-label {
        font-size: 1.1rem;
        color: #6c757d;
        margin-right: 0.75rem;
        font-weight: 600;
    }

    .price-value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary-blue);
    }

    .product-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .product-actions .btn {
        border-radius: 10px;
        padding: 0.65rem 1.25rem;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .product-actions .btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
    }

    /* Detail Tabs Card */
    .detail-tabs-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
        margin-bottom: 2rem;
        overflow: hidden;
        background: white;
    }

    .detail-tabs-card .card-header {
        background: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
        padding: 0;
    }

    .nav-tabs {
        border-bottom: none;
    }

    .nav-tabs .nav-link {
        border: none;
        color: #6c757d;
        font-weight: 600;
        padding: 1.25rem 1.5rem;
        border-radius: 0;
        transition: all 0.3s ease;
        position: relative;
    }

    .nav-tabs .nav-link:hover {
        color: var(--primary-blue);
        background: rgba(26, 86, 219, 0.05);
    }

    .nav-tabs .nav-link.active {
        color: var(--primary-blue);
        background: white;
    }

    .nav-tabs .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--primary-blue);
    }

    /* Info Section */
    .info-section {
        padding: 1.5rem 0;
    }

    .info-row {
        display: flex;
        padding: 1.25rem 0;
        border-bottom: 1px solid #f1f3f4;
        transition: all 0.2s ease;
    }

    .info-row:hover {
        background: rgba(26, 86, 219, 0.02);
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        flex: 0 0 220px;
        font-weight: 700;
        color: #495057;
        display: flex;
        align-items: center;
        font-size: 0.95rem;
    }

    .info-value {
        flex: 1;
        color: #212529;
        font-weight: 500;
    }

    .price-tag {
        font-weight: 700;
        color: var(--primary-blue);
        font-size: 1.1rem;
    }

    /* Table Styles */
    .table {
        margin-bottom: 0;
    }

    .table thead th {
        border-bottom: 2px solid #dee2e6;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: var(--dark-blue);
        padding: 1rem;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background-color: rgba(26, 86, 219, 0.05);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }

    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
    }

    .transaction-id {
        font-weight: 700;
        color: #495057;
    }

    .buyer-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-blue), var(--purple));
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 0.75rem;
        color: white;
        font-weight: 600;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 1rem;
        color: #6c757d;
        background: #f8f9fa;
        border-radius: 12px;
        margin: 1rem 0;
    }

    .empty-state i {
        color: var(--primary-blue);
        opacity: 0.7;
    }

    .empty-state h4 {
        color: #495057;
        font-weight: 700;
    }

    /* Animations */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(26, 86, 219, 0.4);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(26, 86, 219, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(26, 86, 219, 0);
        }
    }
    
    .animate-fade-in {
        animation: fadeIn 0.6s ease-out forwards;
    }
    
    .animate-pulse {
        animation: pulse 2s infinite;
    }

    /* Toast Notification */
    .toast {
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .toast-header {
        background: linear-gradient(135deg, var(--primary-blue), var(--purple));
        color: white;
        border-bottom: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .product-overview {
            flex-direction: column;
            padding: 1.5rem;
        }
        
        .product-image-container {
            flex: 0 0 auto;
            align-self: center;
        }
        
        .product-title {
            font-size: 1.75rem;
        }
        
        .info-label {
            flex: 0 0 150px;
        }
        
        .product-actions {
            justify-content: center;
        }
        
        .nav-tabs .nav-link {
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
    }
</style>

<div class="product-detail-container">
    <!-- Header Card -->
    <div class="card detail-header-card animate-fade-in">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2><i class="bi bi-box-seam me-2"></i>Detail Produk</h2>
                    <p class="mb-0 opacity-75">Informasi lengkap mengenai produk</p>
                </div>
                <a href="{{ route('admin.products.index') }}" class="btn btn-light">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
        
        <div class="card-body">
            <div class="product-overview">
                <div class="product-image-container">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}?v={{ time() }}" alt="{{ $product->name }}" class="product-image">
                    @else
                        <div class="product-image-placeholder">
                            <i class="bi bi-image"></i>
                            <span>Tidak Ada Gambar</span>
                        </div>
                    @endif
                </div>
                
                <div class="product-info">
                    <div class="product-title-section">
                        <h1 class="product-title">{{ $product->name }}</h1>
                        <div class="product-meta">
                            <span class="product-id"><i class="bi bi-hash me-1"></i> #{{ $product->id }}</span>
                            <span class="product-category"><i class="bi bi-folder me-1"></i> {{ $product->category->name ?? 'Tidak ada kategori' }}</span>
                        </div>
                        
                        <div class="product-status">
                            @if($product->approval == 'pending')
                                <span class="badge bg-warning text-dark animate-pulse">
                                    <i class="bi bi-hourglass-split me-1"></i> Belum disetujui
                                </span>
                            @elseif($product->approval == 'approved')
                                <span class="badge bg-success">
                                    <i class="bi bi-check-circle me-1"></i> Disetujui
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    <i class="bi bi-x-circle me-1"></i> Ditolak
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="product-price">
                        <span class="price-label">Harga:</span>
                        <span class="price-value">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="product-actions">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary">
                            <i class="bi bi-pencil-square me-1"></i> Edit
                        </a>
                        
                        @if($product->approval == 'pending')
                        <form action="{{ route('admin.products.validate', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success" onclick="return confirm('Apakah Anda yakin ingin memvalidasi produk ini?')">
                                <i class="bi bi-check-lg me-1"></i> Validasi
                            </button>
                        </form>
                        @endif
                        
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Product Information Tabs -->
    <div class="card detail-tabs-card animate-fade-in" style="animation-delay: 0.2s">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" id="productDetailTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                        <i class="bi bi-info-circle me-1"></i> Informasi Produk
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="submiter-tab" data-bs-toggle="tab" data-bs-target="#submiter" type="button" role="tab">
                        <i class="bi bi-person me-1"></i> Informasi Pengirim
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="transactions-tab" data-bs-toggle="tab" data-bs-target="#transactions" type="button" role="tab">
                        <i class="bi bi-cart3 me-1"></i> Transaksi Terkait
                    </button>
                </li>
            </ul>
        </div>
        
        <div class="card-body">
            <div class="tab-content" id="productDetailTabsContent">
                <!-- Informasi Produk Tab -->
                <div class="tab-pane fade show active" id="info" role="tabpanel">
                    <div class="info-section">
                        <div class="info-row">
                            <div class="info-label">
                                <i class="bi bi-tag me-2"></i> Nama Produk
                            </div>
                            <div class="info-value">{{ $product->name }}</div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-label">
                                <i class="bi bi-card-text me-2"></i> Deskripsi
                            </div>
                            <div class="info-value">{{ $product->description }}</div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-label">
                                <i class="bi bi-currency-exchange me-2"></i> Harga
                            </div>
                            <div class="info-value">
                                <span class="price-tag">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-label">
                                <i class="bi bi-folder me-2"></i> Kategori
                            </div>
                            <div class="info-value">{{ $product->category->name ?? 'Tidak ada kategori' }}</div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-label">
                                <i class="bi bi-power me-2"></i> Status
                            </div>
                            <div class="info-value">
                                @if($product->status == 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-label">
                                <i class="bi bi-shield-check me-2"></i> Approval
                            </div>
                            <div class="info-value">
                                @if($product->approval == 'pending')
                                    <span class="badge bg-warning text-dark">Belum disetujui</span>
                                @elseif($product->approval == 'approved')
                                    <span class="badge bg-success">Disetujui</span>
                                @else
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Informasi Pengirim Tab -->
                <div class="tab-pane fade" id="submiter" role="tabpanel">
                    <div class="info-section">
                        <div class="info-row">
                            <div class="info-label">
                                <i class="bi bi-person-badge me-2"></i> Nama
                            </div>
                            <div class="info-value">{{ $product->submiter->name }}</div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-label">
                                <i class="bi bi-envelope me-2"></i> Email
                            </div>
                            <div class="info-value">{{ $product->submiter->email }}</div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-label">
                                <i class="bi bi-person-gear me-2"></i> Role
                            </div>
                            <div class="info-value">
                                <span class="badge bg-primary">{{ ucfirst($product->submiter->role) }}</span>
                            </div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-label">
                                <i class="bi bi-calendar-check me-2"></i> Bergabung Sejak
                            </div>
                            <div class="info-value">{{ $product->submiter->created_at->format('d F Y') }}</div>
                        </div>
                        
                        <div class="info-row">
                            <div class="info-label">
                                <i class="bi bi-toggle-on me-2"></i> Status Akun
                            </div>
                            <div class="info-value">
                                @if($product->submiter->account_status == 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Transaksi Terkait Tab -->
                <div class="tab-pane fade" id="transactions" role="tabpanel">
                    @if($product->buyTransactions->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID Transaksi</th>
                                    <th>Pembeli</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($product->buyTransactions as $transaction)
                                <tr>
                                    <td>
                                        <span class="transaction-id">#{{ $transaction->id }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="buyer-avatar">
                                                {{ strtoupper(substr($transaction->buyer->name, 0, 1)) }}
                                            </div>
                                            <div>{{ $transaction->buyer->name }}</div>
                                        </div>
                                    </td>
                                    <td>{{ $transaction->created_at->format('d M Y') }}</td>
                                    <td>
                                        <span class="price-tag">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                                    </td>
                                    <td>
                                        @if($transaction->payment_status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($transaction->payment_status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @else
                                            <span class="badge bg-danger">Declined</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.transaksi.detail', $transaction->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="empty-state">
                        <i class="bi bi-inbox display-1 d-block mb-3"></i>
                        <h4>Belum ada transaksi</h4>
                        <p class="text-muted">Belum ada transaksi untuk produk ini</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Notification Container -->
<div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
    <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="toast-header">
            <strong class="me-auto">Notifikasi</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            <!-- Notification content will be inserted here -->
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Show notification if any
        @if(session('success'))
            const toast = new bootstrap.Toast(document.getElementById('liveToast'));
            document.querySelector('.toast-body').textContent = '{{ session('success') }}';
            toast.show();
        @endif
        
        // Add animation to elements
        const elements = document.querySelectorAll('.info-row');
        elements.forEach((el, index) => {
            el.style.animationDelay = `${index * 0.05}s`;
            el.classList.add('animate-fade-in');
        });
    });
</script>
@endpush