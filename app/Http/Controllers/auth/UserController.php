<?php

namespace App\Http\Controllers\auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended('/home')->with('success', 'Mantap Login berhasil!');
        }

        return back()->withErrors([
            'email' => 'Email tidak sesuai.',
            'password' => 'password anda kurang panjang'
        ])->onlyInput('email');
    }

    public function showRegister(){
        return view('auth.register');
    }

    public function register(Request $request) {
        // Implementasi registrasi pengguna baru
        $user = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ],
        [
            'email.unique' => 'Email ini sudah ke daftar, Silahkan gunakan email lain.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'email.email' => 'Format email tidak valid.',

        ]
    );

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        return redirect('/login')->with('success', 'Regitrasinya berhasil kawann!!, silahkan login');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
