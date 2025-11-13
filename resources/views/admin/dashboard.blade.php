@extends('layouts.admin')

{{-- Mengatur judul halaman --}}
@section('title', 'Dasbor Admin')
@section('header_title', 'Dasbor Admin')

@section('content')
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Pengajuan Baru</p>
                <p class="text-3xl font-bold text-gray-800">{{ $jumlahBaru }}</p>
            </div>
            <div class="bg-blue-100 text-blue-600 rounded-full h-12 w-12 flex items-center justify-center"><i class="fas fa-inbox text-xl"></i></div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Disetujui</p>
                <p class="text-3xl font-bold text-gray-800">{{ $jumlahDisetujui }}</p>
            </div>
            <div class="bg-green-100 text-green-600 rounded-full h-12 w-12 flex items-center justify-center"><i class="fas fa-check-circle text-xl"></i></div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-md flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Total Ditolak</p>
                <p class="text-3xl font-bold text-gray-800">{{ $jumlahDitolak }}</p>
            </div>
            <div class="bg-red-100 text-red-600 rounded-full h-12 w-12 flex items-center justify-center"><i class="fas fa-times-circle text-xl"></i></div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Pengajuan Peminjaman 7 Hari Terakhir</h3>
        <div><canvas id="submissionsChart"></canvas></div>
    </div>

    <!-- Recent Submissions Table -->
    <div class="bg-white rounded-xl shadow-md">
        <div class="p-6 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center">
            <h3 class="text-lg font-semibold text-gray-800 mb-4 sm:mb-0">Daftar 5 Pengajuan Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="bg-gray-50 text-xs text-gray-700 uppercase">
                    <tr>
                        <th scope="col" class="px-6 py-3">Nama Pemilik</th>
                        <th scope="col" class="px-6 py-3">Jenis Berkas</th>
                        <th scope="col" class="px-6 py-3">Tanggal Masuk</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                        <th scope="col" class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuanTerbaru as $pengajuan)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900">{{ $pengajuan->nama_pemilik }}</td>
                        <td class="px-6 py-4">{{ $pengajuan->jenis_berkas }}</td>
                        <td class="px-6 py-4">{{ $pengajuan->created_at->format('d F Y') }}</td>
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
                            <a href="{{ route('admin.pengajuan.show', $pengajuan->id) }}" class="text-indigo-600 hover:text-indigo-800" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center p-6 text-gray-500">Belum ada pengajuan sama sekali.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const ctx = document.getElementById('submissionsChart').getContext('2d');
    
    // Menggunakan data dari Controller yang sudah di-encode menjadi JSON
    const chartLabels = {!! json_encode($chartLabels) !!};
    const chartData = {!! json_encode($chartData) !!};

    const submissionsChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartLabels, // <-- Menggunakan data label dinamis
            datasets: [{
                label: 'Jumlah Pengajuan',
                data: chartData, // <-- Menggunakan data jumlah dinamis
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                borderColor: 'rgba(79, 70, 229, 1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
            }]
        },
        options: { 
            responsive: true, 
            maintainAspectRatio: false, 
            scales: { 
                y: { 
                    beginAtZero: true,
                    // Pastikan sumbu Y hanya menampilkan bilangan bulat
                    ticks: {
                        stepSize: 1
                    }
                } 
            }, 
            plugins: { 
                legend: { 
                    display: false 
                } 
            } 
        }
    });
</script>
@endpush
