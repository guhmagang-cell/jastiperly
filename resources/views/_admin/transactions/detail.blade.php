@extends('layout.layout')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">Detail Transaksi</h1>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Informasi Transaksi</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150">ID Transaksi</td>
                                    <td>: #{{ $transaksi->id }}</td>
                                </tr>
                                <tr>
                                    <td>Tanggal</td>
                                    <td>: {{ $transaksi->created_at->format('d F Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>: 
                                        @if($transaksi->payment_status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($transaksi->payment_status == 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>Metode Pembayaran</td>
                                    <td>: {{ $transaksi->paymentMethod->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Bukti Pembayaran</td>
                                    <td>: 
                                        @if($transaksi->payment_proof)
                                            <a href="{{ asset('storage/' . $transaksi->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye me-1"></i> Lihat
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150">Pembeli</td>
                                    <td>: {{ $transaksi->buyer->name }}</td>
                                </tr>
                                <tr>
                                    <td>Email Pembeli</td>
                                    <td>: {{ $transaksi->buyer->email }}</td>
                                </tr>
                                <tr>
                                    <td>Traveler</td>
                                    <td>: {{ $transaksi->traveler->name ?? 'Belum ditetapkan' }}</td>
                                </tr>
                                <tr>
                                    <td>Quantity</td>
                                    <td>: {{ $transaksi->quantity }}</td>
                                </tr>
                                <tr>
                                    <td>Total Pembayaran</td>
                                    <td>: <strong>Rp {{ number_format($transaksi->total_price, 0, ',', '.') }}</strong></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h5 class="mb-3">Detail Produk</h5>
                    <div class="row">
                        <div class="col-md-3">
                            @if($transaksi->product->image)
                                <img src="{{ asset('storage/' . $transaksi->product->image) }}" alt="Produk" class="img-fluid rounded">
                            @else
                                <img src="https://via.placeholder.com/300x200?text=No+Image" alt="Produk" class="img-fluid rounded">
                            @endif
                        </div>
                        <div class="col-md-9">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150">Nama Produk</td>
                                    <td>: {{ $transaksi->product->name }}</td>
                                </tr>
                                <tr>
                                    <td>Kategori</td>
                                    <td>: {{ $transaksi->product->category->name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Harga</td>
                                    <td>: Rp {{ number_format($transaksi->product->price, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td>Status Produk</td>
                                    <td>: 
                                        @if($transaksi->product->status == 'active')
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>Approval Produk</td>
                                    <td>: 
                                        @if($transaksi->product->approval == 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($transaksi->product->approval == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>Deskripsi</td>
                                    <td>: {{ $transaksi->product->description }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    @if($transaksi->refund)
                    <hr>
                    
                    <h5 class="mb-3">Informasi Refund</h5>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150">Status Refund</td>
                                    <td>: 
                                        @if($transaksi->refund->status == 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($transaksi->refund->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td>Alasan</td>
                                    <td>: {{ $transaksi->refund->reason }}</td>
                                </tr>
                                <tr>
                                    <td>Tanggal Pengajuan</td>
                                    <td>: {{ $transaksi->refund->created_at->format('d F Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td>Catatan</td>
                                    <td>: {{ $transaksi->refund->notes ?? '-' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Aksi</h5>
                </div>
                <div class="card-body">
                    @if($transaksi->payment_status == 'pending')
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.transaksi.edit', $transaksi->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <form action="{{ route('admin.transaksi.approve', $transaksi->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100" onclick="return confirm('Apakah Anda yakin ingin menyetujui transaksi ini?')">
                                <i class="bi bi-check-circle me-1"></i> Setujui
                            </button>
                        </form>
                        <form action="{{ route('admin.transaksi.reject', $transaksi->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Apakah Anda yakin ingin menolak transaksi ini?')">
                                <i class="bi bi-x-circle me-1"></i> Tolak
                            </button>
                        </form>
                    </div>
                    @else
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.transaksi.edit', $transaksi->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                        <button class="btn btn-secondary w-100" disabled>
                            Transaksi sudah {{ $transaksi->payment_status == 'approved' ? 'disetujui' : 'ditolak' }}
                        </button>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection