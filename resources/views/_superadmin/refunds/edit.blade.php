@extends('layout.layout')
@php
    $title = 'Super Admin';
    $subTitle = 'Edit Refund';
@endphp

@section('content')
<div class="container-fluid py-4 px-4 px-md-5"> {{-- ✅ Tambah padding horizontal biar nggak mepet --}}
    <div class="card shadow-sm border-0 rounded-4 mx-auto" style="max-width: 1000px;"> {{-- ✅ Lebar ideal & center --}}
        <div class="card-body p-4 p-md-5">
            
            <!-- Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <h5 class="fw-bold text-primary mb-2 mb-md-0 d-flex align-items-center">
                    <i class="bi bi-arrow-clockwise me-2"></i> Edit Refund
                </h5>
                <a href="{{ route('superadmin.refunds.index') }}" 
                   class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-2 shadow-sm">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </div>

            <!-- Form -->
            <form action="{{ route('superadmin.refunds.update', $refund->id) }}" method="POST" class="needs-validation" novalidate>
                @csrf
                @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select shadow-sm" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="pending"  {{ $refund->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ $refund->status == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $refund->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                        <div class="invalid-feedback">Status wajib dipilih.</div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Pengajuan</label>
                        <input type="text" class="form-control bg-light shadow-sm" 
                               value="{{ $refund->created_at?->format('d-m-Y H:i') ?? '-' }}" readonly>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Alasan Refund</label>
                        <textarea name="reason" class="form-control shadow-sm" rows="4" placeholder="Tulis alasan refund...">{{ old('reason', $refund->reason) }}</textarea>
                    </div>
                </div>

                <!-- Tombol -->
                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('superadmin.refunds.show', $refund->id) }}" 
                       class="btn btn-outline-secondary px-3 d-flex align-items-center gap-2">
                        <i class="bi bi-x-lg"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary px-3 d-flex align-items-center gap-2" id="submitBtn">
                        <i class="bi bi-save"></i>
                        <span id="submitText">Simpan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- STYLE --}}
@push('styles')
<style>
    /* Form & Button Style */
    .form-control, .form-select {
        border-radius: 0.5rem !important;
        transition: box-shadow 0.2s ease, border-color 0.2s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.25);
    }
    .btn {
        border-radius: 0.5rem !important;
        transition: all 0.2s ease;
    }
    .btn:hover { transform: translateY(-1px); }

    /* Mode Gelap */
    [data-bs-theme="dark"] .card {
        background-color: #1e293b !important;
        color: #f1f5f9 !important;
    }
    [data-bs-theme="dark"] .form-control,
    [data-bs-theme="dark"] .form-select {
        background-color: #2b3648 !important;
        color: #f3f4f6 !important;
        border-color: #475569 !important;
    }
    [data-bs-theme="dark"] .form-control::placeholder,
    [data-bs-theme="dark"] textarea::placeholder {
        color: #9ca3af !important;
    }
    [data-bs-theme="dark"] .btn-outline-secondary {
        color: #d1d5db;
        border-color: #4b5563;
    }
    [data-bs-theme="dark"] .btn-outline-secondary:hover {
        background-color: #374151;
        color: #fff;
    }

    /* Perataan card */
    @media (min-width: 1400px) {
        .container-fluid {
            max-width: 1300px; /* ✅ Biar tampak seimbang seperti halaman transaksi */
        }
    }
</style>
@endpush

{{-- SCRIPT --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('.needs-validation');
    form.addEventListener('submit', e => {
        if (!form.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
        } else {
            const btn = document.getElementById('submitBtn');
            const txt = document.getElementById('submitText');
            btn.disabled = true;
            txt.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';
        }
        form.classList.add('was-validated');
    });
});
</script>
@endpush
@endsection
