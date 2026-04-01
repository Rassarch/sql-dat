<?php
// ============================================================
// TAMBAHAN METHOD CONTROLLER — salin ke controller masing-masing
// ============================================================

// ============================================================
// app/Http/Controllers/UserController.php
// ============================================================

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $data = User::latest()->paginate(10);
        return view('admin.users.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role'     => 'required|in:admin,petugas,peminjam',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return back()->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'  => 'required|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role'  => 'required|in:admin,petugas,peminjam',
        ]);

        $data = $request->only('name', 'email', 'role', 'is_active');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);
        return redirect()->route('admin.users.index')->with('success', 'User diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Tidak bisa hapus akun sendiri.');
        }
        $user->delete();
        return back()->with('success', 'User dihapus.');
    }
}


// ============================================================
// Dashboard Admin — tambahkan method ini di controller terpisah
// atau buat DashboardController
// ============================================================
// php artisan make:controller DashboardController

// app/Http/Controllers/DashboardController.php

/*
namespace App\Http\Controllers;
use App\Models\{Alat, Peminjaman, User};

class DashboardController extends Controller
{
    public function admin()
    {
        return view('admin.dashboard', [
            'totalAlat'         => Alat::count(),
            'totalUser'         => User::count(),
            'menunggu'          => Peminjaman::where('status', 'menunggu')->count(),
            'dipinjam'          => Peminjaman::where('status', 'disetujui')->count(),
            'peminjamanTerbaru' => Peminjaman::with('peminjam')->latest()->limit(5)->get(),
        ]);
    }

    public function petugas()
    {
        return view('petugas.dashboard', [
            'menunggu'  => Peminjaman::where('status', 'menunggu')->count(),
            'dipinjam'  => Peminjaman::where('status', 'disetujui')->count(),
            'terlambat' => Peminjaman::where('status', 'terlambat')->count(),
            'antrian'   => Peminjaman::with('peminjam')
                            ->where('status', 'menunggu')->latest()->limit(5)->get(),
        ]);
    }

    public function peminjam()
    {
        $userId = auth()->id();
        return view('peminjam.dashboard', [
            'menunggu'      => Peminjaman::where('peminjam_id', $userId)->where('status', 'menunggu')->count(),
            'dipinjam'      => Peminjaman::where('peminjam_id', $userId)->where('status', 'disetujui')->count(),
            'dikembalikan'  => Peminjaman::where('peminjam_id', $userId)->where('status', 'dikembalikan')->count(),
            'alatTersedia'  => Alat::where('stok_tersedia', '>', 0)->count(),
        ]);
    }
}
*/


// ============================================================
// Update routes/web.php — ganti fn() => view() dengan DashboardController
// ============================================================
/*
use App\Http\Controllers\DashboardController;

// Ganti baris dashboard di masing-masing group:
Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');   // admin
Route::get('/dashboard', [DashboardController::class, 'petugas'])->name('dashboard'); // petugas
Route::get('/dashboard', [DashboardController::class, 'peminjam'])->name('dashboard');// peminjam
*/


// ============================================================
// Tambahan di PeminjamanController — method update untuk admin (setujui/tolak)
// ============================================================
/*
// Tambahkan method ini ke PeminjamanController yang sudah ada:

public function update(Request $request, $id)
{
    $peminjaman = Peminjaman::with('detail')->findOrFail($id);
    $aksi = $request->input('aksi');

    if ($aksi === 'setujui') {
        DB::beginTransaction();
        try {
            foreach ($peminjaman->detail as $d) {
                $alat = Alat::findOrFail($d->alat_id);
                if ($alat->stok_tersedia < $d->jumlah) {
                    throw new \Exception('Stok tidak mencukupi.');
                }
                $alat->decrement('stok_tersedia', $d->jumlah);
            }
            $peminjaman->update(['status' => 'disetujui', 'petugas_id' => auth()->id()]);
            DB::commit();
            return back()->with('success', 'Peminjaman disetujui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    if ($aksi === 'tolak') {
        $peminjaman->update(['status' => 'ditolak', 'petugas_id' => auth()->id()]);
        return back()->with('success', 'Peminjaman ditolak.');
    }
}

// Method indexPetugas untuk petugas melihat daftar peminjaman
public function indexPetugas()
{
    $data = Peminjaman::with(['peminjam', 'detail.alat'])
                      ->where('status', 'menunggu')
                      ->latest()->paginate(10);
    return view('petugas.peminjaman', compact('data'));
}
*/
