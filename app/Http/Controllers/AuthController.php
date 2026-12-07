<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            // Pastikan account_status sesuai ENUM database: 'Aktif'
            if ($user->account_status !== 'Aktif') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akun Anda berstatus Banned / nonaktif. Hubungi admin sekolah.',
                ])->onlyInput('email');
            }

            // Arahkan sesuai ENUM role database: 'Superadmin', 'Admin', 'Guru', 'Siswa'
            if (in_array($user->role, ['Superadmin', 'Admin', 'Guru'])) {
                return redirect()->intended(route('admin.dashboard'));
            }

            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'role'         => 'required|in:Guru,Admin',
            'nama_lengkap' => 'required|string|max:100',
            'nisn_nip'     => 'nullable|string|max:50',
            'email'        => 'required|email|max:100|unique:users,email',
            'password'     => 'required|string|min:6',
        ]);
    
        // Generate username unik otomatis dari nama_lengkap
        $baseUsername = Str::slug($validated['nama_lengkap'], '_') ?: 'user';
        $username = $baseUsername . '_' . rand(100, 999);
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . '_' . rand(100, 999);
        }
    
        User::create([
            'nama_lengkap'   => $validated['nama_lengkap'],
            'username'       => $username,
            'nisn_nip'       => $validated['nisn_nip'] ?? null,
            'email'          => $validated['email'],
            'role'           => $validated['role'],
            'account_status' => 'Banned', // Menunggu ACC dari Superadmin / Admin
            'xp_point'       => 0,
            'streak_days'    => 0,
            'password'       => Hash::make($validated['password']),
        ]);
    
        return redirect()->route('login')->with(
            'success',
            'Pendaftaran sebagai ' . $validated['role'] . ' berhasil! Akun Anda menunggu ACC dari Superadmin atau Admin sebelum dapat login.'
        );
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}