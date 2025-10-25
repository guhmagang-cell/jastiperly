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
        $transactions = BuyTransaction::with(['buyer', 'paymentMethod'])->latest()->paginate(10);

        return view('_superadmin.transactions.index', compact('transactions', 'countBeli', 'countKirim'));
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
        $allowedStatus = ['pending','approved','declined'];

        if (!in_array($request->payment_status, $allowedStatus)) {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $transaction->update([
            'payment_status' => $request->payment_status,
            'total_price'    => $request->total_price,
        ]);

        return redirect()->route('superadmin.transactions.index')
            ->with('success','Transaksi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $transaction = BuyTransaction::findOrFail($id);
        $transaction->delete();
        return redirect()->back()->with('success','Transaksi berhasil dihapus');
    }

    public function export(Request $request)
    {
        $transactions = BuyTransaction::with('buyer');

        if ($request->filled('search')) {
            $transactions->whereHas('buyer', fn($q) =>
                $q->where('name','like',"%{$request->search}%")
            );
        }

        if ($request->filled('payment_status')) {
            $transactions->where('payment_status', $request->payment_status);
        }

        $data = $transactions->get();

        $filename = 'transactions_' . date('Ymd_His') . '.csv';
        $handle = fopen($filename,'w+');
        fputcsv($handle,['ID','Buyer','Total Price','Payment Status','Created At']);

        foreach ($data as $row) {
            fputcsv($handle,[
                $row->id,
                $row->buyer?->name ?? '-',
                $row->total_price,
                $row->payment_status,
                $row->created_at,
            ]);
        }

        fclose($handle);

        return response()->download($filename)->deleteFileAfterSend(true);
    }
}