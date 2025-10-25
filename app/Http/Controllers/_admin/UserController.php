<?php

namespace App\Http\Controllers\_admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    // Menampilkan daftar pengguna
    public function index(): View
    {
        $users = User::latest()->paginate(10);
        return view('_admin.users.index', compact('users'));
    }

    // Menampilkan detail pengguna
    public function show($id): View|RedirectResponse
    {
        try {
            $user = User::with('detail')->findOrFail($id);

            if (!$user->detail) {
                $user->detail = new UserDetail();
            }

            return view('_admin.users.detail', compact('user'));
        } catch (\Exception $e) {
            Log::error('Error in show: ' . $e->getMessage());
            return redirect()->route('users.index')->with('error', 'Pengguna tidak ditemukan');
        }
    }

    // Menampilkan form edit pengguna
    public function edit($id): View|RedirectResponse
    {
        try {
            $user = User::with('detail')->findOrFail($id);

            if (!$user->detail) {
                $user->detail = new UserDetail();
            }

            return view('_admin.users.edit', compact('user'));
        } catch (\Exception $e) {
            Log::error('Error in edit: ' . $e->getMessage());
            return redirect()->route('users.index')->with('error', 'Pengguna tidak ditemukan');
        }
    }

    // Update data pengguna
    public function update(Request $request, $id): RedirectResponse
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

            // Update user
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'account_status' => $request->account_status,
                'role' => $request->role,
            ]);

            // Update or create detail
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

            $this->handleFileUploads($user, $request);

            DB::commit();

            return redirect()->route('users.show', $id)
                ->with('success', 'Data pengguna berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in update: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal memperbarui data pengguna')->withInput();
        }
    }

    // Handle file uploads
    private function handleFileUploads(User $user, Request $request): void
    {
        if (!$user->detail) return;

        $files = [
            'id_card_image' => 'id_card_image',
            'pasport_image' => 'pasport_image',
            'account_image' => 'account_image',
        ];

        foreach ($files as $inputName => $dbName) {
            if ($request->hasFile($inputName)) {
                $file = $request->file($inputName);
                $directory = 'user_documents';
                if (!Storage::disk('public')->exists($directory)) {
                    Storage::disk('public')->makeDirectory($directory);
                }

                $filename = $inputName . '_' . $user->id . '_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs($directory, $filename, 'public');

                // Delete old file
                if ($user->detail->$dbName) {
                    Storage::disk('public')->delete($user->detail->$dbName);
                }

                $user->detail->update([$dbName => $path]);
            }
        }
    }

    // Deactivate user
    public function deactivate($id): RedirectResponse
    {
        try {
            $user = User::findOrFail($id);
            $user->update(['account_status' => 'inactive']);

            return redirect()->route('users.show', $id)->with('success', 'Akun pengguna berhasil dinonaktifkan');
        } catch (\Exception $e) {
            Log::error('Error in deactivate: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menonaktifkan akun pengguna');
        }
    }

    // Verify user
    public function verify($id): RedirectResponse
    {
        try {
            $user = User::with('detail')->findOrFail($id);

            if (!$user->detail) {
                $user->detail()->create(['user_id' => $user->id, 'verified_type' => 1]);
            } else {
                $user->detail->update(['verified_type' => 1]);
            }

            return back()->with('success', 'Pengguna berhasil diverifikasi.');
        } catch (\Exception $e) {
            Log::error('Error in verify: ' . $e->getMessage());
            return back()->with('error', 'Gagal memverifikasi pengguna.');
        }
    }

    // Unverify user
    public function unverify($id): RedirectResponse
    {
        try {
            $user = User::with('detail')->findOrFail($id);

            if (!$user->detail) {
                $user->detail()->create(['user_id' => $user->id, 'verified_type' => 2]);
            } else {
                $user->detail->update(['verified_type' => 2]);
            }

            return back()->with('success', 'Verifikasi pengguna dibatalkan.');
        } catch (\Exception $e) {
            Log::error('Error in unverify: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengubah status verifikasi.');
        }
    }

    // Hapus pengguna
    public function destroy($id): RedirectResponse
    {
        try {
            DB::beginTransaction();

            $user = User::with('detail')->findOrFail($id);

            if ($user->detail) {
                $files = [$user->detail->id_card_image, $user->detail->pasport_image, $user->detail->account_image];
                foreach ($files as $file) {
                    if ($file) Storage::disk('public')->delete($file);
                }
                $user->detail->delete();
            }

            $user->delete();
            DB::commit();

            return redirect()->route('users.index')->with('success', 'Data pengguna berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in destroy: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal menghapus data pengguna');
        }
    }
}
