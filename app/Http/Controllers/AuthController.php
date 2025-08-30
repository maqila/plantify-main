<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Validasi data input
        $request->validate([
            'username' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|confirmed',
        ]);
        // Mengirimkan permintaan POST ke API eksternal
        $response = Http::asForm()->post('https://plantix.hexecode.site/auth/register', [
            'username' => $request->input('username'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ]);

        // Memeriksa apakah permintaan berhasil
        if ($response->successful()) {
            $data = $response->json();

            // Jika berhasil, kirim pesan sukses dan arahkan ke halaman login
            return redirect()->back()->with('success', 'Register berhasil.');
        }

        // Jika gagal, kembalikan dengan pesan error
        return redirect()->back()->withErrors(['error' => 'Register gagal.']);
    }

    public function login(Request $request)
    {
        // Validasi input dari form login
        $request->validate([
            'username' => 'required|email',
            'password' => 'required',
        ]);

        // Kirim permintaan POST ke API eksternal
        $response = Http::timeout(60)->asForm()->post('https://plantix.hexecode.site/auth/login', [
            'grant_type' => 'password',
            'username' => $request->input('username'),
            'password' => $request->input('password'),
            'scope' => '',
            'client_id' => '',
            'client_secret' => ''
        ]);

        // Memeriksa apakah permintaan berhasil
        if ($response->successful()) {
            $data = $response->json();

            // Simpan userId, username, dan access_token ke session
            session([
                'userId' => $data['userId'],
                'username' => $data['username'],
                'access_token' => $data['access_token']
            ]);
            // Kirim pesan sukses ke view
            return redirect()->back()->with('success', 'Login berhasil.');
        }
        // Jika gagal, kembalikan dengan pesan error
        return redirect()->back()->withErrors(['error' => 'Login gagal.']);
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
