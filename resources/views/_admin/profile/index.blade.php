@extends('layout.layout')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex align-items-center">
            <h1 class="h3 mb-0">Profil Saya</h1>
            <div class="ms-auto">
                <a href="{{ route('settings.index') }}" class="btn btn-primary">
                    <i class="bi bi-gear me-2"></i> Pengaturan
                </a>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Kartu Profil Kiri -->
        <div class="col-md-4">
            <div class="card profile-card">
                <div class="card-body text-center">
                    <div class="profile-avatar mb-3">
                        @if(isset($user->detail->profile_image_url))
                            <img src="{{ $user->detail->profile_image_url }}" alt="Profile" class="rounded-circle img-thumbnail shadow-sm">
                        @elseif($user->detail && $user->detail->profile_image)
                            <img src="{{ asset('storage/' . $user->detail->profile_image) }}" alt="Profile" class="rounded-circle img-thumbnail shadow-sm">
                        @else
                            <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center mx-auto">
                                <span class="avatar-text">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>

                    <h4 class="profile-name">{{ $user->name }}</h4>
                    <p class="text-muted profile-email">{{ $user->email }}</p>
                    <div class="d-flex justify-content-center mb-3">
                        <span class="badge bg-primary profile-badge">{{ ucfirst($user->role) }}</span>
                    </div>

                    <div class="profile-stats mb-4">
                        <div class="row text-center">
                            <div class="col-4 border-end">
                                <div class="stat-value">{{ $user->created_at->diffForHumans() }}</div>
                                <div class="stat-label">Bergabung</div>
                            </div>
                            <div class="col-4 border-end">
                                <div class="stat-value">
                                    @if($user->account_status === 'active')
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                    @else
                                        <i class="bi bi-x-circle-fill text-danger"></i>
                                    @endif
                                </div>
                                <div class="stat-label">Status</div>
                            </div>
                            <div class="col-4">
                                <div class="stat-value">
                                    @if($user->detail && $user->detail->verified_type)
                                        <i class="bi bi-patch-check-fill text-success"></i>
                                    @else
                                        <i class="bi bi-patch-exclamation-fill text-warning"></i>
                                    @endif
                                </div>
                                <div class="stat-label">Verifikasi</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid">
                        <a href="{{ route('settings.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-pencil-square me-2"></i> Edit Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Profil Kanan -->
        <div class="col-md-8">
            <div class="card profile-detail-card">
                <div class="card-header bg-white border-0 pt-4">
                    <ul class="nav nav-tabs card-header-tabs" id="profileTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                                <i class="bi bi-person-circle me-2"></i> Informasi
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="activity-tab" data-bs-toggle="tab" data-bs-target="#activity" type="button" role="tab">
                                <i class="bi bi-activity me-2"></i> Aktivitas
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="profileTabsContent">
                        <!-- Tab Informasi -->
                        <div class="tab-pane fade show active" id="info" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-section">
                                        <h5 class="info-title">
                                            <i class="bi bi-person-badge me-2"></i>Informasi Pribadi
                                        </h5>
                                        <div class="info-item">
                                            <div class="info-label">Nama Lengkap</div>
                                            <div class="info-value">{{ $user->name }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Email</div>
                                            <div class="info-value">{{ $user->email }}</div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Role</div>
                                            <div class="info-value"><span class="badge bg-primary">{{ ucfirst($user->role) }}</span></div>
                                        </div>
                                        <div class="info-item">
                                            <div class="info-label">Status Akun</div>
                                            <div class="info-value">
                                                @if($user->account_status === 'active')
                                                    <span class="badge bg-success">Aktif</span>
                                                @else
                                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="info-section">
                                        <h5 class="info-title">
                                            <i class="bi bi-info-circle me-2"></i>Detail Tambahan
                                        </h5>
                                        @if($user->detail)
                                            <div class="info-item">
                                                <div class="info-label">Nomor Telepon</div>
                                                <div class="info-value">{{ $user->detail->phone ?? '-' }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Alamat</div>
                                                <div class="info-value">{{ $user->detail->address ?? '-' }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Tanggal Lahir</div>
                                                <div class="info-value">{{ $user->detail->date_birth ? \Carbon\Carbon::parse($user->detail->date_birth)->format('d F Y') : '-' }}</div>
                                            </div>
                                            <div class="info-item">
                                                <div class="info-label">Jenis Kelamin</div>
                                                <div class="info-value">
                                                    @if($user->detail->gender === 'male')
                                                        <i class="bi bi-gender-male me-1"></i> Laki-laki
                                                    @elseif($user->detail->gender === 'female')
                                                        <i class="bi bi-gender-female me-1"></i> Perempuan
                                                    @else
                                                        -
                                                    @endif
                                                </div>
                                            </div>
                                        @else
                                            <div class="alert alert-info">
                                                <i class="bi bi-info-circle me-2"></i> Belum ada informasi detail.
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tab Aktivitas -->
                        <div class="tab-pane fade" id="activity" role="tabpanel">
                            <h5 class="mb-4">
                                <i class="bi bi-clock-history me-2"></i>Aktivitas Terkini
                            </h5>
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-indicator">
                                        <div class="timeline-point bg-success"></div>
                                        <div class="timeline-line"></div>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="timeline-header">
                                            <div class="timeline-title">Login ke sistem</div>
                                            <div class="timeline-time">{{ $user->updated_at->diffForHumans() }}</div>
                                        </div>
                                        <div class="timeline-description">
                                            Anda berhasil login ke sistem admin dari IP address {{ request()->ip() }}
                                        </div>
                                    </div>
                                </div>
                                <div class="timeline-item">
                                    <div class="timeline-indicator">
                                        <div class="timeline-point bg-primary"></div>
                                        <div class="timeline-line"></div>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="timeline-header">
                                            <div class="timeline-title">Bergabung dengan sistem</div>
                                            <div class="timeline-time">{{ $user->created_at->format('d F Y') }}</div>
                                        </div>
                                        <div class="timeline-description">
                                            Akun Anda berhasil dibuat dengan role {{ ucfirst($user->role) }}.
                                        </div>
                                    </div>
                                </div>
                                @if($user->detail && $user->detail->verified_type)
                                <div class="timeline-item">
                                    <div class="timeline-indicator">
                                        <div class="timeline-point bg-warning"></div>
                                    </div>
                                    <div class="timeline-content">
                                        <div class="timeline-header">
                                            <div class="timeline-title">Akun Terverifikasi</div>
                                            <div class="timeline-time">{{ $user->detail->updated_at->diffForHumans() }}</div>
                                        </div>
                                        <div class="timeline-description">
                                            Akun Anda telah diverifikasi sebagai {{ $user->detail->verified_type }}.
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    /* Profile Card Styles */
    .profile-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    
    .profile-card:hover {
        transform: translateY(-5px);
    }
    
    .profile-avatar img {
        width: 120px;
        height: 120px;
        border: 4px solid #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    .avatar-placeholder {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        font-size: 48px;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    .profile-name {
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 5px;
    }
    
    .profile-email {
        font-size: 14px;
        margin-bottom: 15px;
    }
    
    .profile-badge {
        font-size: 12px;
        padding: 6px 12px;
        border-radius: 20px;
    }
    
    .profile-stats {
        background-color: #f8fafc;
        border-radius: 12px;
        padding: 15px 0;
    }
    
    .stat-value {
        font-size: 18px;
        font-weight: 600;
        color: #1e293b;
    }
    
    .stat-label {
        font-size: 12px;
        color: #64748b;
        margin-top: 5px;
    }
    
    /* Profile Detail Card */
    .profile-detail-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }
    
    .nav-tabs .nav-link {
        color: #64748b;
        border: none;
        padding: 10px 20px;
        border-radius: 8px 8px 0 0;
        transition: all 0.3s ease;
    }
    
    .nav-tabs .nav-link.active {
        color: #3b82f6;
        background-color: #eff6ff;
        font-weight: 500;
    }
    
    .nav-tabs .nav-link:hover {
        color: #3b82f6;
    }
    
    /* Info Section */
    .info-section {
        background-color: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }
    
    .info-title {
        font-size: 16px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
    }
    
    .info-item {
        margin-bottom: 16px;
    }
    
    .info-label {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 4px;
    }
    
    .info-value {
        font-weight: 500;
        color: #1e293b;
    }
    
    /* Timeline Styles */
    .timeline {
        position: relative;
    }
    
    .timeline-item {
        position: relative;
        padding-left: 40px;
        margin-bottom: 30px;
    }
    
    .timeline-indicator {
        position: absolute;
        left: 0;
        top: 5px;
    }
    
    .timeline-point {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 3px solid #fff;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
    }
    
    .timeline-line {
        position: absolute;
        top: 16px;
        left: 8px;
        width: 2px;
        height: calc(100% + 14px);
        background-color: #e2e8f0;
    }
    
    .timeline-item:last-child .timeline-line {
        display: none;
    }
    
    .timeline-content {
        background-color: #fff;
        border-radius: 12px;
        padding: 16px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    
    .timeline-content:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .timeline-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    
    .timeline-title {
        font-weight: 600;
        color: #1e293b;
    }
    
    .timeline-time {
        font-size: 12px;
        color: #64748b;
    }
    
    .timeline-description {
        font-size: 14px;
        color: #64748b;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .profile-stats .col-4 {
            border: none !important;
            margin-bottom: 15px;
        }
        
        .info-section {
            margin-bottom: 20px;
        }
    }
</style>
@endsection