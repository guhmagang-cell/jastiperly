@extends('layout.layout')
@php
    $title = 'Super Admin';
    $subTitle = 'Edit Produk';
@endphp

@section('content')
<div class="container-fluid py-4 px-3 px-md-5">
    <div class="card shadow-lg border-0 rounded-4 glass-card animate-fade-in-up mx-auto" style="max-width: 1100px;">
        <div class="card-body p-4 p-md-5">

            <form action="{{ route('superadmin.products.update', $product->id) }}" 
                  method="POST" enctype="multipart/form-data" class="needs-validation" novalidate id="productForm">
                @csrf
                @method('PUT')

                <input type="hidden" name="submiter_id" value="{{ old('submiter_id', $product->submiter_id) }}">
                <input type="hidden" name="approval" value="{{ old('approval', $product->approval ?? 'pending') }}">

                <!-- Informasi Dasar -->
                <div class="card section-card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 0.2s;">
                    <div class="card-header bg-gradient-primary text-white py-3 rounded-top-4">
                        <h6 class="mb-0 d-flex align-items-center gap-2">
                            <iconify-icon icon="mdi:information-outline" class="animate-pulse-slow"></iconify-icon>
                            Informasi Dasar
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6 animate-fade-in-left">
                                <label class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                                <div class="input-group input-group-focus">
                                    <span class="input-group-text bg-light">
                                        <iconify-icon icon="mdi:tag" class="text-primary"></iconify-icon>
                                    </span>
                                    <input type="text" name="name" value="{{ old('name', $product->name) }}" 
                                           class="form-control form-control-focus @error('name') is-invalid @enderror" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6 animate-fade-in-right">
                                <label class="form-label fw-semibold">Harga <span class="text-danger">*</span></label>
                                <div class="input-group input-group-focus">
                                    <span class="input-group-text bg-light">
                                        <iconify-icon icon="mdi:currency-usd" class="text-primary"></iconify-icon>
                                    </span>
                                    <input type="number" step="0.01" name="price" 
                                           class="form-control form-control-focus @error('price') is-invalid @enderror" 
                                           value="{{ old('price', $product->price) }}" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 animate-fade-in-up">
                                <label class="form-label fw-semibold">Deskripsi</label>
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

                <!-- Kategori & Submitter -->
                <div class="card section-card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 0.4s;">
                    <div class="card-header bg-gradient-primary text-white py-3 rounded-top-4">
                        <h6 class="mb-0 d-flex align-items-center gap-2">
                            <iconify-icon icon="mdi:account-group" class="animate-pulse-slow"></iconify-icon>
                            Kategori & Submitter
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Role Submitter <span class="text-danger">*</span></label>
                                <select name="role" class="form-select form-select-focus @error('role') is-invalid @enderror" required>
                                    <option value="">-- Pilih Role --</option>
                                    <option value="traveler" {{ old('role', $product->role)=='traveler' ? 'selected' : '' }}>Traveler</option>
                                    <option value="customer" {{ old('role', $product->role)=='customer' ? 'selected' : '' }}>Customer</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted d-block mt-3">Nama pemilik baru:</small>
                                <input type="text" name="new_submitter_name" value="{{ old('new_submitter_name') }}" 
                                       class="form-control form-control-focus mt-1 @error('new_submitter_name') is-invalid @enderror" 
                                       placeholder="(Optional)">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select form-select-focus @error('category_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" 
                                                {{ old('category_id', $product->category_id)==$category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Media -->
                <div class="card section-card mb-4 border-0 shadow-sm card-hover animate-fade-in-up" style="animation-delay: 0.6s;">
                    <div class="card-header bg-gradient-primary text-white py-3 rounded-top-4">
                        <h6 class="mb-0 d-flex align-items-center gap-2">
                            <iconify-icon icon="mdi:image" class="animate-pulse-slow"></iconify-icon>
                            Media Produk
                        </h6>
                    </div>
                    <div class="card-body text-center">
                        <label class="form-label fw-semibold d-block text-start">Foto Produk</label>
                        <input type="file" name="image" class="form-control form-control-focus @error('image') is-invalid @enderror" 
                               accept="image/*" onchange="previewImage(event)">
                        @if($product->image)
                            <img id="preview" src="{{ asset('storage/'.$product->image) }}" 
                                 alt="Preview" class="preview-img mt-4 rounded shadow-sm border animate-fade-in">
                        @else
                            <img id="preview" style="display:none;" class="preview-img mt-4 rounded shadow-sm border animate-fade-in" alt="Preview">
                        @endif
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-between align-items-center mt-4 animate-fade-in-up" style="animation-delay: 0.8s;">
                    <a href="{{ route('superadmin.products.index') }}" 
                       class="btn btn-secondary d-inline-flex align-items-center gap-2 btn-hover-scale">
                        <iconify-icon icon="mdi:close-circle" width="18" height="18"></iconify-icon>
                        Batal
                    </a>
                    <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 btn-hover-scale" id="submitBtn">
                        <iconify-icon icon="mdi:content-save-edit-outline" width="18" height="18"></iconify-icon>
                        <span id="submitText">Update Produk</span>
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@push('styles')
<style>
    .glass-card {
        background: rgba(255,255,255,0.75);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0,0,0,0.05);
    }
    [data-bs-theme="dark"] .glass-card {
        background: rgba(30,30,30,0.65);
        border: 1px solid rgba(255,255,255,0.05);
    }

    .btn-hover-scale:hover {
        transform: scale(1.04);
        transition: all 0.2s ease;
    }

    .preview-img {
        max-height: 220px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .preview-img:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .section-card {
        border-radius: 1rem;
    }

    .card-hover {
        transition: all 0.3s ease;
    }
    .card-hover:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1) !important;
    }

    .input-group-focus .form-control:focus,
    .input-group-focus .form-select:focus,
    .input-group-focus textarea:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 0.25rem rgba(79,70,229,0.25);
    }

    .animate-fade-in-up { opacity:0; transform:translateY(20px); animation: fadeInUp 0.6s ease forwards;}
    @keyframes fadeInUp { to { opacity:1; transform:translateY(0); } }
    .animate-fade-in { opacity:0; animation: fadeIn 0.6s ease forwards;}
    @keyframes fadeIn { to { opacity:1; } }
    .animate-fade-in-left { opacity:0; transform:translateX(-20px); animation: fadeInLeft 0.5s ease forwards; }
    @keyframes fadeInLeft { to { opacity:1; transform:translateX(0); } }
    .animate-fade-in-right { opacity:0; transform:translateX(20px); animation: fadeInRight 0.5s ease forwards; }
    @keyframes fadeInRight { to { opacity:1; transform:translateX(0); } }
    .animate-pulse-slow { animation: pulse 2s infinite; }
    @keyframes pulse { 0% { transform: scale(1); } 50% { transform: scale(1.1); } 100% { transform: scale(1); } }

    [data-bs-theme="dark"] .bg-gradient-primary {
        background: linear-gradient(135deg,#312e81,#1e3a8a);
    }
    [data-bs-theme="light"] .bg-gradient-primary {
        background: linear-gradient(135deg,#4f46e5,#7c3aed);
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            } else {
                const submitBtn = document.getElementById('submitBtn');
                const submitText = document.getElementById('submitText');
                submitBtn.disabled = true;
                submitText.innerHTML = '<span class="spinner me-2"></span> Memperbarui...';
            }
            form.classList.add('was-validated');
        }, false);
    });
});

function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = 'block';
        output.style.opacity = '0';
        setTimeout(() => output.style.opacity = '1', 100);
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>
@endpush
@endsection
