<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alat';
    protected $fillable = [
        'kategori_id', 'nama_alat', 'kode_alat',
        'deskripsi', 'stok_total', 'stok_tersedia', 'kondisi'
    ];

    public function kategori() {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function detailPeminjaman() {
        return $this->hasMany(DetailPeminjaman::class, 'alat_id');
    }
}
