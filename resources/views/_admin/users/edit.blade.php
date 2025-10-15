@extends('layout.layout')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">Edit Pengguna</h1>
                <a href="{{ route('admin.users.detail', $user->id) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="name" name="name" value="{{ $user->name }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="{{ $user->email }}" required>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="account_status" class="form-label">Status Akun</label>
                                <select class="form-select" id="account_status" name="account_status" required>
                                    <option value="active" {{ $user->account_status == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ $user->account_status == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="role" class="form-label">Role</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="traveler" {{ $user->role == 'traveler' ? 'selected' : '' }}>Traveler</option>
                                    <option value="customer" {{ $user->role == 'customer' ? 'selected' : '' }}>Customer</option>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                            </div>
                        </div>
                        
                        <hr>
                        <h5 class="mb-3">Informasi Detail</h5>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="detail_name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="detail_name" name="detail_name" value="{{ $user->detail->name ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" id="phone" name="phone" value="{{ $user->detail->phone ?? '' }}">
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="date_birth" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" id="date_birth" name="date_birth" value="{{ $user->detail->date_birth ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label for="gender" class="form-label">Jenis Kelamin</label>
                                <select class="form-select" id="gender" name="gender">
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="male" {{ $user->detail->gender == 'male' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="female" {{ $user->detail->gender == 'female' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="bank_name" class="form-label">Nama Bank</label>
                                <input type="text" class="form-control" id="bank_name" name="bank_name" value="{{ $user->detail->bank_name ?? '' }}">
                            </div>
                            <div class="col-md-6">
                                <label for="bank_number" class="form-label">Nomor Rekening</label>
                                <input type="text" class="form-control" id="bank_number" name="bank_number" value="{{ $user->detail->bank_number ?? '' }}">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">Alamat</label>
                            <textarea class="form-control" id="address" name="address" rows="3">{{ $user->detail->address ?? '' }}</textarea>
                        </div>
                        
                        <hr>
                        <h5 class="mb-3">Dokumen Verifikasi</h5>
                        
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label for="id_card_image" class="form-label">KTP</label>
                                <input type="file" class="form-control" id="id_card_image" name="id_card_image" accept="image/*">
                                @if($user->detail && $user->detail->id_card_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $user->detail->id_card_image) }}" alt="KTP" class="img-thumbnail" width="100">
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <label for="pasport_image" class="form-label">Paspor</label>
                                <input type="file" class="form-control" id="pasport_image" name="pasport_image" accept="image/*">
                                @if($user->detail && $user->detail->pasport_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $user->detail->pasport_image) }}" alt="Paspor" class="img-thumbnail" width="100">
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-4">
                                <label for="account_image" class="form-label">Foto Rekening</label>
                                <input type="file" class="form-control" id="account_image" name="account_image" accept="image/*">
                                @if($user->detail && $user->detail->account_image)
                                    <div class="mt-2">
                                        <img src="{{ asset('storage/' . $user->detail->account_image) }}" alt="Rekening" class="img-thumbnail" width="100">
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('admin.users.detail', $user->id) }}" class="btn btn-secondary me-2">Batal</a>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection