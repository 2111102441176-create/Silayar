<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    /**
     * Menampilkan halaman dasbor utama admin.
     */
    public function dashboard(Request $request)
    {
        // --- Data untuk Summary Cards ---
        $jumlahBaru = Peminjaman::where('status', 'Diverifikasi')->count();
        $jumlahDisetujui = Peminjaman::where('status', 'Disetujui')->count();
        $jumlahDitolak = Peminjaman::where('status', 'Ditolak')->count();
        $pengajuanTerbaru = Peminjaman::latest()->take(5)->get();

        // --- Logika Baru untuk Data Grafik ---
        $submissions = Peminjaman::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as count')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(6)) // Ambil data 7 hari (termasuk hari ini)
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get()
            ->keyBy('date'); // Jadikan tanggal sebagai key untuk pencarian mudah

        $chartLabels = [];
        $chartData = [];

        // Loop 7 hari dari 6 hari yang lalu sampai hari ini
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dateString = $date->format('Y-m-d');
            
            // Tambahkan label format "Tgl Bulan" (misal: "09 Agu")
            $chartLabels[] = $date->isoFormat('D MMM');
            
            // Cek apakah ada data pengajuan pada tanggal ini, jika tidak ada, nilainya 0
            $chartData[] = $submissions->get($dateString)->count ?? 0;
        }
        // --- Akhir Logika Grafik ---

        return view('admin.dashboard', [
            'jumlahBaru' => $jumlahBaru,
            'jumlahDisetujui' => $jumlahDisetujui,
            'jumlahDitolak' => $jumlahDitolak,
            'pengajuanTerbaru' => $pengajuanTerbaru,
            'chartLabels' => $chartLabels, // <-- Kirim data label ke view
            'chartData' => $chartData,       // <-- Kirim data jumlah ke view
        ]);
    }

    public function indexBaru(Request $request)
    {
        $query = Peminjaman::where('status', 'Diverifikasi');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pemilik', 'like', '%' . $search . '%')
                  ->orWhere('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('kode_peminjaman', 'like', '%' . $search . '%');
            });
        }

        $semua_pengajuan = $query->latest()->paginate(10);
        return view('admin.pengajuan_baru', compact('semua_pengajuan'));
    }

    public function indexDisetujui(Request $request)
    {
        $query = Peminjaman::where('status', 'Disetujui');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pemilik', 'like', '%' . $search . '%')
                  ->orWhere('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('kode_peminjaman', 'like', '%' . $search . '%');
            });
        }
        
        $semua_pengajuan = $query->latest()->paginate(10);
        return view('admin.disetujui', compact('semua_pengajuan'));
    }

    public function indexDitolak(Request $request)
    {
        $query = Peminjaman::where('status', 'Ditolak');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pemilik', 'like', '%' . $search . '%')
                  ->orWhere('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('kode_peminjaman', 'like', '%' . $search . '%');
            });
        }

        $semua_pengajuan = $query->latest()->paginate(10);
        return view('admin.ditolak', compact('semua_pengajuan'));
    }

        public function riwayatSemua(Request $request)
    {
        $query = Peminjaman::query(); // Mulai query tanpa filter status

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pemilik', 'like', '%' . $search . '%')
                  ->orWhere('nama_penerima', 'like', '%' . $search . '%')
                  ->orWhere('kode_peminjaman', 'like', '%' . $search . '%');
            });
        }

        $semua_pengajuan = $query->latest()->paginate(10);
        return view('admin.riwayat', compact('semua_pengajuan'));
    }


    public function show(Peminjaman $peminjaman)
    {
        return view('admin.detail', [
            'peminjaman' => $peminjaman
        ]);
    }

    public function update(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
        'catatan' => 'nullable|string',
        'berkas_balasan' => 'nullable|file|mimes:pdf,jpg,png,zip|max:10240',
        'tanggal_pengambilan' => 'nullable|date', // <-- TAMBAHKAN VALIDASI INI
    ]);

    if ($request->has('setujui')) {
        if ($request->hasFile('berkas_balasan')) {
            $filePath = $request->file('berkas_balasan')->store('berkas_balasan', 'public');
            $peminjaman->berkas_balasan_path = $filePath;
        }
        
        $peminjaman->status = 'Disetujui';

        // === BAGIAN BARU UNTUK MENYIMPAN TANGGAL ===
        // Tetapkan tanggal pengambilan jika admin mengisinya
        if ($request->filled('tanggal_pengambilan')) {
            $peminjaman->tanggal_pengambilan = $request->tanggal_pengambilan;
        }
        // === AKHIR BAGIAN BARU ===

    } elseif ($request->has('tolak')) {
        $peminjaman->status = 'Ditolak';
    }

    $peminjaman->catatan = $request->catatan;
    $peminjaman->save();

    return redirect()->route('admin.pengajuan.show', $peminjaman->id)->with('success', 'Status pengajuan berhasil diperbarui!');
    }

    public function kirimNotifikasi(Peminjaman $peminjaman)
    {
        return view('admin.kirim_notifikasi', compact('peminjaman'));
    }
    public function selesaikan($id)
{
    $pengajuan = Peminjaman::findOrFail($id);
    $pengajuan->status = 'Dikembalikan'; // atau 'Selesai', sesuai Enum Anda
    $pengajuan->tanggal_dikembalikan_aktual = now();
    $pengajuan->save();

    return redirect()->route('admin.pengajuan.disetujui')->with('success', 'Pengajuan berhasil diselesaikan.');
}
}