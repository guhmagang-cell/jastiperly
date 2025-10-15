@extends('layout.layout')

@section('content')
<style>
    /* Custom Styles untuk Edit Produk */
    .edit-product-container {
        background: #f8f9fa;
        min-height: 100vh;
        padding: 2rem 0;
    }
    
    .edit-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .edit-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
    }
    
    .card-header-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        padding: 1.5rem 2rem;
        position: relative;
        overflow: hidden;
    }
    
    .card-header-custom::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI1IiBoZWlnaHQ9IjUiPgo8cmVjdCB3aWR0aD0iNSIgaGVpZ2h0PSI1IiBmaWxsPSIjZmZmIiBmaWxsLW9wYWNpdHk9IjAuMDUiPjwvcmVjdD4KPC9zdmc+');
        opacity: 0.1;
    }
    
    .form-section {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .form-section:hover {
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }
    
    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #495057;
        margin-bottom: 1.2rem;
        padding-bottom: 0.8rem;
        border-bottom: 2px solid #e9ecef;
        display: flex;
        align-items: center;
    }
    
    .section-title i {
        margin-right: 0.5rem;
        color: #667eea;
    }
    
    .form-label-custom {
        font-weight: 600;
        color: #495057;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #dee2e6;
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: #f8f9fa;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        background-color: white;
    }
    
    .input-group-text {
        border-radius: 8px 0 0 8px;
        background-color: #667eea;
        color: white;
        border: none;
        font-weight: 500;
    }
    
    .image-preview-container {
        position: relative;
        border: 2px dashed #dee2e6;
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
        background-color: #f8f9fa;
        transition: all 0.3s ease;
        cursor: pointer;
        overflow: hidden;
    }
    
    .image-preview-container:hover {
        border-color: #667eea;
        background-color: rgba(102, 126, 234, 0.05);
    }
    
    .image-preview {
        max-width: 100%;
        max-height: 200px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }
    
    .image-preview:hover {
        transform: scale(1.02);
    }
    
    .btn-custom {
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    
    .btn-primary-custom {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
    }
    
    .btn-secondary-custom {
        background: #6c757d;
        color: white;
    }
    
    .btn-secondary-custom:hover {
        background: #5a6268;
        transform: translateY(-2px);
    }
    
    .required-field::after {
        content: " *";
        color: #dc3545;
        font-weight: bold;
    }
    
    .current-image {
        position: relative;
        display: inline-block;
        margin-top: 1rem;
    }
    
    .current-image img {
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }
    
    .image-label {
        position: absolute;
        top: -10px;
        right: -10px;
        background: #28a745;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    /* Animasi */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in {
        animation: fadeIn 0.6s ease-out forwards;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .edit-card {
            margin: 1rem;
        }
        
        .card-header-custom {
            padding: 1.2rem 1.5rem;
        }
        
        .form-section {
            padding: 1rem;
        }
    }
</style>

<div class="edit-product-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card edit-card animate-fade-in">
                    <div class="card-header card-header-custom">
                        <div class="d-flex justify-content-between align-items-center position-relative">
                            <div>
                                <h4 class="mb-1 fw-bold">
                                    <i class="bi bi-pencil-square me-2"></i> Edit Produk
                                </h4>
                                <p class="mb-0 opacity-75">Perbarui informasi produk yang ada</p>
                            </div>
                            <a href="{{ route('admin.products.detail', $product->id) }}" 
                               class="btn btn-light text-white d-flex align-items-center">
                                <i class="bi bi-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body p-4">
                        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <!-- Informasi Dasar Produk -->
                            <div class="form-section">
                                <h5 class="section-title">
                                    <i class="bi bi-info-circle"></i> Informasi Dasar
                                </h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label form-label-custom required-field">Nama Produk</label>
                                        <input type="text" class="form-control" id="name" name="name" 
                                               value="{{ old('name', $product->name) }}" required 
                                               placeholder="Masukkan nama produk">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="price" class="form-label form-label-custom required-field">Harga</label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" class="form-control" id="price" name="price" 
                                                   value="{{ old('price', $product->price) }}" required 
                                                   placeholder="0" min="0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Kategori & Status -->
                            <div class="form-section">
                                <h5 class="section-title">
                                    <i class="bi bi-tags"></i> Kategori & Status
                                </h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="category_id" class="form-label form-label-custom required-field">Kategori</label>
                                        <select class="form-select" id="category_id" name="category_id" required>
                                            <option value="">Pilih Kategori</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" 
                                                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="status" class="form-label form-label-custom required-field">Status</label>
                                        <select class="form-select" id="status" name="status" required>
                                            <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>
                                                <i class="bi bi-check-circle me-1"></i> Aktif
                                            </option>
                                            <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>
                                                <i class="bi bi-x-circle me-1"></i> Tidak Aktif
                                            </option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Approval & Gambar -->
                            <div class="form-section">
                                <h5 class="section-title">
                                    <i class="bi bi-shield-check"></i> Approval & Gambar
                                </h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="approval" class="form-label form-label-custom required-field">Approval</label>
                                        <select class="form-select" id="approval" name="approval" required>
                                            <option value="pending" {{ old('approval', $product->approval) == 'pending' ? 'selected' : '' }}>
                                                <i class="bi bi-hourglass-split me-1"></i> Pending
                                            </option>
                                            <option value="approved" {{ old('approval', $product->approval) == 'approved' ? 'selected' : '' }}>
                                                <i class="bi bi-check-circle me-1"></i> Approved
                                            </option>
                                            <option value="declined" {{ old('approval', $product->approval) == 'declined' ? 'selected' : '' }}>
                                                <i class="bi bi-x-circle me-1"></i> Declined
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="image" class="form-label form-label-custom">Gambar Produk</label>
                                        <input type="file" class="form-control" id="image" name="image" 
                                               accept="image/*" onchange="previewImage(this)">
                                        <small class="text-muted d-block mt-1">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Format: JPG, PNG. Maksimal: 2MB. Kosongkan jika tidak ingin mengubah gambar.
                                        </small>
                                        
                                        @if($product->image)
                                            <div class="current-image">
                                                <span class="image-label">Saat Ini</span>
                                                <img src="{{ asset('storage/' . $product->image) }}?v={{ time() }}" 
                                                     alt="Current Product" class="image-preview">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Deskripsi Produk -->
                            <div class="form-section">
                                <h5 class="section-title">
                                    <i class="bi bi-textarea-t"></i> Deskripsi Produk
                                </h5>
                                <div class="mb-3">
                                    <label for="description" class="form-label form-label-custom required-field">Deskripsi</label>
                                    <textarea class="form-control" id="description" name="description" 
                                              rows="5" required 
                                              placeholder="Masukkan deskripsi produk">{{ old('description', $product->description) }}</textarea>
                                </div>
                            </div>
                            
                            <!-- Tombol Aksi -->
                            <div class="d-flex justify-content-end gap-3 mt-4">
                                <a href="{{ route('admin.products.detail', $product->id) }}" 
                                   class="btn btn-secondary-custom btn-custom">
                                    <i class="bi bi-x-circle me-2"></i> Batal
                                </a>
                                <button type="submit" class="btn btn-primary-custom btn-custom">
                                    <i class="bi bi-check-circle me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Container untuk notifikasi -->
<div id="notification-container" class="position-fixed top-0 end-0 p-3" style="z-index: 1050;"></div>

@endsection

@push('scripts')
<script>
    // Preview gambar sebelum diupload
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                // Cek apakah sudah ada preview image
                let preview = document.getElementById('imagePreview');
                
                if (!preview) {
                    // Buat elemen preview jika belum ada
                    preview = document.createElement('img');
                    preview.id = 'imagePreview';
                    preview.className = 'image-preview mt-3';
                    input.parentElement.appendChild(preview);
                }
                
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // Animasi saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        // Tambahkan animasi ke setiap form section
        const sections = document.querySelectorAll('.form-section');
        sections.forEach((section, index) => {
            section.style.animationDelay = `${index * 0.1}s`;
            section.classList.add('animate-fade-in');
        });
        
        // Cek jika ada notifikasi dari session
        @if(session('success'))
            showNotification('success', '{{ session('success') }}');
        @endif
        
        @if(session('error'))
            showNotification('danger', '{{ session('error') }}');
        @endif
    });
    
    // Fungsi untuk menampilkan notifikasi
    function showNotification(type, message) {
        const container = document.getElementById('notification-container');
        const id = 'notification-' + Date.now();
        
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
        
        const notification = document.createElement('div');
        notification.id = id;
        notification.className = `alert ${alertClass} alert-dismissible fade show d-flex align-items-center`;
        notification.setAttribute('role', 'alert');
        notification.innerHTML = `
            <i class="bi ${icon} me-2"></i>
            <div>${message}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        container.appendChild(notification);
        
        // Hapus notifikasi setelah 5 detik
        setTimeout(() => {
            const element = document.getElementById(id);
            if (element) {
                element.classList.remove('show');
                setTimeout(() => {
                    element.remove();
                }, 150);
            }
        }, 5000);
    }
</script>
@endpush