@extends('layouts.admin')

@section('title', 'Pengaturan Akun')
@section('header_title', 'Pengaturan Akun')

@section('content')
<div class="max-w-2xl mx-auto space-y-8">
    <!-- Ubah Kata Sandi -->
    <div class="bg-white p-8 rounded-xl shadow-md">
        <h3 class="text-lg font-semibold text-gray-800 border-b pb-4 mb-6">Ubah Kata Sandi</h3>

        {{-- Menampilkan pesan sukses setelah update --}}
        @if (session('status') === 'password-updated')
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <strong class="font-bold">Sukses!</strong>
                <span class="block sm:inline">Kata sandi berhasil diperbarui.</span>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.pengaturan.password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-medium text-gray-700">Kata Sandi Saat Ini</label>
                <input type="password" id="current_password" name="current_password" class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
                @error('current_password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
             <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi Baru</label>
                <input type="password" id="password" name="password" class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
                 @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
             <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" required>
            </div>
            <div class="pt-2">
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg transition duration-300">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
