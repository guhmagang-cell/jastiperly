@extends('layout.layout')
@php
    $title = 'Super Admin';
    $subTitle = 'Detail Refund';
@endphp

@section('content')
<div class="container-fluid py-4 px-4 px-md-5">
    <div class="card shadow-lg border-0 rounded-4 animate-fade-in-up mx-auto" style="max-width: 1100px;">
        <div class="card-body p-4 p-md-5">
            <!-- Header -->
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

                    <button type="button" class="btn btn-danger d-inline-flex align-items-center gap-2 btn-hover-scale" 
                            data-bs-toggle="modal" data-bs-target="#deleteModal">
                        <iconify-icon icon="mdi:delete" width="18" height="18"></iconify-icon>
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* 🌙 Dark Mode Support */
    [data-bs-theme="dark"] .bg-light {
        background-color: #2b2b2b !important;
        color: #f3f4f6 !important;
    }

    [data-bs-theme="dark"] .text-muted {
        color: #9ca3af !important;
    }

    [data-bs-theme="dark"] .card {
        background-color: #1f1f1f !important;
        color: #f3f4f6 !important;
    }

    [data-bs-theme="dark"] .card-header {
        background: linear-gradient(135deg, #2563eb, #1e40af) !important;
        color: #fff !important;
    }

    [data-bs-theme="dark"] .btn-outline-secondary {
        color: #d1d5db;
        border-color: #4b5563;
    }
    [data-bs-theme="dark"] .btn-outline-secondary:hover {
        background-color: #374151;
        color: #fff;
    }

    [data-bs-theme="dark"] .badge.bg-warning {
        background-color: #facc15 !important;
        color: #1e293b !important;
    }
    [data-bs-theme="dark"] .badge.bg-success {
        background-color: #16a34a !important;
    }
    [data-bs-theme="dark"] .badge.bg-danger {
        background-color: #dc2626 !important;
    }

    /* ✨ Animations & Transitions */
    .animate-fade-in-up {
        opacity: 0;
        transform: translateY(10px);
        animation: fadeInUp 0.4s ease forwards;
    }
    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .btn-hover-scale:hover {
        transform: scale(1.03);
        transition: transform 0.2s ease;
    }

    body, .card, .btn, .form-control {
        transition: background-color 0.3s ease, color 0.3s ease, border-color 0.3s ease;
    }
</style>
@endpush
@endsection
