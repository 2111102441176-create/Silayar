<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_peminjaman')->unique();
            $table->string('nama_pemilik');
            $table->string('nama_penerima');
            $table->string('pekerjaan');
            $table->string('telepon');
            $table->string('jenis_berkas');
            $table->string('nomor_berkas')->nullable();
            $table->text('keterangan_berkas');
            $table->text('tujuan_peminjaman');
            $table->string('dokumen_path');
            $table->string('berkas_balasan_path')->nullable();
            $table->enum('status', ['Diverifikasi', 'Disetujui', 'Ditolak'])->default('Diverifikasi');
            $table->enum('metode_pengambilan', ['online', 'fisik']);
            $table->date('tanggal_pengambilan')->nullable();
            $table->date('tanggal_pengembalian')->nullable();
            $table->date('tanggal_dikembalikan_aktual')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            // Foreign key constraint to users table
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('peminjamans');
    }
};