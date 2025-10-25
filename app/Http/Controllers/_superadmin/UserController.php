<?php

namespace App\Http\Controllers\_superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role   = $request->input('role', 'traveler');
        $search = $request->input('search');

        $query = User::query()
            ->when($role, function ($q) use ($role) {
                $q->where('role', $role);
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest();

        $users = $query->paginate(10)->appends([
            'role'   => $role,
            'search' => $search,
        ]);

        return view('_superadmin.users.index', compact('users', 'role', 'search'));
    }

    public function create(Request $request)
    {
        $role = $request->input('role', 'traveler');
        return view('_superadmin.users.create', compact('role'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role'     => 'required|in:traveler,customer,admin,finance',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => $request->role,
        ]);

        return redirect()->route('superadmin.users.index', ['role' => $user->role])
            ->with('success', 'Pengguna baru berhasil ditambahkan!');
    }

    public function export(Request $request)
    {
        $role = $request->get('role', 'traveler');
        $users = User::where('role', $role)->get();

        // Contoh sederhana (export ke CSV)
        $filename = "users-{$role}.csv";
        $handle = fopen($filename, 'w+');
        fputcsv($handle, ['ID', 'Nama', 'Email', 'Role']);

        foreach ($users as $user) {
            fputcsv($handle, [$user->id, $user->name, $user->email, $user->role]);
        }

        fclose($handle);

        return response()->download($filename)->deleteFileAfterSend(true);
    }

    public function show(User $user)
    {
        return view('_superadmin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('_superadmin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:traveler,customer,admin,finance',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ]);

        return redirect()->route('superadmin.users.index', ['role' => $user->role])
            ->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        $role = $user->role;
        $user->delete();

        return redirect()->route('superadmin.users.index', ['role' => $role])
            ->with('success', 'Pengguna berhasil dihapus!');
    }
}