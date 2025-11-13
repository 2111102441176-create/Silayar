<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;


class PeminjamanController extends Controller
{
    // Menampilkan halaman utama
    public function index()
    {
        return view('welcome');
    }

    // Menyimpan data pengajuan baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama-pemilik' => 'required|string|max:255',
            'nama-penerima' => 'required|string|max:255',
            'pekerjaan' => 'required|string|max:255',
            'telepon' => 'required|string|max:20',
            'jenis-berkas' => 'required|string|max:255',
            'nomor-berkas' => 'nullable|string|max:255',
            'keterangan-berkas' => 'required|string',
            'tujuan-peminjaman' => 'required|string',
            'dokumen' => 'required|file|mimes:pdf,jpg,png|max:5120', // maks 5MB
            'metode_pengambilan' => 'required|string|in:online,fisik',
            'tanggal_pengembalian' => 'nullable|required_if:metode_pengambilan,fisik|integer|min:1', // Validasi durasi
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Simpan file yang di-upload
        $filePath = $request->file('dokumen')->store('dokumen_kelengkapan', 'public');

        // Buat kode peminjaman unik
        $kodePeminjaman = 'SMD-' . date('Ymd') . '-' . Str::upper(Str::random(4));

        $peminjaman = Peminjaman::create([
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
            'status' => 'Diverifikasi', // Status awal
            
            'metode_pengambilan'  => $validatedData['metode_pengambilan'],
            'tanggal_pengembalian' => $validatedData['tanggal_pengembalian'],
        ]);

        return redirect()->route('user.dashboard') // Ganti dengan nama route dasbor user Anda
                     ->with('success', 'Pengajuan berhasil dikirim! Kode peminjaman Anda adalah: ' . $kodePeminjaman);
    }

    // Cek status peminjaman berdasarkan nomor telepon
    public function checkStatus($telepon)
    {
        // Ambil data peminjaman terakhir berdasarkan nomor telepon
        $peminjaman = Peminjaman::where('telepon', $telepon)->latest()->first();

        if ($peminjaman) {
            // Mapping status ke class CSS
            $statusClassMap = [
                'Diverifikasi' => 'status-diverifikasi',
                'Disetujui' => 'status-disetujui',
                'Ditolak' => 'status-ditolak',
            ];
            $peminjaman->statusClass = $statusClassMap[$peminjaman->status] ?? '';

            return response()->json($peminjaman);
        }

        return response()->json(['message' => 'Data tidak ditemukan'], 404);
    }
}