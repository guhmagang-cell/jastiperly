<?php

namespace App\Http\Controllers\_admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SettingController extends Controller
{
    /**
     * Menampilkan halaman pengaturan utama
     */
    public function index()
    {
        try {
            $user = Auth::user()->load('detail');

            if (!$user->detail) {
                $user->detail = new UserDetail();
            }

            // Tentukan nama kolom foto yang aktif (account_image atau profile_image)
            $imageColumn = $user->detail->account_image ?? $user->detail->profile_image ?? null;

            if ($imageColumn) {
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
            Log::error('Error in settings index: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat halaman pengaturan');
        }
    }

    /**
     * Update profil admin
     */
    public function updateProfile(Request $request)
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
        // Update data user dasar
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        // Pastikan detail user ada
        $detail = $user->detail ?? new UserDetail(['user_id' => $user->id]);

        $detailData = [
            'gender'     => $request->gender,
            'phone'      => $request->phone,
            'address'    => $request->address,
            'date_birth' => $request->date_birth,
            'language'   => $request->language,
        ];

        // 🟢 Handle upload foto profil
        if ($request->hasFile('profile_image')) {
            // Hapus file lama jika ada
            $oldPath = $detail->profile_image ?? $detail->account_image ?? null;
            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            // Simpan file baru ke storage/app/public/profile_images
            $ext = $request->file('profile_image')->getClientOriginalExtension();
            $filename = $user->id . '_' . $user->role . '.' . $ext;
            $path = $request->file('profile_image')->storeAs('profile_images', $filename, 'public');

            // Simpan path ke kolom yang sesuai
            if (Schema::hasColumn('user_details', 'profile_image')) {
                $detailData['profile_image'] = $path;
            } elseif (Schema::hasColumn('user_details', 'account_image')) {
                $detailData['account_image'] = $path;
            }
        }

        $detail->fill($detailData);
        $detail->save();

        DB::commit();

        return redirect()->route('settings.index')->with('success', 'Profil berhasil diperbarui.');
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Error updating profile: ' . $e->getMessage());
        return back()->with('error', 'Gagal memperbarui profil: ' . $e->getMessage())->withInput();
    }
}

    /**
     * Update password admin
     */
    public function updatePassword(Request $request)
    {
        try {
            $request->validate([
                'current_password' => 'required|string',
                'password' => 'required|string|min:8|confirmed',
            ]);

            $user = Auth::user();

            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai'])
                    ->withInput();
            }

            $user->update(['password' => Hash::make($request->password)]);

            return redirect()->route('settings.index')
                ->with('success', 'Password berhasil diperbarui');
        } catch (\Exception $e) {
            Log::error('Error updating password: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui password')->withInput();
        }
    }

    /**
     * Halaman profil admin
     */
    public function profile()
    {
        try {
            $user = Auth::user();

            if (!$user->detail) {
                $user->detail = new UserDetail();
            }

            if ($user->detail->profile_image) {
            $path = str_replace(['public/', 'storage/'], '', $user->detail->profile_image);

            if (Storage::disk('public')->exists($path)) {
                $user->detail->profile_image_url = asset('storage/' . $path);
            } else {
                $user->detail->profile_image_url =
                    'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=1A56DB&color=fff&size=90';
            }
        } else {
            $user->detail->profile_image_url =
                'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=1A56DB&color=fff&size=90';
        }


            return view('_admin.profile.index', compact('user'));
        } catch (\Exception $e) {
            Log::error('Error in profile: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memuat halaman profil');
        }
    }
}
