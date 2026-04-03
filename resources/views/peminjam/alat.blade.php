@extends('layouts.app')
@section('title', 'Katalog Alat')

@section('content')
<div class="row mt-4">

    {{-- Header Section --}}
    <div class="col-12 mb-4">
        <div class="card border shadow-none mb-0">
            <div class="card-body">
                <div class="d-md-flex align-items-center">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">
                            <i class="ti ti-tools me-2 text-primary"></i>Katalog Alat
                        </h4>
                        <p class="card-subtitle text-muted mb-0">Cari, cek stok, dan pilih alat yang ingin kamu pinjam.</p>
                    </div>
                    <div class="ms-auto mt-3 mt-md-0">
                        <a href="{{ route('peminjam.pinjam.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
                            <i class="ti ti-plus"></i> Ajukan Peminjaman
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Grid Alat --}}
    <div class="col-12">
        <div class="row">
            @forelse($data as $alat)
                <div class="col-sm-6 col-lg-4 col-xl-3 mb-4">
                    <div class="card shadow-none border h-100 hover-effect d-flex flex-column">
                        <div class="card-body p-4 d-flex flex-column h-100">

                            {{-- Top: Kode & Stok --}}
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-light text-dark border border-secondary border-opacity-25">
                                    <code>{{ $alat->kode_alat }}</code>
                                </span>
                                @if($alat->stok_tersedia > 3)
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                        <i class="ti ti-check me-1"></i>{{ $alat->stok_tersedia }} Tersedia
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25">
                                        <i class="ti ti-alert-circle me-1"></i>Sisa {{ $alat->stok_tersedia }}
                                    </span>
                                @endif
                            </div>

                            {{-- Middle: Icon & Nama Alat --}}
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="p-3 bg-primary bg-opacity-10 rounded d-flex align-items-center justify-content-center">
                                    <i class="ti ti-box fs-5 text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="fw-semibold mb-1 text-dark">{{ $alat->nama_alat }}</h6>
                                    <span class="text-muted small">
                                        <i class="ti ti-category me-1"></i>{{ $alat->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Deskripsi (Akan mengisi sisa ruang kosong) --}}
                            <p class="text-muted small mb-4 flex-grow-1">
                                {{ $alat->deskripsi ? Str::limit($alat->deskripsi, 75) : 'Tidak ada deskripsi tersedia untuk alat ini.' }}
                            </p>

                            {{-- Bottom: Action Button --}}
                            <div class="mt-auto">
                                <a href="{{ route('peminjam.pinjam.create') }}?alat_id={{ $alat->id }}"
                                   class="btn btn-outline-primary w-100 d-flex justify-content-center align-items-center gap-2">
                                    <i class="ti ti-send"></i> Pinjam Alat
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card shadow-none border">
                        <div class="card-body text-center py-5">
                            <i class="ti ti-box-off fs-1 text-muted mb-3 d-block"></i>
                            <h5 class="fw-semibold text-muted mb-1">Katalog Kosong</h5>
                            <p class="text-muted mb-0">Belum ada alat yang tersedia untuk dipinjam saat ini.</p>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-3 d-flex justify-content-center">
            {{ $data->links() }}
        </div>
    </div>
</div>

<style>
    /* Efek hover untuk Grid Card */
    .hover-effect { transition: transform 0.2s ease, box-shadow 0.2s ease; }
    .hover-effect:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.08)!important;
        border-color: var(--bs-primary) !important;
    }
</style>
@endsection
