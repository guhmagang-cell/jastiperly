<?php

namespace App\Http\Controllers\_admin;

use App\Http\Controllers\Controller;
use App\Models\BuyTransaction;
use App\Models\SendTransaction;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // === RINGKASAN STATISTIK UTAMA ===
            $totalTransaksi = BuyTransaction::count() + SendTransaction::count();
            $totalTitipKirim = SendTransaction::count();
            $totalTraveler = User::where('role', 'traveler')->count();
            $totalPenitip = User::where('role', 'customer')->count();

            // === STATUS TRANSAKSI ===
            $transaksiSelesai = BuyTransaction::where('payment_status', 'approved')->count()
                + SendTransaction::where('payment_status', 'approved')->count();
            $transaksiBerjalan = BuyTransaction::where('payment_status', 'pending')->count()
                + SendTransaction::where('payment_status', 'pending')->count();
            $transaksiDibatalkan = BuyTransaction::where('payment_status', 'declined')->count()
                + SendTransaction::where('payment_status', 'declined')->count();

            // === DATA BULANAN UNTUK GRAFIK ===
            $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            
            $titipBeliPerBulan = $this->getMonthlyData(BuyTransaction::class);
            $titipKirimPerBulan = $this->getMonthlyData(SendTransaction::class);
            $penitipPerBulan = $this->getMonthlyData(User::class, 'customer');
            $travelerPerBulan = $this->getMonthlyData(User::class, 'traveler');

            // === TRANSAKSI TERBARU ===
            $transaksiTerbaru = BuyTransaction::with(['buyer:id,name', 'product:id,name'])
                ->latest()
                ->take(5)
                ->get(['id', 'buyer_id', 'product_id', 'total_price', 'payment_status', 'created_at']);

            return view('_admin.dashboard.index', compact(
                'totalTransaksi', 
                'totalTitipKirim', 
                'totalTraveler', 
                'totalPenitip',
                'transaksiSelesai',
                'transaksiBerjalan',
                'transaksiDibatalkan',
                'titipBeliPerBulan',
                'titipKirimPerBulan',
                'penitipPerBulan',
                'travelerPerBulan',
                'bulan',
                'transaksiTerbaru'
            ));
        } catch (\Exception $e) {
            Log::error('Error in dashboard index: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat dashboard');
        }
    }

    /**
     * Helper method untuk mendapatkan data bulanan
     *
     * @param string $model
     * @param string|null $role
     * @return array
     */
    private function getMonthlyData($model, $role = null): array
    {
        $query = $model::selectRaw('MONTH(created_at) as bulan, COUNT(*) as total')
            ->groupBy('bulan');
            
        if ($role) {
            $query->where('role', $role);
        }
            
        return $query->pluck('total', 'bulan')->toArray();
    }
}
