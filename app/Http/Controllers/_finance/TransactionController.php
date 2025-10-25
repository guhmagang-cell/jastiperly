<?php

namespace App\Http\Controllers\_finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BuyTransaction;
use App\Models\SendTransaction;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Buy Transactions dengan search
        $buyTransactions = BuyTransaction::with(['buyer', 'traveler', 'product', 'paymentMethod'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('buyer', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhere('id', $search);
            })
            ->latest()
            ->paginate(20, ['*'], 'buy_page');

        // Send Transactions dengan search
        $sendTransactions = SendTransaction::with(['sender', 'receiver', 'product', 'paymentMethod'])
            ->when($search, function ($query) use ($search) {
                $query->whereHas('sender', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })->orWhere('id', $search);
            })
            ->latest()
            ->paginate(20, ['*'], 'send_page');

        return view('_finance.transaksi.index', compact('buyTransactions', 'sendTransactions', 'search'));
    }
    public function destroyBuy($id)
    {
        $trx = BuyTransaction::findOrFail($id);

        // Hapus payment proof bila ada
        if ($trx->payment_proof && file_exists(storage_path('app/public/payment_proof/' . $trx->payment_proof))) {
            unlink(storage_path('app/public/payment_proof/' . $trx->payment_proof));
        }

        $trx->delete();

        return redirect()->back()->with('success', 'Buy Transaction berhasil dihapus.');
    }

    public function destroySend($id)
    {
        $trx = SendTransaction::findOrFail($id);

        if ($trx->payment_proof && file_exists(storage_path('app/public/payment_proof/' . $trx->payment_proof))) {
            unlink(storage_path('app/public/payment_proof/' . $trx->payment_proof));
        }

        $trx->delete();

        return redirect()->back()->with('success', 'Send Transaction berhasil dihapus.');
    }
}
