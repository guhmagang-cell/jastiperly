@extends('layout.layout')

@php
    $title = 'Super Admin';
    $subTitle = 'Edit Pengguna';
@endphp

@section('content')
<div class="card shadow border-0 rounded-4 animate-fade-in-up overflow-hidden">
    <div class="card-header bg-transparent border-bottom d-flex align-items-center py-3 px-4">
        <i class="mdi mdi-account-edit-outline text-primary fs-5 me-2"></i>
        <h5 class="mb-0 fw-semibold dark-text">Edit Pengguna</h5>
    </div>

    <div class="card-body p-4">
        <form action="{{ route('superadmin.users.update', $user) }}" method="POST" class="needs-validation" novalidate>
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="name" 
                       value="{{ old('name', $user->name) }}" 
                       class="form-control form-control-lg input-elegant" 
                       placeholder="Masukkan nama lengkap" required>
                <div class="invalid-feedback">Nama wajib diisi.</div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" 
                       value="{{ old('email', $user->email) }}" 
                       class="form-control form-control-lg input-elegant" 
                       placeholder="nama@email.com" required>
                <div class="invalid-feedback">Email wajib diisi.</div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Role</label>
                <select name="role" class="form-select form-select-lg input-elegant" required>
                    <option value="traveler" {{ $user->role == 'traveler' ? 'selected' : '' }}>Traveler</option>
                    <option value="customer" {{ $user->role == 'customer' ? 'selected' : '' }}>Penitip</option>
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="finance" {{ $user->role == 'finance' ? 'selected' : '' }}>Finance</option>
                </select>
                <div class="invalid-feedback">Pilih salah satu role.</div>
            </div>

            <div class="d-flex gap-2 mt-4 justify-content-end">
                <a href="{{ route('superadmin.users.index', ['role' => $user->role]) }}" 
                   class="btn btn-outline-secondary px-4 py-2 fw-semibold shadow-sm btn-soft">
                    <i class="mdi mdi-arrow-left me-1"></i> Batal
                </a>
                <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold shadow-sm btn-soft">
                    <i class="mdi mdi-content-save-outline me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
/* ==== ANIMASI ==== */
.animate-fade-in-up {
    animation: fadeInUp 0.5s ease-in-out;
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ==== UMUM ==== */
.card {
    border-radius: 14px;
    overflow: hidden;
}
.card-header {
    font-weight: 600;
    border-bottom: 1px solid rgba(0,0,0,0.05);
    background: transparent;
}

/* ==== INPUT ==== */
.input-elegant {
    border-radius: 10px;
    border: 1px solid #d1d5db;
    transition: all 0.25s ease;
    font-size: 0.95rem;
    padding: 0.65rem 0.9rem;
    background-color: #fff;
}
.input-elegant:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.15rem rgba(59,130,246,0.25);
}
.input-elegant::placeholder {
    color: #9ca3af;
}

/* ==== BUTTON ==== */
.btn-soft {
    border-radius: 8px;
    transition: all 0.25s ease;
}
.btn-soft:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* ==== MODE GELAP ==== */
body[data-theme="dark"] {
    --dark-bg: #0e1218;
    --dark-card: #181d25;
    --dark-input: #212833;
    --dark-border: rgba(255,255,255,0.08);
    --dark-text: #e5e7eb;
    --dark-muted: #9ca3af;
    --dark-primary: #3b82f6;
}

/* Background dasar halaman */
body[data-theme="dark"] {
    background-color: var(--dark-bg) !important;
}

/* Card */
body[data-theme="dark"] .card {
    background-color: var(--dark-card) !important;
    color: var(--dark-text) !important;
    border-color: var(--dark-border) !important;
    box-shadow: 0 2px 12px rgba(0,0,0,0.4);
}

/* Header */
body[data-theme="dark"] .card-header {
    border-color: var(--dark-border) !important;
    background-color: transparent !important;
}

/* Input & Select */
body[data-theme="dark"] .input-elegant,
body[data-theme="dark"] .form-control,
body[data-theme="dark"] .form-select {
    background-color: var(--dark-input) !important;
    color: var(--dark-text) !important;
    border-color: var(--dark-border) !important;
}
body[data-theme="dark"] .input-elegant::placeholder {
    color: var(--dark-muted) !important;
}
body[data-theme="dark"] .input-elegant:focus {
    border-color: var(--dark-primary) !important;
    box-shadow: 0 0 0 0.15rem rgba(59,130,246,0.25);
}

/* Label & Feedback */
body[data-theme="dark"] .form-label {
    color: var(--dark-text) !important;
}
body[data-theme="dark"] .invalid-feedback {
    color: #f87171 !important;
}

/* Tombol */
body[data-theme="dark"] .btn-outline-secondary {
    color: var(--dark-text) !important;
    border-color: var(--dark-border) !important;
    background-color: transparent !important;
}
body[data-theme="dark"] .btn-outline-secondary:hover {
    background-color: #2a323f !important;
    color: #f8fafc !important;
}
body[data-theme="dark"] .btn-primary {
    background-color: var(--dark-primary) !important;
    border-color: var(--dark-primary) !important;
}

/* Penataan ruang */
.card-body {
    padding: 2rem 2.25rem !important;
}
.form-label {
    margin-bottom: 0.4rem;
}
.mb-3, .mb-4 {
    margin-bottom: 1.25rem !important;
}
</style>
@endpush


@push('scripts')
<script>
(() => {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>
@endpush
@endsection
