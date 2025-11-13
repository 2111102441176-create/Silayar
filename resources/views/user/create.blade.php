<!DOCTYPE html>
<html lang="id" class="">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pengajuan - SILAYAR</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Konfigurasi Tailwind untuk Dark Mode -->
    <script>
    tailwind.config = {
        darkMode: 'class',
    }
    </script>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
    // Skrip ini dijalankan lebih awal untuk menghindari kedipan tema (FOUC)
    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia(
            '(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
    </script>

    <style>
    html {
        scroll-behavior: smooth;
    }

    body {
        font-family: 'Inter', sans-serif;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    .interactive-element {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .interactive-element:hover {
        transform: translateY(-2px);
    }
    </style>
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    <header
        class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm shadow-sm dark:shadow-gray-700/50 sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                <div
                    class="h-8 w-8 bg-indigo-200 dark:bg-indigo-900 rounded-full flex items-center justify-center font-bold text-indigo-700 dark:text-indigo-300">
                    S</div>
                <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">SILAYAR</span>
            </a>
            <div class="flex items-center space-x-4">
                <span class="hidden sm:inline text-gray-700 dark:text-gray-300">Selamat Datang,
                    <strong>{{ Auth::user()->name }}!</strong></span>
                <button id="theme-toggle" type="button"
                    class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 rounded-lg text-sm p-2.5 interactive-element">
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
                    </svg>
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z"
                            fill-rule="evenodd" clip-rule="evenodd"></path>
                    </svg>
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"
                        class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 font-semibold interactive-element text-sm">Keluar</a>
                </form>
            </div>
        </nav>
    </header>

    <main class="container mx-auto px-6 py-12">
        <div class="max-w-4xl mx-auto">
            <a href="{{ route('user.dashboard') }}"
                class="inline-flex items-center text-indigo-600 dark:text-indigo-400 hover:underline mb-8 interactive-element">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                Kembali ke Dasbor
            </a>

            <div class="bg-white dark:bg-gray-800 p-8 rounded-xl border border-gray-200 dark:border-gray-700 shadow-lg">
                <div class="mb-8 text-center">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Formulir Peminjaman Berkas</h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">Silakan isi formulir di bawah ini dengan data yang
                        benar dan valid.</p>
                </div>

                @if ($errors->any())
                <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-md" role="alert">
                    <strong class="font-bold">Oops! Terjadi kesalahan.</strong>
                    <ul class="mt-2 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('user.pengajuan.store') }}" method="POST" enctype="multipart/form-data"
                    class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="nama-pemilik"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap Pemilik
                                Berkas</label>
                            <input type="text" name="nama-pemilik" id="nama-pemilik" value="{{ old('nama-pemilik') }}"
                                class="mt-1 block w-full px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>
                        </div>
                        <div>
                            <label for="nama-penerima"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap Penerima
                                Kuasa</label>
                            <input type="text" name="nama-penerima" id="nama-penerima"
                                value="{{ old('nama-penerima') }}"
                                class="mt-1 block w-full px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                placeholder="(Isi nama sendiri jika tidak dikuasakan)" required>
                        </div>
                        <div>
                            <label for="pekerjaan"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Pekerjaan</label>
                            <input type="text" name="pekerjaan" id="pekerjaan" value="{{ old('pekerjaan') }}"
                                class="mt-1 block w-full px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>
                        </div>
                        <div>
                            <label for="telepon" class="block text-sm font-medium text-gray-700 dark:text-gray-300">No.
                                Telepon</label>
                            <input type="tel" name="telepon" id="telepon" value="{{ old('telepon') }}"
                                class="mt-1 block w-full px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>
                        </div>
                        <div>
                            <label for="jenis-berkas"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Berkas</label>
                            <input type="text" name="jenis-berkas" id="jenis-berkas" value="{{ old('jenis-berkas') }}"
                                class="mt-1 block w-full px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>
                        </div>
                        <div>
                            <label for="nomor-berkas"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nomor Berkas (Jika
                                ada)</label>
                            <input type="text" name="nomor-berkas" id="nomor-berkas" value="{{ old('nomor-berkas') }}"
                                class="mt-1 block w-full px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                        </div>
                        <div class="md:col-span-2">
                            <label for="keterangan-berkas"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Keterangan
                                Berkas</label>
                            <textarea id="keterangan-berkas" name="keterangan-berkas" rows="3"
                                class="mt-1 block w-full px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>{{ old('keterangan-berkas') }}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label for="tujuan-peminjaman"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tujuan
                                Peminjaman</label>
                            <textarea id="tujuan-peminjaman" name="tujuan-peminjaman" rows="3"
                                class="mt-1 block w-full px-4 py-2 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                                required>{{ old('tujuan-peminjaman') }}</textarea>
                        </div>

                        <!-- Ganti dua div ini di file formulir Anda -->

                        <div class="md:col-span-2">
                            <label for="metode_pengambilan"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Metode Pengambilan Berkas
                            </label>
                            <select id="metode_pengambilan" name="metode_pengambilan" class="mt-1 block w-full px-4 py-2 bg-white dark:bg-gray-700 
                                        border border-gray-300 dark:border-gray-600 rounded-md shadow-sm 
                                        focus:ring-indigo-500 focus:border-indigo-500" required>
                                <option value="">-- Pilih Metode --</option>
                                <option value="online" {{ old('metode-pengambilan') == 'online' ? 'selected' : '' }}>
                                    Online (Dikirim Lewat Sistem)</option>
                                <option value="fisik" {{ old('metode-pengambilan') == 'fisik' ? 'selected' : '' }}>Fisik
                                    (Datang ke Kantor)</option>
                            </select>
                        </div>

                        <!-- Input ini sekarang kembali menjadi input tanggal -->
                        <div id="tanggal_pengembalian_group" class="md:col-span-2 hidden">
                            <label for="tanggal_pengembalian"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Tanggal Rencana Pengembalian Berkas
                            </label>
                            <input type="date" id="tanggal_pengembalian" name="tanggal_pengembalian"
                                value="{{ old('tanggal_pengembalian') }}" class="mt-1 block w-full px-4 py-2 bg-white dark:bg-gray-700 
                                        border border-gray-300 dark:border-gray-600 rounded-md shadow-sm 
                                        focus:ring-indigo-500 focus:border-indigo-500">
                            <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                Isi tanggal kapan Anda berencana mengembalikan berkas fisik.
                            </p>
                        </div>
                        <div
                            class="md:col-span-2 p-4 bg-indigo-50 dark:bg-gray-700/50 rounded-lg border border-indigo-200 dark:border-gray-600">
                            <label class="block text-sm font-medium text-gray-900 dark:text-gray-200">Langkah 1: Unduh
                                dan Isi Formulir Permohonan</label>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1 mb-3">Unduh template formulir, isi
                                secara lengkap, lalu unggah bersama kelengkapan berkas lainnya pada Langkah 2 di bawah.
                            </p>
                            <a href="{{ asset('storage/formulir/form_imb.docx') }}" download="form_imb.docx"
                                class="inline-flex items-center gap-2 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 font-semibold interactive-element text-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="mr-1">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" y1="15" x2="12" y2="3"></line>
                                </svg>
                                Unduh Formulir Permohonan
                            </a>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-900 dark:text-gray-200">Langkah 2: Unggah
                                Formulir & Kelengkapan Berkas</label>
                            <div class="mt-2">
                                <label for="dokumen"
                                    class="relative flex flex-col items-center justify-center w-full h-32 px-6 pt-5 pb-6 border-2 border-gray-300 dark:border-gray-600 border-dashed rounded-md cursor-pointer hover:border-indigo-500 dark:hover:border-indigo-400">
                                    <div id="file-upload-display" class="space-y-1 text-center">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                                            viewBox="0 0 48 48" aria-hidden="true">
                                            <path
                                                d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                        <div class="flex text-sm text-gray-600 dark:text-gray-400">
                                            <span class="font-medium text-indigo-600 dark:text-indigo-400">Unggah
                                                file</span>
                                            <p class="pl-1">atau seret dan lepas</p>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-500">Format file: PDF, JPG, PNG.
                                            Ukuran maks: 5MB.</p>
                                    </div>
                                    <input id="dokumen" name="dokumen" type="file" class="sr-only" required>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-start pt-4">
                        <div class="flex items-center h-5">
                            <input id="terms" name="terms" type="checkbox"
                                class="focus:ring-indigo-500 h-4 w-4 text-indigo-600 border-gray-300 rounded">
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="terms" class="font-medium text-gray-700 dark:text-gray-300">Saya telah membaca
                                dan menyetujui <a href="{{ url('/#syarat-ketentuan') }}" target="_blank"
                                    class="text-indigo-600 hover:underline dark:text-indigo-400">Syarat & Ketentuan</a>
                                yang berlaku.</label>
                        </div>
                    </div>

                    <div class="text-right pt-4">
                        <button id="submit-button" type="submit"
                            class="inline-flex justify-center py-3 px-8 border border-transparent shadow-sm text-base font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 interactive-element disabled:bg-gray-400 dark:disabled:bg-gray-600 disabled:cursor-not-allowed"
                            disabled>
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="bg-white dark:bg-gray-800 border-t dark:border-gray-700 mt-12">
        <div class="container mx-auto px-6 py-6 text-center text-gray-500 dark:text-gray-400">
            <p>&copy; 2025 SILAYAR - Dinas Perpustakaan dan Kearsipan Kota Samarinda.</p>
        </div>
    </footer>

    <script>
    // --- THEME TOGGLE SCRIPT ---
    const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
    const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
    const themeToggleButton = document.getElementById('theme-toggle');

    const setTheme = (isDark) => {
        if (isDark) {
            document.documentElement.classList.add('dark');
            themeToggleLightIcon.classList.remove('hidden');
            themeToggleDarkIcon.classList.add('hidden');
            localStorage.setItem('color-theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            themeToggleDarkIcon.classList.remove('hidden');
            themeToggleLightIcon.classList.add('hidden');
            localStorage.setItem('color-theme', 'light');
        }
    };

    const initialThemeIsDark = localStorage.getItem('color-theme') === 'dark' ||
        (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);
    setTheme(initialThemeIsDark);

    themeToggleButton.addEventListener('click', function() {
        const isCurrentlyDark = document.documentElement.classList.contains('dark');
        setTheme(!isCurrentlyDark);
    });

    // --- SCRIPT UNTUK FORM ---
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('dokumen');
        const fileUploadDisplay = document.getElementById('file-upload-display');
        const originalContent = fileUploadDisplay.innerHTML;
        const termsCheckbox = document.getElementById('terms');
        const submitButton = document.getElementById('submit-button');

        // Menampilkan nama file
        fileInput.addEventListener('change', function() {
            if (fileInput.files.length > 0) {
                const fileName = fileInput.files[0].name;
                fileUploadDisplay.innerHTML = `
                        <div class="flex flex-col items-center justify-center h-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-500" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"></path><polyline points="14 2 14 8 20 8"></polyline><path d="M12 18v-6"></path><path d="m9 15 3-3 3 3"></path></svg>
                            <p class="mt-2 text-sm font-medium text-gray-800 dark:text-gray-200">${fileName}</p>
                            <p class="mt-1 text-xs text-indigo-600 dark:text-indigo-400">Klik area ini untuk ganti file</p>
                        </div>
                    `;
            } else {
                fileUploadDisplay.innerHTML = originalContent;
            }
        });

        // Mengaktifkan/menonaktifkan tombol submit
        termsCheckbox.addEventListener('change', function() {
            submitButton.disabled = !this.checked;
        });
    });


    document.addEventListener('DOMContentLoaded', function() {
        const metodeSelect = document.getElementById('metode_pengambilan');
        const tanggalGroup = document.getElementById('tanggal_pengembalian_group');
        const tanggalInput = document.getElementById('tanggal_pengembalian');

        // Fungsi untuk toggle field tanggal pengembalian
        function toggleTanggalPengembalian() {
            if (metodeSelect.value === 'fisik') {
                tanggalGroup.classList.remove('hidden');
                tanggalInput.required = true;
            } else {
                tanggalGroup.classList.add('hidden');
                tanggalInput.required = false;
                tanggalInput.value = '';
            }
        }

        metodeSelect.addEventListener('change', toggleTanggalPengembalian);
        toggleTanggalPengembalian(); // Cek saat halaman load
    });
    </script>
    <script>
    document.getElementById('metode_pengambilan').addEventListener('change', function() {
        let group = document.getElementById('tanggal_pengembalian_group');
        if (this.value === 'fisik') {
            group.classList.remove('hidden');
        } else {
            group.classList.add('hidden');
            document.getElementById('tanggal_pengembalian').value = '';
        }
    });
    </script>
</body>
</body>

</html>