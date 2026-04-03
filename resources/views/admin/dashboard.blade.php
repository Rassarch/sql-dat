@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<div class="row mt-4">
    <div class="col-12 mb-4">
        <h4 class="fw-semibold mb-1">
            <i class="ti ti-layout-dashboard me-2"></i>Dashboard Admin
        </h4>
        <p class="text-muted mb-0">Ikhtisar sistem dan aktivitas peminjaman seluruh pengguna.</p>
    </div>
</div>

{{-- Stat Cards --}}
<div class="row">
    <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card shadow-none border h-100 hover-effect">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-primary bg-opacity-10 rounded-circle">
                    <i class="ti ti-tools fs-6 text-primary"></i>
                </div>
                <div>
                    <h4 class="fw-semibold mb-0">{{ $totalAlat ?? 0 }}</h4>
                    <p class="mb-0 text-muted fs-3">Total Alat</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card shadow-none border h-100 hover-effect">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-warning bg-opacity-10 rounded-circle">
                    <i class="ti ti-clock fs-6 text-warning"></i>
                </div>
                <div>
                    <h4 class="fw-semibold mb-0">{{ $menunggu ?? 0 }}</h4>
                    <p class="mb-0 text-muted fs-3">Menunggu</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card shadow-none border h-100 hover-effect">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-success bg-opacity-10 rounded-circle">
                    <i class="ti ti-clipboard-check fs-6 text-success"></i>
                </div>
                <div>
                    <h4 class="fw-semibold mb-0">{{ $dipinjam ?? 0 }}</h4>
                    <p class="mb-0 text-muted fs-3">Dipinjam</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card shadow-none border h-100 hover-effect">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-danger bg-opacity-10 rounded-circle">
                    <i class="ti ti-users fs-6 text-danger"></i>
                </div>
                <div>
                    <h4 class="fw-semibold mb-0">{{ $totalUser ?? 0 }}</h4>
                    <p class="mb-0 text-muted fs-3">Total User</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Peminjaman Terbaru (Gaya Products Performance) --}}
<div class="row">
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-body">
                <div class="d-md-flex align-items-center mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">Peminjaman Terbaru</h4>
                        <p class="card-subtitle text-muted mb-0">Aktivitas peminjaman terakhir di sistem</p>
                    </div>
                    <div class="ms-auto mt-3 mt-md-0">
                        <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                </div>

                <div class="table-responsive mt-2">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted">Peminjam</th>
                                <th scope="col" class="px-0 text-muted">Waktu Pinjam</th>
                                <th scope="col" class="px-0 text-muted text-end">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($peminjamanTerbaru ?? [] as $p)
                                <tr>
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($p->peminjam->nama ?? 'U') }}&background=random&color=fff"
                                                 class="rounded-circle" width="40" alt="avatar" />
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bolder">{{ $p->peminjam->nama ?? $p->peminjam->name ?? 'User Tidak Diketahui' }}</h6>
                                                <span class="text-muted small"><code>{{ $p->kode_pinjam }}</code></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-0 text-muted">
                                        {{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }}
                                    </td>
                                    <td class="px-0 text-end">
                                        @php
                                            $badge = [
                                                'menunggu'     => 'warning',
                                                'disetujui'    => 'info',
                                                'dipinjam'     => 'primary',
                                                'dikembalikan' => 'success',
                                                'ditolak'      => 'danger',
                                            ][$p->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $badge }} bg-opacity-10 text-{{ $badge }} border border-{{ $badge }} border-opacity-25">
                                            {{ ucfirst($p->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5 text-muted">
                                        <i class="ti ti-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .hover-effect { transition: all 0.2s ease-in-out; }
    .hover-effect:hover { transform: translateY(-4px); box-shadow: 0 4px 15px rgba(0,0,0,0.05) !important; }
</style>
@endsection
