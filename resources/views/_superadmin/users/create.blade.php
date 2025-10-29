@extends('layout.layout')

@php
    $title = 'Super Admin';
    $subTitle = 'Tambah Pengguna Baru';
@endphp

@section('content')
<div class="card shadow-lg border-0 rounded-4 animate-fade-in-up">
    <div class="card-body p-5">

        {{-- ===== HEADER ===== --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="fw-bold text-primary mb-1">Tambah Pengguna Baru</h4>
                <p class="text-muted mb-0">Lengkapi data berikut untuk menambahkan pengguna baru ke sistem.</p>
            </div>
            <a href="{{ route('superadmin.users.index', ['role' => $role ?? 'traveler']) }}" 
               class="btn btn-outline-secondary rounded-3 d-flex align-items-center gap-2">
                <iconify-icon icon="mdi:arrow-left"></iconify-icon> Kembali
            </a>
        </div>

        {{-- ===== FORM ===== --}}
        <form action="{{ route('superadmin.users.store') }}" method="POST" class="needs-validation" novalidate>
            @csrf

            {{-- === Informasi Dasar === --}}
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white py-3 rounded-top-4">
                    <h6 class="mb-0 d-flex align-items-center gap-2">
                        <iconify-icon icon="mdi:account-circle-outline"></iconify-icon> Informasi Dasar
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:account"></iconify-icon>
                                </span>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name') }}" required placeholder="Masukkan nama lengkap">
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <iconify-icon icon="mdi:email"></iconify-icon>
                                </span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" required placeholder="nama@example.com">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- === Keamanan === --}}
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white py-3 rounded-top-4">
                    <h6 class="mb-0 d-flex align-items-center gap-2">
                        <iconify-icon icon="mdi:shield-lock-outline"></iconify-icon> Keamanan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><iconify-icon icon="mdi:lock"></iconify-icon></span>
                                <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password">
                                    <iconify-icon icon="mdi:eye"></iconify-icon>
                                </button>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-text">Password minimal 8 karakter.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><iconify-icon icon="mdi:lock-check"></iconify-icon></span>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control @error('password_confirmation') is-invalid @enderror"
                                       placeholder="Ulangi password" required>
                                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#password_confirmation">
                                    <iconify-icon icon="mdi:eye"></iconify-icon>
                                </button>
                                @error('password_confirmation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- === Role & Pengaturan === --}}
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white py-3 rounded-top-4">
                    <h6 class="mb-0 d-flex align-items-center gap-2">
                        <iconify-icon icon="mdi:account-badge-outline"></iconify-icon> Role & Pengaturan
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="role" class="form-label fw-semibold">Role Pengguna <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><iconify-icon icon="mdi:badge-account"></iconify-icon></span>
                                <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="">Pilih role pengguna</option>
                                    <option value="traveler" {{ old('role') == 'traveler' ? 'selected' : '' }}>Traveler</option>
                                    <option value="customer" {{ old('role') == 'customer' ? 'selected' : '' }}>Penitip</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="finance" {{ old('role') == 'finance' ? 'selected' : '' }}>Finance</option>
                                </select>
                                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status Akun</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><iconify-icon icon="mdi:account-check"></iconify-icon></span>
                                <input type="text" class="form-control" value="Aktif" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- === Tombol Aksi === --}}
            <div class="d-flex justify-content-end gap-3 mt-4">
                <a href="{{ route('superadmin.users.index', ['role' => $role ?? 'traveler']) }}" class="btn btn-light border d-flex align-items-center gap-2">
                    <iconify-icon icon="mdi:close-circle-outline"></iconify-icon> Batal
                </a>
                <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                    <iconify-icon icon="mdi:content-save-outline"></iconify-icon> Simpan Pengguna
                </button>
            </div>
        </form>
    </div>
</div>

{{-- ====== DARK MODE FIX ====== --}}
@push('styles')
<style>
/* ===== Dark Mode Fix for Input Groups ===== */
body[data-theme="dark"] .input-group .form-control,
body[data-theme="dark"] .input-group .form-select,
body[data-theme="dark"] .input-group input[type="password"] {
    background-color: #1e293b !important;
    color: #f1f5f9 !important;
    border-color: rgba(255,255,255,0.08) !important;
}

body[data-theme="dark"] .input-group .form-control::placeholder,
body[data-theme="dark"] .input-group input[type="password"]::placeholder,
body[data-theme="dark"] .input-group .form-select::placeholder {
    color: #94a3b8 !important;
    opacity: 1 !important;
}

/* Override bg-light di input-group-text */
body[data-theme="dark"] .input-group-text.bg-light {
    background-color: #334155 !important;
    color: #f1f5f9 !important;
    border-color: rgba(255,255,255,0.08) !important;
}

/* Toggle password button */
body[data-theme="dark"] .toggle-password {
    background-color: #334155 !important;
    color: #f1f5f9 !important;
    border-color: rgba(255,255,255,0.08) !important;
}
body[data-theme="dark"] .toggle-password:hover {
    background-color: #3b4a66 !important;
    color: #ffffff !important;
}
</style>
@endpush



@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', function() {
            const input = document.querySelector(this.dataset.target);
            const icon = this.querySelector('iconify-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.setAttribute('icon', 'mdi:eye-off');
            } else {
                input.type = 'password';
                icon.setAttribute('icon', 'mdi:eye');
            }
        });
    });
});
</script>
@endpush
@endsection
