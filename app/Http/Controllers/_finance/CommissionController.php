<?php

namespace App\Http\Controllers\_finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BuyTransaction;

class CommissionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $statusFilter = $request->input('status'); // dari tombol radio

        // Ambil transaksi yang punya traveler
        $query = BuyTransaction::with(['traveler', 'paymentMethod'])
            ->whereNotNull('traveler_id');

        // Filter search
        if ($search) {
            $query->where(function ($q) use ($search) {
                // Cari di traveler (username atau nama di user_details)
                $q->whereHas('traveler', function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhereHas('detail', function ($d) use ($search) {
                            $d->where('name', 'like', "%{$search}%");
                        });
                })
                // Cari di ID transaksi
                ->orWhere('id', 'like', "%{$search}%")
                // Cari di payment method
                ->orWhereHas('paymentMethod', function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%");
                })
                // Cari di bulan (angka 1-12)
                ->orWhereMonth('created_at', $search)
                // Cari di bulan (nama, misal: "September")
                ->orWhereRaw('MONTHNAME(created_at) LIKE ?', ["%{$search}%"]);
            });
        }

        // Filter status dari tombol radio
        if ($statusFilter == 'approved') {
            $query->where('payment_status', 'approved');
        } elseif ($statusFilter == 'pending') {
            $query->where('payment_status', 'pending');
        }

        $commissions = $query->latest()->paginate(20);

        return view('_finance.traveler.index', compact('commissions', 'statusFilter', 'search'));
    }
    public function validateCommission($id)
    {
        $trx = BuyTransaction::findOrFail($id);

        // Update status jadi approved
        $trx->payment_status = 'approved';
        $trx->save();

        return back()->with('success', 'Transaksi berhasil divalidasi.');
    }
    public function destroy($id)
    {
        $commission = BuyTransaction::findOrFail($id);

        // Hapus file payment proof jika ada
        if ($commission->payment_proof && \Storage::disk('public')->exists($commission->payment_proof)) {
            \Storage::disk('public')->delete($commission->payment_proof);
        }

        $commission->delete();

        return redirect()->back()->with('success', 'Komisi berhasil dihapus.');
    }
}
