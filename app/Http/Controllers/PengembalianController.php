<?php

namespace App\Http\Controllers;

use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Alat;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    /**
     * Tampilan Log Pengembalian untuk Admin
     */
    public function index()
    {
        $data = Pengembalian::with(['peminjaman.peminjam', 'peminjaman.detail.alat'])
            ->latest()
            ->paginate(10);

        return view('admin.pengembalian.index', compact('data'));
    }

    /**
     * Tampilan Daftar yang Harus Dikembalikan untuk Petugas
     */
    public function indexPetugas()
    {
        // Petugas memproses alat yang statusnya 'disetujui' (sudah diambil) atau 'terlambat'
        $data = Peminjaman::with(['peminjam', 'detail.alat'])
            ->whereIn('status', ['disetujui', 'dipinjam', 'terlambat'])
            ->latest()
            ->paginate(10);

        return view('petugas.pengembalian', compact('data'));
    }

    public function indexPeminjam()
    {
        // Data peminjaman milik user yang login yang statusnya belum dikembalikan
        $data = Peminjaman::with('detail.alat')
            ->where('peminjam_id', auth()->id())
            ->whereIn('status', ['disetujui', 'dipinjam', 'terlambat'])
            ->latest()
            ->get();

        return view('peminjam.pengembalian', compact('data'));
    }

    /**
     * Eksekusi Pengembalian oleh Petugas
     */
    public function proses(Request $request, $id)
    {
        $request->validate([
            'tgl_kembali' => 'required|date',
            'denda_per_hari' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::with('detail')->findOrFail($id);
            $tglRencana = Carbon::parse($peminjaman->tgl_kembali_rencana)->startOfDay();
            $tglAktual  = Carbon::parse($request->tgl_kembali)->startOfDay();

            // Hitung selisih hari (jika aktual > rencana, maka terlambat)
            $hariTerlambat = 0;
            if ($tglAktual->gt($tglRencana)) {
                $hariTerlambat = $tglAktual->diffInDays($tglRencana);
            }

            $totalDenda = $hariTerlambat * $request->denda_per_hari;

            // 1. Buat Record Pengembalian
            Pengembalian::create([
                'peminjaman_id'  => $peminjaman->id,
                'petugas_id'     => auth()->id(),
                'tgl_kembali'    => $tglAktual,
                'hari_terlambat' => $hariTerlambat,
                'denda_per_hari' => $request->denda_per_hari,
                'total_denda'    => $totalDenda,
                'status_denda'   => $totalDenda > 0 ? 'belum_bayar' : 'lunas',
            ]);

            // 2. Balikin Stok Alat ke Gudang
            foreach ($peminjaman->detail as $d) {
                Alat::where('id', $d->alat_id)->increment('stok_tersedia', $d->jumlah);
            }

            // 3. Update Status Peminjaman
            $peminjaman->update([
                'status' => 'dikembalikan',
                'tgl_kembali_aktual' => $tglAktual,
            ]);

            // 4. Catat Log
            LogAktivitas::create([
                'user_id'       => auth()->id(),
                'aksi'          => 'UPDATE STATUS',
                'tabel_terkait' => 'pengembalian',
                'id_terkait'    => $peminjaman->id,
                'deskripsi'     => 'Memproses pengembalian ' . $peminjaman->kode_pinjam . ($hariTerlambat > 0 ? " (Terlambat $hariTerlambat hari)" : ' (Tepat Waktu)'),
                'ip_address'    => request()->ip(),
            ]);

            DB::commit();

            $pesan = "Alat berhasil dikembalikan. ";
            $pesan .= $hariTerlambat > 0 ? "Terlambat {$hariTerlambat} hari (Denda: Rp ".number_format($totalDenda,0,',','.').")" : "Tepat waktu.";

            return back()->with('success', $pesan);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses: ' . $e->getMessage());
        }
    }

    /**
     * Pelunasan Denda oleh Admin
     */
    public function update(Request $request, $id)
    {
        $pengembalian = Pengembalian::findOrFail($id);

        $pengembalian->update([
            'status_denda' => $request->status_denda // 'lunas'
        ]);

        return back()->with('success', 'Status denda berhasil diperbarui.');
    }
}
