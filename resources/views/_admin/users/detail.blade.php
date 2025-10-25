@extends('layout.layout')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">Detail Traveler</h1>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-2">
                            @if($user->detail && $user->detail->id_card_image)
                                <img src="{{ asset('storage/' . $user->detail->id_card_image) }}" alt="Avatar" class="rounded-circle img-thumbnail" width="120" height="120">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=3b82f6&color=fff&size=120" alt="Avatar" class="rounded-circle img-thumbnail">
                            @endif
                        </div>
                        <div class="col-md-7">
                            <h2 class="mb-1">{{ $user->name }}</h2>
                            <p class="text-muted mb-1">ID: {{ $user->id }}</p>
                            <p class="text-muted mb-1">Email: {{ $user->email }}</p>
                            <p class="mb-0">
                                @if($user->account_status == 'active')
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Tidak Aktif</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-3 text-end">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-warning mb-2">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </a>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger mb-2" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                    <i class="bi bi-trash me-1"></i> Hapus
                                </button>
                            </form>
                            <form action="{{ route('admin.users.deactivate', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-secondary" onclick="return confirm('Apakah Anda yakin ingin menonaktifkan akun ini?')">
                                    <i class="bi bi-lock me-1"></i> Nonaktif
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">Informasi Pribadi</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150">Nama Lengkap</td>
                                    <td>: {{ $user->detail->name ?? $user->name }}</td>
                                </tr>
                                <tr>
                                    <td>Jenis Kelamin</td>
                                    <td>: {{ $user->detail->gender ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Tanggal Lahir</td>
                                    <td>: {{ $user->detail->date_birth ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Nomor Telepon</td>
                                    <td>: {{ $user->detail->phone ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Alamat</td>
                                    <td>: {{ $user->detail->address ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="mb-3">Informasi Akun</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150">Username</td>
                                    <td>: {{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>: {{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <td>Status Akun</td>
                                    <td>: 
                                        @if($user->account_status == 'active')
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>Tanggal Bergabung</td>
                                    <td>: {{ $user->created_at->format('d F Y') }}</td>
                                </tr>
                                <tr>
                                    <td>Verifikasi</td>
                                    <td>: 
                                        @if($user->detail && $user->detail->verified_type)
                                            <span class="badge bg-success">Terverifikasi</span>
                                        @else
                                            <span class="badge bg-warning">Belum Terverifikasi</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($user->detail)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="mb-3">Dokumen Verifikasi</h5>
                            <div class="row">
                                @if($user->detail->id_card_image)
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h6>KTP</h6>
                                            <img src="{{ asset('storage/' . $user->detail->id_card_image) }}" alt="KTP" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                @if($user->detail->pasport_image)
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h6>Paspor</h6>
                                            <img src="{{ asset('storage/' . $user->detail->pasport_image) }}" alt="Paspor" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                                @endif
                                
                                @if($user->detail->account_image)
                                <div class="col-md-4 mb-3">
                                    <div class="card">
                                        <div class="card-body text-center">
                                            <h6>Foto Rekening</h6>
                                            <img src="{{ asset('storage/' . $user->detail->account_image) }}" alt="Rekening" class="img-fluid">
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection