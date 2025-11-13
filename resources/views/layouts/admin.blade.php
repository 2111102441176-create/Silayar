<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dasbor Admin') - SILAYAR</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{-- SCRIPT PENCEGAH KEDIPAN TEMA --}}
    <script>
    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia(
            '(prefers-color-scheme: dark)').matches)) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }
    </script>

    <style>
    body {
        font-family: 'Inter', sans-serif;
    }

    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }

    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    ::-webkit-scrollbar-thumb {
        background: #4f46e5;
        border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
        background: #4338ca;
    }

    .status-badge {
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-baru {
        background-color: #e0e7ff;
        color: #3730a3;
    }

    .status-disetujui {
        background-color: #dcfce7;
        color: #166534;
    }

    .status-ditolak {
        background-color: #fee2e2;
        color: #991b1b;
    }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex h-screen">
        <aside id="sidebar"
            class="w-64 bg-gray-800 text-white flex flex-col fixed inset-y-0 left-0 transform -translate-x-full md:relative md:translate-x-0 transition-transform duration-300 ease-in-out z-30">
            <div class="p-5 text-center border-b border-gray-700">
                <h1 class="text-2xl font-bold text-white">SILAYAR ADMIN</h1>
            </div>

            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}"
                    class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-gray-900' : 'hover:bg-gray-700' }}">
                    <i class="fas fa-tachometer-alt w-6 text-center mr-3"></i> Dasbor
                </a>
                <a href="{{ route('admin.pengajuan.baru') }}"
                    class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.pengajuan.baru') ? 'bg-gray-900' : 'hover:bg-gray-700' }}">
                    <i class="fas fa-inbox w-6 text-center mr-3"></i> Pengajuan Baru
                </a>
                <a href="{{ route('admin.pengajuan.disetujui') }}"
                    class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.pengajuan.disetujui') ? 'bg-gray-900' : 'hover:bg-gray-700' }}">
                    <i class="fas fa-check-circle w-6 text-center mr-3"></i> Disetujui
                </a>
                <a href="{{ route('admin.pengajuan.ditolak') }}"
                    class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.pengajuan.ditolak') ? 'bg-gray-900' : 'hover:bg-gray-700' }}">
                    <i class="fas fa-times-circle w-6 text-center mr-3"></i> Ditolak
                </a>
                <a href="{{ route('admin.riwayat.index') }}"
                    class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.riwayat.index') ? 'bg-gray-900' : 'hover:bg-gray-700' }}">
                    <i class="fas fa-history w-6 text-center mr-3"></i> Riwayat Peminjaman
                </a>
                {{-- === TAUTAN BARU UNTUK KELOLA PENGGUNA === --}}
                <a href="{{ route('admin.users.index') }}"
                    class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-gray-900' : 'hover:bg-gray-700' }}">
                    <i class="fas fa-users w-6 text-center mr-3"></i> Kelola Pengguna
                </a>
            </nav>

            <div class="p-4 border-t border-gray-700">
                <a href="{{ route('admin.pengaturan.edit') }}" class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg hover:bg-gray-700">
                    <i class="fas fa-cog w-6 text-center mr-3"></i> Pengaturan
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();"
                        class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg hover:bg-red-600 mt-2">
                        <i class="fas fa-sign-out-alt w-6 text-center mr-3"></i> Keluar
                    </a>
                </form>
            </div>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow-sm flex justify-between items-center p-4">
                <div class="flex items-center">
                    <button id="menu-button" class="md:hidden text-gray-600 mr-4">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-xl font-semibold text-gray-800">@yield('header_title', 'Dasbor Admin')</h2>
                </div>
                <div class="flex items-center">
                    <span class="text-sm mr-4 hidden sm:block">Selamat datang, {{ Auth::user()->name }}!</span>
                    <div class="w-10 h-10 rounded-full bg-indigo-200 flex items-center justify-center">
                        <i class="fas fa-user text-indigo-600"></i>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-6 lg:p-8 overflow-y-auto">
                @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-md" role="alert">
                    <p>{{ session('success') }}</p>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
    const menuButton = document.getElementById('menu-button');
    const sidebar = document.getElementById('sidebar');
    menuButton.addEventListener('click', () => sidebar.classList.toggle('-translate-x-full'));
    </script>
    @stack('scripts')
</body>

</html>