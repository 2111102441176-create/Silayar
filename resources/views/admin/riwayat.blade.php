@extends('layouts.admin')

@section('title', 'Riwayat Semua Peminjaman')
@section('header_title', 'Riwayat Semua Peminjaman')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 shadow-lg overflow-hidden">
    {{-- Header Card --}}
    <div class="p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-gray-200">
        <h2 class="text-xl font-semibold text-gray-900 mb-4 sm:mb-0">Daftar Seluruh Pengajuan</h2>
        
        <form action="{{ route('admin.riwayat.index') }}" method="GET" class="relative">
            <input type="text" name="search" placeholder="Cari nama atau ID..." 
                   class="pl-10 pr-4 py-2 w-full sm:w-64 bg-gray-100 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500"
                   value="{{ request('search') }}">
            <svg class="w-5 h-5 text-gray-400 absolute left-3 top-1/2 transform -translate-y-1/2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">ID Pengajuan</th>
                    <th scope="col" class="px-6 py-3">Nama Pemilik</th>
                    <th scope="col" class="px-6 py-3">Tanggal Masuk</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($semua_pengajuan as $pengajuan)
                <tr class="bg-white border-b border-gray-200 hover:bg-gray-50">
                    <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">{{ $pengajuan->kode_peminjaman }}</th>
                    <td class="px-6 py-4">{{ $pengajuan->nama_pemilik }}</td>
                    <td class="px-6 py-4">{{ $pengajuan->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        @if($pengajuan->status == 'Diverifikasi')
                            <span class="status-badge status-baru">Baru</span>
                        @elseif($pengajuan->status == 'Disetujui')
                            <span class="status-badge status-disetujui">Disetujui</span>
                        @else
                            <span class="status-badge status-ditolak">Ditolak</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <a href="{{ route('admin.pengajuan.show', $pengajuan->id) }}" class="font-medium text-indigo-600 hover:underline interactive-element">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center p-6 text-gray-500">
                        @if(request('search'))
                            Pengajuan dengan kata kunci "{{ request('search') }}" tidak ditemukan.
                        @else
                            Belum ada riwayat pengajuan.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="p-4 bg-white border-t border-gray-200">
        {{ $semua_pengajuan->appends(request()->query())->links() }}
    </div>
</div>
@endsection