<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Exception; // Import Exception class for error handling

class UserDashboardController extends Controller
{
    /**
     * Menampilkan dasbor pengguna, mengambil semua data yang relevan termasuk
     * riwayat pengajuan dan statistik ringkas untuk memberikan gambaran umum.
     */
    public function index()
    {
        // Mengidentifikasi pengguna yang saat ini terotentikasi untuk mengambil data spesifik mereka.
        $userId = Auth::id();

        // Mengambil data riwayat pengajuan yang dimiliki oleh pengguna, diurutkan dari yang terbaru.
        // Pagination digunakan untuk memecah data menjadi beberapa halaman agar tidak membebani tampilan.
        $riwayat_pengajuan = Peminjaman::where('user_id', $userId)
                                        ->latest()
                                        ->paginate(5); // Batasi 5 per halaman untuk tampilan ringkas

        // Menghitung data agregat untuk kartu statistik di dasbor.
        // Setiap query menargetkan status yang berbeda untuk memberikan wawasan yang jelas.
        $totalPengajuan = Peminjaman::where('user_id', $userId)->count();
        $pengajuanSelesai = Peminjaman::where('user_id', $userId)->where('status', 'Disetujui')->count();
        $pengajuanDiproses = Peminjaman::where('user_id', $userId)->where('status', 'Diverifikasi')->count();
        $pengajuanDitolak = Peminjaman::where('user_id', $userId)->where('status', 'Ditolak')->count(); // Statistik tambahan

        // Mengirim semua data yang telah diproses ke view 'user.dashboard'.
        return view('user.dashboard', [
            'riwayat_pengajuan' => $riwayat_pengajuan,
            'totalPengajuan' => $totalPengajuan,
            'pengajuanSelesai' => $pengajuanSelesai,
            'pengajuanDiproses' => $pengajuanDiproses,
            'pengajuanDitolak' => $pengajuanDitolak, // Mengirim data baru
        ]);
    }

    /**
     * Menampilkan halaman formulir untuk membuat pengajuan baru.
     * Fungsi ini hanya bertugas untuk merender view.
     */
    public function create()
    {
        return view('user.create');
    }

    /**
     * Memvalidasi dan menyimpan data pengajuan baru yang dikirimkan oleh pengguna.
     * Proses ini mencakup validasi input, penanganan unggahan file, dan pembuatan record baru.
     */
    public function store(Request $request)
    {
        // Tahap validasi untuk memastikan semua data yang diterima sesuai dengan aturan yang ditetapkan.
        // Ini adalah lapisan pertahanan pertama untuk menjaga integritas data.
        $request->validate([
            'nama-pemilik' => 'required|string|max:255',
            'nama-penerima' => 'required|string|max:255',
            'pekerjaan' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'jenis-berkas' => 'required|string|max:255',
            'nomor-berkas' => 'nullable|string|max:255',
            'keterangan-berkas' => 'required|string',
            'tujuan-peminjaman' => 'required|string',
            'dokumen' => 'required|file|mimes:pdf,jpg,png|max:5120', // Batasan tipe dan ukuran file

            'metode_pengambilan' => 'required',
            'tanggal_pengembalian' => 'nullable|date',
        ]);

        try {
            // Proses unggahan file ke direktori 'storage/app/public/dokumen_kelengkapan'.
            // Nama file akan di-hash secara otomatis oleh Laravel untuk menghindari duplikasi.
            $filePath = $request->file('dokumen')->store('dokumen_kelengkapan', 'public');

            // Membuat kode peminjaman yang unik dengan format tanggal dan string acak.
            $kodePeminjaman = 'SMD-' . date('Ymd') . '-' . Str::upper(Str::random(4));

            // Membuat record baru di tabel 'peminjamans' menggunakan metode create.
            // 'user_id' diambil secara otomatis dari sesi pengguna yang sedang login.
            Peminjaman::create([
                'user_id' => Auth::id(),
                'kode_peminjaman' => $kodePeminjaman,
                'nama_pemilik' => $request->input('nama-pemilik'),
                'nama_penerima' => $request->input('nama-penerima'),
                'pekerjaan' => $request->input('pekerjaan'),
                'telepon' => $request->input('telepon'),
                'jenis_berkas' => $request->input('jenis-berkas'),
                'nomor_berkas' => $request->input('nomor-berkas'),
                'keterangan_berkas' => $request->input('keterangan-berkas'),
                'tujuan_peminjaman' => $request->input('tujuan-peminjaman'),
                'dokumen_path' => $filePath,
                'status' => 'Diverifikasi', // Status default untuk setiap pengajuan baru.

                'metode_pengambilan' => $request->input('metode_pengambilan'),
                'tanggal_pengambilan' => $request->input('tanggal_pengambilan'),

            ]);

            // Jika berhasil, arahkan pengguna kembali ke dasbor dengan pesan sukses.
            return redirect()->route('user.dashboard')->with('success', 'Pengajuan Anda berhasil dikirim dan sedang dalam proses verifikasi!');

        } catch (Exception $e) {
            // Jika terjadi error selama proses (misalnya, disk penuh atau masalah database),
            // tangkap error tersebut dan kembalikan pengguna ke halaman sebelumnya dengan pesan error.
            return back()->withInput()->withErrors(['submit' => 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.']);
        }
    }
}
