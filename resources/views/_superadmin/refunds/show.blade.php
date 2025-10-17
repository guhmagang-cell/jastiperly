@extends('layout.layout')
@php
    $title = 'Super Admin';
    $subTitle = 'Detail Refund';
@endphp

@section('content')
<div class="card shadow-lg border-0 rounded-4 animate-fade-in-up">
    <div class="card-body p-4">
        <!-- Header dengan animasi -->
        <div class="d-flex justify-content-between align-items-center mb-4 animate-fade-in" style="animation-delay: 0.1s;">
            <h5 class="mb-0 fw-bold text-info d-flex align-items-center">
                <iconify-icon icon="mdi:receipt-text-outline" class="me-2 animate-pulse-slow"></iconify-icon>
                Detail Refund
            </h5>
            <a href="{{ route('superadmin.refunds.index') }}" 
               class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 btn-hover-scale">
                <iconify-icon icon="mdi:arrow-left" width="18" height="18"></iconify-icon>
                Kembali
            </a>
        </div>

        <!-- Informasi Refund -->
        <div class="card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 0.2s;">
            <div class="card-header bg-gradient-info text-white py-3">
                <h6 class="mb-0 d-flex align-items-center gap-2">
                    <iconify-icon icon="mdi:information-outline" class="animate-pulse-slow"></iconify-icon>
                    Informasi Refund
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6 animate-fade-in-left" style="animation-delay: 0.3s;">
                        <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-3">
                            <iconify-icon icon="mdi:identifier" width="24" height="24" class="text-info me-3"></iconify-icon>
                            <div>
                                <small class="text-muted d-block">ID Refund</small>
                                <span class="fw-semibold">#{{ $refund->id }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 animate-fade-in-right" style="animation-delay: 0.4s;">
                        <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-3">
                            <iconify-icon icon="mdi:status" width="24" height="24" class="text-info me-3"></iconify-icon>
                            <div>
                                <small class="text-muted d-block">Status</small>
                                <span class="badge 
                                    @if($refund->status == 'pending') bg-warning text-dark
                                    @elseif($refund->status == 'approved') bg-success
                                    @else bg-danger
                                    @endif">
                                    {{ ucfirst($refund->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Transaksi -->
        <div class="card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 0.5s;">
            <div class="card-header bg-gradient-info text-white py-3">
                <h6 class="mb-0 d-flex align-items-center gap-2">
                    <iconify-icon icon="mdi:swap-horizontal" class="animate-pulse-slow"></iconify-icon>
                    Informasi Transaksi
                </h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6 animate-fade-in-left" style="animation-delay: 0.6s;">
                        <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-3">
                            <iconify-icon icon="mdi:account" width="24" height="24" class="text-info me-3"></iconify-icon>
                            <div>
                                <small class="text-muted d-block">Pembeli</small>
                                <span class="fw-semibold">{{ $refund->buyTransaction->buyer->name ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 animate-fade-in-right" style="animation-delay: 0.7s;">
                        <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-3">
                            <iconify-icon icon="mdi:account-tie" width="24" height="24" class="text-info me-3"></iconify-icon>
                            <div>
                                <small class="text-muted d-block">Traveler</small>
                                <span class="fw-semibold">{{ $refund->buyTransaction->traveler->name ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 animate-fade-in-left" style="animation-delay: 0.8s;">
                        <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-3">
                            <iconify-icon icon="mdi:package-variant" width="24" height="24" class="text-info me-3"></iconify-icon>
                            <div>
                                <small class="text-muted d-block">Produk</small>
                                <span class="fw-semibold">{{ $refund->buyTransaction->product->name ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 animate-fade-in-right" style="animation-delay: 0.9s;">
                        <div class="d-flex align-items-center p-3 bg-light rounded-3 mb-3">
                            <iconify-icon icon="mdi:credit-card" width="24" height="24" class="text-info me-3"></iconify-icon>
                            <div>
                                <small class="text-muted d-block">Metode Pembayaran</small>
                                <span class="fw-semibold">{{ $refund->buyTransaction->paymentMethod->name ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alasan Refund -->
        <div class="card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 1.0s;">
            <div class="card-header bg-gradient-info text-white py-3">
                <h6 class="mb-0 d-flex align-items-center gap-2">
                    <iconify-icon icon="mdi:text-box" class="animate-pulse-slow"></iconify-icon>
                    Alasan Refund
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex p-3 bg-light rounded-3 animate-fade-in-up" style="animation-delay: 1.1s;">
                    <iconify-icon icon="mdi:comment-text-outline" width="24" height="24" class="text-info me-3 mt-1"></iconify-icon>
                    <div class="flex-grow-1">
                        <span class="fw-semibold">{{ $refund->reason ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Informasi Waktu -->
        <div class="card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 1.2s;">
            <div class="card-header bg-gradient-info text-white py-3">
                <h6 class="mb-0 d-flex align-items-center gap-2">
                    <iconify-icon icon="mdi:clock-outline" class="animate-pulse-slow"></iconify-icon>
                    Informasi Waktu
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex p-3 bg-light rounded-3 animate-fade-in-up" style="animation-delay: 1.3s;">
                    <iconify-icon icon="mdi:calendar" width="24" height="24" class="text-info me-3"></iconify-icon>
                    <div>
                        <small class="text-muted d-block">Tanggal Dibuat</small>
                        <span class="fw-semibold">{{ $refund->created_at->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi -->
        <div class="d-flex justify-content-end mt-4 animate-fade-in-up" style="animation-delay: 1.4s;">
            <div class="d-flex gap-2">
                <a href="{{ route('superadmin.refunds.edit', $refund->id) }}" 
                   class="btn btn-warning d-inline-flex align-items-center gap-2 btn-hover-scale">
                    <iconify-icon icon="mdi:pencil" width="18" height="18"></iconify-icon>
                    Edit
                </a>

                <!-- Trigger Modal Hapus -->
                <button type="button" class="btn btn-danger d-inline-flex align-items-center gap-2 btn-hover-scale" 
                        data-bs-toggle="modal" data-bs-target="#deleteModal">
                    <iconify-icon icon="mdi:delete" width="18" height="18"></iconify-icon>
                    Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade custom-modal" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-animate">
    <div class="modal-content border-0 shadow-lg rounded-4">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="d-flex align-items-center">
            <iconify-icon icon="mdi:alert-circle" width="48" height="48" class="text-danger me-3"></iconify-icon>
            <div>
                Apakah Anda yakin ingin <strong>MENGHAPUS</strong> refund <em>#{{ $refund->id }}</em>?
                <p class="mb-0 text-muted mt-2">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light d-inline-flex align-items-center gap-2 btn-hover-scale" data-bs-dismiss="modal">
            <iconify-icon icon="mdi:close-circle" width="18" height="18"></iconify-icon>
            Batal
        </button>
        <form action="{{ route('superadmin.refunds.destroy', $refund->id) }}" method="POST" class="m-0">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger d-inline-flex align-items-center gap-2 btn-hover-scale">
                <iconify-icon icon="mdi:delete" width="18" height="18"></iconify-icon>
                Ya, Hapus
            </button>
        </form>
      </div>
    </div>
  </div>
</div>

@push('styles')
<style>
    /* Animasi Fade In Up */
    .animate-fade-in-up {
        opacity: 0;
        transform: translateY(20px);
        animation: fadeInUp 0.6s ease forwards;
    }
    
    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Animasi Fade In */
    .animate-fade-in {
        opacity: 0;
        animation: fadeIn 0.6s ease forwards;
    }
    
    @keyframes fadeIn {
        to {
            opacity: 1;
        }
    }
    
    /* Animasi Fade In Left */
    .animate-fade-in-left {
        opacity: 0;
        transform: translateX(-20px);
        animation: fadeInLeft 0.5s ease forwards;
    }
    
    @keyframes fadeInLeft {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    /* Animasi Fade In Right */
    .animate-fade-in-right {
        opacity: 0;
        transform: translateX(20px);
        animation: fadeInRight 0.5s ease forwards;
    }
    
    @keyframes fadeInRight {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    /* Animasi Pulse Slow */
    .animate-pulse-slow {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
    
    /* Gradien Header */
    .bg-gradient-info {
        background: linear-gradient(90deg, #0ea5e9 0%, #0284c7 100%);
    }
    
    /* Efek Hover pada Kartu */
    .card-hover {
        transition: all 0.3s ease;
    }
    
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }
    
    /* Efek Hover pada Tombol */
    .btn-hover-scale {
        transition: all 0.2s ease;
    }
    
    .btn-hover-scale:hover {
        transform: scale(1.05);
    }
    
    /* Modal Animasi */
    .modal-animate .modal-dialog {
        transform: scale(0.8);
        opacity: 0;
        transition: all 0.3s ease;
    }
    
    .modal.show .modal-animate .modal-dialog {
        transform: scale(1);
        opacity: 1;
    }
</style>
@endpush
@endsection