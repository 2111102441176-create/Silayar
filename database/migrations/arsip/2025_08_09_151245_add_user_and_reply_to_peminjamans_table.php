<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            // Menambahkan kolom untuk menghubungkan ke tabel users
            // Kolom ini bisa null untuk mengakomodasi data lama yang tidak punya user
            // Menambahkan kolom untuk menyimpan path file balasan dari admin
            $table->string('berkas_balasan_path')->nullable()->after('dokumen_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjamans', function (Blueprint $table) {
            // Hapus foreign key constraint terlebih dahulu
            $table->dropForeign(['user_id']);
            // Hapus kolom-kolom yang ditambahkan
            $table->dropColumn(['user_id', 'berkas_balasan_path']);
        });
    }
};
