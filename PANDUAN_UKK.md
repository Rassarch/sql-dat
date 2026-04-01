# PANDUAN PENGERJAAN UKK — Aplikasi Peminjaman Alat
> Laravel + MySQL | 07.30 – 15.30 | Tulis ulang, jangan copy-paste mentah

---

## TIMELINE 8 JAM

| Jam | Target |
|-----|--------|
| 07.30 – 08.30 | Setup project, database, auth |
| 08.30 – 10.00 | CRUD Kategori + Alat |
| 10.00 – 11.30 | CRUD Peminjaman (Admin) + Pengajuan (Peminjam) |
| 11.30 – 12.30 | Pengembalian + hitung denda |
| 12.30 – 13.00 | ISHOMA |
| 13.00 – 14.00 | Log aktivitas + cetak laporan |
| 14.00 – 14.45 | Test case (screenshot 5 skenario) |
| 14.45 – 15.30 | Laporan singkat + rapikan folder |

---

## JAM 1 — SETUP (07.30 – 08.30)

### 1.1 Buat Project
```bash
laravel new peminjaman-alat
cd peminjaman-alat
```

### 1.2 Konfigurasi .env
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_peminjaman_alat
DB_USERNAME=root
DB_PASSWORD=
```

### 1.3 Import Database
Buka phpMyAdmin → buat database `db_peminjaman_alat` → Import file `peminjaman_alat.sql`

### 1.4 Install Laravel UI (Auth)
```bash
composer require laravel/ui
php artisan ui bootstrap --auth
npm install && npm run dev
```

### 1.5 Sesuaikan Tabel Users
Laravel default pakai tabel `users` dengan kolom `name` dan `email`.
Kita perlu tambah kolom `role`. Edit migration users yang sudah ada:

```bash
php artisan make:migration add_role_to_users_table --table=users
```

Isi migration-nya:
```php
// database/migrations/xxxx_add_role_to_users_table.php
public function up()
{
    Schema::table('users', function (Blueprint $table) {
        $table->enum('role', ['admin', 'petugas', 'peminjam'])->default('peminjam')->after('email');
        $table->tinyInteger('is_active')->default(1)->after('role');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['role', 'is_active']);
    });
}
```

```bash
php artisan migrate
```

### 1.6 Seeder User
```bash
php artisan make:seeder UserSeeder
```

```php
// database/seeders/UserSeeder.php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

public function run()
{
    User::create([
        'name'     => 'Administrator',
        'email'    => 'admin@ukk.com',
        'password' => Hash::make('password'),
        'role'     => 'admin',
    ]);
    User::create([
        'name'     => 'Petugas Satu',
        'email'    => 'petugas@ukk.com',
        'password' => Hash::make('password'),
        'role'     => 'petugas',
    ]);
    User::create([
        'name'     => 'Budi Peminjam',
        'email'    => 'budi@ukk.com',
        'password' => Hash::make('password'),
        'role'     => 'peminjam',
    ]);
}
```

```bash
php artisan db:seed --class=UserSeeder
```

### 1.7 Middleware Role
```bash
php artisan make:middleware RoleMiddleware
```

```php
// app/Http/Middleware/RoleMiddleware.php
public function handle(Request $request, Closure $next, ...$roles)
{
    if (!in_array(auth()->user()->role, $roles)) {
        abort(403, 'Akses ditolak.');
    }
    return $next($request);
}
```

Daftarkan di `app/Http/Kernel.php` bagian `$routeMiddleware`:
```php
'role' => \App\Http\Middleware\RoleMiddleware::class,
```

### 1.8 Redirect setelah Login Berdasarkan Role
Edit `app/Http/Controllers/Auth/LoginController.php`:
```php
protected function authenticated(Request $request, $user)
{
    // Catat log aktivitas login
    \App\Models\LogAktivitas::create([
        'user_id'     => $user->id,
        'aksi'        => 'LOGIN',
        'deskripsi'   => 'User ' . $user->name . ' login ke sistem',
        'ip_address'  => $request->ip(),
    ]);

    switch ($user->role) {
        case 'admin':   return redirect()->route('admin.dashboard');
        case 'petugas': return redirect()->route('petugas.dashboard');
        default:        return redirect()->route('peminjam.dashboard');
    }
}
```

---

## JAM 2 — MODEL & CRUD KATEGORI + ALAT (08.30 – 10.00)

### 2.1 Buat Model
```bash
php artisan make:model Kategori -mcr
php artisan make:model Alat -mcr
php artisan make:model Peminjaman -mcr
php artisan make:model DetailPeminjaman -m
php artisan make:model Pengembalian -mcr
php artisan make:model LogAktivitas -m
```

### 2.2 Model Kategori
```php
// app/Models/Kategori.php
protected $table = 'kategori';
protected $fillable = ['nama_kategori', 'deskripsi'];

public function alat()
{
    return $this->hasMany(Alat::class, 'kategori_id');
}
```

### 2.3 Model Alat
```php
// app/Models/Alat.php
protected $table = 'alat';
protected $fillable = [
    'kategori_id', 'nama_alat', 'kode_alat',
    'deskripsi', 'stok_total', 'stok_tersedia', 'kondisi'
];

public function kategori()
{
    return $this->belongsTo(Kategori::class, 'kategori_id');
}

public function detailPeminjaman()
{
    return $this->hasMany(DetailPeminjaman::class, 'alat_id');
}
```

### 2.4 Model Peminjaman
```php
// app/Models/Peminjaman.php
protected $table = 'peminjaman';
protected $fillable = [
    'kode_pinjam', 'peminjam_id', 'petugas_id',
    'tgl_pinjam', 'tgl_kembali_rencana', 'tgl_kembali_aktual',
    'status', 'catatan'
];

public function peminjam()
{
    return $this->belongsTo(User::class, 'peminjam_id');
}

public function petugas()
{
    return $this->belongsTo(User::class, 'petugas_id');
}

public function detail()
{
    return $this->hasMany(DetailPeminjaman::class, 'peminjaman_id');
}

public function pengembalian()
{
    return $this->hasOne(Pengembalian::class, 'peminjaman_id');
}
```

### 2.5 Model LogAktivitas
```php
// app/Models/LogAktivitas.php
protected $table = 'log_aktivitas';
protected $fillable = [
    'user_id', 'aksi', 'tabel_terkait',
    'id_terkait', 'deskripsi', 'ip_address'
];

public function user()
{
    return $this->belongsTo(User::class);
}
```

### 2.6 Routes — routes/web.php
```php
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LogAktivitasController;

Auth::routes();

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');
    Route::resource('users', UserController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('alat', AlatController::class);
    Route::resource('peminjaman', PeminjamanController::class);
    Route::resource('pengembalian', PengembalianController::class);
    Route::get('log', [LogAktivitasController::class, 'index'])->name('log.index');
    Route::get('laporan', [PeminjamanController::class, 'laporan'])->name('laporan');
});

// Petugas
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', fn() => view('petugas.dashboard'))->name('dashboard');
    Route::get('peminjaman', [PeminjamanController::class, 'indexPetugas'])->name('peminjaman.index');
    Route::post('peminjaman/{id}/setujui', [PeminjamanController::class, 'setujui'])->name('peminjaman.setujui');
    Route::get('pengembalian', [PengembalianController::class, 'indexPetugas'])->name('pengembalian.index');
    Route::post('pengembalian/{id}/proses', [PengembalianController::class, 'proses'])->name('pengembalian.proses');
});

// Peminjam
Route::middleware(['auth', 'role:peminjam'])->prefix('peminjam')->name('peminjam.')->group(function () {
    Route::get('/dashboard', fn() => view('peminjam.dashboard'))->name('dashboard');
    Route::get('alat', [AlatController::class, 'indexPeminjam'])->name('alat.index');
    Route::get('pinjam', [PeminjamanController::class, 'create'])->name('pinjam.create');
    Route::post('pinjam', [PeminjamanController::class, 'store'])->name('pinjam.store');
    Route::get('riwayat', [PeminjamanController::class, 'riwayat'])->name('riwayat');
});
```

### 2.7 KategoriController
```php
// app/Http/Controllers/KategoriController.php
use App\Models\Kategori;
use App\Models\LogAktivitas;

public function index()
{
    $data = Kategori::latest()->paginate(10);
    return view('admin.kategori.index', compact('data'));
}

public function create()
{
    return view('admin.kategori.create');
}

public function store(Request $request)
{
    $request->validate([
        'nama_kategori' => 'required|max:100',
        'deskripsi'     => 'nullable',
    ]);
    $kategori = Kategori::create($request->only('nama_kategori', 'deskripsi'));

    LogAktivitas::create([
        'user_id'      => auth()->id(),
        'aksi'         => 'CREATE',
        'tabel_terkait'=> 'kategori',
        'id_terkait'   => $kategori->id,
        'deskripsi'    => 'Tambah kategori: ' . $kategori->nama_kategori,
        'ip_address'   => request()->ip(),
    ]);

    return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
}

public function edit(Kategori $kategori)
{
    return view('admin.kategori.edit', compact('kategori'));
}

public function update(Request $request, Kategori $kategori)
{
    $request->validate(['nama_kategori' => 'required|max:100']);
    $kategori->update($request->only('nama_kategori', 'deskripsi'));
    return redirect()->route('admin.kategori.index')->with('success', 'Kategori diperbarui.');
}

public function destroy(Kategori $kategori)
{
    $kategori->delete();
    return redirect()->route('admin.kategori.index')->with('success', 'Kategori dihapus.');
}
```

### 2.8 AlatController
```php
// app/Http/Controllers/AlatController.php
use App\Models\Alat;
use App\Models\Kategori;

public function index()
{
    // Eager load + limit — best practice query efisien
    $data = Alat::with('kategori')->latest()->paginate(10);
    return view('admin.alat.index', compact('data'));
}

public function create()
{
    $kategori = Kategori::all();
    return view('admin.alat.create', compact('kategori'));
}

public function store(Request $request)
{
    $request->validate([
        'kategori_id'  => 'required|exists:kategori,id',
        'nama_alat'    => 'required|max:150',
        'kode_alat'    => 'required|unique:alat,kode_alat',
        'stok_total'   => 'required|integer|min:1',
        'kondisi'      => 'required|in:baik,rusak_ringan,rusak_berat',
    ]);

    $data = $request->only([
        'kategori_id','nama_alat','kode_alat','deskripsi','kondisi','stok_total'
    ]);
    $data['stok_tersedia'] = $data['stok_total'];

    Alat::create($data);
    return redirect()->route('admin.alat.index')->with('success', 'Alat berhasil ditambahkan.');
}

public function edit(Alat $alat)
{
    $kategori = Kategori::all();
    return view('admin.alat.edit', compact('alat', 'kategori'));
}

public function update(Request $request, Alat $alat)
{
    $request->validate([
        'nama_alat'  => 'required|max:150',
        'kode_alat'  => 'required|unique:alat,kode_alat,' . $alat->id,
        'stok_total' => 'required|integer|min:1',
        'kondisi'    => 'required|in:baik,rusak_ringan,rusak_berat',
    ]);
    $alat->update($request->only([
        'kategori_id','nama_alat','kode_alat','deskripsi','kondisi','stok_total'
    ]));
    return redirect()->route('admin.alat.index')->with('success', 'Alat diperbarui.');
}

public function destroy(Alat $alat)
{
    $alat->delete();
    return redirect()->route('admin.alat.index')->with('success', 'Alat dihapus.');
}

// Untuk peminjam: lihat daftar alat tersedia
public function indexPeminjam()
{
    $data = Alat::with('kategori')
                ->where('stok_tersedia', '>', 0)
                ->where('kondisi', 'baik')
                ->paginate(10);
    return view('peminjam.alat', compact('data'));
}
```

---

## JAM 3 — CRUD PEMINJAMAN (10.00 – 11.30)

### 3.1 PeminjamanController
```php
// app/Http/Controllers/PeminjamanController.php
use App\Models\Peminjaman;
use App\Models\DetailPeminjaman;
use App\Models\Alat;
use App\Models\User;
use App\Models\LogAktivitas;
use Illuminate\Support\Facades\DB;

// Admin: lihat semua peminjaman
public function index()
{
    $data = Peminjaman::with(['peminjam', 'detail.alat'])
                      ->latest()->paginate(10);
    return view('admin.peminjaman.index', compact('data'));
}

// Peminjam: buat pengajuan
public function create()
{
    $alat = Alat::where('stok_tersedia', '>', 0)->get();
    return view('peminjam.pinjam', compact('alat'));
}

public function store(Request $request)
{
    $request->validate([
        'tgl_kembali_rencana' => 'required|date|after:today',
        'alat_id'             => 'required|array',
        'jumlah'              => 'required|array',
        'catatan'             => 'nullable|string',
    ]);

    DB::beginTransaction();
    try {
        // Generate kode unik
        $kode = 'PNJ-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));

        $peminjaman = Peminjaman::create([
            'kode_pinjam'          => $kode,
            'peminjam_id'          => auth()->id(),
            'tgl_pinjam'           => today(),
            'tgl_kembali_rencana'  => $request->tgl_kembali_rencana,
            'status'               => 'menunggu',
            'catatan'              => $request->catatan,
        ]);

        foreach ($request->alat_id as $i => $alatId) {
            $jumlah = $request->jumlah[$i];
            $alat   = Alat::findOrFail($alatId);

            if ($alat->stok_tersedia < $jumlah) {
                throw new \Exception('Stok alat ' . $alat->nama_alat . ' tidak mencukupi.');
            }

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
            'ip_address'    => $request->ip(),
        ]);

        DB::commit();
        return redirect()->route('peminjam.riwayat')->with('success', 'Peminjaman berhasil diajukan!');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
}

// Petugas: setujui peminjaman
public function setujui($id)
{
    DB::beginTransaction();
    try {
        $peminjaman = Peminjaman::with('detail')->findOrFail($id);

        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Status tidak valid untuk disetujui.');
        }

        // Kurangi stok
        foreach ($peminjaman->detail as $d) {
            $alat = Alat::findOrFail($d->alat_id);
            if ($alat->stok_tersedia < $d->jumlah) {
                throw new \Exception('Stok tidak mencukupi saat persetujuan.');
            }
            $alat->decrement('stok_tersedia', $d->jumlah);
        }

        $peminjaman->update([
            'status'     => 'disetujui',
            'petugas_id' => auth()->id(),
        ]);

        DB::commit();
        return back()->with('success', 'Peminjaman disetujui.');
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
}

// Peminjam: lihat riwayat
public function riwayat()
{
    $data = Peminjaman::with(['detail.alat', 'pengembalian'])
                      ->where('peminjam_id', auth()->id())
                      ->latest()->paginate(10);
    return view('peminjam.riwayat', compact('data'));
}

// Cetak laporan (Admin)
public function laporan()
{
    $data = Peminjaman::with(['peminjam', 'detail.alat', 'pengembalian'])
                      ->latest()->get();
    return view('admin.laporan', compact('data'));
}
```

---

## JAM 4 — PENGEMBALIAN + DENDA (11.30 – 12.30)

### 4.1 PengembalianController
```php
// app/Http/Controllers/PengembalianController.php
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Alat;
use Illuminate\Support\Facades\DB;

public function indexPetugas()
{
    $data = Peminjaman::with(['peminjam', 'detail.alat'])
                      ->whereIn('status', ['disetujui', 'terlambat'])
                      ->paginate(10);
    return view('petugas.pengembalian', compact('data'));
}

public function proses(Request $request, $id)
{
    $request->validate([
        'tgl_kembali'    => 'required|date',
        'denda_per_hari' => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();
    try {
        $peminjaman = Peminjaman::with('detail')->findOrFail($id);
        $tglRencana = $peminjaman->tgl_kembali_rencana;
        $tglAktual  = $request->tgl_kembali;

        // Hitung denda
        $hariTerlambat = max(0, now()->parse($tglAktual)->diffInDays($tglRencana, false) * -1);
        $totalDenda    = $hariTerlambat * $request->denda_per_hari;

        Pengembalian::create([
            'peminjaman_id' => $peminjaman->id,
            'petugas_id'    => auth()->id(),
            'tgl_kembali'   => $tglAktual,
            'hari_terlambat'=> $hariTerlambat,
            'denda_per_hari'=> $request->denda_per_hari,
            'total_denda'   => $totalDenda,
            'status_denda'  => $totalDenda > 0 ? 'belum_bayar' : 'lunas',
        ]);

        // Kembalikan stok
        foreach ($peminjaman->detail as $d) {
            Alat::find($d->alat_id)->increment('stok_tersedia', $d->jumlah);
        }

        $peminjaman->update([
            'status'              => 'dikembalikan',
            'tgl_kembali_aktual'  => $tglAktual,
        ]);

        DB::commit();
        $pesan = $hariTerlambat > 0
            ? "Terlambat {$hariTerlambat} hari. Denda: Rp " . number_format($totalDenda, 0, ',', '.')
            : 'Pengembalian tepat waktu.';
        return back()->with('success', $pesan);

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', $e->getMessage());
    }
}
```

---

## JAM 5 — LOG & LAPORAN (13.00 – 14.00)

### 5.1 LogAktivitasController
```php
// app/Http/Controllers/LogAktivitasController.php
use App\Models\LogAktivitas;

public function index()
{
    $data = LogAktivitas::with('user')->latest()->paginate(20);
    return view('admin.log', compact('data'));
}
```

### 5.2 Logout (tambahkan log)
Edit `app/Http/Controllers/Auth/LoginController.php`, tambahkan:
```php
protected function loggedOut(Request $request)
{
    // Log sudah dicatat sebelum session dihapus via event
}
```
Atau lebih simpel, override method `logout`:
```php
public function logout(Request $request)
{
    \App\Models\LogAktivitas::create([
        'user_id'    => auth()->id(),
        'aksi'       => 'LOGOUT',
        'deskripsi'  => 'User ' . auth()->user()->name . ' logout',
        'ip_address' => $request->ip(),
    ]);
    $this->guard()->logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
}
```

---

## JAM 6 — TEST CASE + SCREENSHOT (14.00 – 14.45)

Lakukan dan screenshot setiap skenario ini:

| # | Skenario | Langkah | Hasil Diharapkan |
|---|----------|---------|-----------------|
| 1 | Login salah | Masukkan password salah | Gagal, muncul notifikasi error |
| 2 | Login 3 role | Login admin/petugas/peminjam | Redirect ke dashboard masing-masing |
| 3 | Tambah alat | Admin tambah alat baru | Data muncul di tabel alat |
| 4 | Pinjam alat | Peminjam ajukan pinjam | Status "menunggu" di riwayat |
| 5 | Setujui + kembalikan | Petugas setujui lalu proses kembali | Denda terhitung, stok bertambah |

---

## JAM 7 — LAPORAN SINGKAT (14.45 – 15.30)

Buat file `LAPORAN.md` atau dokumen Word berisi:

```
## Laporan Evaluasi Singkat — Aplikasi Peminjaman Alat

### A. Fitur yang Berjalan Baik
- Login 3 level user (Admin, Petugas, Peminjam)
- CRUD Kategori
- CRUD Alat (dengan validasi stok)
- Pengajuan Peminjaman oleh Peminjam
- Persetujuan Peminjaman oleh Petugas
- Proses Pengembalian + Hitung Denda Otomatis
- Log Aktivitas (login, logout, CRUD)
- Database: Stored Procedure, Function, Trigger, Commit/Rollback

### B. Bug yang Belum Diperbaiki
- [tulis jujur yang memang belum selesai]

### C. Rencana Pengembangan
- Notifikasi email saat peminjaman disetujui
- Export laporan ke PDF/Excel
- Fitur upload foto kondisi alat saat pengembalian
```

---

## TIPS PENTING

**Kalau macet/error:**
1. Cek `storage/logs/laravel.log` — error pasti ada di sana
2. Cek apakah `php artisan migrate` sudah jalan
3. Cek `.env` DB_DATABASE sudah benar
4. Jalankan `php artisan config:clear` kalau perubahan .env tidak terbaca

**Kalau ditanya penguji:**
- "Kenapa pakai `DB::beginTransaction()`?" → Untuk memastikan konsistensi data, kalau ada error di tengah proses maka `rollBack()` akan membatalkan semua perubahan
- "Apa itu eager loading?" → `with('relasi')` untuk mencegah N+1 query problem
- "Kenapa pakai `paginate(10)`?" → Best practice untuk data besar, agar tidak load semua data sekaligus

**Urutan prioritas kalau waktu mepet:**
1. Login 3 role ✅ (wajib jalan)
2. CRUD Alat ✅ (paling terlihat)
3. Ajukan + Setujui Peminjaman ✅
4. Pengembalian + Denda ✅
5. Log Aktivitas (bisa dikerjakan terakhir)
6. Cetak Laporan (kalau sempat)
