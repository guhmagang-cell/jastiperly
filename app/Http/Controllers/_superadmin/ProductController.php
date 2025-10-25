<?php

namespace App\Http\Controllers\_superadmin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $role     = $request->get('role');
        $approval = $request->get('approval');
        $search   = $request->get('search');

        $query = Product::with('submiter','category');

        if ($role) {
            $query->whereHas('submiter', function($q) use ($role) {
                $q->where('role', $role);
            });
        }

        if ($approval) {
            $query->where('approval', $approval);
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $query->latest()->paginate(10)->appends($request->all());

        $roleCounts = [
            'traveler' => Product::whereHas('submiter', fn($q) => $q->where('role','traveler'))->count(),
            'customer' => Product::whereHas('submiter', fn($q) => $q->where('role','customer'))->count(),
        ];

        return view('_superadmin.products.index', compact('products','role','approval','search','roleCounts'));
    }

    public function create()
    {
        $submiters  = User::whereIn('role',['traveler','customer'])->get();
        $categories = ProductCategory::all();
        return view('_superadmin.products.create', compact('submiters','categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required|string|max:255',
            'description'        => 'nullable|string',
            'price'              => 'required|numeric|min:0',
            'category_id'        => 'required|exists:product_categories,id',
            'role'               => 'required|in:traveler,customer',
            'submiter_id'        => 'nullable|exists:users,id',
            'new_submitter_name' => 'nullable|string|max:255',
            'image'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        try {
            // Tentukan submitter
            if ($request->filled('new_submitter_name')) {
                $submitter = User::create([
                    'name'     => $request->new_submitter_name,
                    'role'     => $request->role,
                    'email'    => 'user' . Str::random(8) . '@example.com',
                    'password' => Hash::make('password'),
                ]);
                $submiterId = $submitter->id;
            } else {
                $submiterId = $request->submiter_id ?: null;
            }

            // Upload gambar jika ada
            $imagePath = $request->hasFile('image')
                ? $request->file('image')->store('products', 'public')
                : null;

            // Simpan produk baru
            Product::create([
                'name'        => $request->name,
                'description' => $request->description,
                'price'       => $request->price,
                'category_id' => $request->category_id,
                'role'        => $request->role,
                'submiter_id' => $submiterId,
                'approval'    => 'pending',
                'status'      => 'active',
                'image'       => $imagePath,
            ]);

            return redirect()->route('superadmin.products.index')
                ->with('success', 'Produk berhasil ditambahkan!');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $product = Product::with('submiter','category')->findOrFail($id);
        return view('_superadmin.products.show', compact('product'));
    }

    public function edit($id)
    {
        $product    = Product::findOrFail($id);
        $submiters  = User::whereIn('role',['traveler','customer'])->get();
        $categories = ProductCategory::all();
        return view('_superadmin.products.edit', compact('product','submiters','categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'               => 'required|string|max:255',
            'description'        => 'nullable|string',
            'price'              => 'required|numeric|min:0',
            'category_id'        => 'required|exists:product_categories,id',
            'submiter_id'        => 'nullable|exists:users,id',
            'new_submitter_name' => 'nullable|string|max:255',
            'approval'           => 'nullable|in:pending,approved,declined',
            'image'              => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'role'               => 'nullable|in:traveler,customer',
        ]);

        $product = Product::findOrFail($id);

        // Jika ada nama submitter baru, buat user baru dulu
        if ($request->filled('new_submitter_name')) {
            $user = User::create([
                'name'     => $request->new_submitter_name,
                'role'     => $request->role ?? 'customer',
                'email'    => 'user' . Str::random(8) . '@example.com',
                'password' => Hash::make('password123'),
            ]);
            $product->submiter_id = $user->id;
        } else {
            $product->submiter_id = $request->submiter_id;
        }

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $product->image = $request->file('image')->store('products','public');
        }

        // Update field lainnya
        $product->name        = $request->name;
        $product->description = $request->description;
        $product->price       = $request->price;
        $product->category_id = $request->category_id;
        $product->approval    = $request->approval ?? 'pending';
        $product->save();

        return redirect()->route('superadmin.products.index')
                         ->with('success','Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();

        return redirect()->route('superadmin.products.index')
            ->with('success','Produk berhasil dihapus!');
    }

    public function validate(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $request->validate(['approval'=>'required|in:approved,declined']);
        $product->approval = $request->approval;
        $product->save();

        return redirect()->route('superadmin.products.index')
            ->with('success', "Produk berhasil {$request->approval}!");
    }

    public function export()
    {
        $fileName = "products_export_".now()->format('Y-m-d_H-i-s').".csv";
        $products = Product::with('submiter','category')->get();

        return response()->streamDownload(function() use($products){
            $handle = fopen('php://output','w');
            fputcsv($handle,['ID','Nama Produk','Deskripsi','Harga','Submitter','Role','Kategori','Status','Approval']);
            foreach($products as $product){
                fputcsv($handle,[
                    $product->id,
                    $product->name,
                    $product->description,
                    $product->price,
                    optional($product->submiter)->name,
                    $product->role,
                    optional($product->category)->name,
                    $product->status,
                    $product->approval,
                ]);
            }
            fclose($handle);
        }, $fileName);
    }
}