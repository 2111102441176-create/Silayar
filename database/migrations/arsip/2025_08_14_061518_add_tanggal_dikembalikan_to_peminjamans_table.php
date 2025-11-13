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
        // Method ini akan dijalankan saat Anda migrate
        Schema::table('peminjamans', function (Blueprint $table) {
            // Menambahkan kolom baru 'tanggal_dikembalikan_aktual' setelah kolom 'tanggal_pengembalian'
            $table->date('tanggal_dikembalikan_aktual')->nullable()->after('tanggal_pengembalian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Method ini akan dijalankan jika Anda perlu rollback
        Schema::table('peminjamans', function (Blueprint $table) {
            // Menghapus kolom yang baru saja kita buat
            $table->dropColumn('tanggal_dikembalikan_aktual');
        });
    }
};