<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman pengaturan.
     */
    public function edit()
    {
        return view('admin.pengaturan');
    }

    /**
     * Memperbarui kata sandi pengguna.
     */
    public function updatePassword(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        // Update kata sandi user yang sedang login
        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Kembali ke halaman pengaturan dengan pesan sukses
        return back()->with('status', 'password-updated');
    }
}
