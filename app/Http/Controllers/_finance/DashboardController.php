<?php

namespace App\Http\Controllers\_finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $range = $request->query('range', 'today');
        $end = Carbon::now();
        $start = null;

        switch ($range) {
            case 'daily':
                $start = Carbon::now()->subDays(6)->startOfDay();
                $end   = Carbon::now()->endOfDay();
                break;

            case 'weekly':
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                break;

            case 'monthly':
                $start = Carbon::now()->startOfYear();
                $end   = Carbon::now()->endOfMonth();
                break;

            case 'yearly':
                $start = Carbon::now()->subYears(4)->startOfYear();
                $end   = Carbon::now()->endOfYear();
                break;

            default:
                $start = Carbon::today();
                $end   = Carbon::now();
        }

        // Hitung total card sesuai range
        $sendCount = DB::table('send_transactions')
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $buyCount = DB::table('buy_transactions')
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $income = DB::table('buy_transactions')
            ->whereBetween('created_at', [$start, $end])
            ->where('payment_status', 'approved')
            ->sum('total_price');

        $todayIncome = DB::table('buy_transactions')
            ->whereDate('created_at', Carbon::today())
            ->where('payment_status', 'approved')
            ->sum('total_price');

        $monthIncome = DB::table('buy_transactions')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('payment_status', 'approved')
            ->sum('total_price');

        // ============================
        // TOP USER bulan ini
        // ============================
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd   = Carbon::now()->endOfMonth();

        $buyThisMonth = DB::table('buy_transactions')
            ->select(DB::raw('buyer_id as user_id'), DB::raw('COUNT(*) as total'))
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->groupBy('buyer_id');

        $sendThisMonth = DB::table('send_transactions')
            ->select(DB::raw('sender_id as user_id'), DB::raw('COUNT(*) as total'))
            ->whereBetween('created_at', [$monthStart, $monthEnd])
            ->groupBy('sender_id');

        $union = $buyThisMonth->unionAll($sendThisMonth);

        $topUsersMonth = DB::table(DB::raw("({$union->toSql()}) as t"))
            ->mergeBindings($union)
            ->select('t.user_id', DB::raw('SUM(total) as total_trx'))
            ->groupBy('t.user_id')
            ->orderByDesc('total_trx')
            ->limit(5)
            ->get();

        $topUsersThisMonth = $topUsersMonth->map(function ($row) {
            $user = DB::table('users')
                ->join('user_details', 'users.id', '=', 'user_details.user_id')
                ->where('users.id', $row->user_id)
                ->select('users.id', 'users.name', 'user_details.account_image')
                ->first();

            return [
                'user_id'   => $row->user_id,
                'name'      => $user->name ?? 'Unknown',
                'image'     => $user->account_image
                    ? asset('storage/'.$user->account_image)
                    : asset('assets/images/user-placeholder.png'),
                'total_trx' => $row->total_trx,
            ];
        });

        // Top user sesuai range (pakai withCount bawaan)
        $topUsers = \App\Models\User::withCount([
            'buyTransactions as total_buy' => function ($q) use ($start, $end) {
                $q->whereBetween('created_at', [$start, $end]);
            },
            'sendTransactions as total_send' => function ($q) use ($start, $end) {
                $q->whereBetween('created_at', [$start, $end]);
            },
        ])
        ->orderByRaw('(COALESCE(total_buy,0) + COALESCE(total_send,0)) DESC')
        ->paginate(10);

        // Latest 5 users
        $latestUsers = DB::table('users')
            ->orderByDesc('created_at')
            ->take(5)
            ->get();

        // =======================
        // Data chart per interval
        // =======================
        $chartLabels = [];
        $chartSendData = [];
        $chartBuyData = [];
        $weekTooltips = [];

        switch($range) {
            case 'daily':
                for ($d = 0; $d < 7; $d++) {
                    $day = Carbon::now()->subDays(6 - $d);
                    $chartLabels[] = $day->format('D');
                    $chartSendData[] = DB::table('send_transactions')
                        ->whereDate('created_at', $day->toDateString())
                        ->count();
                    $chartBuyData[] = DB::table('buy_transactions')
                        ->whereDate('created_at', $day->toDateString())
                        ->count();
                }
                break;

            case 'weekly':
                $period = new \Carbon\CarbonPeriod($start, '1 week', $end);
                foreach ($period as $startOfWeek) {
                    $endOfWeek = $startOfWeek->copy()->endOfWeek();
                    if ($endOfWeek->month != $startOfWeek->month) {
                        $endOfWeek = Carbon::now()->endOfMonth();
                    }

                    $chartLabels[] = 'Week ' . $startOfWeek->weekOfMonth;
                    $weekTooltips[] = $startOfWeek->format('d M') . ' - ' . $endOfWeek->format('d M');

                    $chartSendData[] = DB::table('send_transactions')
                        ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                        ->count();
                    $chartBuyData[] = DB::table('buy_transactions')
                        ->whereBetween('created_at', [$startOfWeek, $endOfWeek])
                        ->count();
                }
                break;

            case 'monthly':
                for ($m = 1; $m <= Carbon::now()->month; $m++) {
                    $chartLabels[] = Carbon::create(null, $m)->format('M');
                    $chartSendData[] = DB::table('send_transactions')
                        ->whereMonth('created_at', $m)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->count();
                    $chartBuyData[] = DB::table('buy_transactions')
                        ->whereMonth('created_at', $m)
                        ->whereYear('created_at', Carbon::now()->year)
                        ->count();
                }
                break;

            case 'yearly':
                $currentYear = Carbon::now()->year;
                for ($y = $currentYear - 4; $y <= $currentYear; $y++) {
                    $chartLabels[] = $y;
                    $chartSendData[] = DB::table('send_transactions')
                        ->whereYear('created_at', $y)
                        ->count();
                    $chartBuyData[] = DB::table('buy_transactions')
                        ->whereYear('created_at', $y)
                        ->count();
                }
                break;
        }

        // Transaksi terbaru hari ini (buy + send)
        $buyTransactions = DB::table('buy_transactions')
            ->join('users as buyers', 'buy_transactions.buyer_id', '=', 'buyers.id')
            ->join('user_details as buyer_details', 'buyers.id', '=', 'buyer_details.user_id')
            ->join('users as travelers', 'buy_transactions.traveler_id', '=', 'travelers.id')
            ->join('payment_methods', 'buy_transactions.payment_method_id', '=', 'payment_methods.id')
            ->whereDate('buy_transactions.created_at', Carbon::today())
            ->select(
                'buy_transactions.id as transaction_id',
                'buyers.name as buyer_name',
                'buyer_details.account_image as buyer_image',
                'travelers.name as traveler_name',
                'buy_transactions.total_price',
                DB::raw("'Beli Produk' as service"),
                'payment_methods.type as payment_method',
                'buy_transactions.payment_status as status',
                'buy_transactions.created_at'
            );

        $sendTransactions = DB::table('send_transactions')
            ->join('users as senders', 'send_transactions.sender_id', '=', 'senders.id')
            ->join('user_details as sender_details', 'senders.id', '=', 'sender_details.user_id')
            ->join('users as receivers', 'send_transactions.receiver_id', '=', 'receivers.id')
            ->join('payment_methods', 'send_transactions.payment_method_id', '=', 'payment_methods.id')
            ->whereDate('send_transactions.created_at', Carbon::today())
            ->select(
                'send_transactions.id as transaction_id',
                'senders.name as buyer_name',
                'sender_details.account_image as buyer_image',
                'receivers.name as traveler_name',
                DB::raw('0 as total_price'),
                DB::raw("CONCAT('Kirim Barang (', send_transactions.delivery_method, ')') as service"),
                'payment_methods.type as payment_method',
                'send_transactions.payment_status as status',
                'send_transactions.created_at'
            );

        $todayTransactions = $buyTransactions
            ->unionAll($sendTransactions)
            ->orderBy('created_at', 'desc');

        $todayTransactions = DB::table(DB::raw("({$todayTransactions->toSql()}) as t"))
            ->mergeBindings($todayTransactions)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $todayTransactionsCount = $todayTransactions->count();

        return view('_finance.dashboard.index', compact(
            'income',
            'sendCount',
            'buyCount',
            'topUsers',            // top user sesuai range (withCount)
            'topUsersThisMonth',   // top user bulan ini (union buy+send)
            'latestUsers',
            'range',
            'todayIncome',
            'monthIncome',
            'chartLabels',
            'chartSendData',
            'chartBuyData',
            'weekTooltips',
            'todayTransactions',
            'todayTransactionsCount'
        ));
    }
}
