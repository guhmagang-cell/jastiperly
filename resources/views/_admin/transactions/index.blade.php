@extends('layout.layout')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-dark fw-bold">Manajemen Transaksi</h1>
                    <p class="text-muted mb-0">Kelola semua transaksi dengan mudah dan efisien</p>
                </div>
                <button class="btn btn-primary d-flex align-items-center">
                    <i class="bi bi-download me-2"></i> Unduh Data
                </button>
            </div>
        </div>
    </div>

    
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-header bg-white py-3 border-0">
                    <div class="row align-items-center">
                        <div class="col-md-7">
                            <ul class="nav nav-tabs card-header-tabs" id="transactionTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link {{ request('status') == null || request('status') == '' ? 'active' : '' }}" 
                                       href="{{ route('admin.transaksi.index') }}" role="tab" aria-selected="true">
                                        <i class="bi bi-grid-3x3-gap me-2"></i>Semua
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link {{ request('status') == 'approved' ? 'active' : '' }}" 
                                       href="{{ route('admin.transaksi.index', ['status' => 'approved']) }}" role="tab" aria-selected="false">
                                        <i class="bi bi-check-circle me-2"></i>Selesai
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link {{ request('status') == 'pending' ? 'active' : '' }}" 
                                       href="{{ route('admin.transaksi.index', ['status' => 'pending']) }}" role="tab" aria-selected="false">
                                        <i class="bi bi-clock-history me-2"></i>Berjalan
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link {{ request('status') == 'declined' ? 'active' : '' }}" 
                                       href="{{ route('admin.transaksi.index', ['status' => 'declined']) }}" role="tab" aria-selected="false">
                                        <i class="bi bi-x-circle me-2"></i>Dibatalkan
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link {{ request('status') == 'refund' ? 'active' : '' }}" 
                                       href="{{ route('admin.transaksi.index', ['status' => 'refund']) }}" role="tab" aria-selected="false">
                                        <i class="bi bi-arrow-clockwise me-2"></i>Refund
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-5">
                            <div class="row g-2">
                                <div class="col-md-7">
                                    <form action="{{ route('admin.transaksi.index') }}" method="GET" class="d-flex">
                                        <div class="input-group">
                                            <input type="text" name="search" class="form-control border-end-0" placeholder="Cari transaksi..." value="{{ request('search') }}">
                                            @if(request('status'))
                                                <input type="hidden" name="status" value="{{ request('status') }}">
                                            @endif
                                            @if(request('payment_method'))
                                                <input type="hidden" name="payment_method" value="{{ request('payment_method') }}">
                                            @endif
                                            <button class="btn btn-outline-primary" type="submit">
                                                <i class="bi bi-search"></i>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                                <div class="col-md-5">
                                    <form action="{{ route('admin.transaksi.index') }}" method="GET">
                                        <div class="input-group">
                                            <select name="payment_method" class="form-select" onchange="this.form.submit()">
                                                <option value="">Semua Metode</option>
                                                @foreach($paymentMethods as $method)
                                                    <option value="{{ $method['id'] }}" {{ request('payment_method') == $method['id'] ? 'selected' : '' }}>
                                                        {{ $method['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if(request('status'))
                                                <input type="hidden" name="status" value="{{ request('status') }}">
                                            @endif
                                            @if(request('search'))
                                                <input type="hidden" name="search" value="{{ request('search') }}">
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="50">No</th>
                                    <th width="100">Tanggal</th>
                                    <th>Nama</th>
                                    <th width="120">ID</th>
                                    <th>Layanan</th>
                                    <th width="150">Jumlah</th>
                                    <th width="150">Metode Pembayaran</th>
                                    <th width="120">Status</th>
                                    <th width="200">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transaksi as $index => $item)
                                <tr class="animate-fade-in" style="animation-delay: {{ $index * 0.05 }}s">
                                    <td><span class="badge bg-light text-dark fw-bold">{{ $transaksi->firstItem() + $index }}</span></td>
                                    <td>{{ $item->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <div>
                                            <div class="fw-semibold">{{ $item->buyer->name }}</div>
                                            <small class="text-muted">{{ $item->buyer->email }}</small>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-primary">#TRX{{ str_pad($item->id, 5, '0', STR_PAD_LEFT) }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="product-icon me-2">
                                                <i class="bi bi-box-seam text-primary"></i>
                                            </div>
                                            <span>{{ $item->product->name }}</span>
                                        </div>
                                    </td>
                                    <td><span class="fw-bold text-success">Rp {{ number_format($item->total_price, 0, ',', '.') }}</span></td>
                                    <td>
                                        @if($item->paymentMethod)
                                            <div class="d-flex align-items-center">
                                                <div class="payment-icon me-2">
                                                    @if($item->paymentMethod->name == 'Transfer Bank')
                                                        <i class="bi bi-bank text-info"></i>
                                                    @elseif($item->paymentMethod->name == 'E-Wallet')
                                                        <i class="bi bi-wallet2 text-warning"></i>
                                                    @else
                                                        <i class="bi bi-credit-card text-success"></i>
                                                    @endif
                                                </div>
                                                <span>{{ $item->paymentMethod->name }}</span>
                                            </div>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($item->payment_status == 'pending')
                                            <span class="badge bg-warning d-flex align-items-center">
                                                <i class="bi bi-clock-history me-1" style="font-size: 10px;"></i> Berjalan
                                            </span>
                                        @elseif($item->payment_status == 'approved')
                                            <span class="badge bg-success d-flex align-items-center">
                                                <i class="bi bi-check-circle me-1" style="font-size: 10px;"></i> Selesai
                                            </span>
                                        @elseif($item->payment_status == 'declined')
                                            <span class="badge bg-danger d-flex align-items-center">
                                                <i class="bi bi-x-circle me-1" style="font-size: 10px;"></i> Dibatalkan
                                            </span>
                                        @elseif($item->payment_status == 'refund')
                                            <span class="badge bg-info d-flex align-items-center">
                                                <i class="bi bi-arrow-clockwise me-1" style="font-size: 10px;"></i> Refund
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('admin.transaksi.detail', $item->id) }}" class="btn btn-sm btn-outline-primary rounded-pill d-flex align-items-center">
                                                <i class="bi bi-eye me-1"></i> Detail
                                            </a>
                                            @if($item->payment_status == 'pending')
                                                <form action="{{ route('admin.transaksi.approve', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill d-flex align-items-center" title="Setujui Transaksi">
                                                        <i class="bi bi-check-lg me-1"></i> Setujui
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.transaksi.reject', $item->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger rounded-pill d-flex align-items-center" title="Tolak Transaksi">
                                                        <i class="bi bi-x-lg me-1"></i> Tolak
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                            <h5>Tidak ada data transaksi</h5>
                                            <p>Tidak ada transaksi yang sesuai dengan filter yang dipilih</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center p-3 border-top">
                        <div class="text-muted">
                            Menampilkan {{ $transaksi->firstItem() }} - {{ $transaksi->lastItem() }} dari {{ $transaksi->total() }} hasil
                        </div>
                        <div>
                            {{ $transaksi->links() }}
                        </div>
                    </div>
                </div>
            </div>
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
    
    /* Table styling */
    .table thead th {
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    
    .table tbody tr {
        transition: all 0.2s ease;
    }
    
    .table tbody tr:hover {
        background-color: rgba(0,123,255,0.05);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    
    /* Button styling */
    .btn {
        transition: all 0.2s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
    }
    
    /* Badge styling */
    .badge {
        font-weight: 500;
        padding: 0.375rem 0.75rem;
    }
    
    /* Input group styling */
    .input-group {
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        border-radius: 0.5rem;
        overflow: hidden;
    }
    
    .input-group input {
        border: none;
    }
    
    .input-group button {
        border: none;
        background-color: #f8f9fa;
    }
    
    /* Tab styling */
    .nav-tabs .nav-link {
        color: #6c757d;
        font-weight: 500;
        border: none;
        padding: 0.5rem 1rem;
        transition: all 0.3s ease;
    }
    
    .nav-tabs .nav-link:hover {
        color: #3b82f6;
        background-color: rgba(59, 130, 246, 0.05);
        border-radius: 0.375rem;
    }
    
    .nav-tabs .nav-link.active {
        color: #3b82f6;
        background-color: rgba(59, 130, 246, 0.1);
        border-radius: 0.375rem;
    }
    
    /* Pagination styling */
    .pagination .page-link {
        color: #3b82f6;
        border-radius: 0.375rem;
        margin: 0 2px;
        border: none;
    }
    
    .pagination .page-item.active .page-link {
        background-color: #3b82f6;
        color: white;
    }
    
    /* Card styling */
    .card {
        transition: all 0.3s ease;
    }
    
    /* Product icon styling */
    .product-icon, .payment-icon {
        width: 24px;
        height: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: rgba(59, 130, 246, 0.1);
    }
</style>
@endpush

@endsection