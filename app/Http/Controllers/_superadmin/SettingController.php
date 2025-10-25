<?php

namespace App\Http\Controllers\_superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('_superadmin.settings.index', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'username'      => 'required|string|max:255',
            'name'          => 'required|string|max:255',
            'email'         => 'required|email',
            'telepon'       => 'nullable|string|max:20',
            'alamat'        => 'nullable|string|max:255',
            'jenis_kelamin' => 'nullable|in:L,P',
        ]);

        $user->update($request->only(['username','name','email','telepon','alamat','jenis_kelamin']));
        return back()->with('success','Profil berhasil diperbarui!');
    }

    public function updatePreference(Request $request)
    {
        $user = Auth::user();
        $request->validate(['language'=>'required|string|in:id,en']);
        $user->language = $request->language;
        $user->save();
        app()->setLocale($request->language);

        return back()->with('success','Preferensi berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'old_password'=>'required',
            'new_password'=>'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password'=>'Password lama salah']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();
        return back()->with('success','Password berhasil diperbarui!');
    }
}