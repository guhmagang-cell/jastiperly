@extends('layout.layout')
@php
    $title = 'Super Admin';
    $subTitle = 'Edit Refund';
@endphp

@section('content')
<div class="card shadow-lg border-0 rounded-4 animate-fade-in-up">
    <div class="card-body p-4">
        <!-- Header dengan animasi -->
        <div class="d-flex justify-content-between align-items-center mb-4 animate-fade-in" style="animation-delay: 0.1s;">
            <h5 class="mb-0 fw-bold text-info d-flex align-items-center">
                <iconify-icon icon="mdi:pencil-box-outline" class="me-2 animate-pulse-slow"></iconify-icon>
                Edit Refund
            </h5>
        </div>

        <!-- Form dengan animasi -->
        <form action="{{ route('superadmin.refunds.update', $refund->id) }}" 
              method="POST" class="needs-validation" novalidate id="refundForm">
            @csrf
            @method('PUT')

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
                        <div class="col-12 animate-fade-in-left" style="animation-delay: 0.3s;">
                            <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:status" width="18" height="18" class="text-info"></iconify-icon>
                                </span>
                                <select name="status" class="form-select form-select-focus shadow-sm rounded-3" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="pending"  {{ $refund->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ $refund->status == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ $refund->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 animate-fade-in-up" style="animation-delay: 0.4s;">
                            <label class="form-label fw-semibold">Alasan Refund</label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light align-items-start" style="padding-top: 12px;">
                                    <iconify-icon icon="mdi:text-box" width="18" height="18" class="text-info"></iconify-icon>
                                </span>
                                <textarea name="reason" class="form-control form-control-focus shadow-sm rounded-3" 
                                          rows="3" placeholder="Tulis alasan refund...">{{ old('reason', $refund->reason) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="d-flex justify-content-between align-items-center mt-4 animate-fade-in-up" style="animation-delay: 0.5s;">
                <a href="{{ route('superadmin.refunds.show', $refund->id) }}" 
                   class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 btn-hover-scale">
                    <iconify-icon icon="mdi:close-circle" width="18" height="18"></iconify-icon>
                    Batal
                </a>
                <button type="submit" class="btn btn-info d-inline-flex align-items-center gap-2 btn-hover-scale" id="submitBtn">
                    <iconify-icon icon="mdi:content-save-outline" width="18" height="18"></iconify-icon>
                    <span id="submitText">Simpan Perubahan</span>
                </button>
            </div>
        </form>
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
    
    /* Efek Focus pada Input */
    .input-group-focus .form-control:focus,
    .input-group-focus .form-select:focus,
    .input-group-focus textarea:focus {
        border-color: #0ea5e9;
        box-shadow: 0 0 0 0.25rem rgba(14, 165, 233, 0.25);
    }
    
    /* Loading Spinner */
    .spinner {
        display: inline-block;
        width: 1rem;
        height: 1rem;
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 50%;
        border-top-color: #fff;
        animation: spin 1s ease-in-out infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Konsistensi input & tombol kotak */
    .form-control, .form-select, .btn {
        border-radius: 0.4rem !important; /* kotak tapi sedikit rounded */
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Form validation
        const forms = document.querySelectorAll('.needs-validation');
        Array.from(forms).forEach(form => {
            form.addEventListener('submit', event => {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                } else {
                    // Tampilkan loading saat submit
                    const submitBtn = document.getElementById('submitBtn');
                    const submitText = document.getElementById('submitText');
                    
                    // Disable button dan tampilkan loading
                    submitBtn.disabled = true;
                    submitText.innerHTML = '<span class="spinner me-2"></span> Menyimpan...';
                }
                form.classList.add('was-validated');
            }, false);
        });
    });
</script>
@endpush
@endsection