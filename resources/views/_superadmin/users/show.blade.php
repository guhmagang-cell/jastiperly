@extends('layout.layout')

@php
    $title = 'Super Admin';
    $subTitle = 'Detail Pengguna';
@endphp

@section('content')
<div class="user-detail-container animate-fade-in">
    <div class="card border-0 shadow-sm rounded-4 user-info-card">
        <div class="card-body p-4">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <h5 class="fw-semibold m-0 d-flex align-items-center gap-2">
                    <i class="bi bi-person-badge fs-4 text-primary"></i>
                    Detail Pengguna
                </h5>
                <a href="{{ route('superadmin.users.index', ['role' => $user->role]) }}" 
                   class="btn btn-sm btn-outline-primary rounded-pill px-3 d-flex align-items-center gap-2 hover-scale">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <!-- Detail Pengguna -->
            <div class="table-responsive">
                <table class="table table-borderless align-middle mb-0 user-detail-table">
                    <tbody>
                        <tr class="detail-row">
                            <th>ID</th>
                            <td class="fw-semibold text-primary">
                                USR{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}
                            </td>
                        </tr>
                        <tr class="detail-row">
                            <th>Nama</th>
                            <td>{{ $user->name }}</td>
                        </tr>
                        <tr class="detail-row">
                            <th>Email</th>
                            <td>{{ $user->email }}</td>
                        </tr>
                        <tr class="detail-row">
                            <th>Role</th>
                            <td>
                                <span class="badge rounded-pill 
                                    {{ $user->role === 'admin' ? 'bg-primary' : ($user->role === 'finance' ? 'bg-warning text-dark' : 'bg-info text-dark') }} 
                                    px-3 py-2 shadow-sm">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                        </tr>
                        <tr class="detail-row">
                            <th>Status</th>
                            <td>
                                @if($user->is_online ?? false)
                                    <span class="badge rounded-pill bg-success px-3 py-2 shadow-sm">Online</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary px-3 py-2 shadow-sm">Offline</span>
                                @endif
                            </td>
                        </tr>
                        <tr class="detail-row">
                            <th>Dibuat Pada</th>
                            <td>{{ $user->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                        <tr class="detail-row">
                            <th>Terakhir Diperbarui</th>
                            <td>{{ $user->updated_at->format('d M Y, H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

@push('styles')
<style>
/* --- Animasi --- */
.animate-fade-in {
    animation: fadeInUp 0.5s ease;
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

/* --- Container --- */
.user-detail-container {
    max-width: 720px;
    margin: 0 auto;
}

/* --- Kartu utama --- */
.user-info-card {
    background-color: #ffffff;
    color: #1e293b;
    border-radius: 16px;
    border: 1px solid rgba(0,0,0,0.08);
    box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    transition: all 0.3s ease;
}

/* --- Mode Gelap (Card) --- */
body[data-theme="dark"] .user-info-card {
    background-color: #1e293b !important;
    color: #f1f5f9 !important;
    border-color: rgba(255,255,255,0.08);
    box-shadow: 0 4px 15px rgba(0,0,0,0.4);
}

/* --- Tabel --- */
.user-detail-table th {
    width: 200px;
    color: #64748b;
    font-weight: 600;
    font-size: 0.95rem;
    padding: 12px 0;
}

.user-detail-table td {
    color: #1e293b;
    font-weight: 500;
    font-size: 0.96rem;
    padding: 12px 0;
}

/* --- Mode Gelap: tabel & isinya --- */
body[data-theme="dark"] .user-detail-table,
body[data-theme="dark"] .user-detail-table * {
    background-color: transparent !important;
    color: #e2e8f0 !important;
    border-color: rgba(255,255,255,0.1) !important;
}

/* --- Hover efek baris --- */
.detail-row:hover {
    background-color: #f8fafc;
    transition: background-color 0.25s ease;
}
body[data-theme="dark"] .detail-row:hover {
    background-color: rgba(255,255,255,0.05) !important;
}

/* --- Judul --- */
.user-info-card h5 {
    color: #1e293b;
}
body[data-theme="dark"] .user-info-card h5 {
    color: #f8fafc;
}

/* --- Badge --- */
.badge {
    font-size: 0.85rem;
    font-weight: 600;
    padding: 0.4rem 0.8rem;
    border-radius: 9999px;
}

/* --- Tombol kembali --- */
.hover-scale {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.hover-scale:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 14px rgba(0,0,0,0.15);
}
</style>
@endpush
@endsection
