<?php

namespace App\Http\Controllers\_admin;

use App\Http\Controllers\Controller;
use App\Models\BuyTransaction;
use App\Models\SendTransaction;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    // =======================================
    // DASHBOARD METHODS
    // =======================================
    
    /**
     * Menampilkan halaman dashboard admin
     *
     * @return View|RedirectResponse
     */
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

    // =======================================
    // TRANSAKSI METHODS
    // =======================================
    
    /**
     * Menampilkan halaman daftar transaksi
     *
     * @param Request $request
     * @return View|RedirectResponse
     */
    public function transactions(Request $request)
    {
        try {
            $query = BuyTransaction::with(['buyer:id,name', 'product:id,name,category_id', 'product.category', 'paymentMethod']);
            
            // Filter berdasarkan status
            if ($request->has('status') && !empty($request->status)) {
                $query->where('payment_status', $request->status);
            }
            
            // Filter berdasarkan metode pembayaran
            if ($request->has('payment_method') && !empty($request->payment_method)) {
                $query->where('payment_method_id', $request->payment_method);
            }
            
            // Pencarian
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('id', 'like', '%' . $search . '%')
                      ->orWhereHas('buyer', function($query) use ($search) {
                          $query->where('name', 'like', '%' . $search . '%');
                      })
                      ->orWhereHas('product', function($query) use ($search) {
                          $query->where('name', 'like', '%' . $search . '%');
                      });
                });
            }
            
            $transaksi = $query->latest()->paginate(10);
            
            // Statistik untuk filter
            $stats = [
                'selesai' => BuyTransaction::where('payment_status', 'approved')->count(),
                'berjalan' => BuyTransaction::where('payment_status', 'pending')->count(),
                'dibatalkan' => BuyTransaction::where('payment_status', 'declined')->count(),
            ];
            
            // Ambil data metode pembayaran dengan jumlah transaksinya
            $paymentMethods = PaymentMethod::withCount(['buyTransactions'])
                ->get()
                ->map(function ($method) use ($transaksi) {
                    return [
                        'id' => $method->id,
                        'name' => $method->name,
                        'count' => $method->buy_transactions_count,
                        'percentage' => $transaksi->total() > 0 
                            ? round(($method->buy_transactions_count / $transaksi->total()) * 100, 1) 
                            : 0
                    ];
                });

            return view('_admin.transactions.index', compact('transaksi', 'stats', 'paymentMethods'));
        } catch (\Exception $e) {
            Log::error('Error in transactions: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data transaksi');
        }
    }

    /**
     * Menampilkan detail transaksi
     *
     * @param int $id
     * @return View|RedirectResponse
     */
    public function transaksiDetail($id)
    {
        try {
            $transaksi = BuyTransaction::with([
                'buyer', 
                'product', 
                'product.category', 
                'traveler', 
                'paymentMethod',
                'refund'
            ])->findOrFail($id);
            
            return view('_admin.transactions.detail', compact('transaksi'));
        } catch (\Exception $e) {
            Log::error('Error in transaksiDetail: ' . $e->getMessage());
            return redirect()->route('admin.transaksi.index')->with('error', 'Transaksi tidak ditemukan');
        }
    }

    /**
     * Menampilkan form edit transaksi
     *
     * @param int $id
     * @return View|RedirectResponse
     */
    public function transaksiEdit($id)
    {
        try {
            $transaksi = BuyTransaction::with(['buyer', 'product', 'traveler', 'paymentMethod'])->findOrFail($id);
            $users = User::where('role', 'traveler')->get();
            $paymentMethods = PaymentMethod::all();
            
            return view('_admin.transactions.edit', compact('transaksi', 'users', 'paymentMethods'));
        } catch (\Exception $e) {
            Log::error('Error in transaksiEdit: ' . $e->getMessage());
            return redirect()->route('admin.transaksi.index')->with('error', 'Transaksi tidak ditemukan');
        }
    }

    /**
     * Update data transaksi
     *
     * @param Request $request
     * @param int $id
     * @return RedirectResponse
     */
    public function transaksiUpdate(Request $request, $id): RedirectResponse
    {
        try {
            $request->validate([
                'payment_status' => 'required|in:pending,approved,declined',
                'traveler_id' => 'required|exists:users,id',
                'payment_method_id' => 'required|exists:payment_methods,id',
                'notes' => 'nullable|string|max:1000',
            ]);
            
            $transaksi = BuyTransaction::findOrFail($id);
            
            $transaksi->update([
                'payment_status' => $request->payment_status,
                'traveler_id' => $request->traveler_id,
                'payment_method_id' => $request->payment_method_id,
            ]);
            
            return redirect()->route('admin.transaksi.detail', $id)
                ->with('success', 'Data transaksi berhasil diperbarui');
        } catch (\Exception $e) {
            Log::error('Error in transaksiUpdate: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui data transaksi');
        }
    }

    /**
     * Menyetujui transaksi
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function transaksiApprove($id): RedirectResponse
    {
        try {
            $transaksi = BuyTransaction::findOrFail($id);
            $transaksi->update(['payment_status' => 'approved']);
            
            return redirect()->route('admin.transaksi.detail', $id)
                ->with('success', 'Transaksi berhasil disetujui');
        } catch (\Exception $e) {
            Log::error('Error in transaksiApprove: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menyetujui transaksi');
        }
    }

    /**
     * Menolak transaksi
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function transaksiReject($id): RedirectResponse
    {
        try {
            $transaksi = BuyTransaction::findOrFail($id);
            $transaksi->update(['payment_status' => 'declined']);
            
            return redirect()->route('admin.transaksi.detail', $id)
                ->with('success', 'Transaksi berhasil ditolak');
        } catch (\Exception $e) {
            Log::error('Error in transaksiReject: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menolak transaksi');
        }
    }

    // =======================================
    // USER/PENGGUNA METHODS
    // =======================================
    
    /**
     * Menampilkan halaman daftar pengguna
     *
     * @param Request $request
     * @return View|StreamedResponse|RedirectResponse
     */
    public function users(Request $request)
    {
        try {
            $query = User::with('detail');
            
            // Filter berdasarkan tab (Traveler/Customer)
            $type = $request->get('type', 'traveler');
            if ($type === 'customer') {
                $query->where('role', 'customer');
            } else {
                $query->where('role', 'traveler');
            }
            
            // Handle download
            if ($request->has('download')) {
                return $this->downloadUserData($type);
            }
            
            // Pencarian
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
                });
            }
            
            $users = $query->latest()->paginate(10);
            
            // Pastikan setiap user memiliki detail
            foreach ($users as $user) {
                if (!$user->detail) {
                    $user->detail = new UserDetail();
                }
            }
            
            return view('_admin.users.index', compact('users'));
        } catch (\Exception $e) {
            Log::error('Error in users: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data pengguna');
        }
    }

    /**
     * Download data pengguna
     *
     * @param string $type
     * @return StreamedResponse
     */
    private function downloadUserData($type): StreamedResponse
    {
        $users = User::with('detail')
            ->where('role', $type)
            ->get();
            
        $filename = 'data_' . $type . '_' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename=' . $filename,
        ];
        
        $callback = function() use ($users) {
            $file = fopen('php://output', 'w');
            
            // Header CSV
            fputcsv($file, ['ID', 'Nama', 'Email', 'Role', 'Status', 'Telepon', 'Alamat', 'Gender']);
            
            // Data
            foreach ($users as $user) {
                fputcsv($file, [
                    $user->id,
                    $user->name,
                    $user->email,
                    $user->role,
                    $user->account_status,
                    $user->detail->phone ?? '-',
                    $user->detail->address ?? '-',
                    $user->detail->gender ?? '-',
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Menampilkan detail pengguna
     *
     * @param int $id
     * @return View|RedirectResponse
     */
    public function userDetail($id)
    {
        try {
            $user = User::with('detail')->findOrFail($id);
            
            // Pastikan user memiliki detail
            if (!$user->detail) {
                $user->detail = new UserDetail();
            }
            
            return view('_admin.users.detail', compact('user'));
        } catch (\Exception $e) {
            Log::error('Error in userDetail: ' . $e->getMessage());
            return redirect()->route('users')->with('error', 'Pengguna tidak ditemukan');
        }
    }

    /**
     * Menampilkan form edit pengguna
     *
     * @param int $id
     * @return View|RedirectResponse
     */
    public function userEdit($id)
    {
        try {
            $user = User::with('detail')->findOrFail($id);
            
            // Pastikan user memiliki detail
            if (!$user->detail) {
                $user->detail = new UserDetail();
            }
            
            return view('_admin.users.edit', compact('user'));
        } catch (\Exception $e) {
            Log::error('Error in userEdit: ' . $e->getMessage());
            return redirect()->route('users')->with('error', 'Pengguna tidak ditemukan');
        }
    }

    /**
     * Update data pengguna
     *
     * @param Request $request
     * @param int $id
     * @return RedirectResponse
     */
    public function userUpdate(Request $request, $id): RedirectResponse
    {
        try {
            $user = User::findOrFail($id);
            
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
                'account_status' => 'required|in:active,inactive',
                'role' => 'required|in:traveler,customer,admin',
                'detail_name' => 'nullable|string|max:255',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
                'date_birth' => 'nullable|date',
                'gender' => 'nullable|in:male,female',
                'bank_name' => 'nullable|string|max:100',
                'bank_number' => 'nullable|string|max:50',
                'id_card_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'pasport_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'account_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);
            
            DB::beginTransaction();
            
            try {
                // Update user data
                $user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                    'account_status' => $request->account_status,
                    'role' => $request->role,
                ]);
                
                // Update or create user detail
                $detailData = [
                    'name' => $request->detail_name,
                    'phone' => $request->phone,
                    'address' => $request->address,
                    'date_birth' => $request->date_birth,
                    'gender' => $request->gender,
                    'bank_name' => $request->bank_name,
                    'bank_number' => $request->bank_number,
                ];
                
                if ($user->detail) {
                    $user->detail->update($detailData);
                } else {
                    $detailData['user_id'] = $user->id;
                    UserDetail::create($detailData);
                }
                
                // Handle file uploads
                $this->handleFileUploads($user, $request);
                
                DB::commit();
                
                return redirect()->route('users.detail', $id)
                    ->with('success', 'Data pengguna berhasil diperbarui');
                    
            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }
        } catch (\Exception $e) {
            Log::error('Error in userUpdate: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui data pengguna')
                ->withInput();
        }
    }

    /**
     * Handle file uploads for user
     *
     * @param User $user
     * @param Request $request
     */
    private function handleFileUploads(User $user, Request $request): void
    {
        // Pastikan user memiliki detail
        if (!$user->detail) {
            return;
        }
        
        $files = [
            'id_card_image' => 'id_card_image',
            'pasport_image' => 'pasport_image',
            'account_image' => 'account_image',
        ];
        
        foreach ($files as $inputName => $dbName) {
            if ($request->hasFile($inputName)) {
                $file = $request->file($inputName);
                
                // Create directory if it doesn't exist
                $directory = 'user_documents';
                if (!Storage::disk('public')->exists($directory)) {
                    Storage::disk('public')->makeDirectory($directory);
                }
                
                // Generate unique filename
                $filename = $inputName . '_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs($directory, $filename, 'public');
                
                // Delete old file if exists
                if ($user->detail->$dbName) {
                    $oldPath = str_replace('storage/', '', $user->detail->$dbName);
                    Storage::disk('public')->delete($oldPath);
                }
                
                $user->detail->update([$dbName => $path]);
            }
        }
    }

    /**
     * Menonaktifkan pengguna
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function userDeactivate($id): RedirectResponse
    {
        try {
            $user = User::findOrFail($id);
            $user->update(['account_status' => 'inactive']);
            
            return redirect()->route('users.detail', $id)
                ->with('success', 'Akun pengguna berhasil dinonaktifkan');
        } catch (\Exception $e) {
            Log::error('Error in userDeactivate: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menonaktifkan akun pengguna');
        }
    }

    /**
     * Verifikasi pengguna
     *
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function userVerify($id)
    {
        try {
            $user = User::with('detail')->findOrFail($id);

            if (!$user->detail) {
                $user->detail()->create([
                    'user_id' => $user->id,
                    'verified_type' => 1, // ✅ Verified
                ]);
            } else {
                $user->detail->update(['verified_type' => 1]);
            }

            return back()->with('success', 'Pengguna berhasil diverifikasi.');
        } catch (\Exception $e) {
            Log::error('Error in userVerify: ' . $e->getMessage());
            return back()->with('error', 'Gagal memverifikasi pengguna.');
        }
    }


    public function userUnverify($id)
    {
        try {
            $user = User::with('detail')->findOrFail($id);

            if (!$user->detail) {
                $user->detail()->create([
                    'user_id' => $user->id,
                    'verified_type' => 2, // ❌ Unverified
                ]);
            } else {
                $user->detail->update(['verified_type' => 2]);
            }

            return back()->with('success', 'Verifikasi pengguna dibatalkan.');
        } catch (\Exception $e) {
            Log::error('Error in userUnverify: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengubah status verifikasi.');
        }
    }

    /**
     * Menghapus pengguna
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function userDestroy($id): RedirectResponse
    {
        try {
            DB::beginTransaction();
            
            $user = User::findOrFail($id);
            
            // Delete related files
            if ($user->detail) {
                $files = [
                    $user->detail->id_card_image,
                    $user->detail->pasport_image,
                    $user->detail->account_image,
                ];
                
                foreach ($files as $file) {
                    if ($file) {
                        Storage::disk('public')->delete($file);
                    }
                }
                
                $user->detail->delete();
            }
            
            $user->delete();
            
            DB::commit();
            
            return redirect()->route('users')
                ->with('success', 'Data pengguna berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in userDestroy: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus data pengguna');
        }
    }

    // =======================================
    // PRODUCT METHODS
    // =======================================
    
    /**
     * Menampilkan halaman daftar produk
     *
     * @param Request $request
     * @return View|RedirectResponse
     */
    public function products(Request $request)
    {
        try {
            $query = Product::with(['submiter:id,name', 'category']);
            
            // Filter berdasarkan status approval
            if ($request->has('status') && !empty($request->status)) {
                if ($request->status == 'request') {
                    // Untuk status request, kita perlu mempertimbangkan filter tambahan
                    if ($request->has('filter') && !empty($request->filter)) {
                        // Jika ada filter, gunakan filter tersebut
                        $query->where('approval', $request->filter);
                    } else {
                        // Default: tampilkan produk dengan approval = 'pending'
                        $query->where('approval', 'pending');
                    }
                } else {
                    $query->where('approval', $request->status);
                }
            }
            
            // Pencarian
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%')
                      ->orWhereHas('submiter', function($query) use ($search) {
                          $query->where('name', 'like', '%' . $search . '%');
                      });
                });
            }
            
            $products = $query->latest()->paginate(10);
            
            // Statistik untuk filter
            $stats = [
                'pending' => Product::where('approval', 'pending')->count(),
                'approved' => Product::where('approval', 'approved')->count(),
                'declined' => Product::where('approval', 'declined')->count(),
                'request' => Product::where('approval', 'pending')->count(), // Gunakan pending sebagai request
            ];
            
            return view('_admin.products.index', compact('products', 'stats'));
        } catch (\Exception $e) {
            Log::error('Error in products: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data produk');
        }
    }

    /**
     * Menampilkan form tambah produk
     *
     * @return View|RedirectResponse
     */
    public function productCreate()
    {
        try {
            $categories = ProductCategory::all();
            return view('_admin.products.create', compact('categories'));
        } catch (\Exception $e) {
            Log::error('Error in productCreate: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat halaman tambah produk');
        }
    }

    /**
     * Simpan produk baru
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function productStore(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'price' => 'required|numeric|min:0',
                'category_id' => 'required|exists:product_categories,id',
                'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);
            
            $productData = [
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'status' => 'active',
                'approval' => 'pending',
                'submiter_id' => Auth::id(),
            ];
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                
                // Create directory if it doesn't exist
                $directory = 'products';
                if (!Storage::disk('public')->exists($directory)) {
                    Storage::disk('public')->makeDirectory($directory);
                }
                
                // Generate unique filename
                $filename = 'product_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs($directory, $filename, 'public');
                
                $productData['image'] = $path;
            }
            
            $product = Product::create($productData);
            
            // Redirect ke halaman produk dengan status request agar produk baru muncul di card view
            return redirect()->route('admin.products', ['status' => 'request'])
                ->with('success', 'Produk berhasil ditambahkan dan menunggu validasi');
        } catch (\Exception $e) {
            Log::error('Error in productStore: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menambahkan produk: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Menampilkan detail produk
     *
     * @param int $id
     * @return View|RedirectResponse
     */
    public function productDetail($id)
    {
        try {
            $product = Product::with(['submiter', 'category', 'buyTransactions'])->findOrFail($id);
            return view('_admin.products.detail', compact('product'));
        } catch (\Exception $e) {
            Log::error('Error in productDetail: ' . $e->getMessage());
            return redirect()->route('admin.products')->with('error', 'Produk tidak ditemukan');
        }
    }

    /**
     * Memvalidasi produk
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function productValidate($id): RedirectResponse
    {
        try {
            $product = Product::findOrFail($id);
            $product->update(['approval' => 'approved']);
            
            return redirect()->back()
                ->with('success', 'Produk berhasil divalidasi');
        } catch (\Exception $e) {
            Log::error('Error in productValidate: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memvalidasi produk');
        }
    }

    /**
     * Menolak produk
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function productReject($id): RedirectResponse
    {
        try {
            $product = Product::findOrFail($id);
            $product->update(['approval' => 'declined']);
            
            return redirect()->back()
                ->with('success', 'Produk berhasil ditolak');
        } catch (\Exception $e) {
            Log::error('Error in productReject: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menolak produk');
        }
    }

    /**
     * Menampilkan form edit produk
     *
     * @param int $id
     * @return View|RedirectResponse
     */
    public function productEdit($id)
    {
        try {
            $product = Product::with(['submiter', 'category'])->findOrFail($id);
            $categories = ProductCategory::all();
            
            return view('_admin.products.edit', compact('product', 'categories'));
        } catch (\Exception $e) {
            Log::error('Error in productEdit: ' . $e->getMessage());
            return redirect()->route('admin.products')->with('error', 'Produk tidak ditemukan');
        }
    }

    /**
     * Update data produk
     *
     * @param Request $request
     * @param int $id
     * @return RedirectResponse
     */
    public function productUpdate(Request $request, $id): RedirectResponse
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'required|string',
                'price' => 'required|numeric|min:0',
                'category_id' => 'required|exists:product_categories,id',
                'status' => 'required|in:active,inactive',
                'approval' => 'required|in:pending,approved,declined,request',
                'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);
            
            $product = Product::findOrFail($id);
            
            $updateData = [
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'status' => $request->status,
                'approval' => $request->approval,
            ];
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                
                // Create directory if it doesn't exist
                $directory = 'products';
                if (!Storage::disk('public')->exists($directory)) {
                    Storage::disk('public')->makeDirectory($directory);
                }
                
                // Generate unique filename
                $filename = 'product_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs($directory, $filename, 'public');
                
                // Delete old image if exists
                if ($product->image) {
                    $oldPath = str_replace('storage/', '', $product->image);
                    Storage::disk('public')->delete($oldPath);
                }
                
                $updateData['image'] = $path;
            }
            
            $product->update($updateData);
            
            return redirect()->route('admin.products.detail', $id)
                ->with('success', 'Data produk berhasil diperbarui');
        } catch (\Exception $e) {
            Log::error('Error in productUpdate: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui data produk')
                ->withInput();
        }
    }

    /**
     * Menghapus produk
     *
     * @param int $id
     * @return RedirectResponse
     */
    public function productDestroy($id): RedirectResponse
    {
        try {
            $product = Product::findOrFail($id);
            
            // Delete image if exists
            if ($product->image) {
                $oldPath = str_replace('storage/', '', $product->image);
                Storage::disk('public')->delete($oldPath);
            }
            
            $product->delete();
            
            return redirect()->route('admin.products')
                ->with('success', 'Produk berhasil dihapus');
        } catch (\Exception $e) {
            Log::error('Error in productDestroy: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus produk');
        }
    }

    // =======================================
    // SETTINGS & PROFILE METHODS
    // =======================================
    
    /**
     * Menampilkan halaman pengaturan
     *
     * @return View|RedirectResponse
     */
    public function settings()
    {
        try {
            $user = Auth::user()->load('detail');

            if (!$user->detail) {
                $user->detail = new UserDetail();
            }

            // Tentukan nama kolom foto yang aktif (account_image atau profile_image)
            $imageColumn = $user->detail->account_image ?? $user->detail->profile_image ?? null;

            if ($imageColumn) {
                // Normalisasi path agar tidak dobel "storage/"
                $imagePath = str_replace('storage/', '', $imageColumn);

                if (Storage::disk('public')->exists($imagePath)) {
                    $user->detail->profile_image_url = asset('storage/' . $imagePath);
                } else {
                    $user->detail->profile_image_url =
                        'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=1A56DB&color=fff&size=90';
                }
            } else {
                $user->detail->profile_image_url =
                    'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=1A56DB&color=fff&size=90';
            }

            return view('_admin.settings.index', compact('user'));
        } catch (\Exception $e) {
            Log::error('Error in settings: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat halaman pengaturan');
        }
    }

    /**
     * Update profile admin
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore(Auth::id())],
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gender' => 'nullable|in:male,female',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'date_birth' => 'nullable|date',
            'language' => 'nullable|in:id,en',
        ]);

        $user = Auth::user();

        DB::beginTransaction();
        try {
            // Update data dasar user
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            // Pastikan detail user sudah ada
            $detail = $user->detail ?? new UserDetail(['user_id' => $user->id]);

            // Siapkan data detail dasar
            $detailData = [
                'gender'    => $request->gender,
                'phone'     => $request->phone,
                'address'   => $request->address,
                'date_birth'=> $request->date_birth,
                'language'  => $request->language,
            ];

            // === Handle upload foto profil ===
            if ($request->hasFile('profile_image')) {
                // Hapus foto lama kalau ada
                $oldPath = $detail->profile_image ?? $detail->account_image ?? null;
                if ($oldPath && Storage::exists('public/' . $oldPath)) {
                    Storage::delete('public/' . $oldPath);
                }

                $ext = $request->file('profile_image')->getClientOriginalExtension();
                $filename = $user->id . '_' . $user->role . '.' . $ext;
                $path = $request->file('profile_image')->storeAs('profile_images', $filename, 'public');

                // Simpan nama file ke DB
                if (Schema::hasColumn('user_details', 'profile_image')) {
                    $detailData['profile_image'] = $path;
                } elseif (Schema::hasColumn('user_details', 'account_image')) {
                    $detailData['account_image'] = $path;
                }
            }

            // Simpan ke database
            $detail->fill($detailData);
            $detail->save();

            DB::commit();

            return redirect()->route('admin.settings')->with('success', 'Profil berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating admin profile: ' . $e->getMessage());
            return back()->with('error', 'Gagal memperbarui profil: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Update password admin
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'current_password' => 'required|string',
                'password' => 'required|string|min:8|confirmed',
            ]);
            
            /** @var User $user */
            $user = Auth::user();
            
            // Check current password
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai'])
                    ->withInput();
            }
            
            $user->update([
                'password' => Hash::make($request->password),
            ]);
            
            return redirect()->route('admin.settings')
                ->with('success', 'Password berhasil diperbarui');
        } catch (\Exception $e) {
            Log::error('Error in updatePassword: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui password')
                ->withInput();
        }
    }

    /**
     * Menampilkan halaman profile admin
     *
     * @return View|RedirectResponse
     */
    public function profile()
    {
        try {
            /** @var User $user */
            $user = Auth::user();
            
            // Pastikan user memiliki detail
            if (!$user->detail) {
                $user->detail = new UserDetail();
            }
            
            // Generate URL untuk gambar profil jika ada
            if ($user->detail->profile_image) {
                // Cek apakah path sudah lengkap atau perlu ditambahkan storage/
                if (strpos($user->detail->profile_image, 'storage/') === 0) {
                    $user->detail->profile_image_url = asset($user->detail->profile_image);
                } else {
                    $user->detail->profile_image_url = asset('storage/' . $user->detail->profile_image);
                }
            } else {
                // Default avatar menggunakan service online
                $user->detail->profile_image_url = 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=1A56DB&color=fff&size=90';
            }
            
            return view('_admin.profile.index', compact('user'));
        } catch (\Exception $e) {
            Log::error('Error in profile: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat halaman profil');
        }
    }
}