@extends('layout.layout')

@php
    $title = 'Super Admin';
    $subTitle = 'Manajemen Pengguna';
@endphp

@section('content')
<div class="card h-100 shadow-sm rounded-3 animate-fade-in">
    <div class="card-body">

        {{-- Header Tab dan Aksi --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-3">
            <ul class="nav nav-pills">
                @foreach (['traveler' => 'Traveler', 'customer' => 'Penitip', 'admin' => 'Admin', 'finance' => 'Finance'] as $key => $label)
                    <li class="nav-item">
                        <a class="nav-link px-3 py-2 {{ $role == $key ? 'active fw-semibold' : '' }}" 
                           href="{{ route('superadmin.users.index', ['role' => $key]) }}">
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="d-flex gap-2">
                <a href="{{ route('superadmin.users.create', ['role' => $role]) }}" 
                    class="btn btn-success btn-sm d-inline-flex align-items-center gap-2 shadow-sm rounded-2 px-3 py-2">
                    <iconify-icon icon="mdi:plus" width="18" height="18"></iconify-icon>
                    <span>Tambah</span>
                </a>
                <a href="{{ route('superadmin.users.export', ['role' => $role]) }}" 
                    class="btn btn-outline-secondary btn-sm d-inline-flex align-items-center gap-2 shadow-sm rounded-2 px-3 py-2">
                    <iconify-icon icon="mdi:download" width="18" height="18"></iconify-icon>
                    <span>Export</span>
                </a>
            </div>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive border rounded-3 overflow-hidden">
            <table class="table table-hover align-middle text-sm mb-0">
                <thead class="table-light">
                    <tr class="text-muted small">
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td class="fw-semibold">USR{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <img src="{{ $user->profile_photo_url ?? 'https://i.pravatar.cc/40?u='.$user->id }}" 
                                     class="rounded-circle border shadow-sm" width="40" height="40" alt="{{ $user->name }}">
                            </td>
                            <td>{{ $user->name }}</td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>
                                @if($user->is_online ?? false)
                                    <span class="badge bg-success bg-opacity-75">Online</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-50">Offline</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('superadmin.users.show', $user) }}" 
                                       class="btn btn-light btn-sm border shadow-sm" title="Detail">
                                        <iconify-icon icon="mdi:eye-outline"></iconify-icon>
                                    </a>
                                    <a href="{{ route('superadmin.users.edit', $user) }}" 
                                       class="btn btn-light btn-sm border shadow-sm" title="Edit">
                                        <iconify-icon icon="mdi:pencil-outline"></iconify-icon>
                                    </a>
                                    <form action="{{ route('superadmin.users.destroy', $user) }}" 
                                          method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" 
                                            class="btn btn-light btn-sm border shadow-sm btn-delete text-danger" 
                                            title="Hapus">
                                            <iconify-icon icon="mdi:delete-outline"></iconify-icon>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada pengguna</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer Pagination --}}
        <div class="d-flex justify-content-between align-items-center mt-3 small text-muted">
            <span>Total {{ $users->total() }} pengguna</span>
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

{{-- SweetAlert2 --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".btn-delete").forEach(button => {
        button.addEventListener("click", function () {
            const form = this.closest("form");
            Swal.fire({
                title: 'Hapus pengguna ini?',
                text: "Data akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                customClass: {
                    popup: 'rounded-3 shadow'
                }
            }).then(result => {
                if (result.isConfirmed) form.submit();
            });
        });
    });
});
</script>

{{-- Style khusus tampilan ini --}}
<style>
.table > :not(caption) > * > * {
    vertical-align: middle;
}
body[data-theme="dark"] .table > :not(caption) > * > * {
    background-color: #334155 !important;
    color: #e2e8f0 !important;
    border-color: rgba(255, 255, 255, 0.08) !important;
}
body[data-theme="dark"] .table-hover > tbody > tr:hover > * {
    background-color: #475569 !important;
}
</style>
@endsection
