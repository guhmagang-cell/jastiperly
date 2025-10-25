<?php

namespace App\Http\Controllers\_finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Refund;

class RefundController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $refunds = \App\Models\Refund::with([
                'buyTransaction.buyer.detail',
                'buyTransaction.product',
                'buyTransaction.paymentMethod'
            ])
            ->when($status, function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->whereHas('buyTransaction.buyer', function ($buyer) use ($search) {
                            $buyer->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        })
                        ->orWhereHas('buyTransaction.product', function ($product) use ($search) {
                            $product->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('buyTransaction.paymentMethod', function ($pm) use ($search) {
                            $pm->where('name', 'like', "%{$search}%");
                        })
                        ->orWhere('id', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('_finance.refund.index', compact('refunds', 'search', 'status'));
    }
    public function updateRefund(Request $request, $id)
    {
        $refund = \App\Models\Refund::findOrFail($id);
        $refund->status = $request->input('status');
        $refund->save();

        return back()->with('success', 'Refund updated successfully');
    }
}
