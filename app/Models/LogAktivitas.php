<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    public $timestamps = false;

    protected $table = 'log_aktivitas';
    protected $fillable = [
        'user_id', 'aksi', 'tabel_terkait', 'id_terkait', 'deskripsi', 'ip_address', 'waktu'
     ];

     const CREATED_AT = 'waktu';
     const UPDATED_AT = null;

     public function user() {
        return $this->belongsTo(User::class, 'user_id');
     }
}
