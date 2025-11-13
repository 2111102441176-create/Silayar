<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang terhubung dengan model.
     *
     * @var string
     */
    protected $table = 'peminjamans';

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id', 
        'kode_peminjaman',
        'nama_pemilik',
        'nama_penerima',
        'pekerjaan',
        'telepon',
        'jenis_berkas',
        'nomor_berkas',
        'keterangan_berkas',
        'tujuan_peminjaman',
        'dokumen_path',
        'berkas_balasan_path',
        'status',
        'catatan',
        'metode_pengambilan',
        'tanggal_pengambilan',
        ];
    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'tanggal_pengambilan' => 'date',
        'tanggal_pengembalian' => 'date',
    ];


    /**
     * Mendefinisikan relasi ke model User.
     * Satu peminjaman dimiliki oleh satu user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
