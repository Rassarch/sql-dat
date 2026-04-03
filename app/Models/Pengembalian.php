<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    // Nama tabel (kalau tidak sesuai konvensi jamak)
    protected $table = 'pengembalian';

    // Kolom yang boleh diisi mass-assignment
    protected $fillable = [
        'peminjaman_id',
        'petugas_id',
        'tgl_kembali',
        'hari_terlambat',
        'denda_per_hari',
        'total_denda',
        'status_denda',
        'catatan'
    ];

    // Relasi ke peminjaman
    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }

    // Relasi ke user (petugas)
    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
