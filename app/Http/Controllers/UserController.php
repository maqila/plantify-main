<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    public function getUserDetail()
    {
        // Ambil userId dari session
        $userId = session('userId');

        // Kirim request ke API eksternal untuk mendapatkan detail user berdasarkan userId dari session
        $response = Http::timeout(60)->get('https://plantix.hexecode.site/users/detail', [
            'userId' => $userId
        ]);

        // Cek apakah request berhasil
        if ($response->successful()) {
            $userData = $response->json(); // Ambil data dari API response

            // Kirim data user ke view
            return view('dashboard.user.index', ['user' => $userData['data'][0], 'title' => 'User Detail']);
        } else {
            // Jika gagal, kembalikan dengan pesan error
            return redirect()->back()->withErrors(['error' => 'Gagal mendapatkan detail user.']);
        }
    }

    public function updateProfile(Request $request)
    {
        // Validasi input
        $request->validate([
            'full_name' => 'required|string',
            'profile_picture' => 'required|file|mimes:jpg,png,jpeg|max:2048',
        ]);

        // Ambil userId dari session
        $userId = session('userId');

        // Kirim request PUT ke API eksternal
        $response = Http::attach(
            'profile_picture',
            file_get_contents($request->file('profile_picture')->getRealPath()),
            $request->file('profile_picture')->getClientOriginalName()
        )->put("https://plantix.hexecode.site/users/update{$userId}", [
            'full_name' => $request->input('full_name'),
        ]);

        // Cek apakah request berhasil
        if ($response->successful()) {
            return redirect()->back()->with('success', 'Profile updated successfully.');
        } else {
            dd($response->status(), $response->body());
            // Jika gagal, kembalikan dengan pesan error
            return redirect()->back()->withErrors(['error' => 'Failed to update profile.']);
        }
    }
}
