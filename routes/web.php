    <?php

    use App\Http\Controllers\ProfileController;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\KategoriController;
    use App\Http\Controllers\AlatController;
    use App\Http\Controllers\PeminjamanController;
    use App\Http\Controllers\PengembalianController;
    use App\Http\Controllers\UserController;
    use App\Http\Controllers\LogAktivitasController;
    use App\Http\Controllers\DashboardController;

    Route::get('/', function () {
        if (auth()->check()) {
            switch (auth()->user()->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'petugas':
                    return redirect()->route('petugas.dashboard');
                default:
                    return redirect()->route('peminjam.dashboard');
            }
        }
        return redirect()->route('login');
    });


    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    // Admin
    Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
        Route::resource('users', UserController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('alat', AlatController::class);
        Route::resource('peminjaman', PeminjamanController::class);
        Route::resource('pengembalian', PengembalianController::class);
        Route::get('log', [LogAktivitasController::class, 'index'])->name('log.index');
        });

        // Petugas
        Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'petugas'])->name('dashboard');
            Route::get('peminjaman', [PeminjamanController::class, 'indexPetugas'])->name('peminjaman.index');
            Route::post('peminjaman/{id}/setujui', [PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
            Route::get('pengembalian', [PengembalianController::class, 'indexPetugas'])->name('pengembalian.index');
            Route::post('pengembalian/{id}/proses', [PengembalianController::class, 'proses'])->name('pengembalian.proses');
            Route::get('laporan', [PeminjamanController::class, 'laporan'])->name('laporan');
    });

    // Peminjam
    Route::middleware(['auth', 'role:peminjam'])->prefix('peminjam')->name('peminjam.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'peminjam'])->name('dashboard');
        Route::get('alat', [AlatController::class, 'indexPeminjam'])->name('alat.index');
        Route::get('pinjam', [PeminjamanController::class, 'create'])->name('pinjam.create');
        Route::post('pinjam', [PeminjamanController::class, 'store'])->name('pinjam.store');
        Route::get('riwayat', [PeminjamanController::class, 'riwayat'])->name('riwayat');
        Route::get('pengembalian', [PengembalianController::class, 'indexPeminjam'])->name('pengembalian.index');
        Route::post('pengembalian/{id}/proses', [PengembalianController::class, 'proses'])->name('pengembalian.proses');
    });

    require __DIR__ . '/auth.php';
