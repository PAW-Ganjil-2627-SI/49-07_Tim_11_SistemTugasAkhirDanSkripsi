<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ], [
            'username.required' => 'Username atau email wajib diisi.',
        ]);

        // Satu form login untuk semua modul: bisa memakai username (modul Topik)
        // atau email (modul Pengajuan Pembimbing & Data Mahasiswa).
        $kolom = filter_var($data['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [$kolom => $data['username'], 'password' => $data['password']];

        // Cek kredensial ke tabel users di database
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard')->with('success', 'Berhasil masuk. Selamat datang, ' . Auth::user()->nama . '!');
        }

        return back()->withErrors([
            'username' => 'Username/email atau password yang Anda masukkan salah.',
        ])->onlyInput('username');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Registrasi mandiri hanya untuk mahasiswa (role dosen/admin dibuat oleh pengelola)
    public function register(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'nama' => $data['nama'],
            'username' => $data['username'],
            'password' => $data['password'], // di-hash otomatis oleh cast 'hashed'
            'role' => 'mahasiswa',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/dashboard')->with('success', 'Registrasi berhasil, selamat datang!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Anda telah keluar.');
    }
}
