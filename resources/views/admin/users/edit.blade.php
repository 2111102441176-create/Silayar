@extends('layouts.admin')

@section('title', 'Edit Pengguna')
@section('header_title', 'Edit Pengguna')

@section('content')
{{-- Container untuk memperlebar form, dengan posisi di tengah (mx-auto) --}}
<div class="max-w-4xl mx-auto">
    {{-- Padding diubah dari p-6 menjadi p-8 untuk memberi lebih banyak ruang --}}
    <div class="bg-white p-8 rounded-xl border border-gray-200 shadow-lg">
        <h3 class="text-xl font-bold text-gray-900 mb-2">
            Edit Detail Pengguna
        </h3>
        <p class="text-sm text-gray-500 mb-6">Perbarui informasi untuk <span class="font-semibold text-indigo-600">{{ $user->name }}</span>.</p>

        {{-- Pesan Error --}}
        @if ($errors->any())
            <div class="bg-red-50 border border-red-400 text-red-700 px-4 py-3 rounded-md mb-6">
                <strong class="font-bold">Oops! Terjadi kesalahan:</strong>
                <ul class="mt-2 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Sesi Informasi Pengguna --}}
            <div class="space-y-6">
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2 mb-4">Informasi Pengguna</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Nama --}}
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700">Nama</label>
                            <input type="text" name="name" id="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   required>
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700">Email</label>
                            <input type="email" name="email" id="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="mt-1 block w-full rounded-lg border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                   required>
                        </div>

                        {{-- Peran --}}
                        <div class="md:col-span-2">
                            <label for="is_admin" class="block text-sm font-semibold text-gray-700">Peran</label>
                            <select name="is_admin" id="is_admin"
                                    class="mt-1 block w-full rounded-lg border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                <option value="0" {{ old('is_admin', $user->is_admin) == 0 ? 'selected' : '' }}>Pengguna</option>
                                <option value="1" {{ old('is_admin', $user->is_admin) == 1 ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Sesi Perubahan Kata Sandi --}}
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 border-b border-gray-200 pb-2 mb-4">Ubah Kata Sandi</h4>
                    <p class="text-xs text-gray-500 mb-4">
                        Biarkan kosong jika Anda tidak ingin mengubah kata sandi.
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700">Kata Sandi Baru</label>
                            <input type="password" name="password" id="password"
                                   class="mt-1 block w-full rounded-lg border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">Konfirmasi Kata Sandi</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   class="mt-1 block w-full rounded-lg border-gray-300 bg-gray-50 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-200 mt-8">
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 text-sm font-semibold text-white rounded-lg bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection