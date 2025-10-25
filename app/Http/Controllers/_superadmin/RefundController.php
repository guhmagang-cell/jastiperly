<?php

namespace App\Http\Controllers\_superadmin;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use Illuminate\Http\Request;

class RefundController extends Controller
{
    public function index(Request $request)
    {
        $refunds = Refund::with([
                'buyTransaction.buyer',
                'buyTransaction.traveler',
                'buyTransaction.product',
                'buyTransaction.paymentMethod'
            ])
            ->when($request->filled('status'), function ($q) use ($request) {
                $q->where('status', $request->status);
            })
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->search;
                $q->where(function ($sub) use ($search) {
                    $sub->whereHas('buyTransaction.buyer', function ($buyer) use ($search) {
                            $buyer->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('buyTransaction.traveler', function ($traveler) use ($search) {
                            $traveler->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('buyTransaction.product', function ($product) use ($search) {
                            $product->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('_superadmin.refunds.index', [
            'refunds' => $refunds,
            'status'  => $request->status ?? '',
            'search'  => $request->search ?? '',
        ]);
    }

    public function show($id)
    {
        $refund = Refund::with([
            'buyTransaction.buyer',
            'buyTransaction.traveler',
            'buyTransaction.product',
            'buyTransaction.paymentMethod'
        ])->findOrFail($id);

        return view('_superadmin.refunds.show', compact('refund'));
    }

    public function edit($id)
    {
        $refund = Refund::with('buyTransaction')->findOrFail($id);
        return view('_superadmin.refunds.edit', compact('refund'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,declined',
            'reason' => 'nullable|string|max:255',
        ]);

        $refund = Refund::findOrFail($id);
        $refund->update($request->only(['status', 'reason']));

        return redirect()->route('superadmin.refunds.index')
                         ->with('success', 'Refund berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $refund = Refund::findOrFail($id);
        $refund->delete();

        return redirect()->route('superadmin.refunds.index')
                         ->with('success', 'Refund berhasil dihapus!');
    }

    public function export(Request $request)
    {
        $refunds = Refund::with([
            'buyTransaction.buyer',
            'buyTransaction.traveler',
            'buyTransaction.product',
            'buyTransaction.paymentMethod'
        ]);

        if ($request->filled('status')) {
            $refunds->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $refunds->where(function ($q) use ($search) {
                $q->whereHas('buyTransaction.buyer', fn($buyer) => $buyer->where('name', 'like', "%$search%"))
                  ->orWhereHas('buyTransaction.traveler', fn($traveler) => $traveler->where('name', 'like', "%$search%"))
                  ->orWhereHas('buyTransaction.product', fn($product) => $product->where('name', 'like', "%$search%"));
            });
        }

        $data = $refunds->get();

        $filename = 'refunds_' . date('Ymd_His') . '.csv';
        $handle = fopen($filename, 'w+');
        fputcsv($handle, ['ID Refund', 'Pembeli', 'Traveler', 'Produk', 'Total Harga', 'Status', 'Tanggal Refund']);

        foreach ($data as $refund) {
            fputcsv($handle, [
                $refund->id,
                $refund->buyTransaction?->buyer?->name ?? '-',
                $refund->buyTransaction?->traveler?->name ?? '-',
                $refund->buyTransaction?->product?->name ?? '-',
                $refund->buyTransaction?->total_price ?? 0,
                ucfirst($refund->status),
                $refund->created_at?->format('d-m-Y H:i:s'),
            ]);
        }

        fclose($handle);

        return response()->download($filename)->deleteFileAfterSend(true);
    }
}