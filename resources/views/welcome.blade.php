<!DOCTYPE html>
<html lang="id" class="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SILAYAR - Dispursip Kota Samarinda</title>
    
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
    
    <!-- Skrip untuk menghindari kedipan tema (FOUC) -->
    <script>
        if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    
    <style>
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Inter', sans-serif;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        .hero-section {
            background-image: url('https://perpustakaankotasamarinda.org/wp-content/uploads/2025/02/PERPUSTAKAAN-KOTA-SAMARINDA.jpeg');
        }
        .step-card, .info-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
        }
        .step-card:hover, .info-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    <!-- Header -->
    <header class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-sm shadow-sm dark:shadow-gray-800 sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
                <a href="/" class="flex items-center">
                    <img src="{{ asset('images/logo-silayar.jpg')  }}" class="h-8 w-8 rounded-full object-cover mr-3" alt="Logo SILAYAR">
                    <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">SILAYAR</span>
                </a>
                    <div class="hidden md:flex items-center space-x-6">
                <a href="#" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium">Beranda</a>
                <a href="#cara-pengajuan" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium">Panduan</a>
                <a href="#syarat-ketentuan" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium">Syarat</a>
                <a href="#kontak" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-medium">Kontak</a>
            </div>
            <div class="flex items-center space-x-2 sm:space-x-4">
                <button id="theme-toggle" type="button" class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 rounded-lg text-sm p-2.5">
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" fill-rule="evenodd" clip-rule="evenodd"></path></svg>
                </button>
                @auth
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 font-semibold text-sm">Dasbor</a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 font-semibold text-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 font-semibold text-sm">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section class="hero-section bg-cover bg-center relative text-center py-24 sm:py-32 md:py-40">
            <div class="absolute inset-0 bg-black bg-opacity-60"></div>
            <div class="container mx-auto px-6 relative z-10">
                <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Selamat Datang di Gerai SILAYAR</h1>
                <p class="text-lg md:text-xl text-gray-200 max-w-3xl mx-auto">
                    Sistem Peminjaman atau Permintaan Arsip Tertutup dari Dinas Perpustakaan dan Kearsipan Kota Samarinda.
                </p>
                <div class="mt-8 flex flex-col sm:flex-row justify-center items-center gap-4">
                    <a href="{{ route('register') }}" class="w-full sm:w-auto bg-indigo-600 text-white px-8 py-3 rounded-md hover:bg-indigo-700 font-semibold transition-transform duration-300 ease-in-out hover:-translate-y-0.5 text-lg">
                        Mulai Peminjaman
                    </a>
                    <a href="#cara-pengajuan" class="w-full sm:w-auto bg-white/20 text-white px-8 py-3 rounded-md hover:bg-white/30 font-semibold transition-transform duration-300 ease-in-out hover:-translate-y-0.5 text-lg border border-white/50">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </section>

        <!-- Cara Mengajukan Peminjaman Section -->
            <section id="cara-pengajuan" class="py-16 sm:py-20 bg-gray-50 dark:bg-gray-900">
        <div class="container mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Cara Mengajukan Peminjaman</h2>
                <p class="text-gray-600 dark:text-gray-400 mt-2">Ikuti enam langkah mudah untuk memproses permohonan Anda.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 justify-center">

                <div class="step-card bg-white dark:bg-gray-800 p-8 rounded-xl border border-gray-200 dark:border-gray-700 text-center shadow-lg **dark:shadow-[0_0_35px_rgba(255,255,255,0.15)] dark:hover:shadow-[0_0_45px_rgba(255,255,255,0.2)]**">
                    <div class="flex items-center justify-center h-16 w-16 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 rounded-full mx-auto mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900 dark:text-white">1. Buat Akun</h3>
                    <p class="text-gray-600 dark:text-gray-400">Silakan buat akun jika Anda belum memilikinya untuk memulai.</p>
                </div>

                <div class="step-card bg-white dark:bg-gray-800 p-8 rounded-xl border border-gray-200 dark:border-gray-700 text-center shadow-lg **dark:shadow-[0_0_35px_rgba(255,255,255,0.15)] dark:hover:shadow-[0_0_45px_rgba(255,255,255,0.2)]**">
                    <div class="flex items-center justify-center h-16 w-16 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 rounded-full mx-auto mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900 dark:text-white">2. Isi Formulir</h3>
                    <p class="text-gray-600 dark:text-gray-400">Lengkapi semua kolom pada formulir peminjaman dengan data yang valid.</p>
                </div>

                <div class="step-card bg-white dark:bg-gray-800 p-8 rounded-xl border border-gray-200 dark:border-gray-700 text-center shadow-lg **dark:shadow-[0_0_35px_rgba(255,255,255,0.15)] dark:hover:shadow-[0_0_45px_rgba(255,255,255,0.2)]**">
                    <div class="flex items-center justify-center h-16 w-16 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 rounded-full mx-auto mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"/><path d="M12 12v9"/><path d="m16 16-4-4-4 4"/></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900 dark:text-white">3. Upload Dokumen</h3>
                    <p class="text-gray-600 dark:text-gray-400">Unggah semua dokumen pendukung yang diperlukan sesuai persyaratan.</p>
                </div>

                <div class="step-card bg-white dark:bg-gray-800 p-8 rounded-xl border border-gray-200 dark:border-gray-700 text-center shadow-lg **dark:shadow-[0_0_35px_rgba(255,255,255,0.15)] dark:hover:shadow-[0_0_45px_rgba(255,255,255,0.2)]**">
                    <div class="flex items-center justify-center h-16 w-16 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 rounded-full mx-auto mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900 dark:text-white">4. Kirim Pengajuan</h3>
                    <p class="text-gray-600 dark:text-gray-400">Setelah semua data terisi, klik tombol kirim untuk memproses permohonan Anda.</p>
                </div>

                <div class="step-card bg-white dark:bg-gray-800 p-8 rounded-xl border border-gray-200 dark:border-gray-700 text-center shadow-lg **dark:shadow-[0_0_35px_rgba(255,255,255,0.15)] dark:hover:shadow-[0_0_45px_rgba(255,255,255,0.2)]**">
                    <div class="flex items-center justify-center h-16 w-16 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 rounded-full mx-auto mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h.01"/><path d="M8.5 16.4a5 5 0 0 1 7 0"/><path d="M5 12.8A9 9 0 0 1 19 12.8"/><path d="M2 9a13 13 0 0 1 20 0"/></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900 dark:text-white">5. Tunggu Verifikasi</h3>
                    <p class="text-gray-600 dark:text-gray-400">Tim kami akan memeriksa dan memverifikasi pengajuan yang Anda kirimkan.</p>
                </div>

                <div class="step-card bg-white dark:bg-gray-800 p-8 rounded-xl border border-gray-200 dark:border-gray-700 text-center shadow-lg **dark:shadow-[0_0_35px_rgba(255,255,255,0.15)] dark:hover:shadow-[0_0_45px_rgba(255,255,255,0.2)]**">
                    <div class="flex items-center justify-center h-16 w-16 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-300 rounded-full mx-auto mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 13V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v12c0 1.1.9 2 2 2h8"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/><path d="m16 19 2 2 4-4"/></svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2 text-gray-900 dark:text-white">6. Dokumen Dikirim</h3>
                    <p class="text-gray-600 dark:text-gray-400">Dokumen balasan akan dikirimkan melalui dasbor akun Anda.</p>
                </div>

            </div>
        </div>
    </section>

        <!-- Syarat dan Ketentuan Section -->
        <section id="syarat-ketentuan" class="py-16 sm:py-20 bg-white dark:bg-gray-800">
            <div class="container mx-auto px-6 max-w-4xl">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Syarat dan Ketentuan</h2>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">Dengan mengajukan permohonan, Anda dianggap telah menyetujui syarat berikut:</p>
                </div>
                <div class="info-card bg-gray-50 dark:bg-gray-700 p-8 rounded-lg border border-gray-200 dark:border-white/20 shadow-lg hover:shadow-xl dark:shadow-[0_0_35px_rgba(255,255,255,0.15)] dark:hover:shadow-[0_0_45px_rgba(255,255,255,0.2)] lg:col-span-1 md:col-span-2">
    
                <div class="space-y-6">
                <!-- Syarat 1 -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-600 dark:bg-blue-900/50 dark:text-blue-300 font-bold text-lg mr-4">1</div>
                            <div>
                                <h4 class="font-semibold text-lg text-gray-900 dark:text-white">Identitas Pemohon</h4>
                                <p class="text-gray-600 dark:text-gray-400">Pemohon adalah pemilik berkas atau penerima kuasa yang sah dengan dokumen pendukung yang valid.</p>
                            </div>
                        </div>
                        <!-- Syarat 2 -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-600 dark:bg-blue-900/50 dark:text-blue-300 font-bold text-lg mr-4">2</div>
                            <div>
                                <h4 class="font-semibold text-lg text-gray-900 dark:text-white">Keakuratan Data</h4>
                                <p class="text-gray-600 dark:text-gray-400">Semua informasi yang diisikan dalam formulir harus benar dan dapat dipertanggungjawabkan secara hukum.</p>
                            </div>
                        </div>
                        <!-- Syarat 3 -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-600 dark:bg-blue-900/50 dark:text-blue-300 font-bold text-lg mr-4">3</div>
                            <div>
                                <h4 class="font-semibold text-lg text-gray-900 dark:text-white">Dokumen Asli</h4>
                                <p class="text-gray-600 dark:text-gray-400">Dokumen yang diunggah harus berupa file asli atau salinan yang telah dilegalisir oleh pihak berwenang.</p>
                            </div>
                        </div>
                        <!-- Syarat 4 -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-600 dark:bg-blue-900/50 dark:text-blue-300 font-bold text-lg mr-4">4</div>
                            <div>
                                <h4 class="font-semibold text-lg text-gray-900 dark:text-white">Penggunaan Sesuai Hukum</h4>
                                <p class="text-gray-600 dark:text-gray-400">Arsip yang dipinjam hanya boleh digunakan untuk keperluan yang sah dan tidak melanggar peraturan perundang-undangan.</p>
                            </div>
                        </div>
                        <!-- Syarat 5 -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-600 dark:bg-blue-900/50 dark:text-blue-300 font-bold text-lg mr-4">5</div>
                            <div>
                                <h4 class="font-semibold text-lg text-gray-900 dark:text-white">Tanggung Jawab Hukum</h4>
                                <p class="text-gray-600 dark:text-gray-400">Peminjam bertanggung jawab penuh atas segala konsekuensi hukum yang timbul dari penyalahgunaan dokumen.</p>
                            </div>
                        </div>
                        <!-- Syarat 6 -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 flex items-center justify-center h-8 w-8 rounded-full bg-blue-100 text-blue-600 dark:bg-blue-900/50 dark:text-blue-300 font-bold text-lg mr-4">6</div>
                            <div>
                                <h4 class="font-semibold text-lg text-gray-900 dark:text-white">Hak Penolakan</h4>
                                <p class="text-gray-600 dark:text-gray-400">Dinas Perpustakaan dan Kearsipan berhak menolak permohonan yang tidak memenuhi persyaratan yang ditetapkan.</p>
                            </div>    
                </div>
                </div>
            </div>
        </section>

        <!-- Kontak Kami Section -->
         <section id="kontak" class="py-16 sm:py-20 bg-white dark:bg-gray-900">
            <div class="container mx-auto px-6">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Kontak Kami</h2>
                    <p class="text-gray-600 dark:text-gray-400 mt-2">Hubungi kami jika Anda memerlukan bantuan atau informasi lebih lanjut.</p>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
                    <!-- Alamat Box -->
                    <div class="info-card bg-gray-50 dark:bg-gray-800 p-8 rounded-lg border border-gray-200 dark:border-white/20 shadow-lg hover:shadow-xl dark:shadow-[0_0_35px_rgba(255,255,255,0.15)] dark:hover:shadow-[0_0_45px_rgba(255,255,255,0.2)]">
                        <h3 class="text-2xl font-semibold mb-6 text-gray-900 dark:text-white">Alamat Kantor</h3>
                        <div class="flex items-start">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-map-pin text-blue-600 dark:text-blue-400 mt-1 mr-4 flex-shrink-0"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                            <p class="text-gray-700 dark:text-gray-300">Jl. Kesuma Bangsa No.5, Dadi Mulya, Kec. Samarinda Ulu, Kota Samarinda, Kalimantan Timur 75242</p>
                        </div>
                        <a href="https://maps.app.goo.gl/E9M4yZk9y4LT3qtPA" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center justify-center w-full px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 transition-transform duration-300 ease-in-out hover:-translate-y-0.5">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="mr-2"><path d="M12 22s-8-4.5-8-11.8A8 8 0 0 1 12 2a8 8 0 0 1 8 8.2c0 7.3-8 11.8-8 11.8z"/><circle cx="12" cy="10" r="3"/></svg>
                            Lihat di Google Maps
                        </a>
                    </div>
                    <!-- Nomor Telepon Box -->
                    <div class="info-card bg-gray-50 dark:bg-gray-800 p-8 rounded-lg border border-gray-200 dark:border-white/20 shadow-lg hover:shadow-xl dark:shadow-[0_0_35px_rgba(255,255,255,0.15)] dark:hover:shadow-[0_0_45px_rgba(255,255,255,0.2)]">
                        <h3 class="text-2xl font-semibold mb-4 text-gray-900 dark:text-white">Nomor Telepon</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-6">Hubungi salah satu narahubung kami untuk bantuan lebih lanjut.</p>
                        <div class="space-y-2">
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone text-blue-600 dark:text-blue-400 mr-3 flex-shrink-0"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                <p class="text-gray-700 dark:text-gray-300"> 081350816808 Juliani, SE</p>
                            </div>
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone text-blue-600 dark:text-blue-400 mr-3 flex-shrink-0"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                <p class="text-gray-700 dark:text-gray-300">085250478689 Raynelda Leona Losa, S.Kom</p>
                            </div>
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone text-blue-600 dark:text-blue-400 mr-3 flex-shrink-0"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                <p class="text-gray-700 dark:text-gray-300">082158132307 Maya Nirwana, S.Sos</p>
                            </div>
                            <div class="flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-phone text-blue-600 dark:text-blue-400 mr-3 flex-shrink-0"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                <p class="text-gray-700 dark:text-gray-300">081351570360 Hana Fatia Juvidia</p>
                            </div>
                        </div>
                    </div>
                    <!-- Jam Operasional Box -->
                    <div class="info-card bg-gray-50 dark:bg-gray-800 p-8 rounded-lg border border-gray-200 dark:border-white/20 shadow-lg hover:shadow-xl dark:shadow-[0_0_35px_rgba(255,255,255,0.15)] dark:hover:shadow-[0_0_45px_rgba(255,255,255,0.2)] lg:col-span-1 md:col-span-2">
                        <h3 class="text-2xl font-semibold mb-6 text-gray-900 dark:text-white">Jam Operasional Pelayanan</h3>
                        <div class="space-y-4">
                             <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock text-blue-600 dark:text-blue-400 mt-1 mr-4 flex-shrink-0"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <div><p class="font-semibold text-gray-800 dark:text-gray-200">Senin - Kamis</p><p class="text-gray-600 dark:text-gray-400">08:00 - 16:00 WITA</p></div>
                            </div>
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-clock text-blue-600 dark:text-blue-400 mt-1 mr-4 flex-shrink-0"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                <div><p class="font-semibold text-gray-800 dark:text-gray-200">Jumat</p><p class="text-gray-600 dark:text-gray-400">08:00 - 15:00 WITA</p></div>
                            </div>
                            <div class="flex items-start">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-x-circle text-red-500 mt-1 mr-4 flex-shrink-0"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6"/><path d="m9 9 6 6"/></svg>
                                <div><p class="font-semibold text-gray-800 dark:text-gray-200">Sabtu, Minggu & Hari Libur</p><p class="text-gray-600 dark:text-gray-400">Tutup</p></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-gray-100 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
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
    </script>
</body>
</html>
