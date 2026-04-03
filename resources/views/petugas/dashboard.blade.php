@extends('layouts.app')
@section('title', 'Dashboard Petugas')

@section('content')
<div class="row mt-4">
    <div class="col-12 mb-3">
        <h4 class="fw-semibold mb-0">
            <i class="ti ti-layout-dashboard me-2"></i>Dashboard Petugas
        </h4>
        <p class="text-muted small">Ringkasan aktivitas dan antrian peminjaman alat.</p>
    </div>
</div>

{{-- 1. Kartu Statistik (Stat Cards) --}}
<div class="row">
    <div class="col-sm-6 col-lg-4 mb-4">
        <div class="card shadow-none border h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                    <i class="ti ti-clock fs-6 text-warning"></i>
                </div>
                <div>
                    <h4 class="fw-semibold mb-0">{{ $menunggu ?? 0 }}</h4>
                    <p class="mb-0 text-muted fs-3">Menunggu Persetujuan</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-4 mb-4">
        <div class="card shadow-none border h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                    <i class="ti ti-clipboard-check fs-6 text-info"></i>
                </div>
                <div>
                    <h4 class="fw-semibold mb-0">{{ $dipinjam ?? 0 }}</h4>
                    <p class="mb-0 text-muted fs-3">Sedang Dipinjam</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-lg-4 mb-4">
        <div class="card shadow-none border h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="p-3 bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                    <i class="ti ti-alert-circle fs-6 text-danger"></i>
                </div>
                <div>
                    <h4 class="fw-semibold mb-0">{{ $terlambat ?? 0 }}</h4>
                    <p class="mb-0 text-muted fs-3">Terlambat Kembali</p>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 2. Tabel Antrian Gaya "Products Performance" --}}
<div class="row">
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-body">

                {{-- Header Tabel --}}
                <div class="d-md-flex align-items-center mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">Perlu Disetujui</h4>
                        <p class="card-subtitle text-muted mb-0">
                            Antrian peminjaman terbaru yang membutuhkan tindakan
                        </p>
                    </div>
                    <div class="ms-auto mt-3 mt-md-0">
                        <a href="{{ route('petugas.peminjaman.index') }}" class="btn btn-outline-primary d-flex align-items-center gap-2">
                            Lihat Semua Antrian <i class="ti ti-arrow-right"></i>
                        </a>
                    </div>
                </div>

                {{-- Isi Tabel --}}
                <div class="table-responsive mt-2">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted">Peminjam</th>
                                <th scope="col" class="px-0 text-muted">Detail Waktu</th>
                                <th scope="col" class="px-0 text-muted">Status</th>
                                <th scope="col" class="px-0 text-muted text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($antrian ?? [] as $p)
                                <tr>
                                    {{-- Kolom 1: Avatar & Nama Peminjam --}}
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($p->peminjam->nama ?? 'U') }}&background=random&color=fff"
                                                 class="rounded-circle" width="40" alt="avatar" />
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bolder">{{ $p->peminjam->nama ?? 'Peminjam' }}</h6>
                                                <span class="text-muted small">Kode: <code>{{ $p->kode_pinjam }}</code></span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom 2: Tanggal Pinjam & Kembali --}}
                                    <td class="px-0">
                                        <div class="text-dark fw-medium mb-1">
                                            <i class="ti ti-calendar-upload text-muted me-1"></i>
                                            {{ \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') }}
                                        </div>
                                        <div class="text-muted small">
                                            <i class="ti ti-calendar-download me-1"></i> Rencana:
                                            {{ \Carbon\Carbon::parse($p->tgl_kembali_rencana)->format('d M Y') }}
                                        </div>
                                    </td>

                                    {{-- Kolom 3: Status --}}
                                    <td class="px-0">
                                        <span class="badge bg-warning">Menunggu</span>
                                    </td>

                                    {{-- Kolom 4: Aksi (Rata Kanan) --}}
                                    <td class="px-0 text-end">
                                        <form action="{{ route('petugas.peminjaman.setujui', $p->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            {{-- Jika di controller kamu wajib ada input 'aksi', biarkan baris di bawah. Jika tidak, hapus saja. --}}
                                            <input type="hidden" name="aksi" value="setujui">
                                            <button class="btn btn-sm btn-success d-inline-flex align-items-center gap-1">
                                                <i class="ti ti-check"></i> Setujui
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5 px-0">
                                        <i class="ti ti-coffee fs-1 d-block mb-2 text-success"></i>
                                        Hore! Tidak ada antrian peminjaman saat ini.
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
@endsection
