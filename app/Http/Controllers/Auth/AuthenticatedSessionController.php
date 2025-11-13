<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Menangani permintaan otentikasi yang masuk.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Lakukan proses otentikasi
        $request->authenticate();

        // Buat ulang sesi untuk keamanan
        $request->session()->regenerate();

        // Ambil data pengguna yang baru saja login
        $user = Auth::user();

        // PERIKSA PERAN (ROLE) PENGGUNA
        if ($user->role === 'admin') {
            // Jika perannya adalah 'admin', arahkan ke dasbor admin.
            return redirect()->intended(route('admin.dashboard'));
        }

        // Jika bukan admin (yaitu 'user' atau lainnya), arahkan ke dasbor pengguna biasa.
        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Menghancurkan sesi otentikasi (logout).
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
