<?php

use Illuminate\Support\Facades\Route;

// --- Impor Controller ---
// Controller untuk Halaman Depan (Pengguna Umum)
use App\Http\Controllers\PeminjamanController;
// Controller untuk Dasbor Admin (diberi alias agar tidak konflik)
use App\Http\Controllers\Admin\PeminjamanController as AdminPeminjamanController;
use App\Http\Controllers\Admin\ProfileController;
// Controller untuk Dasbor Pengguna
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserPeminjamanController;
use App\Http\Controllers\Admin\UserController; // <-- Pastikan ini diimpor di atas



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- Rute Halaman Depan (Pengguna Umum) ---
Route::get('/', [PeminjamanController::class, 'index'])->name('peminjaman.index');
Route::post('/ajukan-peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
Route::get('/cek-status/{telepon}', [PeminjamanController::class, 'checkStatus'])->name('peminjaman.status');

// ROUTE BARU UNTUK AKSI KONFIRMASI PENGEMBALIAN
Route::post('/peminjaman/{peminjaman}/kembalikan', [UserPeminjamanController::class, 'konfirmasiPengembalian'])
      ->middleware('auth') // Memastikan hanya pengguna yang login bisa mengakses
      ->name('user.peminjaman.kembalikan');
      
// --- Rute Halaman Admin (Membutuhkan Login Admin) ---
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminPeminjamanController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengajuan/baru', [AdminPeminjamanController::class, 'indexBaru'])->name('pengajuan.baru');
    Route::get('/pengajuan/disetujui', [AdminPeminjamanController::class, 'indexDisetujui'])->name('pengajuan.disetujui');
    Route::get('/pengajuan/ditolak', [AdminPeminjamanController::class, 'indexDitolak'])->name('pengajuan.ditolak');
    Route::get('/pengajuan/{peminjaman}', [AdminPeminjamanController::class, 'show'])->name('pengajuan.show');
    Route::post('/pengajuan/{peminjaman}/update', [AdminPeminjamanController::class, 'update'])->name('pengajuan.update');
    Route::get('/pengajuan/{peminjaman}/kirim-notifikasi', [AdminPeminjamanController::class, 'kirimNotifikasi'])->name('pengajuan.kirimNotifikasi');
    // Rute untuk menampilkan semua riwayat peminjaman
    Route::get('/riwayat', [AdminPeminjamanController::class, 'riwayatSemua'])->name('riwayat.index');
    Route::get('/pengaturan', [ProfileController::class, 'edit'])->name('pengaturan.edit');
    Route::put('/pengaturan/password', [ProfileController::class, 'updatePassword'])->name('pengaturan.password.update');
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.detail');
    Route::resource('users', App\Http\Controllers\Admin\UserController::class)->names('admin.users');
    Route::resource('users', UserController::class);
    Route::patch('/admin/pengajuan/{id}/selesai', [PengajuanController::class, 'selesaikan'])->name('admin.pengajuan.selesai');

});


// --- Rute Halaman Pengguna (Membutuhkan Login Pengguna) ---
Route::middleware(['auth', 'verified'])->prefix('user')->name('user.')->group(function() {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    // Tambahkan rute lain untuk pengguna di sini nanti (misal: form pengajuan baru)


    // --- TAMBAHKAN DUA RUTE INI ---
    // Rute untuk menampilkan halaman formulir
    Route::get('/pengajuan/create', [UserDashboardController::class, 'create'])->name('pengajuan.create');
    // Rute untuk memproses data formulir yang dikirim
    Route::post('/pengajuan', [UserDashboardController::class, 'store'])->name('pengajuan.store');
});


// --- Rute Otentikasi Bawaan ---
// Ini akan menangani /login, /register, /logout, dll.
require __DIR__.'/auth.php';

