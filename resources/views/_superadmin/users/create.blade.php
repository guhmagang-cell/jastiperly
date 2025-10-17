@extends('layout.layout')
@php
    $title = 'Super Admin';
    $subTitle = 'Tambah Pengguna Baru';
@endphp

@section('content')
<div class="card h-100 shadow-lg rounded-4 animate-fade-in-up">
    <div class="card-body p-4">
        <!-- Header dengan animasi -->
        <div class="d-flex justify-content-between align-items-center mb-4 animate-fade-in" style="animation-delay: 0.1s;">
            <div>
                <h5 class="mb-1 fw-bold text-primary">Tambah Pengguna Baru</h5>
                <p class="text-muted mb-0">Isi form di bawah untuk menambahkan pengguna baru ke sistem</p>
            </div>
            <a href="{{ route('superadmin.users.index', ['role' => $role ?? 'traveler']) }}" 
               class="btn btn-secondary d-inline-flex align-items-center gap-2 btn-hover-scale">
                <iconify-icon icon="mdi:arrow-left" width="18" height="18"></iconify-icon>
                Kembali
            </a>
        </div>

        <!-- Form dengan animasi -->
        <form action="{{ route('superadmin.users.store') }}" method="POST" class="needs-validation" novalidate id="userForm">
            @csrf
            
            <!-- Informasi Dasar dengan animasi -->
            <div class="card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 0.2s;">
                <div class="card-header bg-gradient-primary text-white py-3">
                    <h6 class="mb-0 d-flex align-items-center gap-2">
                        <iconify-icon icon="mdi:account-circle" class="animate-pulse-slow"></iconify-icon>
                        Informasi Dasar
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 animate-fade-in-left" style="animation-delay: 0.3s;">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:account" width="18" height="18" class="text-primary"></iconify-icon>
                                </span>
                                <input type="text" 
                                       class="form-control form-control-focus @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       required 
                                       value="{{ old('name') }}"
                                       placeholder="Masukkan nama lengkap">
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6 animate-fade-in-right" style="animation-delay: 0.4s;">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:email" width="18" height="18" class="text-primary"></iconify-icon>
                                </span>
                                <input type="email" 
                                       class="form-control form-control-focus @error('email') is-invalid @enderror" 
                                       id="email" 
                                       name="email" 
                                       required 
                                       value="{{ old('email') }}"
                                       placeholder="nama@example.com">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Keamanan dengan animasi -->
            <div class="card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 0.5s;">
                <div class="card-header bg-gradient-primary text-white py-3">
                    <h6 class="mb-0 d-flex align-items-center gap-2">
                        <iconify-icon icon="mdi:shield-lock" class="animate-pulse-slow"></iconify-icon>
                        Keamanan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 animate-fade-in-left" style="animation-delay: 0.6s;">
                            <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:lock" width="18" height="18" class="text-primary"></iconify-icon>
                                </span>
                                <input type="password" 
                                       class="form-control form-control-focus @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       required
                                       placeholder="Minimal 8 karakter">
                                <button class="btn btn-outline-secondary toggle-password border-start-0" type="button" data-target="#password">
                                    <iconify-icon icon="mdi:eye" width="18" height="18"></iconify-icon>
                                </button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Password minimal 8 karakter</div>
                        </div>
                        
                        <div class="col-md-6 animate-fade-in-right" style="animation-delay: 0.7s;">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:lock-check" width="18" height="18" class="text-primary"></iconify-icon>
                                </span>
                                <input type="password" 
                                       class="form-control form-control-focus @error('password_confirmation') is-invalid @enderror" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       required
                                       placeholder="Ulangi password">
                                <button class="btn btn-outline-secondary toggle-password border-start-0" type="button" data-target="#password_confirmation">
                                    <iconify-icon icon="mdi:eye" width="18" height="18"></iconify-icon>
                                </button>
                                @error('password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Role & Pengaturan dengan animasi -->
            <div class="card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 0.8s;">
                <div class="card-header bg-gradient-primary text-white py-3">
                    <h6 class="mb-0 d-flex align-items-center gap-2">
                        <iconify-icon icon="mdi:shield-account" class="animate-pulse-slow"></iconify-icon>
                        Role & Pengaturan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 animate-fade-in-left" style="animation-delay: 0.9s;">
                            <label for="role" class="form-label fw-semibold">Role Pengguna <span class="text-danger">*</span></label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:badge-account" width="18" height="18" class="text-primary"></iconify-icon>
                                </span>
                                <select class="form-select form-select-focus @error('role') is-invalid @enderror" 
                                        id="role" 
                                        name="role" 
                                        required>
                                    <option value="">Pilih role pengguna</option>
                                    <option value="traveler" {{ old('role') == 'traveler' ? 'selected' : '' }}>Traveler</option>
                                    <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Penitip</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="finance" {{ old('role') == 'finance' ? 'selected' : '' }}>Finance</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-text">Pilih role yang sesuai untuk pengguna baru</div>
                        </div>
                        
                        <div class="col-md-6 animate-fade-in-right" style="animation-delay: 1.0s;">
                            <label class="form-label fw-semibold">Status Akun</label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:account-check" width="18" height="18" class="text-success"></iconify-icon>
                                </span>
                                <input type="text" 
                                       class="form-control form-control-focus" 
                                       value="Aktif" 
                                       readonly 
                                       placeholder="Status akun">
                            </div>
                            <div class="form-text">Akun baru akan otomatis aktif</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi dengan animasi -->
            <div class="d-flex justify-content-between align-items-center mt-4 animate-fade-in-up" style="animation-delay: 1.1s;">
                <a href="{{ route('superadmin.users.index', ['role' => $role ?? 'traveler']) }}" 
                   class="btn btn-secondary d-inline-flex align-items-center gap-2 btn-hover-scale">
                    <iconify-icon icon="mdi:close-circle" width="18" height="18"></iconify-icon>
                    Batal
                </a>
                <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 btn-hover-scale" id="submitBtn">
                    <iconify-icon icon="mdi:content-save" width="18" height="18"></iconify-icon>
                    <span id="submitText">Simpan Pengguna</span>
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
    .bg-gradient-primary {
        background: linear-gradient(90deg, #4f46e5 0%, #7c3aed 100%);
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
    .input-group-focus .form-select:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 0.25rem rgba(79, 70, 229, 0.25);
    }
    
    /* Toggle Password */
    .toggle-password {
        border-left: none;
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
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Toggle password visibility
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function() {
                const target = document.querySelector(this.getAttribute('data-target'));
                const icon = this.querySelector('iconify-icon');
                
                if (target.type === 'password') {
                    target.type = 'text';
                    icon.setAttribute('icon', 'mdi:eye-off');
                } else {
                    target.type = 'password';
                    icon.setAttribute('icon', 'mdi:eye');
                }
            });
        });
        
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