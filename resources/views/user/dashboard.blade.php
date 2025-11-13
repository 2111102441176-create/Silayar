<!DOCTYPE html>
<html lang="id" class="">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor - SILAYAR</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
    tailwind.config = {
        darkMode: 'class',
    }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
    // This script runs early to prevent a flash of unstyled content (FOUC).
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
        transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
    }

    .interactive-element:hover {
        transform: translateY(-2px);
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        /* 6px */
    }

    .status-diverifikasi {
        background-color: #e0e7ff;
        color: #3730a3;
    }

    .dark .status-diverifikasi {
        background-color: #3730a3;
        color: #e0e7ff;
    }

    .status-disetujui {
        background-color: #dcfce7;
        color: #166534;
    }

    .dark .status-disetujui {
        background-color: #166534;
        color: #dcfce7;
    }

    .status-ditolak {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .dark .status-ditolak {
        background-color: #991b1b;
        color: #fee2e2;
    }

    .status-dikembalikan {
        background-color: #f0fdf4;
        color: #16a34a;
    }

    .dark .status-dikembalikan {
        background-color: #14532d;
        color: #86efac;
    }
    </style>
</head>

<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    <header
        class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm shadow-sm dark:shadow-gray-700/50 sticky top-0 z-50">
        <nav class="container mx-auto px-6 py-3 flex justify-between items-center">
            <a href="{{ route('user.dashboard') }}" class="flex items-center space-x-3 rtl:space-x-reverse">
                <div
                    class="h-8 w-8 bg-indigo-200 dark:bg-indigo-900 rounded-full flex items-center justify-center font-bold text-indigo-700 dark:text-indigo-300">
                    S</div>
                <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">SILAYAR</span>
            </a>
            <div class="flex items-center space-x-4">
                <div id="realtime-clock" class="hidden lg:block text-sm font-semibold text-gray-700 dark:text-gray-300">
                </div>
                <span class="hidden sm:inline text-gray-700 dark:text-gray-300">Halo,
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
        <div class="mb-10">
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Selamat Datang</h1>
            <p class="text-lg text-gray-600 dark:text-gray-400">Kelola pengajuan arsip Anda dengan mudah.</p>
        </div>

        @if(session('success'))
        <div class="bg-green-100 dark:bg-green-900/50 border-l-4 border-green-500 text-green-700 dark:text-green-300 p-4 mb-8 rounded-md"
            role="alert">
            <p>{{ session('success') }}</p>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div
                    class="interactive-element bg-white dark:bg-gray-800 p-6 rounded-xl border border-gray-200 dark:border-gray-700 shadow-lg">
                    <h3 class="font-bold text-xl text-gray-900 dark:text-white">Buat Pengajuan Baru</h3>
                    <p class="text-gray-600 dark:text-gray-400 mt-1 mb-4">Ajukan peminjaman atau permintaan arsip baru
                        yang Anda butuhkan.</p>
                    <a href="{{ route('user.pengajuan.create') }}"
                        class="inline-block bg-indigo-600 text-white px-5 py-2 rounded-md hover:bg-indigo-700 font-semibold interactive-element">Buat
                        Pengajuan</a>
                </div>

                <div id="riwayat"
                    class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-lg">
                    <h3 class="font-bold text-xl text-gray-900 dark:text-white p-6 border-b dark:border-gray-700">
                        Riwayat Pengajuan Anda</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600 dark:text-gray-400">
                            <thead
                                class="bg-gray-50 dark:bg-gray-700/50 text-xs text-gray-700 dark:text-gray-300 uppercase">
                                <tr>
                                    <th scope="col" class="px-6 py-3">ID Pengajuan</th>
                                    <th scope="col" class="px-6 py-3">Jenis Berkas</th>
                                    <th scope="col" class="px-6 py-3">Tgl. Pengajuan</th>
                                    <th scope="col" class="px-6 py-3">Status</th>
                                    <th scope="col" class="px-6 py-3">Metode</th>
                                    <th scope="col" class="px-6 py-3">Keterangan / Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($riwayat_pengajuan as $pengajuan)
                                <tr
                                    class="bg-white dark:bg-gray-800 border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">
                                        {{ $pengajuan->kode_peminjaman }}</td>
                                    <td class="px-6 py-4">{{ $pengajuan->jenis_berkas }}</td>
                                    <td class="px-6 py-4">{{ $pengajuan->created_at->format('d M Y') }}</td>
                                    <td class="px-6 py-4">
                                        @if($pengajuan->status == 'Diverifikasi')
                                        <span class="status-badge status-diverifikasi">Diproses</span>
                                        @elseif($pengajuan->status == 'Disetujui')
                                        <span class="status-badge status-disetujui">Disetujui</span>
                                        @elseif($pengajuan->status == 'Ditolak')
                                        <span class="status-badge status-ditolak">Ditolak</span>
                                        @elseif($pengajuan->status == 'Dikembalikan')
                                        <span class="status-badge status-dikembalikan">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">{{ ucfirst($pengajuan->metode_pengambilan) }}</td>
                                    <td class="px-6 py-4">
                                        @if($pengajuan->status == 'Disetujui' && $pengajuan->metode_pengambilan == 'online' && $pengajuan->berkas_balasan_path)
                                            <a href="{{ asset('storage/' . $pengajuan->berkas_balasan_path) }}" download
                                                class="inline-flex items-center gap-2 bg-indigo-600 text-white px-3 py-1.5 rounded-md hover:bg-indigo-700 font-semibold interactive-element text-xs mb-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                                    <polyline points="7 10 12 15 17 10" />
                                                    <line x1="12" y1="15" x2="12" y2="3" />
                                                </svg>
                                                Unduh Berkas
                                            </a>
                                        @elseif($pengajuan->status == 'Disetujui' && $pengajuan->metode_pengambilan == 'fisik')
                                            <div class="text-xs mb-2">
                                                <p class="font-semibold text-gray-800 dark:text-gray-200">Ambil di kantor pada:</p>
                                                <p class="text-indigo-600 dark:text-indigo-400">
                                                    {{ $pengajuan->tanggal_pengambilan ? $pengajuan->tanggal_pengambilan->isoFormat('D MMM YYYY') : 'Hubungi admin' }}
                                                </p>
                                            </div>
                                        @endif

                                        @if($pengajuan->catatan)
                                            <p class="text-xs italic text-gray-500 dark:text-gray-400" title="Catatan dari admin">
                                                Catatan: "{{ Str::limit($pengajuan->catatan, 50) }}"
                                            </p>
                                        @elseif($pengajuan->status != 'Disetujui')
                                            <span class="text-gray-400 dark:text-gray-500">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center p-6 text-gray-500 dark:text-gray-400">Anda belum
                                        memiliki riwayat pengajuan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($riwayat_pengajuan->hasPages())
                    <div class="p-4 bg-white dark:bg-gray-800 border-t dark:border-gray-700">
                        {{ $riwayat_pengajuan->links() }}
                    </div>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-1 space-y-8">
                <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-4">
                    <div
                        class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200 dark:border-gray-700 shadow-lg flex items-center space-x-4">
                        <div class="bg-indigo-100 dark:bg-indigo-900/50 p-3 rounded-lg"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="text-indigo-600 dark:text-indigo-300">
                                <path d="M12 22h6a2 2 0 0 0 2-2V7l-5-5H6a2 2 0 0 0-2 2v10" />
                                <path d="M14 2v4a2 2 0 0 0 2 2h4" />
                                <path d="M2 17a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2Z" />
                                <path d="M6 18h.01" />
                            </svg></div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $totalPengajuan }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Total Pengajuan</p>
                        </div>
                    </div>
                    <div
                        class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200 dark:border-gray-700 shadow-lg flex items-center space-x-4">
                        <div class="bg-green-100 dark:bg-green-900/50 p-3 rounded-lg"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="text-green-600 dark:text-green-300">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                <polyline points="22 4 12 14.01 9 11.01" />
                            </svg></div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $pengajuanSelesai }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Selesai</p>
                        </div>
                    </div>
                    <div
                        class="bg-white dark:bg-gray-800 p-4 rounded-xl border border-gray-200 dark:border-gray-700 shadow-lg flex items-center space-x-4">
                        <div class="bg-yellow-100 dark:bg-yellow-900/50 p-3 rounded-lg"><svg
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="text-yellow-600 dark:text-yellow-300">
                                <path
                                    d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                                <line x1="12" y1="9" x2="12" y2="13" />
                                <line x1="12" y1="17" x2="12.01" y2="17" />
                            </svg></div>
                        <div>
                            <p class="text-2xl font-bold text-gray-900 dark:text-white">{{ $pengajuanDiproses }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Dalam Proses</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white dark:bg-gray-800 border-t dark:border-gray-700 mt-12">
        <div class="container mx-auto px-6 py-6 text-center text-gray-500 dark:text-gray-400">
            <p>&copy; 2025 SILAYAR - Dinas Perpustakaan dan Kearsipan Kota Samarinda.</p>
        </div>
    </footer>

    <script>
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

    <script>
    function updateClock() {
        const clockElement = document.getElementById('realtime-clock');
        if (!clockElement) return;

        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        };
        // Use Indonesian locale for date formatting
        clockElement.textContent = now.toLocaleDateString('id-ID', options).replace(/\./g, ':');
    }
    updateClock();
    setInterval(updateClock, 1000);
    </script>
</body>

</html>