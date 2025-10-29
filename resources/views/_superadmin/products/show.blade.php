@extends('layout.layout')

@php
    $title = 'Super Admin';
    $subTitle = 'Detail Produk';
@endphp

@section('content')
<div class="card shadow-sm border-0 rounded-3 animate-fadeIn">
    <div class="card-body">
        <h5 class="mb-4 fw-bold text-primary">Detail Produk</h5>

        <div class="row g-4">
            <!-- Gambar Produk -->
            <div class="col-md-4 text-center">
                <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('images/no-image.png') }}"
                     alt="Produk"
                     class="img-fluid rounded shadow-sm product-img-detail">
            </div>

            <!-- Detail Produk -->
            <div class="col-md-8">
                <div class="product-detail-list">
                    <div class="detail-item"><span class="label">Pemilik</span> {{ $product->submiter->name ?? '-' }}</div>
                    <div class="detail-item"><span class="label">Produk</span> {{ $product->name }}</div>
                    <div class="detail-item"><span class="label">Harga</span> Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                    <div class="detail-item"><span class="label">Deskripsi</span> {{ $product->description ?: '-' }}</div>
                    <div class="detail-item"><span class="label">Status</span>
                        <span class="badge
                            @if($product->approval == 'pending') bg-warning text-dark
                            @elseif($product->approval == 'approved') bg-success
                            @elseif($product->approval == 'declined') bg-danger
                            @else bg-secondary
                            @endif">
                            {{ ucfirst($product->approval) }}
                        </span>
                    </div>
                    <div class="detail-item"><span class="label">Role Submitter</span>
                        @if($product->submiter?->role == 'traveler')
                            <span class="badge bg-info">Traveler</span>
                        @elseif($product->submiter?->role == 'customer')
                            <span class="badge bg-primary">Customer</span>
                        @else
                            <span class="badge bg-secondary">-</span>
                        @endif
                    </div>
                    <div class="detail-item"><span class="label">Dibuat Pada</span> {{ $product->created_at->format('d M Y H:i') }}</div>
                    <div class="detail-item"><span class="label">Terakhir Update</span> {{ $product->updated_at->format('d M Y H:i') }}</div>
                </div>
            </div>
        </div>

        <hr class="my-4">

        <!-- Tombol Aksi -->
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ route('superadmin.products.index') }}" class="btn btn-secondary shadow-sm btn-animate">
                <i class="mdi mdi-arrow-left"></i> Kembali
            </a>

            <div class="d-flex gap-2">
                <!-- Trigger Modal Setujui -->
                <button type="button" class="btn btn-success shadow-sm btn-animate" data-bs-toggle="modal" data-bs-target="#approveModal">
                    <i class="mdi mdi-check"></i> Setujui
                </button>

                <!-- Trigger Modal Tolak -->
                <button type="button" class="btn btn-danger shadow-sm btn-animate" data-bs-toggle="modal" data-bs-target="#rejectModal">
                    <i class="mdi mdi-close"></i> Tolak
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Setujui -->
<div class="modal fade custom-modal" id="approveModal" tabindex="-1" aria-labelledby="approveModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-3">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="approveModalLabel">Konfirmasi Persetujuan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin <strong>MENYETUJUI</strong> produk <em>{{ $product->name }}</em>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Batal</button>
        <form action="{{ route('superadmin.products.validate', $product->id) }}" method="POST">
            @csrf
            <input type="hidden" name="approval" value="approved">
            <button type="submit" class="btn btn-success shadow-sm">Ya, Setujui</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tolak -->
<div class="modal fade custom-modal" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg rounded-3">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="rejectModalLabel">Konfirmasi Penolakan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin <strong>MENOLAK</strong> produk <em>{{ $product->name }}</em>?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Batal</button>
        <form action="{{ route('superadmin.products.validate', $product->id) }}" method="POST">
            @csrf
            <input type="hidden" name="approval" value="declined">
            <button type="submit" class="btn btn-danger shadow-sm">Ya, Tolak</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('styles')
<style>
/* ===== Detail Produk Dark Mode Fix ===== */
body[data-theme="dark"] .card {
    background-color: #1e293b !important;
    color: #e2e8f0 !important;
    border-color: rgba(255,255,255,0.08) !important;
}

/* Style list detail produk */
.product-detail-list {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    overflow: hidden;
    background-color: #f9fafb;
}
.product-detail-list .detail-item {
    display: flex;
    padding: 10px 15px;
    border-bottom: 1px solid #dee2e6;
    align-items: center;
}
.product-detail-list .detail-item:last-child {
    border-bottom: none;
}
.product-detail-list .label {
    width: 130px;
    font-weight: 600;
    color: #495057;
}

/* Dark mode */
body[data-theme="dark"] .product-detail-list {
    background-color: #1e293b;
    border-color: rgba(255,255,255,0.08);
}
body[data-theme="dark"] .product-detail-list .detail-item {
    border-color: rgba(255,255,255,0.1);
}
body[data-theme="dark"] .product-detail-list .label {
    color: #e2e8f0;
}

/* Badge role */
body[data-theme="dark"] .badge.bg-info {
    background-color: #0284c7 !important;
    color: #fff !important;
}
body[data-theme="dark"] .badge.bg-primary {
    background-color: #0369a1 !important;
    color: #fff !important;
}
body[data-theme="dark"] .badge.bg-secondary {
    background-color: #64748b !important;
    color: #fff !important;
}

/* Status approval badge */
body[data-theme="dark"] .badge.bg-success { background-color: #16a34a !important; }
body[data-theme="dark"] .badge.bg-warning { background-color: #facc15 !important; color: #1f2937 !important; }
body[data-theme="dark"] .badge.bg-danger { background-color: #dc2626 !important; }

/* Gambar produk */
body[data-theme="dark"] .product-img-detail {
    border: 1px solid rgba(255,255,255,0.08);
}

/* Tombol */
body[data-theme="dark"] .btn-secondary {
    background-color: #334155 !important;
    color: #e2e8f0 !important;
    border-color: rgba(255,255,255,0.08) !important;
}
body[data-theme="dark"] .btn-success {
    background-color: #16a34a !important;
    border-color: #16a34a !important;
}
body[data-theme="dark"] .btn-danger {
    background-color: #dc2626 !important;
    border-color: #dc2626 !important;
}

/* Modal */
body[data-theme="dark"] .modal-content {
    background-color: #1e293b !important;
    color: #e2e8f0 !important;
    border: 1px solid rgba(255,255,255,0.08);
}
body[data-theme="dark"] .modal-header.bg-success {
    background-color: #16a34a !important;
    color: #fff !important;
}
body[data-theme="dark"] .modal-header.bg-danger {
    background-color: #dc2626 !important;
    color: #fff !important;
}
body[data-theme="dark"] .btn-light {
    background-color: #334155 !important;
    color: #e2e8f0 !important;
    border-color: rgba(255,255,255,0.08) !important;
}
</style>
@endpush
