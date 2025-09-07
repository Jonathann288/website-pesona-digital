<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Tambahkan ini
use App\Models\User; // Tambahkan ini

class LoginController extends Controller
{
    /**
     * Menampilkan halaman form login.
     */
    public function showLoginForm()
    {
        return view('admin.login');
    }

    /**
     * Menangani proses otentikasi.
     */
    public function authenticate(Request $request)
    {
        // 1. Validasi input
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        // 2. Coba lakukan login
        if (Auth::attempt($credentials)) {
            // 3. Jika berhasil, regenerate session untuk keamanan
            $request->session()->regenerate();

            // 4. Arahkan ke dashboardAdmin jika rolenya admin
            if (Auth::user()->role == 'admin') {
                return redirect()->intended('dashboardAdmin');
            }

            // Jika bukan admin, logout dan kembalikan
            Auth::logout();
            return back()->withErrors([
                'username' => 'Akun Anda bukan admin.',
            ])->onlyInput('username');
        }

        // 5. Jika gagal (username/password salah), kembali ke halaman login
        return back()->withErrors([
            'username' => 'Username atau Password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    /**
     * Menangani proses logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}