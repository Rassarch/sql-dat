<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Kategori;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Peminjaman::with(['peminjam', 'detail.alat'])->latest()->paginate(10);
        return view('admin.peminjaman.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $alat = Alat::where('stok_tersedia', '>', 0)->get();
        return view('peminjam.pinjam', compact('alat'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tgl_kembali_rencana' => 'required|date|after:today',
            'alat_id'             => 'required|array',
            'alat_id.*'           => 'exists:alat,id',
            'jumlah'              => 'required|array',
            'jumlah.*'            => 'required|integer|min:1',
            'catatan'             => 'nullable|max:255',
        ]);
        if (count($request->alat_id) !== count($request->jumlah)) {
            return back()->with('error', 'Data alat dan jumlah tidak sinkron. Silakan coba lagi.');
        }

        DB::beginTransaction();
        try {
            $kode = 'PNJ-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

            $peminjaman = Peminjaman::create([
                'kode_pinjam'         => $kode,
                'peminjam_id'         => auth()->id(),
                'tgl_pinjam'          => today(),
                'tgl_kembali_rencana' => $request->tgl_kembali_rencana,
                'status'              => 'menunggu',
                'catatan'             => $request->catatan,
            ]);

            foreach ($request->alat_id as $i => $alatId) {
                $jumlah = $request->jumlah[$i];

                // lockForUpdate() untuk mengunci row agar tidak ada bentrok data di waktu yg sama (Advanced Anti-Race Condition)
                $alat = Alat::where('id', $alatId)->lockForUpdate()->firstOrFail();

                if ($alat->stok_tersedia < $jumlah) {
                    throw new \Exception('Stok alat ' . $alat->nama_alat . ' tidak mencukupi. (Sisa: ' . $alat->stok_tersedia . ')');
                }
                $alat->decrement('stok_tersedia', $jumlah);

                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'alat_id'       => $alatId,
                    'jumlah'        => $jumlah,
                ]);
            }

            LogAktivitas::create([
                'user_id'       => auth()->id(),
                'aksi'          => 'AJUKAN PINJAM',
                'tabel_terkait' => 'peminjaman',
                'id_terkait'    => $peminjaman->id,
                'deskripsi'     => 'Pengajuan peminjaman ' . $kode,
                'ip_address'    => request()->ip(),
            ]);

            DB::commit();
            return redirect()->route('peminjam.riwayat')->with('success', 'Peminjaman berhasil diajukan dan stok alat telah di-booking.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Setujui Peminjaman oleh Petugas
     */
    public function setujui($id)
    {
        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::findOrFail($id);

            if ($peminjaman->status !== 'menunggu') {
                return back()->with('error', 'Status tidak valid untuk disetujui.');
            }

            $peminjaman->update([
                'status'     => 'disetujui',
                'petugas_id' => auth()->id(),
            ]);

            // Log Aktivitas untuk Petugas agar tercatat
            LogAktivitas::create([
                'user_id'       => auth()->id(),
                'aksi'          => 'UPDATE STATUS',
                'tabel_terkait' => 'peminjaman',
                'id_terkait'    => $peminjaman->id,
                'deskripsi'     => 'Menyetujui peminjaman ' . $peminjaman->kode_pinjam,
                'ip_address'    => request()->ip(),
            ]);

            DB::commit();
            return back()->with('success', 'Peminjaman disetujui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Tolak Peminjaman oleh Petugas
     */
    public function tolak(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $peminjaman = Peminjaman::with('detail')->findOrFail($id);

            if ($peminjaman->status !== 'menunggu') {
                return back()->with('error', 'Status tidak valid untuk ditolak.');
            }

            // KEMBALIKAN STOK ALAT YANG SEBELUMNYA DI-BOOKING
            foreach ($peminjaman->detail as $d) {
                Alat::where('id', $d->alat_id)->increment('stok_tersedia', $d->jumlah);
            }

            $peminjaman->update([
                'status'     => 'ditolak',
                'petugas_id' => auth()->id(),
                'catatan'    => $request->alasan_tolak ?? 'Ditolak oleh petugas', // Opsional jika ada input alasan
            ]);

            // Log Aktivitas
            LogAktivitas::create([
                'user_id'       => auth()->id(),
                'aksi'          => 'UPDATE STATUS',
                'tabel_terkait' => 'peminjaman',
                'id_terkait'    => $peminjaman->id,
                'deskripsi'     => 'Menolak peminjaman ' . $peminjaman->kode_pinjam,
                'ip_address'    => request()->ip(),
            ]);

            DB::commit();
            return back()->with('success', 'Peminjaman berhasil ditolak dan stok dikembalikan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function riwayat()
    {
        $data = Peminjaman::with(['detail.alat', 'pengembalian'])->where('peminjam_id', auth()->id())->latest()->paginate(10);
        return view('peminjam.riwayat', compact('data'));
    }

    /**
     * Laporan Semua Transaksi
     */
    public function laporan()
    {
        $data = Peminjaman::with(['peminjam', 'detail.alat', 'pengembalian'])->latest()->get();
        return view('petugas.laporan', compact('data'));
    }

    /**
     * Menampilkan Peminjaman untuk Petugas (Menunggu)
     */
    public function indexPetugas()
    {
        $data = Peminjaman::with(['peminjam', 'detail.alat'])
            ->where('status', 'menunggu')
            ->latest()
            ->paginate(10);

        return view('petugas.peminjaman', compact('data'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Peminjaman $peminjaman)
    {
        //
    }
}
