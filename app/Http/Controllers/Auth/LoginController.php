<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // <-- 1. IMPORT FACADE AUTH

class LoginController extends Controller
{
    /**
     * Menampilkan halaman/view login.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Memproses data login yang dikirim dari form.
     */
    public function login(Request $request)
    {
        // 2. Validasi data (Sudah benar)
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 3. Coba login
        // Kita tambahkan $request->boolean('remember') untuk fitur "Ingat Saya"
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Berhasil, arahkan ke halaman yang tadi dituju, atau ke dashboard
            return redirect()->intended(route('dashboard'));
        }

        // 4. Jika gagal
        return back()->withErrors([
            'email' => 'Email atau password tidak valid.',
        ])->onlyInput('email');
    }

    /**
     * 5. TAMBAHKAN METHOD LOGOUT BARU
     */
    public function logout(Request $request)
    {
        Auth::logout(); // Logout user

        $request->session()->invalidate(); // Matikan session

        $request->session()->regenerateToken(); // Buat token baru

        // Arahkan kembali ke halaman login
        return redirect()->route('login');
    }
}