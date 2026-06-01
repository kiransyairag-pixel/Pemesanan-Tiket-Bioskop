<?php
// Fungsi: Controller untuk autentikasi user (login, register, logout)

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ============================================
    // METHOD: showLogin()
    // Fungsi: Menampilkan halaman form login
    // ============================================
    public function showLogin()
    {
        return view('auth.login');
    }

    // ============================================
    // METHOD: login(Request $request)
    // Fungsi: Memproses data login dari form
    //         - Cek email & password
    //         - Kalau benar, buat session login
    //         - Kalau salah, kembali ke form dengan error
    // ============================================
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Coba login
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'))->with('success!', 'Login berhasil yeayyy!');
        }

        // Kalau gagal
        return back()->withErrors([
            'email' => 'Email atau password salah wkwkwk.',
        ])->onlyInput('email');
    }

    // ============================================
    // METHOD: showRegister()
    // Fungsi: Menampilkan halaman form registrasi
    // ============================================
    public function showRegister()
    {
        return view('auth.register');
    }

    // ============================================
    // METHOD: register(Request $request)
    // Fungsi: Memproses data registrasi dari form
    //         - Validasi input
    //         - Buat user baru di database
    //         - Auto-login setelah registrasi
    // ============================================
    public function register(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed', // confirmed = harus ada password_confirmation
        ]);

        // Buat user baru
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Enkripsi password
        ]);

        // Auto-login setelah register
        Auth::login($user);

        return redirect()->route('home')->with('success!', 'Registrasi berhasil! Selamat datang broooo.');
    }

    // ============================================
    // METHOD: logout(Request $request)
    // Fungsi: Logout user dan hapus session
    // ============================================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success!', 'Keluar dari dunia isekai!!.');
    }
}