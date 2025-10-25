<?php

namespace App\Http\Controllers\_finance;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    /**
     * Menampilkan halaman profil (pengaturan).
     */
    public function index()
    {
        $user = Auth::user();
        $user->loadMissing('detail');

        return view('_finance.pengaturan.index', compact('user'));
    }

    /**
     * Update data profil utama (nama, email, phone, address).
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $user->loadMissing('detail');

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'current_password' => 'required',
        ]);

        // Cek password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password salah.']);
        }

        // Update tabel users
        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        // Update atau buat detail user
        $user->detail()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'name'    => $request->name,
                'phone'   => $request->phone,
                'address' => $request->address,
            ]
        );

        return redirect()->route('finance.pengaturan.index')->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Update password.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah.']);
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diperbarui.');
    }

    /**
     * Update foto profil (account image).
     */
    public function updateProfileImage(Request $request)
    {
        $request->validate([
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        $user->loadMissing('detail');

        if ($request->hasFile('profile_image')) {
            // Hapus file lama jika ada
            if ($user->detail->account_image && Storage::exists('public/' . $user->detail->account_image)) {
                Storage::delete('public/' . $user->detail->account_image);
            }

            // Simpan file baru
            $filename = $user->id . '_' . $user->role . '.' . $request->file('profile_image')->getClientOriginalExtension();
            $path = $request->file('profile_image')->storeAs('profile_images', $filename, 'public');

            $user->detail->update([
                'account_image' => $path,
            ]);
        }

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Update foto KTP (ID Card).
     */
    public function updateIdCard(Request $request)
    {
        $user = Auth::user();
        $user->loadMissing('detail');

        $request->validate([
            'id_card_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'current_password' => 'required',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password salah.']);
        }

        if ($request->hasFile('id_card_image')) {
            if ($user->detail->id_card_image && Storage::exists('public/' . $user->detail->id_card_image)) {
                Storage::delete('public/' . $user->detail->id_card_image);
            }

            $filename = $user->id . '_idcard_' . $user->role . '.' . $request->file('id_card_image')->getClientOriginalExtension();
            $path = $request->file('id_card_image')->storeAs('idcard_images', $filename, 'public');

            $user->detail->update([
                'id_card_image' => $path,
            ]);
        }

        return back()->with('success', 'ID Card berhasil diperbarui.');
    }

    /**
     * Update foto paspor.
     */
    public function updatePassport(Request $request)
    {
        $user = Auth::user();
        $user->loadMissing('detail');

        $request->validate([
            'pasport_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'current_password' => 'required',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password salah.']);
        }

        if ($request->hasFile('pasport_image')) {
            if ($user->detail->pasport_image && Storage::exists('public/' . $user->detail->pasport_image)) {
                Storage::delete('public/' . $user->detail->pasport_image);
            }

            $filename = $user->id . '_passport_' . $user->role . '.' . $request->file('pasport_image')->getClientOriginalExtension();
            $path = $request->file('pasport_image')->storeAs('pasport_images', $filename, 'public');

            $user->detail->update([
                'pasport_image' => $path,
            ]);
        }

        return back()->with('success', 'Paspor berhasil diperbarui.');
    }
}
