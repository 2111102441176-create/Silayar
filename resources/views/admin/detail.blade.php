@extends('layouts.admin')

@section('title', 'Detail Pengajuan')
@section('header_title', 'Detail Pengajuan')

@section('content')
<div class="mb-6">
    <a href="{{ url()->previous() }}" class="inline-flex items-center text-indigo-600 hover:underline interactive-element">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
        Kembali
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-8">

        {{-- Status Pengajuan --}}
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Status Pengajuan</h3>
            <div class="flex items-center">
                @if($peminjaman->status == 'Diverifikasi')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                        <svg class="w-4 h-4 mr-1.5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v3m0 9v3m4.5-4.5h3m-9 0h3"></path></svg>
                        Baru / Perlu Diverifikasi
                    </span>
                @elseif($peminjaman->status == 'Disetujui')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Telah Disetujui
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Telah Ditolak
                    </span>
                @endif
            </div>
            <p class="text-sm text-gray-500 mt-2">Status terakhir diperbarui pada: {{ $peminjaman->updated_at->isoFormat('D MMMM YYYY, HH:mm') }}</p>
        </div>

        {{-- Informasi Pemohon --}}
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-4 mb-4">Informasi Pemohon</h3>
            <dl class="text-sm space-y-3 text-gray-600">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2"><dt class="font-medium text-gray-800">Nama Pengguna</dt><dd class="sm:col-span-2">{{ $peminjaman->user->name ?? 'N/A' }}</dd></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2"><dt class="font-medium text-gray-800">Email Pengguna</dt><dd class="sm:col-span-2">{{ $peminjaman->user->email ?? 'N/A' }}</dd></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2"><dt class="font-medium text-gray-800">ID Pengajuan</dt><dd class="sm:col-span-2">{{ $peminjaman->kode_peminjaman }}</dd></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2"><dt class="font-medium text-gray-800">Tanggal Pengajuan</dt><dd class="sm:col-span-2">{{ $peminjaman->created_at->isoFormat('D MMMM YYYY') }}</dd></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2"><dt class="font-medium text-gray-800">Nama Pemilik Berkas</dt><dd class="sm:col-span-2">{{ $peminjaman->nama_pemilik }}</dd></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2"><dt class="font-medium text-gray-800">Pekerjaan</dt><dd class="sm:col-span-2">{{ $peminjaman->pekerjaan }}</dd></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2"><dt class="font-medium text-gray-800">No. Telepon</dt><dd class="sm:col-span-2">{{ $peminjaman->telepon }}</dd></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2"><dt class="font-medium text-gray-800">Nama Penerima Kuasa</dt><dd class="sm:col-span-2">{{ $peminjaman->nama_penerima }}</dd></div>
            </dl>
        </div>

        {{-- Informasi Berkas --}}
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-900 border-b border-gray-200 pb-4 mb-4">Informasi Berkas</h3>
            <dl class="text-sm space-y-3 text-gray-600">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2"><dt class="font-medium text-gray-800">Jenis Berkas</dt><dd class="sm:col-span-2">{{ $peminjaman->jenis_berkas }}</dd></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2"><dt class="font-medium text-gray-800">Nomor Berkas</dt><dd class="sm:col-span-2">{{ $peminjaman->nomor_berkas ?: '-' }}</dd></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2"><dt class="font-medium text-gray-800">Keterangan Detail</dt><dd class="sm:col-span-2">{{ $peminjaman->keterangan_berkas }}</dd></div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2"><dt class="font-medium text-gray-800">Tujuan Peminjaman</dt><dd class="sm:col-span-2">{{ $peminjaman->tujuan_peminjaman }}</dd></div>
            </dl>
        </div>
    </div>

    <div class="space-y-8">
        {{-- Rincian Peminjaman --}}
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Rincian Peminjaman</h3>
            <dl class="text-sm space-y-3 text-gray-600">
                <div class="flex justify-between items-center">
                    <dt class="font-medium text-gray-800">Metode</dt>
                    <dd>
                        @if($peminjaman->metode_pengambilan == 'online')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-sky-100 text-sky-800">Online</span>
                        @elseif($peminjaman->metode_pengambilan == 'fisik')
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">Fisik</span>
                        @else
                            <span class="text-gray-500">-</span>
                        @endif
                    </dd>
                </div>
                @if($peminjaman->metode_pengambilan == 'fisik')
                <div class="flex justify-between items-center pt-2 border-t border-gray-200">
                    <dt class="font-medium text-gray-800">Tgl. Rencana Ambil</dt>
                    <dd class="font-semibold text-indigo-600">
                        {{ $peminjaman->tanggal_pengambilan ? $peminjaman->tanggal_pengambilan->isoFormat('D MMM YYYY') : 'Belum ditentukan' }}
                    </dd>
                </div>
                <div class="flex justify-between items-center">
                    <dt class="font-medium text-gray-800">Tgl. Rencana Kembali</dt>
                    <dd class="font-semibold text-indigo-600">
                        {{ $peminjaman->tanggal_pengembalian ? $peminjaman->tanggal_pengembalian->isoFormat('D MMM YYYY') : '-' }}
                    </dd>
                </div>
                @endif
                @if($peminjaman->tanggal_dikembalikan_aktual)
                <div class="flex justify-between items-center pt-2 border-t border-green-200">
                    <dt class="font-medium text-green-800">Dikembalikan Pada</dt>
                    <dd class="font-semibold text-green-600">
                        {{ $peminjaman->tanggal_dikembalikan_aktual->isoFormat('D MMMM YYYY') }}
                    </dd>
                </div>
                @endif
            </dl>
        </div>

        {{-- Dokumen Pendukung --}}
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Dokumen Pendukung dari Pengguna</h3>
            <a href="{{ asset('storage/' . $peminjaman->dokumen_path) }}" download class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-300">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-red-500 w-6 h-6 mr-3"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><line x1="10" y1="9" x2="8" y2="9"/></svg>
                    <span class="text-sm text-gray-700 font-medium">Unduh Dokumen Lampiran</span>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            </a>
        </div>

        {{-- KARTU UTAMA: Tindakan Admin atau Riwayat + Edit --}}
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg">
            @if($peminjaman->status == 'Diverifikasi')
                {{-- Form Tindakan Awal (Setuju/Tolak) --}}
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Ambil Tindakan</h3>
                <form action="{{ route('admin.pengajuan.update', $peminjaman->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    @if($peminjaman->metode_pengambilan == 'online')
                    <div>
                        <label for="berkas_balasan" class="block text-sm font-medium text-gray-700">Upload Berkas Balasan</label>
                        <input type="file" id="berkas_balasan" name="berkas_balasan" class="w-full mt-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                        <p class="text-xs text-gray-500 mt-1">Wajib diisi jika menyetujui dengan metode online.</p>
                    </div>
                    @endif
                    <div class="mt-4">
                        <label for="tanggal_pengambilan" class="block text-sm font-medium text-gray-700">Tentukan Tanggal Pengambilan Berkas</label>
                        <input type="date" name="tanggal_pengambilan" id="tanggal_pengambilan" class="mt-1 block w-full md:w-1/2 px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="catatan" class="block text-sm font-medium text-gray-700">Catatan untuk Pemohon (Opsional)</label>
                        <textarea id="catatan" name="catatan" rows="4" class="w-full mt-1 px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" placeholder="Contoh: Berkas dapat diambil pada jam kerja...">{{ old('catatan', $peminjaman->catatan) }}</textarea>
                    </div>
                    <div class="flex flex-col space-y-3 pt-2">
                        <button type="submit" name="setujui" value="1" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-4 rounded-lg transition duration-300 flex items-center justify-center interactive-element">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M20 6 9 17l-5-5"/></svg>
                            @if($peminjaman->metode_pengambilan == 'fisik') Setujui Pengajuan @else Setujui & Kirim Balasan @endif
                        </button>
                        <button type="submit" name="tolak" value="1" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2.5 px-4 rounded-lg transition duration-300 flex items-center justify-center interactive-element"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> Tolak</button>
                    </div>
                </form>
            @else
                {{-- Tampilan Riwayat dan Tombol Edit --}}
                <div id="riwayat-tindakan">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">Riwayat Tindakan</h3>
                        <button id="tombol-edit" type="button" class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 focus:outline-none flex items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            Edit
                        </button>
                    </div>
                    <div class="space-y-4 text-sm">
                        @if($peminjaman->catatan)
                        <div>
                            <dt class="font-medium text-gray-800">Catatan yang Diberikan:</dt>
                            <dd class="mt-1 p-3 bg-gray-50 rounded-md italic">{{ $peminjaman->catatan }}</dd>
                        </div>
                        @endif
                        @if($peminjaman->berkas_balasan_path)
                        <div>
                            <dt class="font-medium text-gray-800 mb-2">Berkas Balasan yang Diunggah:</dt>
                            <a href="{{ asset('storage/' . $peminjaman->berkas_balasan_path) }}" download class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-300">
                                <div class="flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-green-500 w-6 h-6 mr-3"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/><path d="M12 18v-6"/><path d="m9 15 3-3 3 3"/></svg>
                                    <span class="text-sm text-gray-700 font-medium">Unduh Berkas Balasan</span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-gray-500"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                            </a>
                        </div>
                        @endif
                         @if(!$peminjaman->catatan && !$peminjaman->berkas_balasan_path)
                         <p class="text-gray-600">Tidak ada catatan atau berkas balasan untuk ditampilkan.</p>
                         @endif
                    </div>
                </div>

                <div id="form-edit" class="hidden">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Edit Tindakan</h3>
                    <form action="{{ route('admin.pengajuan.update', $peminjaman->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        
                        @if($peminjaman->metode_pengambilan == 'online')
                        <div>
                            <label for="berkas_balasan_edit" class="block text-sm font-medium text-gray-700">Upload Ulang Berkas Balasan (Opsional)</label>
                            <input type="file" id="berkas_balasan_edit" name="berkas_balasan" class="w-full mt-1 text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-600 hover:file:bg-indigo-100">
                            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah berkas.</p>
                        </div>
                        @endif
                            
                        @if($peminjaman->metode_pengambilan == 'fisik')
                        <div class="mt-4">
                            <label for="tanggal_pengambilan_edit" class="block text-sm font-medium text-gray-700">Ubah Tanggal Pengambilan Berkas</label>
                            <input type="date" name="tanggal_pengambilan" id="tanggal_pengambilan_edit" value="{{ old('tanggal_pengambilan', $peminjaman->tanggal_pengambilan ? $peminjaman->tanggal_pengambilan->format('Y-m-d') : '') }}" class="mt-1 block w-full md:w-1/2 px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        @endif

                        <div>
                            <label for="catatan_edit" class="block text-sm font-medium text-gray-700">Edit Catatan untuk Pemohon</label>
                            <textarea id="catatan_edit" name="catatan" rows="4" class="w-full mt-1 px-4 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('catatan', $peminjaman->catatan) }}</textarea>
                        </div>

                        <div class="flex items-center space-x-3 pt-2">
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-4 rounded-lg transition duration-300 flex items-center justify-center interactive-element">
                                Simpan Perubahan
                            </button>
                            <button id="tombol-batal-edit" type="button" class="w-full bg-gray-500 hover:bg-gray-600 text-white font-bold py-2.5 px-4 rounded-lg transition duration-300 flex items-center justify-center interactive-element">
                                Batal
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Script untuk toggle form edit --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tombolEdit = document.getElementById('tombol-edit');
        const tombolBatalEdit = document.getElementById('tombol-batal-edit');
        const riwayatTindakanDiv = document.getElementById('riwayat-tindakan');
        const formEditDiv = document.getElementById('form-edit');

        if (tombolEdit) {
            tombolEdit.addEventListener('click', function() {
                riwayatTindakanDiv.classList.add('hidden');
                formEditDiv.classList.remove('hidden');
            });
        }

        if (tombolBatalEdit) {
            tombolBatalEdit.addEventListener('click', function() {
                formEditDiv.classList.add('hidden');
                riwayatTindakanDiv.classList.remove('hidden');
            });
        }
    });
</script>
@endpush