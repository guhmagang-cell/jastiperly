@extends('layout.layout')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 mb-0 text-dark fw-bold">Manajemen Pelanggan</h1>
                    <p class="text-muted mb-0">Kelola data traveler dan customer dengan mudah</p>
                </div>
                <a href="{{ route('admin.users.index', ['type' => request('type', 'traveler'), 'download' => true]) }}" class="btn btn-primary d-flex align-items-center">
                    <i class="bi bi-download me-2"></i> Unduh Data
                </a>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="card-header bg-white py-3 border-0">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <ul class="nav nav-tabs card-header-tabs" id="userTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link {{ !request('type') || request('type') == 'traveler' ? 'active' : '' }}" 
                                       href="{{ route('admin.users.index', ['type' => 'traveler']) }}" 
                                       role="tab" aria-controls="traveler" aria-selected="{{ !request('type') || request('type') == 'traveler' ? 'true' : 'false' }}">
                                        <i class="bi bi-person-walking me-2"></i>Traveler
                                    </a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link {{ request('type') == 'customer' ? 'active' : '' }}" 
                                       href="{{ route('admin.users.index', ['type' => 'customer']) }}" 
                                       role="tab" aria-controls="customer" aria-selected="{{ request('type') == 'customer' ? 'true' : 'false' }}">
                                        <i class="bi bi-person-check me-2"></i>Customer
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <form class="d-flex" method="GET" action="{{ route('admin.users.index', ['type' => request('type', 'traveler')]) }}">
                                <input type="hidden" name="type" value="{{ request('type', 'traveler') }}">
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="Cari nama atau email..." name="search" value="{{ request('search') }}">
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="bi bi-search"></i>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="tab-content" id="userTabsContent">
                        <div class="tab-pane fade {{ !request('type') || request('type') == 'traveler' ? 'show active' : '' }}" id="traveler" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="50">ID</th>
                                            <th width="80">Foto</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th width="100">Status</th>
                                            <th width="100">Aksi</th>
                                            <th width="150">Verifikasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $user)
                                        @if($user->role == 'traveler')
                                        <tr class="animate-fade-in" style="animation-delay: {{ $loop->index * 0.05 }}s">
                                            <td><span class="badge bg-light text-dark fw-bold">#{{ $user->id }}</span></td>
                                            <td>
                                                <div class="position-relative">
                                                    @if($user->detail && $user->detail->profile_image)
                                                        <img src="{{ asset('storage/' . $user->detail->profile_image) }}?v={{ time() }}" alt="Avatar" class="rounded-circle user-avatar" width="40" height="40">
                                                    @else
                                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3b82f6&color=fff&size=40" alt="Avatar" class="rounded-circle user-avatar" width="40" height="40">
                                                    @endif
                                                    <div class="status-indicator {{ $user->account_status == 'active' ? 'bg-success' : 'bg-secondary' }}"></div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $user->name }}</div>
                                                <small class="text-muted">ID: #{{ $user->id }}</small>
                                            </td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                @if($user->account_status == 'active')
                                                    <span class="badge bg-success d-flex align-items-center">
                                                        <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Online
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary d-flex align-items-center">
                                                        <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Offline
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.users.detail', $user->id) }}" class="btn btn-sm btn-primary rounded-pill d-flex align-items-center">
                                                    <i class="bi bi-eye me-1"></i> Detail
                                                </a>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-2">

                                                    @php
                                                        $verifiedType = $user->detail->verified_type ?? null;
                                                    @endphp

                                                    {{-- Jika sudah verified (1) --}}
                                                    @if($verifiedType === 1)
                                                        <form action="{{ route('admin.users.unverify', $user->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-danger rounded-pill d-flex align-items-center">
                                                                <i class="bi bi-x-circle me-1"></i> Disverifikasi
                                                            </button>
                                                        </form>

                                                    {{-- Jika unverified (2) --}}
                                                    @elseif($verifiedType === 2)
                                                        <form action="{{ route('admin.users.verify', $user->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success rounded-pill d-flex align-items-center">
                                                                <i class="bi bi-check-circle me-1"></i> Verifikasi
                                                            </button>
                                                        </form>

                                                    {{-- Jika null / belum diatur --}}
                                                    @else
                                                        <form action="{{ route('admin.users.verify', $user->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-success rounded-pill d-flex align-items-center" title="Verifikasi Pengguna">
                                                                <i class="bi bi-check-lg me-1"></i> ✔
                                                            </button>
                                                        </form>

                                                        <form action="{{ route('admin.users.unverify', $user->id) }}" method="POST" class="d-inline">
                                                            @csrf
                                                            <button type="submit" class="btn btn-sm btn-danger rounded-pill d-flex align-items-center" title="Batalkan Verifikasi">
                                                                <i class="bi bi-x-lg me-1"></i> ✖
                                                            </button>
                                                        </form>
                                                    @endif

                                                </div>
                                            </td>
                                        </tr>
                                        @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center p-3 border-top">
                                <div class="text-muted">
                                    Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} hasil
                                </div>
                                <div>
                                    {{ $users->links() }}
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade {{ request('type') == 'customer' ? 'show active' : '' }}" id="customer" role="tabpanel">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="50">ID</th>
                                            <th width="80">Foto</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th width="100">Status</th>
                                            <th width="100">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $user)
                                        @if($user->role == 'customer')
                                        <tr class="animate-fade-in" style="animation-delay: {{ $loop->index * 0.05 }}s">
                                            <td><span class="badge bg-light text-dark fw-bold">#{{ $user->id }}</span></td>
                                            <td>
                                                <div class="position-relative">
                                                    @if($user->detail && $user->detail->profile_image)
                                                        <img src="{{ asset('storage/' . $user->detail->profile_image) }}?v={{ time() }}" alt="Avatar" class="rounded-circle user-avatar" width="40" height="40">
                                                    @else
                                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3b82f6&color=fff&size=40" alt="Avatar" class="rounded-circle user-avatar" width="40" height="40">
                                                    @endif
                                                    <div class="status-indicator {{ $user->account_status == 'active' ? 'bg-success' : 'bg-secondary' }}"></div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="fw-semibold">{{ $user->name }}</div>
                                                <small class="text-muted">ID: #{{ $user->id }}</small>
                                            </td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                @if($user->account_status == 'active')
                                                    <span class="badge bg-success d-flex align-items-center">
                                                        <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Online
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary d-flex align-items-center">
                                                        <i class="bi bi-circle-fill me-1" style="font-size: 8px;"></i> Offline
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.users.detail', $user->id) }}" class="btn btn-sm btn-primary rounded-pill d-flex align-items-center">
                                                    <i class="bi bi-eye me-1"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                        @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center p-3 border-top">
                                <div class="text-muted">
                                    Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} hasil
                                </div>
                                <div>
                                    {{ $users->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Container untuk notifikasi -->
<div id="notification-container" class="position-fixed top-0 end-0 p-3" style="z-index: 1050;"></div>

@push('styles')
<style>
    /* Animasi fade in */
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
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
    
    /* User avatar styling */
    .user-avatar {
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
    }
    
    .user-avatar:hover {
        transform: scale(1.1);
    }
    
    /* Status indicator */
    .status-indicator {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid #fff;
    }
    
    /* Table styling */
    .table thead th {
        border-bottom: 2px solid #dee2e6;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    
    .table tbody tr {
        transition: all 0.2s ease;
    }
    
    .table tbody tr:hover {
        background-color: rgba(0,123,255,0.05);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    }
    
    /* Button styling */
    .btn {
        transition: all 0.2s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
    }
    
    /* Badge styling */
    .badge {
        font-weight: 500;
        padding: 0.375rem 0.75rem;
    }
    
    /* Verified button styling */
    .verified-btn, .unverified-btn {
        min-width: 140px;
    }
    
    /* Loading spinner */
    .spinner-border-sm {
        width: 1rem;
        height: 1rem;
    }
    
    /* Card styling */
    .card {
        transition: all 0.3s ease;
    }
    
    /* Tab styling */
    .nav-tabs .nav-link {
        color: #6c757d;
        font-weight: 500;
        border: none;
        padding: 0.5rem 1rem;
        transition: all 0.3s ease;
    }
    
    .nav-tabs .nav-link:hover {
        color: #3b82f6;
        background-color: rgba(59, 130, 246, 0.05);
        border-radius: 0.375rem;
    }
    
    .nav-tabs .nav-link.active {
        color: #3b82f6;
        background-color: rgba(59, 130, 246, 0.1);
        border-radius: 0.375rem;
    }
    
    /* Search box styling */
    .input-group {
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        border-radius: 0.5rem;
        overflow: hidden;
    }
    
    .input-group input {
        border: none;
        border-right: none;
    }
    
    .input-group button {
        border: none;
        background-color: #f8f9fa;
    }
    
    /* Pagination styling */
    .pagination .page-link {
        color: #3b82f6;
        border-radius: 0.375rem;
        margin: 0 2px;
        border: none;
    }
    
    .pagination .page-item.active .page-link {
        background-color: #3b82f6;
        color: white;
    }
</style>
@endpush

<!-- JavaScript untuk menangani form submission -->
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Tangani semua form verifikasi
    const verifyForms = document.querySelectorAll('.verify-form');
    
    verifyForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const button = this.querySelector('button');
            const originalContent = button.innerHTML;
            const isVerify = this.action.includes('verify');
            
            // Tampilkan loading state
            button.disabled = true;
            button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Memproses...';
            
            // Ambil CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch(this.action, {
                method: 'POST',
                body: new FormData(this),
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.status);
                }
                
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                
                if (data.success) {
                    // Tampilkan notifikasi sukses
                    showNotification('success', data.message);
                    
                    // Update tombol dan status tanpa reload
                    const row = this.closest('tr');
                    const verificationCell = row.querySelector('td:last-child');
                    
                    if (isVerify) {
                        // Ganti menjadi tombol unverify
                        verificationCell.innerHTML = `
                            <form action="${data.unverify_url}" method="POST" class="d-inline verify-form">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <button type="submit" class="btn btn-sm btn-success verified-btn rounded-pill d-flex align-items-center" title="Batalkan Verifikasi">
                                    <i class="bi bi-check-circle-fill me-1"></i> Terverifikasi
                                </button>
                            </form>
                        `;
                    } else {
                        // Ganti menjadi tombol verify
                        verificationCell.innerHTML = `
                            <form action="${data.verify_url}" method="POST" class="d-inline verify-form">
                                <input type="hidden" name="_token" value="${csrfToken}">
                                <button type="submit" class="btn btn-sm btn-warning unverified-btn rounded-pill d-flex align-items-center" title="Verifikasi Pengguna">
                                    <i class="bi bi-exclamation-circle me-1"></i> Belum Terverifikasi
                                </button>
                            </form>
                        `;
                    }
                    
                    // Tambahkan event listener ke form baru
                    const newForm = verificationCell.querySelector('form');
                    newForm.addEventListener('submit', arguments.callee);
                    
                } else {
                    // Tampilkan notifikasi error
                    showNotification('danger', data.message || 'Terjadi kesalahan');
                    
                    // Kembalikan tombol ke state semula
                    button.disabled = false;
                    button.innerHTML = originalContent;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('danger', 'Terjadi kesalahan. Silakan coba lagi.');
                
                // Kembalikan tombol ke state semula
                button.disabled = false;
                button.innerHTML = originalContent;
            });
        });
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
});
</script>
@endpush

@endsection