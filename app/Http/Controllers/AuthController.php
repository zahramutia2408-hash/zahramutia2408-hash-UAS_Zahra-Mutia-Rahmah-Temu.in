<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /// REGISTRASI

    // Memproses form pendaftaran akun baru
    public function register(Request $request)
    {
        // Validasi dijalankan di server. Kalau gagal, Laravel otomatis
        // kembali ke form membawa pesan error dan input lama
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nim' => 'required|string|max:30',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // tidak ada yang bisa mendaftar sebagai admin lewat halaman register.
        // Akun admin hanya dibuat lewat seeder, atau diangkat oleh admin di Kelola Pengguna.
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'nim' => $request->nim,
            'gender' => $request->gender,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('dashboard');
    }

    /// LOGIN

    // Memproses form login dan mengarahkan sesuai role
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Arahkan ke halaman sesuai role (inilah pembeda POV admin dan user)
            $role = Auth::user()->role;

            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($role === 'user') {
                return redirect()->route('user.dashboard');
            }

            Auth::logout();

            return redirect()->route('login')->withErrors([
                'email' => 'Role akun tidak dikenali.',
            ]);
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    /// LOGOUT

    // Mengakhiri sesi login
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
