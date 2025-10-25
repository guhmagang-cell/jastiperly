<?php

namespace App\Http\Controllers\_admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ProductController extends Controller
{
    // ==========================================================
    // INDEX / LIST PRODUK
    // ==========================================================
    public function index(Request $request): View|RedirectResponse
    {
        try {
            $query = Product::with(['submiter:id,name', 'category']);

            // Filter berdasarkan status approval
            if ($request->filled('status')) {
                $status = $request->status === 'request' ? 'pending' : $request->status;
                $query->where('approval', $status);
            }

            // Fitur pencarian
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhereHas('submiter', fn($sub) => $sub->where('name', 'like', "%{$search}%"));
                });
            }

            $products = $query->latest()->paginate(10);

            // Statistik jumlah produk per status
            $stats = [
                'pending'  => Product::where('approval', 'pending')->count(),
                'approved' => Product::where('approval', 'approved')->count(),
                'declined' => Product::where('approval', 'declined')->count(),
                'request'  => Product::where('approval', 'pending')->count(),
            ];

            // Ambil semua kategori untuk modal tambah produk (langsung di index)
            $categories = ProductCategory::select('id', 'name')->get();

            return view('_admin.products.index', compact('products', 'stats', 'categories'));
        } catch (\Exception $e) {
            Log::error('Error in ProductController@index: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat data produk.');
        }
    }

    // ==========================================================
    // SIMPAN PRODUK BARU
    // ==========================================================
    public function store(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'name'        => 'required|string|max:255',
                'description' => 'required|string',
                'price'       => 'required|numeric|min:0',
                'category_id' => 'required|exists:product_categories,id',
                'image'       => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $data = [
                'name'        => $request->name,
                'description' => $request->description,
                'price'       => $request->price,
                'category_id' => $request->category_id,
                'status'      => 'active',
                'approval'    => 'pending', // default menunggu validasi admin
                'submiter_id' => Auth::id(),
            ];

            // Upload gambar produk
            if ($request->hasFile('image')) {
                $data['image'] = $request->file('image')->store('products', 'public');
            }

            Product::create($data);

            // Redirect ke tab "request produk" agar langsung terlihat
            return redirect()
                ->route('admin.products.index', ['status' => 'request'])
                ->with('success', 'Produk berhasil ditambahkan dan menunggu validasi.');
        } catch (\Exception $e) {
            Log::error('Error in ProductController@store: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal menambahkan produk.')
                ->withInput();
        }
    }

    // ==========================================================
    // DETAIL PRODUK
    // ==========================================================
    public function show($id): View|RedirectResponse
    {
        try {
            $product = Product::with(['submiter', 'category', 'buyTransactions'])->findOrFail($id);
            return view('_admin.products.detail', compact('product'));
        } catch (\Exception $e) {
            Log::error('Error in ProductController@show: ' . $e->getMessage());
            return redirect()->route('admin.products.index')->with('error', 'Produk tidak ditemukan.');
        }
    }

    // ==========================================================
    // FORM EDIT PRODUK
    // ==========================================================
    public function edit($id): View|RedirectResponse
    {
        try {
            $product = Product::findOrFail($id);
            $categories = ProductCategory::all();
            return view('_admin.products.edit', compact('product', 'categories'));
        } catch (\Exception $e) {
            Log::error('Error in ProductController@edit: ' . $e->getMessage());
            return redirect()->route('admin.products.index')->with('error', 'Produk tidak ditemukan.');
        }
    }

    // ==========================================================
    // UPDATE PRODUK
    // ==========================================================
    public function update(Request $request, $id): RedirectResponse
    {
        try {
            $request->validate([
                'name'        => 'required|string|max:255',
                'description' => 'required|string',
                'price'       => 'required|numeric|min:0',
                'category_id' => 'required|exists:product_categories,id',
                'status'      => 'required|in:active,inactive',
                'approval'    => 'required|in:pending,approved,declined',
                'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            $product = Product::findOrFail($id);
            $data = $request->only(['name', 'description', 'price', 'category_id', 'status', 'approval']);

            if ($request->hasFile('image')) {
                if ($product->image && Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }
                $data['image'] = $request->file('image')->store('products', 'public');
            }

            $product->update($data);

            return redirect()
                ->route('admin.products.detail', $id)
                ->with('success', 'Produk berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Error in ProductController@update: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Gagal memperbarui produk.')
                ->withInput();
        }
    }

    // ==========================================================
    // VALIDASI PRODUK
    // ==========================================================
    public function validateProduct($id): RedirectResponse
    {
        try {
            $product = Product::findOrFail($id);
            $product->update(['approval' => 'approved']);
            return redirect()->back()->with('success', 'Produk berhasil divalidasi.');
        } catch (\Exception $e) {
            Log::error('Error in ProductController@validateProduct: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memvalidasi produk.');
        }
    }

    // ==========================================================
    // TOLAK PRODUK
    // ==========================================================
    public function reject($id): RedirectResponse
    {
        try {
            $product = Product::findOrFail($id);
            $product->update(['approval' => 'declined']);
            return redirect()->back()->with('success', 'Produk berhasil ditolak.');
        } catch (\Exception $e) {
            Log::error('Error in ProductController@reject: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menolak produk.');
        }
    }

    // ==========================================================
    // HAPUS PRODUK
    // ==========================================================
    public function destroy($id): RedirectResponse
    {
        try {
            $product = Product::findOrFail($id);

            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Error in ProductController@destroy: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus produk.');
        }
    }

    // ==========================================================
    // DOWNLOAD CSV PRODUK
    // ==========================================================
    public function download()
    {
        try {
            $fileName = 'data_produk_' . now()->format('Y-m-d_H-i-s') . '.csv';
            $products = Product::with(['submiter', 'category'])->get();

            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename={$fileName}",
            ];

            $callback = function () use ($products) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, ['ID', 'Nama', 'Deskripsi', 'Harga', 'Kategori', 'Approval', 'Submiter']);

                foreach ($products as $p) {
                    fputcsv($handle, [
                        $p->id,
                        $p->name,
                        $p->description,
                        $p->price,
                        optional($p->category)->name,
                        $p->approval,
                        optional($p->submiter)->name,
                    ]);
                }

                fclose($handle);
            };

            return response()->stream($callback, 200, $headers);
        } catch (\Exception $e) {
            Log::error('Error in ProductController@download: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengunduh data produk.');
        }
    }
}
