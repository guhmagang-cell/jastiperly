<?php

namespace App\Http\Controllers\_superadmin;

use App\Http\Controllers\Controller;
use App\Models\BuyTransaction;
use App\Models\SendTransaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $countBeli = BuyTransaction::count();
        $countKirim = SendTransaction::count();

        // Tentukan jenis transaksi (default: titip beli)
        $type = $request->get('type', 'beli');

        if ($type === 'kirim') {
            // 🔹 Titip Kirim
            $query = SendTransaction::with(['sender', 'receiver', 'paymentMethod']);
        } else {
            // 🔹 Titip Beli
            $query = BuyTransaction::with(['buyer', 'paymentMethod']);
        }

        // 🔹 Filter Lingkup (dalam / luar negeri)
        if ($request->filled('scope') && $type === 'kirim') {
            $scopeValue = strtolower($request->scope);

            // gunakan LIKE agar tidak case-sensitive
            $query->whereRaw('LOWER(delivery_type) LIKE ?', [
                $scopeValue === 'dalam' ? '%dalam%' : '%luar%',
            ]);
        }

        // 🔹 Filter status pembayaran (berlaku untuk keduanya)
        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        // 🔹 Urutkan dari terbaru dan paginasi
        $transactions = $query->latest()->paginate(10);

        return view('_superadmin.transactions.index', compact(
            'transactions',
            'countBeli',
            'countKirim'
        ));
    }

    public function show($id)
    {
        $transaction = BuyTransaction::with(['buyer', 'paymentMethod'])->findOrFail($id);
        return view('_superadmin.transactions.show', compact('transaction'));
    }

    public function edit($id)
    {
        $transaction = BuyTransaction::with(['buyer', 'paymentMethod'])->findOrFail($id);
        return view('_superadmin.transactions.edit', compact('transaction'));
    }

    public function update(Request $request, $id)
    {
        $transaction = BuyTransaction::findOrFail($id);
        $allowedStatus = ['pending', 'approved', 'declined'];

        if (!in_array($request->payment_status, $allowedStatus)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $transaction->update([
            'payment_status' => $request->payment_status,
            'total_price'    => $request->total_price,
        ]);

        return redirect()->route('superadmin.transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $transaction = BuyTransaction::findOrFail($id);
        $transaction->delete();
        return redirect()->back()->with('success', 'Transaksi berhasil dihapus');
    }

    public function export(Request $request)
    {
        $type = $request->get('type', 'beli');
        $query = $type === 'kirim'
            ? SendTransaction::with(['sender'])
            : BuyTransaction::with(['buyer']);

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $data = $query->get();

        $filename = 'transactions_' . date('Ymd_His') . '.csv';
        $handle = fopen($filename, 'w+');
        fputcsv($handle, ['ID', 'User', 'Total Price', 'Payment Status', 'Created At']);

        foreach ($data as $row) {
            fputcsv($handle, [
                $row->id,
                $type === 'kirim' ? ($row->sender?->name ?? '-') : ($row->buyer?->name ?? '-'),
                $row->total_price ?? '-',
                $row->payment_status ?? '-',
                $row->created_at ?? '-',
            ]);
        }

        fclose($handle);

        return response()->download($filename)->deleteFileAfterSend(true);
    }
}
