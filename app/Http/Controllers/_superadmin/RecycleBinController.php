<?php

namespace App\Http\Controllers\_superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BuyTransaction;
use App\Models\SendTransaction;

class RecycleBinController extends Controller
{
    /**
     * Menampilkan semua data transaksi yang sudah dihapus (Recycle Bin)
     */
    public function index()
    {
        $deletedBuyTransactions = BuyTransaction::onlyTrashed()->with(['buyer', 'traveler', 'product'])->get();
        $deletedSendTransactions = SendTransaction::onlyTrashed()->with(['sender', 'receiver', 'product'])->get();

        return view('_superadmin.recyclebin.index', compact('deletedBuyTransactions', 'deletedSendTransactions'));
    }

    /**
     * Restore transaksi berdasarkan ID dan tipe
     */
    public function restore(Request $request, $type, $id)
    {
        if ($type === 'buy') {
            $transaction = BuyTransaction::onlyTrashed()->findOrFail($id);
        } elseif ($type === 'send') {
            $transaction = SendTransaction::onlyTrashed()->findOrFail($id);
        } else {
            return redirect()->back()->with('error', 'Tipe transaksi tidak valid.');
        }

        $transaction->restore();

        return redirect()->back()->with('success', 'Transaksi berhasil dipulihkan.');
    }

    /**
     * Hapus permanen transaksi dari Recycle Bin
     */
    public function destroy(Request $request, $type, $id)
    {
        if ($type === 'buy') {
            $transaction = BuyTransaction::onlyTrashed()->findOrFail($id);
        } elseif ($type === 'send') {
            $transaction = SendTransaction::onlyTrashed()->findOrFail($id);
        } else {
            return redirect()->back()->with('error', 'Tipe transaksi tidak valid.');
        }

        $transaction->forceDelete();

        return redirect()->back()->with('success', 'Transaksi dihapus permanen.');
    }
}
