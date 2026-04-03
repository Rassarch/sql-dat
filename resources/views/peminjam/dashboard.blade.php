@extends('layouts.app')
@section('title', 'Dashboard Peminjam')

@section('content')
<div class="row mt-4">
    <div class="col-12 mb-4">
        <h4 class="fw-semibold mb-1">
            <i class="ti ti-layout-dashboard me-2"></i>
            Halo, {{ auth()->user()->nama ?? auth()->user()->name }}!
        </h4>
        <p class="text-muted mb-0">Selamat datang di Aplikasi Peminjaman Alat. Ada yang ingin kamu pinjam hari ini?</p>
    </div>
</div>

{{-- Stat Cards (Tema diselaraskan dengan Petugas & Admin) --}}
<div class="row">
    <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card shadow-none border h-100 hover-effect">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                    <i class="ti ti-clock fs-5 text-warning"></i>
                </div>
                <div>
                    <h4 class="fw-semibold mb-0">{{ $menunggu ?? 0 }}</h4>
                    <p class="mb-0 text-muted fs-3">Menunggu ACC</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card shadow-none border h-100 hover-effect">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                    <i class="ti ti-clipboard-check fs-5 text-primary"></i>
                </div>
                <div>
                    <h4 class="fw-semibold mb-0">{{ $dipinjam ?? 0 }}</h4>
                    <p class="mb-0 text-muted fs-3">Sedang Dipinjam</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card shadow-none border h-100 hover-effect">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                    <i class="ti ti-check fs-5 text-success"></i>
                </div>
                <div>
                    <h4 class="fw-semibold mb-0">{{ $dikembalikan ?? 0 }}</h4>
                    <p class="mb-0 text-muted fs-3">Sudah Kembali</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3 mb-4">
        <div class="card shadow-none border h-100 hover-effect">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                    <i class="ti ti-tools fs-5 text-info"></i>
                </div>
                <div>
                    <h4 class="fw-semibold mb-0">{{ $alatTersedia ?? 0 }}</h4>
                    <p class="mb-0 text-muted fs-3">Alat Tersedia</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Quick Action Cards --}}
<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-none border h-100 bg-primary bg-opacity-10 hover-effect">
            <div class="card-body text-center py-5">
                <div class="d-inline-block p-3 bg-primary rounded-circle mb-3 text-white shadow-sm">
                    <i class="ti ti-plus fs-2"></i>
                </div>
                <h5 class="fw-semibold text-primary">Ajukan Peminjaman</h5>
                <p class="text-muted small mb-4">Pilih alat yang kamu butuhkan dan tentukan tanggal kembalinya.</p>
                <a href="{{ route('peminjam.pinjam.create') }}" class="btn btn-primary px-4 shadow-sm">
                    <i class="ti ti-send me-1"></i> Ajukan Sekarang
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-4">
        <div class="card shadow-none border h-100 bg-secondary bg-opacity-10 hover-effect">
            <div class="card-body text-center py-5">
                <div class="d-inline-block p-3 bg-secondary rounded-circle mb-3 text-white shadow-sm">
                    <i class="ti ti-history fs-2"></i>
                </div>
                <h5 class="fw-semibold text-secondary">Riwayat Peminjaman</h5>
                <p class="text-muted small mb-4">Cek status pengajuanmu dan pantau histori peminjaman alat.</p>
                <a href="{{ route('peminjam.riwayat') }}" class="btn btn-secondary px-4 shadow-sm">
                    <i class="ti ti-list me-1"></i> Lihat Riwayat
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    /* Efek hover untuk interaktivitas */
    .hover-effect { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .hover-effect:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important;
    }
</style>
@endsection
