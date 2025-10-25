<?php

namespace App\Http\Controllers\_admin;

use App\Http\Controllers\Controller;
use App\Models\BuyTransaction;
use App\Models\PaymentMethod;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TransactionController extends Controller
{
    // Menampilkan daftar transaksi
    public function index(Request $request): View|RedirectResponse
    {
        try {
            $query = BuyTransaction::with(['buyer:id,name', 'product:id,name,category_id', 'product.category', 'paymentMethod']);

            if ($request->filled('status')) {
                $query->where('payment_status', $request->status);
            }

            if ($request->filled('payment_method')) {
                $query->where('payment_method_id', $request->payment_method);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search){
                    $q->where('id', 'like', '%'.$search.'%')
                      ->orWhereHas('buyer', fn($q) => $q->where('name','like','%'.$search.'%'))
                      ->orWhereHas('product', fn($q) => $q->where('name','like','%'.$search.'%'));
                });
            }

            $transaksi = $query->latest()->paginate(10);

            $stats = [
                'selesai' => BuyTransaction::where('payment_status','approved')->count(),
                'berjalan'=> BuyTransaction::where('payment_status','pending')->count(),
                'dibatalkan'=> BuyTransaction::where('payment_status','declined')->count(),
            ];

            $paymentMethods = PaymentMethod::withCount('buyTransactions')->get()
                ->map(fn($method) => [
                    'id'=>$method->id,
                    'name'=>$method->name,
                    'count'=>$method->buy_transactions_count,
                    'percentage'=> $transaksi->total() > 0 ? round(($method->buy_transactions_count / $transaksi->total())*100,1):0
                ]);

            return view('_admin.transactions.index', compact('transaksi','stats','paymentMethods'));
        } catch (\Exception $e) {
            Log::error('Error in index: '.$e->getMessage());
            return redirect()->back()->with('error','Terjadi kesalahan saat memuat data transaksi');
        }
    }

    // Menampilkan detail transaksi
    public function show($id): View|RedirectResponse
    {
        try {
            $transaksi = BuyTransaction::with(['buyer','product','product.category','traveler','paymentMethod','refund'])
                ->findOrFail($id);
            return view('_admin.transactions.detail', compact('transaksi'));
        } catch (\Exception $e) {
            Log::error('Error in show: '.$e->getMessage());
            return redirect()->route('transaksi.index')->with('error','Transaksi tidak ditemukan');
        }
    }

    // Form edit transaksi
    public function edit($id): View|RedirectResponse
    {
        try {
            $transaksi = BuyTransaction::with(['buyer','product','traveler','paymentMethod'])->findOrFail($id);
            $users = User::where('role','traveler')->get();
            $paymentMethods = PaymentMethod::all();
            return view('_admin.transactions.edit', compact('transaksi','users','paymentMethods'));
        } catch (\Exception $e) {
            Log::error('Error in edit: '.$e->getMessage());
            return redirect()->route('transaksi.index')->with('error','Transaksi tidak ditemukan');
        }
    }

    // Update transaksi
    public function update(Request $request,$id): RedirectResponse
    {
        try {
            $request->validate([
                'payment_status'=>'required|in:pending,approved,declined',
                'traveler_id'=>'required|exists:users,id',
                'payment_method_id'=>'required|exists:payment_methods,id',
                'notes'=>'nullable|string|max:1000',
            ]);

            $transaksi = BuyTransaction::findOrFail($id);
            $transaksi->update([
                'payment_status'=>$request->payment_status,
                'traveler_id'=>$request->traveler_id,
                'payment_method_id'=>$request->payment_method_id
            ]);

            return redirect()->route('transaksi.detail',$id)
                ->with('success','Data transaksi berhasil diperbarui');
        } catch (\Exception $e) {
            Log::error('Error in update: '.$e->getMessage());
            return redirect()->back()->with('error','Gagal memperbarui data transaksi');
        }
    }

    // Approve transaksi
    public function approve($id): RedirectResponse
    {
        try {
            $transaksi = BuyTransaction::findOrFail($id);
            $transaksi->update(['payment_status'=>'approved']);
            return redirect()->route('transaksi.detail',$id)
                ->with('success','Transaksi berhasil disetujui');
        } catch (\Exception $e) {
            Log::error('Error in approve: '.$e->getMessage());
            return redirect()->back()->with('error','Gagal menyetujui transaksi');
        }
    }

    // Reject transaksi
    public function reject($id): RedirectResponse
    {
        try {
            $transaksi = BuyTransaction::findOrFail($id);
            $transaksi->update(['payment_status'=>'declined']);
            return redirect()->route('transaksi.detail',$id)
                ->with('success','Transaksi berhasil ditolak');
        } catch (\Exception $e) {
            Log::error('Error in reject: '.$e->getMessage());
            return redirect()->back()->with('error','Gagal menolak transaksi');
        }
    }
}
