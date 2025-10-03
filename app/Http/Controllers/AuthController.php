<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // validasi input
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // hardcode user admin (tanpa tabel db)
        $adminUser = "admin";
        $adminPass = "12345"; // bisa diganti bcrypt kalau mau lebih aman

        if ($request->username === $adminUser && $request->password === $adminPass) {
            // simpan ke session
            Session::put('is_admin', true);
            return redirect()->route('dashboard');
        }

        return back()->withErrors(['login' => 'Username atau password salah!']);
    }

    public function logout()
    {
        Session::forget('is_admin');
        return redirect()->route('login');
    }
}
