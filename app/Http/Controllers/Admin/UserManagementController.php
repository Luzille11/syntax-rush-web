<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    // =========================================================================
    // 1. MANAJEMEN USER / PEMAIN (role = Siswa)
    // =========================================================================
    public function indexPlayers(Request $request)
    {
        $search = $request->input('search');

        $players = User::where('role', 'Siswa')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('username', 'like', "%{$search}%")
                      ->orWhere('nisn_nip', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.user_players', compact('players', 'search'));
    }

    public function updatePlayer(Request $request, User $user)
    {
        if ($user->role !== 'Siswa') {
            abort(403, 'Aksi ini hanya berlaku untuk akun Siswa.');
        }

        $validated = $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'email'          => ['nullable', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'nisn_nip'       => 'nullable|string|max:50',
            'kelas'          => 'nullable|string|max:30',
            'xp_point'       => 'nullable|integer|min:0',
            'streak_days'    => 'nullable|integer|min:0',
            'account_status' => 'nullable|in:Aktif,Banned',
            'password'       => 'nullable|string|min:6',
        ]);

        $data = [
            'nama_lengkap'   => $validated['nama_lengkap'],
            'nisn_nip'       => $validated['nisn_nip'] ?? $user->nisn_nip,
            'kelas'          => $validated['kelas'] ?? $user->kelas,
            'xp_point'       => $validated['xp_point'] ?? $user->xp_point,
            'streak_days'    => $validated['streak_days'] ?? $user->streak_days,
            'account_status' => $validated['account_status'] ?? $user->account_status,
        ];

        if (!empty($validated['email'])) {
            $data['email'] = $validated['email'];
        }

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return back()->with('success', "Data siswa {$user->nama_lengkap} berhasil diperbarui.");
    }

    public function togglePlayerStatus(User $user)
    {
        if ($user->role !== 'Siswa') {
            abort(403, 'Aksi ini hanya berlaku untuk akun Siswa.');
        }

        $newStatus = $user->account_status === 'Aktif' ? 'Banned' : 'Aktif';
        $user->update(['account_status' => $newStatus]);

        return back()->with('success', "Status akun siswa {$user->nama_lengkap} berhasil diubah menjadi {$newStatus}.");
    }

    // =========================================================================
    // 2. MANAJEMEN ADMIN / PENGELOLA (role = Superadmin, Admin, Guru)
    // =========================================================================
    public function indexAdmins(Request $request)
    {
        if (!in_array(Auth::user()->role, ['Superadmin', 'Admin'])) {
            abort(403, 'Guru tidak memiliki akses ke halaman Admin / Pengelola.');
        }

        $search = $request->input('search');

        $admins = User::whereIn('role', ['Superadmin', 'Admin', 'Guru'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('username', 'like', "%{$search}%")
                      ->orWhere('nisn_nip', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("FIELD(account_status, 'Banned', 'Aktif')")
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.user_admins', compact('admins', 'search'));
    }

    public function storeAdmin(Request $request)
    {
        if (Auth::user()->role !== 'Superadmin') {
            abort(403, 'Hanya Superadmin yang dapat menambahkan pengelola baru.');
        }

        $validated = $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'email'          => 'required|email|unique:users,email',
            'nisn_nip'       => 'nullable|string|max:50',
            'role'           => 'required|in:Superadmin,Admin,Guru',
            'account_status' => 'required|in:Aktif,Banned',
            'password'       => 'required|string|min:6',
        ]);

        $baseUsername = Str::slug($validated['nama_lengkap'], '_') ?: 'admin';
        $username = $baseUsername . '_' . rand(100, 999);
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . '_' . rand(100, 999);
        }

        User::create([
            'nama_lengkap'   => $validated['nama_lengkap'],
            'username'       => $username,
            'email'          => $validated['email'],
            'nisn_nip'       => $validated['nisn_nip'] ?? null,
            'kelas'          => null,
            'role'           => $validated['role'],
            'account_status' => $validated['account_status'],
            'xp_point'       => 0,
            'streak_days'    => 0,
            'password'       => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.admins')->with('success', 'Akun Admin / Pengelola berhasil ditambahkan.');
    }

    public function updateAdmin(Request $request, User $user)
    {
        $currentRole = Auth::user()->role;

        if (!in_array($currentRole, ['Superadmin', 'Admin'])) {
            abort(403);
        }

        if ($currentRole === 'Admin' && ($user->role === 'Superadmin' || $request->input('role') === 'Superadmin')) {
            return back()->withErrors(['error' => 'Admin tidak memiliki wewenang untuk mengubah data atau role Superadmin.']);
        }

        $allowedRoles = $currentRole === 'Superadmin' ? 'Superadmin,Admin,Guru' : 'Admin,Guru';

        $validated = $request->validate([
            'nama_lengkap'   => 'required|string|max:255',
            'email'          => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'nisn_nip'       => 'nullable|string|max:50',
            'role'           => "required|in:{$allowedRoles}",
            'account_status' => 'required|in:Aktif,Banned',
            'password'       => 'nullable|string|min:6',
        ]);

        $data = [
            'nama_lengkap'   => $validated['nama_lengkap'],
            'email'          => $validated['email'],
            'nisn_nip'       => $validated['nisn_nip'] ?? null,
            'role'           => $validated['role'],
            'account_status' => $validated['account_status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.admins')->with('success', 'Data Admin / Pengelola berhasil diperbarui.');
    }

    public function approveAdmin(User $user)
    {
        $currentRole = Auth::user()->role;

        if (!in_array($currentRole, ['Superadmin', 'Admin'])) {
            abort(403);
        }

        if ($currentRole === 'Admin' && !in_array($user->role, ['Admin', 'Guru'])) {
            return back()->withErrors(['error' => 'Admin hanya dapat menyetujui (ACC) akun sesama Admin dan Guru.']);
        }

        $user->update(['account_status' => 'Aktif']);

        return back()->with('success', "Akun {$user->nama_lengkap} ({$user->role}) berhasil di-ACC dan sekarang Aktif.");
    }

    // =========================================================================
    // 3. HAPUS AKUN (SISWA MAUPUN PENGELOLA)
    // =========================================================================
    public function destroy(User $user)
    {
        $currentUser = Auth::user();

        if ($currentUser->id === $user->id) {
            return back()->withErrors(['error' => 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.']);
        }

        if ($currentUser->role === 'Guru' && $user->role !== 'Siswa') {
            abort(403, 'Guru hanya diperbolehkan menghapus akun Siswa.');
        }

        if ($currentUser->role === 'Admin' && $user->role === 'Superadmin') {
            return back()->withErrors(['error' => 'Admin tidak memiliki wewenang untuk menghapus akun Superadmin.']);
        }

        $user->delete();

        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }
}