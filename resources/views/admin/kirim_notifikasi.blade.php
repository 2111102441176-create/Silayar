@extends('layouts.admin')

@section('title', 'Kirim Notifikasi')
@section('header_title', 'Kirim Notifikasi via WhatsApp')

@section('content')
<div class="max-w-2xl mx-auto space-y-8">
    <div class="mb-4">
        <a href="{{ route('admin.pengajuan.show', $peminjaman->id) }}" class="text-sm text-indigo-600 hover:underline">&larr; Kembali ke Detail Pengajuan</a>
    </div>

    <!-- Informasi Penerima -->
    <div class="bg-white p-6 rounded-xl shadow-md">
        <h3 class="text-lg font-semibold text-gray-800 border-b pb-4 mb-4">Informasi Penerima</h3>
        <dl class="text-sm space-y-2 text-gray-600">
            <div class="grid grid-cols-3 gap-2">
                <dt class="font-medium text-gray-800">Nama Penerima</dt>
                <dd class="col-span-2">{{ $peminjaman->nama_penerima }}</dd>
            </div>
            <div class="grid grid-cols-3 gap-2 items-center">
                <dt class="font-medium text-gray-800">Nomor WhatsApp</dt>
                {{-- Format nomor telepon ke format internasional (62xxx) --}}
                @php
                    $nomor_wa = preg_replace('/^0/', '62', $peminjaman->telepon);
                @endphp
                <dd class="col-span-2"><input id="whatsapp-number" class="border-b w-full" type="text" value="{{ $nomor_wa }}"></dd>
            </div>
             <div class="grid grid-cols-3 gap-2">
                <dt class="font-medium text-gray-800">ID Pengajuan</dt>
                <dd class="col-span-2">{{ $peminjaman->kode_peminjaman }}</dd>
            </div>
        </dl>
    </div>

    <!-- Form Pengiriman -->
    <div class="bg-white p-6 rounded-xl shadow-md">
        <h3 class="text-lg font-semibold text-gray-800 border-b pb-4 mb-4">Tulis Pesan</h3>
        <div class="space-y-4">
            <div>
                <label for="message" class="block text-sm font-medium text-gray-700">Template Pesan</label>
                <textarea id="message" name="message" rows="9" class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Tulis pesan Anda di sini..."></textarea>
            </div>
            <div class="pt-2">
                <button id="send-button" type="button" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center">
                    <i class="fab fa-whatsapp mr-2 text-xl"></i> Buka & Kirim via WhatsApp
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const sendButton = document.getElementById('send-button');
    const whatsappNumberInput = document.getElementById('whatsapp-number');
    const messageTextarea = document.getElementById('message');

    // Mengisi template pesan saat halaman dimuat
    window.onload = function() {
        const namaPenerima = "{{ $peminjaman->nama_penerima }}";
        const idPengajuan = "{{ $peminjaman->kode_peminjaman }}";
        const catatanAdmin = "{{ $peminjaman->catatan ?: 'Berkas dapat diambil di kantor kami pada jam operasional.' }}";

        const templatePesan = `Yth. Bpk/Ibu ${namaPenerima},\n\nDengan hormat,\nMenindaklanjuti pengajuan peminjaman berkas Anda dengan ID ${idPengajuan}, kami sampaikan bahwa pengajuan Anda telah DISETUJUI.\n\nCatatan: ${catatanAdmin}\n\nTerima kasih.\n\nHormat kami,\nAdmin SILAYAR - Dispursip Kota Samarinda`;
        messageTextarea.value = templatePesan;
    };

    // Fungsi untuk mengirim pesan
    sendButton.addEventListener('click', () => {
        const phoneNumber = whatsappNumberInput.value.trim();
        const message = messageTextarea.value.trim();

        if (!phoneNumber) {
            alert('Nomor WhatsApp tidak boleh kosong.');
            return;
        }
        if (!message) {
            alert('Pesan tidak boleh kosong.');
            return;
        }

        const encodedMessage = encodeURIComponent(message);
        const whatsappURL = `https://wa.me/${phoneNumber}?text=${encodedMessage}`;
        window.open(whatsappURL, '_blank');
    });
</script>
@endpush
