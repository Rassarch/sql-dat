<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Menampilkan Dashboard khusus Admin
     */
    public function admin()
    {
        // Mengambil data untuk Statistik Card
        $totalAlat = \App\Models\Alat::count();
        $menunggu  = \App\Models\Peminjaman::where('status', 'menunggu')->count();
        $dipinjam  = \App\Models\Peminjaman::whereIn('status', ['disetujui', 'dipinjam'])->count();
        $totalUser = \App\Models\User::count();

        // Mengambil 5 Peminjaman Terbaru untuk Tabel
        $peminjamanTerbaru = \App\Models\Peminjaman::with('peminjam')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totalAlat', 'menunggu', 'dipinjam', 'totalUser', 'peminjamanTerbaru'));
    }

    /**
     * Menampilkan Dashboard khusus Petugas
     */
    public function petugas()
    {
        $menunggu  = Peminjaman::where('status', 'menunggu')->count();
        $dipinjam  = Peminjaman::whereIn('status', ['disetujui', 'dipinjam'])->count();
        $terlambat = Peminjaman::whereIn('status', ['disetujui', 'dipinjam'])
                               ->whereDate('tgl_kembali_rencana', '<', Carbon::today())
                               ->count();

        $antrian = Peminjaman::with('peminjam')
                             ->where('status', 'menunggu')
                             ->latest()
                             ->take(5)
                             ->get();

        return view('petugas.dashboard', compact('menunggu', 'dipinjam', 'terlambat', 'antrian'));
    }

    /**
     * Menampilkan Dashboard khusus Peminjam
     */
    public function peminjam()
    {
        $userId = auth()->id();

        $menunggu     = Peminjaman::where('peminjam_id', $userId)->where('status', 'menunggu')->count();
        $dipinjam     = Peminjaman::where('peminjam_id', $userId)->whereIn('status', ['disetujui', 'dipinjam'])->count();
        $dikembalikan = Peminjaman::where('peminjam_id', $userId)->where('status', 'dikembalikan')->count();

        $alatTersedia = Alat::where('stok_tersedia', '>', 0)->count();

        return view('peminjam.dashboard', compact('menunggu', 'dipinjam', 'dikembalikan', 'alatTersedia'));
    }
}
