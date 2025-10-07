<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // 🧩 Tampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // 🧩 Tampilkan form register (opsional, bisa dipakai jika mau tambah user baru)
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // 🧩 Proses register user baru (role default = user)
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50',
            'password' => 'required|string|min:4',
        ]);

        // Simpan akun user ke session
        Session::put($request->username . '_username', $request->username);
        Session::put($request->username . '_password', $request->password);
        Session::put($request->username . '_role', 'user'); // default role user

        return redirect()->route('login')->with('success', 'Akun berhasil didaftarkan! Silakan login.');
    }

    // 🧩 Proses login
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // =====================
        // Default admin & user
        // =====================
        // Admin
        $defaultAdminUser = 'admin';
        $defaultAdminPass = '12345';

        // User
        $defaultUserUser = 'user';
        $defaultUserPass = '12345';

        // Simpan default ke session jika belum ada
        if (!Session::has('admin_username')) {
            Session::put('admin_username', $defaultAdminUser);
            Session::put('admin_password', $defaultAdminPass);
            Session::put('admin_role', 'admin');
        }
        if (!Session::has('user_username')) {
            Session::put('user_username', $defaultUserUser);
            Session::put('user_password', $defaultUserPass);
            Session::put('user_role', 'user');
        }

        // =====================
        // Cek login admin
        // =====================
        $adminUser = Session::get('admin_username');
        $adminPass = Session::get('admin_password');

        if ($request->username === $adminUser && $request->password === $adminPass) {
            Session::put('is_admin', true);
            Session::forget('is_user'); // hapus flag user jika ada
            return redirect()->route('dashboard');
        }

        // =====================
        // Cek login user biasa
        // =====================
        $userUser = Session::get('user_username');
        $userPass = Session::get('user_password');

        if ($request->username === $userUser && $request->password === $userPass) {
            Session::put('is_user', true);
            Session::forget('is_admin'); // hapus flag admin jika ada
            return redirect()->route('user.barang'); // arahkan ke halaman user
        }

        // =====================
        // Jika gagal login
        // =====================
        return back()->withErrors(['login' => 'Username atau password salah!']);
    }

    // 🧩 Logout
    public function logout()
    {
        Session::forget('is_admin');
        Session::forget('is_user');
        return redirect()->route('login');
    }
}
