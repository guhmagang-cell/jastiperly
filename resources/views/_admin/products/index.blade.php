@extends('layout.layout')

@section('content')
<style>
    /* 🎨 Tema Warna Dashboard */
    :root {
        --primary-blue: #1A56DB;
        --dark-blue: #0F3460;
        --light-bg: #F4F7FC;
        --text-gray: #6B7280;
        --card-radius: 1rem;
        --red: #EF4444;
        --success: #10B981;
        --warning: #F59E0B;
        --danger: #EF4444;
        --info: #3B82F6;
    }

    body {
        background-color: var(--light-bg);
    }

    .page-header {
        background: linear-gradient(135deg, var(--primary-blue), var(--dark-blue));
        color: #fff;
        border-radius: var(--card-radius);
        padding: 2rem 2.5rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        z-index: 1;
    }

    .page-header::after {
        content: '';
        position: absolute;
        bottom: -70px;
        left: -70px;
        width: 250px;
        height: 250px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.05);
        z-index: 1;
    }

    .page-header-content {
        position: relative;
        z-index: 2;
    }

    .page-header h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        letter-spacing: -0.5px;
    }

    .page-header p {
        opacity: 0.85;
        margin-bottom: 0;
        font-size: 1.05rem;
    }

    .header-actions {
        display: flex;
        gap: 0.75rem;
    }

    .header-btn {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        border-radius: 8px;
        padding: 0.6rem 1.2rem;
        font-weight: 500;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .header-btn:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
    }

    .header-btn i {
        margin-right: 0.5rem;
        font-size: 1.1rem;
    }

    .btn-outline-primary {
        border-color: var(--primary-blue);
        color: var(--primary-blue);
    }

    .btn-outline-primary:hover,
    .btn-primary {
        background-color: var(--primary-blue);
        color: #fff;
    }

    /* Tampilan Request Produk */
    .tab-container {
        background: white;
        border-radius: 10px;
        padding: 10px;
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.05);
    }

    .tab-button {
        border: 2px solid var(--primary-blue);
        background: white;
        color: var(--primary-blue);
        border-radius: 25px;
        font-weight: 600;
        padding: 6px 20px;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .tab-button.active {
        background: var(--primary-blue);
        color: white;
        transform: scale(1.05);
    }

    .tab-button:hover {
        background: var(--primary-blue);
        color: white;
        transform: translateY(-2px);
    }

    .product-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        display: flex;
        align-items: center;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        border-left: 4px solid transparent;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.12);
        border-left-color: var(--primary-blue);
    }

    .product-card img {
        width: 120px;
        height: 120px;
        border-radius: 10px;
        object-fit: cover;
        margin-right: 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .product-card:hover img {
        transform: scale(1.05);
    }

    .product-info {
        flex-grow: 1;
        font-size: 0.95rem;
    }

    .product-info div {
        margin-bottom: 6px;
    }

    .product-info b {
        color: var(--dark-blue);
    }

    .validate-btn {
        background: var(--success);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(16, 185, 129, 0.3);
    }

    .validate-btn:hover {
        background: #059669;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(16, 185, 129, 0.4);
    }

    .detail-btn {
        background: var(--primary-blue);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 2px 5px rgba(26, 86, 219, 0.3);
    }

    .detail-btn:hover {
        background: #1557b0;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(26, 86, 219, 0.4);
    }

    .stats-badge {
        display: inline-block;
        background: var(--primary-blue);
        color: white;
        font-size: 0.75rem;
        padding: 3px 10px;
        border-radius: 50px;
        margin-left: 8px;
        box-shadow: 0 2px 4px rgba(26, 86, 219, 0.3);
    }

    /* Animasi fade in */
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
        animation: fadeIn 0.5s ease-out forwards;
        opacity: 0;
    }
    
    /* Table styling */
    .table thead th {
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: var(--dark-blue);
    }
    
    .table tbody tr {
        transition: all 0.2s ease;
    }
    
    .table tbody tr:hover {
        background-color: rgba(26, 86, 219, 0.05);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    
    /* Badge styling */
    .badge {
        font-weight: 500;
        padding: 0.375rem 0.75rem;
    }
    
    /* Button styling */
    .btn {
        transition: all 0.2s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
    }
    
    /* Card styling */
    .card {
        transition: all 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.1);
    }
    
    /* Status badge colors */
    .status-pending {
        background-color: var(--warning);
        color: #fff;
    }
    
    .status-approved {
        background-color: var(--success);
        color: #fff;
    }
    
    .status-request {
        background-color: var(--info);
        color: #fff;
    }
    
    .status-declined {
        background-color: var(--danger);
        color: #fff;
    }
    
    /* Product image placeholder */
    .product-image-placeholder {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #f3f4f6;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    /* Input group styling */
    .input-group {
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        border-radius: 0.5rem;
        overflow: hidden;
    }
    
    .input-group input {
        border: none;
    }
    
    .input-group button {
        border: none;
        background-color: #f8f9fa;
    }
    
    /* Pagination styling */
    .pagination .page-link {
        color: var(--primary-blue);
        border-radius: 0.375rem;
        margin: 0 2px;
        border: none;
    }
    
    .pagination .page-item.active .page-link {
        background-color: var(--primary-blue);
        color: white;
    }
    
    /* Modal styling */
    .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    .modal-header {
        background-color: var(--primary-blue);
        color: white;
        border-radius: 12px 12px 0 0;
        border-bottom: none;
    }
    
    .modal-header .btn-close {
        filter: brightness(0) invert(1);
    }
    
    .form-control:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 0.25rem rgba(26, 86, 219, 0.25);
    }
    
    .form-select:focus {
        border-color: var(--primary-blue);
        box-shadow: 0 0 0 0.25rem rgba(26, 86, 219, 0.25);
    }
    
    /* Image preview styling */
    .image-preview {
        width: 100%;
        height: 200px;
        border-radius: 8px;
        object-fit: cover;
        display: none;
    }
    
    .image-preview-container {
        border: 2px dashed #ddd;
        border-radius: 8px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .image-preview-container:hover {
        border-color: var(--primary-blue);
        background-color: rgba(26, 86, 219, 0.05);
    }
</style>

<div class="container-fluid py-4">
    <!-- 🔷 HEADER -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="page-header-content d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">
                            @if(request('status') == 'request')
                                <i class="bi bi-clock-history me-2"></i> Manajemen Request Produk
                            @else
                                <i class="bi bi-box-seam me-2"></i> Manajemen Produk
                            @endif
                        </h1>
                        <p class="mb-0 opacity-75">Kelola produk dengan mudah dan efisien</p>
                    </div>
                    <div class="header-actions">
                        <button class="header-btn" data-bs-toggle="modal" data-bs-target="#addProductModal">
                            <i class="bi bi-plus-circle"></i> Tambah Produk
                        </button>
                        <a href="{{ route('admin.products.download') }}" class="header-btn">
                            <i class="bi bi-download"></i> Unduh Data
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 🔘 FILTER BUTTONS -->
    <div class="row mb-4">
        <div class="col-12 text-center">
            <div class="btn-group shadow-sm" role="group">
                <a href="{{ route('admin.products.index') }}" 
                   class="btn {{ request('status') != 'request' ? 'btn-primary' : 'btn-outline-primary' }} d-flex align-items-center">
                    <i class="bi bi-check-circle me-2"></i> Validasi Produk
                </a>
                <a href="{{ route('admin.products.index', ['status' => 'request']) }}" 
                   class="btn {{ request('status') == 'request' ? 'btn-primary' : 'btn-outline-primary' }} d-flex align-items-center">
                    <i class="bi bi-clock-history me-2"></i> Request Produk
                </a>
            </div>
        </div>
    </div>

    @if(request('status') == 'request')
        <!-- 🧩 Tampilan Request Produk (Card List seperti gambar) -->
        <div class="tab-container mb-4 d-flex justify-content-around animate-fade-in">
            <a href="{{ route('admin.products.index', ['status' => 'request']) }}" class="tab-button {{ !request()->has('filter') || request('filter') == 'pending' ? 'active' : '' }}">
                <i class="bi bi-hourglass-split me-2"></i> Validasi <span class="stats-badge">{{ $stats['request'] ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.products.index', ['status' => 'request', 'filter' => 'approved']) }}" class="tab-button {{ request('filter') == 'approved' ? 'active' : '' }}">
                <i class="bi bi-check-circle me-2"></i> Disetujui <span class="stats-badge">{{ $stats['approved'] ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.products.index', ['status' => 'request', 'filter' => 'declined']) }}" class="tab-button {{ request('filter') == 'declined' ? 'active' : '' }}">
                <i class="bi bi-x-circle me-2"></i> Ditolak <span class="stats-badge">{{ $stats['declined'] ?? 0 }}</span>
            </a>
        </div>

        <div class="row">
            <div class="col-12">
                @forelse($products as $index => $product)
                <div class="product-card animate-fade-in" style="animation-delay: {{ $index * 0.1 }}s">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}?v={{ time() }}" alt="Product">
                    @else
                        <div class="product-image-placeholder" style="width:120px;height:120px;border-radius:10px;">
                            <i class="bi bi-image text-secondary fs-5"></i>
                        </div>
                    @endif

                    <div class="product-info">
                        <div><b>Nama Barang:</b> {{ $product->name }}</div>
                        <div><b>Deskripsi Barang:</b> {{ $product->description }}</div>
                        <div><b>Harga Barang:</b> <span class="fw-bold text-success">Rp {{ number_format($product->price, 0, ',', '.') }}</span></div>
                        <div><b>Nama Customer:</b> {{ $product->submiter->name ?? 'Tidak diketahui' }}</div>
                        <div><b>Status:</b> 
                            @if($product->approval == 'pending')
                                <span class="badge status-pending d-inline-flex align-items-center">
                                    <i class="bi bi-hourglass-split me-1" style="font-size: 10px;"></i> Belum disetujui
                                </span>
                            @elseif($product->approval == 'approved')
                                <span class="badge status-approved d-inline-flex align-items-center">
                                    <i class="bi bi-check-circle me-1" style="font-size: 10px;"></i> Disetujui
                                </span>
                            @elseif($product->approval == 'request')
                                <span class="badge status-request d-inline-flex align-items-center">
                                    <i class="bi bi-clock-history me-1" style="font-size: 10px;"></i> Request
                                </span>
                            @else
                                <span class="badge status-declined d-inline-flex align-items-center">
                                    <i class="bi bi-x-circle me-1" style="font-size: 10px;"></i> Ditolak
                                </span>
                            @endif
                        </div>
                    </div>

                    @if($product->approval == 'pending' || $product->approval == 'request')
                        <form action="{{ route('admin.products.validate', $product->id) }}" method="POST" class="ms-3">
                            @csrf
                            <button type="submit" class="validate-btn d-flex align-items-center">
                                <i class="bi bi-check-lg me-2"></i> Validasi
                            </button>
                        </form>
                    @else
                        <a href="{{ route('admin.products.detail', $product->id) }}" class="btn detail-btn ms-3 d-flex align-items-center">
                            <i class="bi bi-eye me-2"></i> Detail
                        </a>
                    @endif
                </div>
                @empty
                <div class="text-center py-5 text-muted animate-fade-in">
                    <i class="bi bi-inbox display-1 d-block mb-3"></i>
                    <h4>Tidak ada data produk.</h4>
                    <p>Debug: Status = {{ request('status') }}, Filter = {{ request('filter') }}, Jumlah produk = {{ $products->count() }}</p>
                </div>
                @endforelse
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-end animate-fade-in">
            {{ $products->links() }}
        </div>
    @else
        <!-- 📋 TABLE DATA (Default Validasi Produk) -->
        <div class="row animate-fade-in">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold text-dark d-flex align-items-center">
                            <i class="bi bi-box-seam me-2 text-primary"></i> Daftar Produk
                        </h5>
                        <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control border-end-0" placeholder="Cari produk..." value="{{ request('search') }}">
                                @if(request('status'))
                                    <input type="hidden" name="status" value="{{ request('status') }}">
                                @endif
                                <button class="btn btn-outline-primary" type="submit">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th width="80">Foto</th>
                                        <th>Nama</th>
                                        <th>Deskripsi</th>
                                        <th>Harga</th>
                                        <th>Customer</th>
                                        <th width="120">Status</th>
                                        <th width="120">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($products as $index => $product)
                                    <tr class="animate-fade-in" style="animation-delay: {{ $index * 0.05 }}s">
                                        <td>
                                            @if($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}?v={{ time() }}" alt="Product" class="rounded-circle" width="40" height="40">
                                            @else
                                                <div class="product-image-placeholder">
                                                    <i class="bi bi-image text-secondary fs-5"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $product->name }}</div>
                                            <small class="text-muted">ID: #{{ $product->id }}</small>
                                        </td>
                                        <td>{{ \Illuminate\Support\Str::limit($product->description, 50) }}</td>
                                        <td><span class="fw-bold text-success">Rp {{ number_format($product->price, 0, ',', '.') }}</span></td>
                                        <td>{{ $product->submiter->name ?? 'Tidak diketahui' }}</td>
                                        <td>
                                            @if($product->approval == 'pending')
                                                <span class="badge status-pending d-flex align-items-center">
                                                    <i class="bi bi-hourglass-split me-1" style="font-size: 10px;"></i> Belum disetujui
                                                </span>
                                            @elseif($product->approval == 'approved')
                                                <span class="badge status-approved d-flex align-items-center">
                                                    <i class="bi bi-check-circle me-1" style="font-size: 10px;"></i> Disetujui
                                                </span>
                                            @elseif($product->approval == 'request')
                                                <span class="badge status-request d-flex align-items-center">
                                                    <i class="bi bi-clock-history me-1" style="font-size: 10px;"></i> Request
                                                </span>
                                            @else
                                                <span class="badge status-declined d-flex align-items-center">
                                                    <i class="bi bi-x-circle me-1" style="font-size: 10px;"></i> Ditolak
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($product->approval == 'pending')
                                                <form action="{{ route('admin.products.validate', $product->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill d-flex align-items-center">
                                                        <i class="bi bi-check-lg me-1"></i> Validasi
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('admin.products.detail', $product->id) }}" class="btn btn-sm btn-primary rounded-pill d-flex align-items-center">
                                                    <i class="bi bi-eye me-1"></i> Detail
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox display-4 d-block mb-3"></i>
                                            <h5>Tidak ada data produk</h5>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                @if($products->total() > 0)
                                    Menampilkan {{ $products->firstItem() }} - {{ $products->lastItem() }} dari {{ $products->total() }} data
                                @else
                                    Menampilkan 0 data
                                @endif
                            </div>
                            <div>
                                {{ $products->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modal Tambah Produk -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addProductModalLabel">
                    <i class="bi bi-plus-circle me-2"></i> Tambah Produk Baru
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Jika ada pesan error dari server, tampilkan --}}
            @if ($errors->any())
            <div class="alert alert-danger m-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- fallback ambil categories kalau controller tidak mengirim --}}
                @php
                    $categories = $categories ?? \App\Models\ProductCategory::all();
                @endphp

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama Produk</label>
                            <input type="text" class="form-control" id="name" name="name" required value="{{ old('name') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="price" name="price" required min="0" value="{{ old('price') }}">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select name="category_id" id="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Gambar Produk</label>
                        <div class="image-preview-container" onclick="document.getElementById('image').click()">
                            <img id="imagePreview" class="image-preview" alt="Preview">
                            <div id="imagePlaceholder">
                                <i class="bi bi-image display-4 text-muted d-block mb-2"></i>
                                <p class="text-muted">Klik untuk upload gambar</p>
                            </div>
                        </div>
                        <input type="file" class="d-none" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                        <div class="form-text">Format: JPG, PNG. Maksimal: 2MB</div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i> Simpan Produk
                    </button>
                </div>
            </form>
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
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
                document.getElementById('imagePlaceholder').style.display = 'none';
            }

            reader.readAsDataURL(input.files[0]);
        }
    }

    // Reset form ketika modal ditutup
    document.addEventListener('DOMContentLoaded', function() {
        const addProductModal = document.getElementById('addProductModal');

        if (addProductModal) {
            addProductModal.addEventListener('hidden.bs.modal', function () {
                const form = addProductModal.querySelector('form');
                if (form) form.reset();

                const preview = document.getElementById('imagePreview');
                const placeholder = document.getElementById('imagePlaceholder');
                if (preview) preview.style.display = 'none';
                if (placeholder) placeholder.style.display = 'block';
            });
        }
    });
</script>
@endpush
