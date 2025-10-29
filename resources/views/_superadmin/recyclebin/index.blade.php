@extends('layout.layout')

@section('content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4 text-dark">♻️ Recycle Bin Transaksi</h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @elseif(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- ==================== BUY TRANSACTIONS ==================== --}}
    <div class="card mb-5 shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">Transaksi Pembelian</div>
        <div class="card-body p-0">
            @if($deletedBuyTransactions->isEmpty())
                <p class="text-muted m-3">Tidak ada transaksi pembelian yang dihapus.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Pembeli</th>
                                <th>Traveler</th>
                                <th>Produk</th>
                                <th>Total Harga</th>
                                <th>Status Pembayaran</th>
                                <th>Dihapus pada</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deletedBuyTransactions as $t)
                            <tr>
                                <td>{{ $t->id }}</td>
                                <td>{{ $t->buyer->name ?? '-' }}</td>
                                <td>{{ $t->traveler->name ?? '-' }}</td>
                                <td>{{ $t->product->name ?? '-' }}</td>
                                <td>Rp {{ number_format($t->total_price, 0, ',', '.') }}</td>
                                <td>{{ ucfirst($t->payment_status) }}</td>
                                <td>{{ $t->deleted_at->format('d M Y H:i') }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                                        <form action="{{ route('superadmin.recyclebin.restore', ['type' => 'buy', 'id' => $t->id]) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-success btn-sm d-flex align-items-center gap-1">
                                                <i class="bi bi-arrow-clockwise"></i> Restore
                                            </button>
                                        </form>

                                        <form action="{{ route('superadmin.recyclebin.destroy', ['type' => 'buy', 'id' => $t->id]) }}" method="POST" onsubmit="return confirm('Hapus permanen transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm d-flex align-items-center gap-1">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- ==================== SEND TRANSACTIONS ==================== --}}
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white fw-bold">Transaksi Pengiriman</div>
        <div class="card-body p-0">
            @if($deletedSendTransactions->isEmpty())
                <p class="text-muted m-3">Tidak ada transaksi pengiriman yang dihapus.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Pengirim</th>
                                <th>Penerima</th>
                                <th>Produk</th>
                                <th>Metode Pengiriman</th>
                                <th>Status Pembayaran</th>
                                <th>Dihapus pada</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($deletedSendTransactions as $t)
                            <tr>
                                <td>{{ $t->id }}</td>
                                <td>{{ $t->sender->name ?? '-' }}</td>
                                <td>{{ $t->receiver->name ?? '-' }}</td>
                                <td>{{ $t->product->name ?? '-' }}</td>
                                <td>{{ $t->delivery_method }} ({{ $t->delivery_type }})</td>
                                <td>{{ ucfirst($t->payment_status) }}</td>
                                <td>{{ $t->deleted_at->format('d M Y H:i') }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                                        <form action="{{ route('superadmin.recyclebin.restore', ['type' => 'send', 'id' => $t->id]) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-success btn-sm d-flex align-items-center gap-1">
                                                <i class="bi bi-arrow-clockwise"></i> Restore
                                            </button>
                                        </form>

                                        <form action="{{ route('superadmin.recyclebin.destroy', ['type' => 'send', 'id' => $t->id]) }}" method="POST" onsubmit="return confirm('Hapus permanen transaksi ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm d-flex align-items-center gap-1">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Hover effect */
    .table-hover tbody tr:hover {
        background-color: rgba(14, 165, 233, 0.1);
        transition: background 0.3s ease;
    }

    body[data-theme="dark"] .table-hover tbody tr:hover {
        background-color: rgba(14, 165, 233, 0.2) !important;
    }

    /* Tombol */
    .table td .btn {
        min-width: 90px;
        font-weight: 500;
    }

    /* === DARK MODE TABLE FIX === */
    body[data-theme="dark"] .table {
        background-color: #1e293b !important; /* slate-800 */
        color: #e2e8f0 !important;
    }

    body[data-theme="dark"] .table thead {
        background-color: #334155 !important; /* slate-700 */
        color: #f8fafc !important;
    }

    body[data-theme="dark"] .table tbody tr {
        border-color: #475569 !important;
    }

    /* Override untuk .table-light agar tidak putih di dark mode */
    body[data-theme="dark"] .table-light th,
    body[data-theme="dark"] .table-light td {
        background-color: #334155 !important;
        color: #f1f5f9 !important;
        border-color: #475569 !important;
    }

    /* Card dan header */
    body[data-theme="dark"] .card {
        background-color: #0f172a !important; /* slate-900 */
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }

    body[data-theme="dark"] .card-header {
        border-bottom: 1px solid #334155 !important;
    }

    /* Teks muted */
    body[data-theme="dark"] .text-muted {
        color: #94a3b8 !important;
    }
</style>
@endpush
