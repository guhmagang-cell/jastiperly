@extends('layout.layout')

@section('content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4 text-dark">♻️ Recycle Bin Transaksi</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @elseif(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- ==================== BUY TRANSACTIONS ==================== --}}
    <div class="card mb-5 shadow-sm">
        <div class="card-header bg-primary text-white fw-bold">Transaksi Pembelian (Buy Transactions)</div>
        <div class="card-body">
            @if($deletedBuyTransactions->isEmpty())
                <p class="text-muted">Tidak ada transaksi pembelian yang dihapus.</p>
            @else
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Pembeli</th>
                            <th>Traveler</th>
                            <th>Produk</th>
                            <th>Total Harga</th>
                            <th>Status Pembayaran</th>
                            <th>Dihapus pada</th>
                            <th>Aksi</th>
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
                            <td>
                                <form action="{{ route('superadmin.recyclebin.restore', ['type' => 'buy', 'id' => $t->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Restore</button>
                                </form>

                                <form action="{{ route('superadmin.recyclebin.destroy', ['type' => 'buy', 'id' => $t->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus permanen transaksi ini?')">Hapus Permanen</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- ==================== SEND TRANSACTIONS ==================== --}}
    <div class="card shadow-sm">
        <div class="card-header bg-info text-white fw-bold">Transaksi Pengiriman (Send Transactions)</div>
        <div class="card-body">
            @if($deletedSendTransactions->isEmpty())
                <p class="text-muted">Tidak ada transaksi pengiriman yang dihapus.</p>
            @else
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Pengirim</th>
                            <th>Penerima</th>
                            <th>Produk</th>
                            <th>Metode Pengiriman</th>
                            <th>Status Pembayaran</th>
                            <th>Dihapus pada</th>
                            <th>Aksi</th>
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
                            <td>
                                <form action="{{ route('superadmin.recyclebin.restore', ['type' => 'send', 'id' => $t->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="btn btn-success btn-sm">Restore</button>
                                </form>

                                <form action="{{ route('superadmin.recyclebin.destroy', ['type' => 'send', 'id' => $t->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus permanen transaksi ini?')">Hapus Permanen</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>
@endsection
