@extends('layout.layout')
@php
    $title = 'Super Admin';
    $subTitle = 'Tambah Produk';
@endphp

@section('content')
<div class="container-fluid py-4 px-3 px-md-5">
    <div class="card shadow-lg border-0 rounded-4 mb-4 glass-card animate-fade-in-up mx-auto" style="max-width: 1100px;">
        <div class="card-body p-4 p-md-5">

            <form action="{{ route('superadmin.products.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate id="productForm">
                @csrf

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
                                    <input type="text" name="name" value="{{ old('name') }}" class="form-control form-control-focus @error('name') is-invalid @enderror" placeholder="Masukkan nama produk" required>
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
                                    <input type="number" name="price" value="{{ old('price') }}" class="form-control form-control-focus @error('price') is-invalid @enderror" placeholder="Contoh: 150000" required>
                                    @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12 animate-fade-in-up">
                                <label class="form-label fw-semibold">Deskripsi</label>
                                <textarea name="description" rows="3" class="form-control form-control-focus @error('description') is-invalid @enderror" placeholder="Tulis deskripsi produk...">{{ old('description') }}</textarea>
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
                                    <option value="traveler" {{ old('role') == 'traveler' ? 'selected' : '' }}>Traveler</option>
                                    <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <small class="text-muted d-block mt-3">Nama pemilik:</small>
                                <input type="text" name="new_submitter_name" value="{{ old('new_submitter_name') }}" class="form-control form-control-focus mt-1 @error('new_submitter_name') is-invalid @enderror" placeholder="Masukkan nama pemilik">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select form-select-focus @error('category_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id')==$category->id ? 'selected' : '' }}>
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
                        <input type="file" name="image" class="form-control form-control-focus @error('image') is-invalid @enderror" accept="image/*" onchange="previewImage(event)">
                        <img id="preview" src="{{ asset('images/no-image.png') }}" alt="Preview" class="preview-img mt-4 rounded shadow-sm border" style="display:none;">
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

    [data-bs-theme="dark"] .bg-gradient-primary {
        background: linear-gradient(135deg,#312e81,#1e3a8a);
    }
    [data-bs-theme="light"] .bg-gradient-primary {
        background: linear-gradient(135deg,#4f46e5,#7c3aed);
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
</style>
@endpush

@push('scripts')
<script>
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
