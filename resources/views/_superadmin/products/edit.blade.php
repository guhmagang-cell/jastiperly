@extends('layout.layout')
@php
    $title = 'Super Admin';
    $subTitle = 'Edit Produk';
@endphp

@section('content')
<div class="card shadow-lg border-0 rounded-4 animate-fade-in-up">
    <div class="card-body p-4">
        <!-- Header dengan animasi -->
        <div class="d-flex justify-content-between align-items-center mb-4 animate-fade-in" style="animation-delay: 0.1s;">
            <h5 class="mb-0 fw-bold text-warning d-flex align-items-center">
                <iconify-icon icon="mdi:pencil-box-outline" class="me-2 animate-pulse-slow"></iconify-icon>
                Edit Produk
            </h5>
            <a href="{{ route('superadmin.products.index') }}" 
               class="btn btn-secondary d-inline-flex align-items-center gap-2 btn-hover-scale">
                <iconify-icon icon="mdi:arrow-left" width="18" height="18"></iconify-icon>
                Kembali
            </a>
        </div>

        <!-- Form dengan animasi -->
        <form action="{{ route('superadmin.products.update', $product->id) }}" 
              method="POST" enctype="multipart/form-data" class="needs-validation" novalidate id="productForm">
            @csrf
            @method('PUT')

            <!-- Hidden Submitter ID -->
            <input type="hidden" name="submiter_id" value="{{ old('submiter_id', $product->submiter_id) }}">

            <!-- Informasi Dasar -->
            <div class="card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 0.2s;">
                <div class="card-header bg-gradient-warning text-white py-3">
                    <h6 class="mb-0 d-flex align-items-center gap-2">
                        <iconify-icon icon="mdi:information-outline" class="animate-pulse-slow"></iconify-icon>
                        Informasi Dasar
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 animate-fade-in-left" style="animation-delay: 0.3s;">
                            <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:tag" width="18" height="18" class="text-warning"></iconify-icon>
                                </span>
                                <input type="text" name="name" 
                                       class="form-control form-control-focus @error('name') is-invalid @enderror" 
                                       value="{{ old('name', $product->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 animate-fade-in-right" style="animation-delay: 0.4s;">
                            <label class="form-label fw-semibold">Harga <span class="text-danger">*</span></label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:currency-usd" width="18" height="18" class="text-warning"></iconify-icon>
                                </span>
                                <input type="number" step="0.01" name="price" 
                                       class="form-control form-control-focus @error('price') is-invalid @enderror" 
                                       value="{{ old('price', $product->price) }}" required>
                                @error('price')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-12 animate-fade-in-up" style="animation-delay: 0.5s;">
                            <label class="form-label fw-semibold">Deskripsi Produk <span class="text-danger">*</span></label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light align-items-start" style="padding-top: 12px;">
                                    <iconify-icon icon="mdi:text-box" width="18" height="18" class="text-warning"></iconify-icon>
                                </span>
                                <textarea name="description" rows="3" 
                                          class="form-control form-control-focus @error('description') is-invalid @enderror"
                                          required>{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kategori & Submitter -->
            <div class="card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 0.6s;">
                <div class="card-header bg-gradient-warning text-white py-3">
                    <h6 class="mb-0 d-flex align-items-center gap-2">
                        <iconify-icon icon="mdi:account-group" class="animate-pulse-slow"></iconify-icon>
                        Kategori & Submitter
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 animate-fade-in-left" style="animation-delay: 0.7s;">
                            <label class="form-label fw-semibold">Role Submitter <span class="text-danger">*</span></label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:shield-account" width="18" height="18" class="text-warning"></iconify-icon>
                                </span>
                                <select name="role" class="form-select form-select-focus @error('role') is-invalid @enderror" required>
                                    <option value="">-- Pilih Role --</option>
                                    <option value="traveler" {{ old('role', $product->role) == 'traveler' ? 'selected' : '' }}>Traveler</option>
                                    <option value="customer" {{ old('role', $product->role) == 'customer' ? 'selected' : '' }}>Customer</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <small class="text-muted d-block mt-2">Nama pengguna baru (opsional):</small>
                            <div class="input-group input-group-focus mt-1">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:account-plus" width="18" height="18" class="text-warning"></iconify-icon>
                                </span>
                                <input type="text" name="new_submitter_name" 
                                       class="form-control form-control-focus @error('new_submitter_name') is-invalid @enderror"
                                       placeholder="Masukkan nama pengguna baru"
                                       value="{{ old('new_submitter_name') }}">
                                @error('new_submitter_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 animate-fade-in-right" style="animation-delay: 0.8s;">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:folder-open" width="18" height="18" class="text-warning"></iconify-icon>
                                </span>
                                <select name="category_id" class="form-select form-select-focus @error('category_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Media -->
            <div class="card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 0.9s;">
                <div class="card-header bg-gradient-warning text-white py-3">
                    <h6 class="mb-0 d-flex align-items-center gap-2">
                        <iconify-icon icon="mdi:image" class="animate-pulse-slow"></iconify-icon>
                        Media Produk
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12 animate-fade-in-up" style="animation-delay: 1.0s;">
                            <label class="form-label fw-semibold">Foto Produk</label>
                            <div class="input-group input-group-focus">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:camera" width="18" height="18" class="text-warning"></iconify-icon>
                                </span>
                                <input type="file" name="image" 
                                       class="form-control form-control-focus @error('image') is-invalid @enderror" 
                                       accept="image/*" onchange="previewImage(event)">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mt-3 text-center">
                                @if($product->image)
                                    <img id="preview" src="{{ asset('storage/'.$product->image) }}" 
                                         alt="Foto Produk" class="preview-img rounded shadow-sm border animate-fade-in">
                                @else
                                    <img id="preview" style="display:none;" class="preview-img rounded shadow-sm border animate-fade-in" alt="Foto Produk">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hidden Approval -->
            <input type="hidden" name="approval" 
                   value="{{ old('approval', $product->approval ?? 'pending') }}">

            <!-- Tombol Aksi -->
            <div class="d-flex justify-content-between align-items-center mt-4 animate-fade-in-up" style="animation-delay: 1.1s;">
                <a href="{{ route('superadmin.products.index') }}" 
                   class="btn btn-secondary d-inline-flex align-items-center gap-2 btn-hover-scale">
                    <iconify-icon icon="mdi:close-circle" width="18" height="18"></iconify-icon>
                    Batal
                </a>
                <button type="submit" class="btn btn-warning d-inline-flex align-items-center gap-2 btn-hover-scale" id="submitBtn">
                    <iconify-icon icon="mdi:content-save-edit-outline" width="18" height="18"></iconify-icon>
                    <span id="submitText">Update Produk</span>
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
    .bg-gradient-warning {
        background: linear-gradient(90deg, #f59e0b 0%, #f97316 100%);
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
        border-color: #f59e0b;
        box-shadow: 0 0 0 0.25rem rgba(245, 158, 11, 0.25);
    }
    
    /* Preview Gambar */
    .preview-img {
        width: 160px;
        height: auto;
        max-height: 200px;
        object-fit: cover;
        transition: transform 0.3s ease, box-shadow 0.3s ease, opacity 0.5s ease;
    }
    
    .preview-img:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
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
                    submitText.innerHTML = '<span class="spinner me-2"></span> Memperbarui...';
                }
                form.classList.add('was-validated');
            }, false);
        });
    });

    // Preview gambar dengan animasi
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function(){
            const output = document.getElementById('preview');
            output.style.opacity = '0';
            output.src = reader.result;
            output.style.display = 'block';
            
            // Animasi fade in
            setTimeout(() => {
                output.style.opacity = '1';
            }, 100);
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endpush
@endsection