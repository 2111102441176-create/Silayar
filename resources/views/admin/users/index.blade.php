@extends('layouts.admin')

@section('title', 'Kelola Pengguna')
@section('header_title', 'Kelola Pengguna')

@section('content')
<div class="bg-white p-6 rounded-xl border border-gray-200 shadow-lg">

    {{-- Header Kartu --}}
    <div class="flex justify-between items-center border-b border-gray-200 pb-4 mb-4">
        <h3 class="text-xl font-bold text-gray-900">Daftar Pengguna Terdaftar</h3>
        {{-- Tombol Tambah Pengguna (bisa diaktifkan nanti) --}}
        {{-- <a href="#" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 font-semibold text-sm">
            + Tambah Pengguna
        </a> --}}
    </div>

    {{-- Tabel Pengguna --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-600">
            <thead class="bg-gray-50 text-xs text-gray-700 uppercase">
                <tr>
                    <th scope="col" class="px-6 py-3">Nama</th>
                    <th scope="col" class="px-6 py-3">Email</th>
                    <th scope="col" class="px-6 py-3">Peran</th>
                    <th scope="col" class="px-6 py-3">Tanggal Bergabung</th>
                    <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                <tr
                    class="bg-white border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                        {{ $user->name }}
                    </td>
                    <td class="px-6 py-4">
                        {{ $user->email }}
                    </td>
                    <td class="px-6 py-4">
                        {{-- Logika untuk menampilkan peran pengguna --}}
                        @if($user->is_admin)
                        <span
                            class="px-2 py-1 text-xs font-semibold leading-5 text-red-800 bg-red-100 rounded-full">
                            Admin
                        </span>
                        @else
                        <span
                            class="px-2 py-1 text-xs font-semibold leading-5 text-green-800 bg-green-100 rounded-full">
                            Pengguna
                        </span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        {{ $user->created_at->isoFormat('D MMMM YYYY') }}
                    </td>
                    <td class="px-6 py-4 text-center space-x-2">
                        {{-- Tautan Edit --}}
                        <a href="{{ route('admin.users.edit', $user->id) }}"
                            class="font-medium text-indigo-600 hover:underline">Edit</a>

                        {{-- Formulir Hapus --}}
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="font-medium text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center p-6 text-gray-500">
                        Tidak ada data pengguna yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Link Paginasi --}}
    @if ($users->hasPages())
    <div class="p-4 bg-white border-t border-gray-200">
        {{ $users->links() }}
    </div>
    @endif
</div>
@endsection