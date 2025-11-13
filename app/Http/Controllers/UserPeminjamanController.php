<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman; // <-- IMPORT MODEL
use Illuminate\Http\Request;
use Carbon\Carbon;          // <-- IMPORT CARBON UNTUK TANGGAL

class UserPeminjamanController extends Controller
{
    // Mungkin Anda sudah punya method lain di sini, seperti index() atau show()
    // ...

    /**
     * Menangani aksi konfirmasi pengembalian berkas oleh pengguna.
     */
    public function konfirmasiPengembalian(Peminjaman $peminjaman)
    {
        // Langkah Keamanan: Pastikan yang menekan tombol adalah pemilik peminjaman.
        // Asumsi: tabel 'peminjamans' Anda punya kolom 'user_id'
        if (auth()->id() !== $peminjaman->user_id) {
            abort(403, 'AKSES DITOLAK');
        }

        // 1. Ubah status peminjaman
        $peminjaman->status = 'Dikembalikan';

        // 2. Catat tanggal dan waktu aktual pengembalian
        $peminjaman->tanggal_dikembalikan_aktual = Carbon::now();

        // 3. Simpan perubahan ke database
        $peminjaman->save();

        // 4. Kembalikan pengguna ke halaman detail dengan pesan sukses
        return redirect()->route('user.peminjaman.show', $peminjaman->id)
                         ->with('success', 'Terima kasih! Berkas telah ditandai sebagai dikembalikan.');
    }
}