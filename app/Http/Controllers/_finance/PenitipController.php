<?php

namespace App\Http\Controllers\_finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BuyTransaction;
use App\Models\SendTransaction;

class PenitipController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $statusFilter = $request->input('status');

        // --- Ambil & normalisasi transaksi kirim ---
        $sendTrx = SendTransaction::with(['sender.detail', 'paymentMethod'])
            ->select(
                'id',
                'sender_id',
                \DB::raw("'kirim' as trx_type"),
                'payment_status',
                'payment_method_id',
                'created_at'
            )
            ->get()
            ->map(function ($trx) {
                return (object)[
                    'id' => $trx->id,
                    'user_id' => $trx->sender_id,
                    'trx_type' => 'kirim',
                    'payment_status' => $trx->payment_status,
                    'payment_method' => $trx->paymentMethod,
                    'created_at' => $trx->created_at,
                    'user' => $trx->sender,
                ];
            });

        // --- Ambil & normalisasi transaksi beli ---
        $buyTrx = BuyTransaction::with(['buyer.detail', 'paymentMethod'])
            ->select(
                'id',
                'buyer_id',
                \DB::raw("'beli' as trx_type"),
                'payment_status',
                'payment_method_id',
                'created_at'
            )
            ->get()
            ->map(function ($trx) {
                return (object)[
                    'id' => $trx->id,
                    'user_id' => $trx->buyer_id,
                    'trx_type' => 'beli',
                    'payment_status' => $trx->payment_status,
                    'payment_method' => $trx->paymentMethod,
                    'created_at' => $trx->created_at,
                    'user' => $trx->buyer,
                ];
            });

        // --- Gabung transaksi ---
        $transactions = $sendTrx->merge($buyTrx);

        // --- Group berdasarkan user_id ---
        $grouped = $transactions->groupBy('user_id');

        // --- Mapping data user untuk view ---
        $users = $grouped->map(function ($trxGroup) {
            $trxLatest = $trxGroup->sortByDesc('created_at')->first();
            $user = $trxLatest->user;

            // fallback kalau user kosong
            if (!$user) {
                $user = \App\Models\User::with('detail')->find($trxLatest->user_id);
            }

            // nama dasar
            $nameBase = $user?->detail?->name
                ?? $user?->name
                ?? $user?->email
                ?? '-';

            $username = $user?->email ?? '-';
            $email = $user?->email ?? '-';

            // tipe transaksi gabungan
            $types = $trxGroup->pluck('trx_type')->unique()->values()->toArray();
            $typeLabel = count($types) > 1 ? 'beli dan kirim' : implode('', $types);

            $name = $nameBase . ' (' . $typeLabel . ')';

            // hitung total transaksi
            $totalTrx = $trxGroup->count();

            // payment methods
            $payments = $trxGroup->map(fn($t) => optional($t->payment_method)->name)
                ->filter()->unique()->implode(', ');

            // rekening
            $accounts = $trxGroup->map(fn($t) => optional($t->payment_method)->account_number)
                ->filter()->unique()->values();

            $accountDisplay = '-';
            if ($accounts->isNotEmpty()) {
                $joined = $accounts->implode(', ');
                if (strlen($joined) > 20) {
                    $accountDisplay = substr($joined, 0, 20) . '...' . ' (' . $accounts->count() . ')';
                } else {
                    $accountDisplay = $joined . ' (' . $accounts->count() . ')';
                }
            }

            // tanggal terakhir + jenis trx terakhir
            $latestDate = \Carbon\Carbon::parse($trxLatest->created_at)->format('d M Y');
            $latestWithType = $latestDate . ' (' . $trxLatest->trx_type . ')';

            return [
                'name' => $name,
                'username' => $username,
                'email' => $email,
                'types' => $typeLabel,
                'total_trx' => $totalTrx,
                'payments' => $payments,
                'accounts' => $accountDisplay,
                'accounts_raw' => $accounts->toArray(), // << untuk modal
                'payments_raw' => $trxGroup->map(fn($t) => optional($t->payment_method)->name)
                    ->filter()->unique()->values()->toArray(), // << untuk modal
                'latest_at' => $trxGroup->max('created_at'),
                'latest_with_type' => $latestWithType,
                'userdetails' => $user?->detail, // biar gampang ambil foto
            ];
        });

        // --- Filter search ---
        if ($search) {
            $s = strtolower(trim($search));

            $users = $users->filter(function ($u) use ($s) {
                $name = strtolower($u['name']);
                $email = strtolower($u['email']);
                $payments = strtolower($u['payments']);
                $types = strtolower($u['types']);

                return str_contains($name, $s)
                    || str_contains($email, $s)
                    || str_contains($payments, $s)
                    || str_contains($types, $s);
            });
        }

        // --- Sortir by latest transaction ---
        $users = $users->sortByDesc('latest_at');

        // --- Pagination manual ---
        $perPage = 20;
        $page = $request->input('page', 1);
        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $users->forPage($page, $perPage),
            $users->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('_finance.penitip.index', [
            'transactions' => $paginated,
            'page' => $page,
            'perPage' => $perPage,
        ]);
    }
}
