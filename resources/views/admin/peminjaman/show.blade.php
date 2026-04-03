@extends('layouts.app')
@section('title', 'Detail Peminjaman')

@section('content')
<div class="row mt-4 justify-content-center">
    <div class="col-lg-10">

        {{-- Header & Back Button --}}
        <div class="d-md-flex align-items-center justify-content-between mb-4">
            <div>
                <h4 class="fw-semibold mb-1">
                    <i class="ti ti-file-description me-2 text-primary"></i>Detail Transaksi
                </h4>
                <p class="text-muted mb-0">Informasi lengkap peminjaman <code>{{ $peminjaman->kode_pinjam }}</code></p>
            </div>
            <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-outline-secondary mt-3 mt-md-0">
                <i class="ti ti-arrow-left me-1"></i> Kembali ke Daftar
            </a>
        </div>

        <div class="row">
            {{-- Kolom Kiri: Informasi Utama --}}
            <div class="col-md-7">
                <div class="card shadow-none border">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold mb-4 text-dark border-bottom pb-2">Informasi Peminjaman</h6>

                        <div class="row g-4">
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Peminjam</label>
                                <span class="fw-bold d-block">{{ $peminjaman->peminjam->nama ?? $peminjaman->peminjam->name }}</span>
                                <span class="text-muted small">{{ $peminjaman->peminjam->email }}</span>
                            </div>
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Petugas Approval</label>
                                <span class="fw-medium d-block text-dark">{{ $peminjaman->petugas->nama ?? $peminjaman->petugas->name ?? '—' }}</span>
                            </div>
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Status Saat Ini</label>
                                @php
                                    $badge = ['menunggu'=>'warning','disetujui'=>'info','dipinjam'=>'primary',
                                              'dikembalikan'=>'success','ditolak'=>'danger','terlambat'=>'danger'][$peminjaman->status] ?? 'secondary';
                                @endphp
                                <span class="badge bg-{{ $badge }} px-3">{{ ucfirst($peminjaman->status) }}</span>
                            </div>
                            <div class="col-sm-6">
                                <label class="text-muted small d-block">Rencana Kembali</label>
                                <span class="fw-medium {{ \Carbon\Carbon::parse($peminjaman->tgl_kembali_rencana)->isPast() && $peminjaman->status !== 'dikembalikan' ? 'text-danger' : 'text-dark' }}">
                                    {{ \Carbon\Carbon::parse($peminjaman->tgl_kembali_rencana)->format('d M Y') }}
                                </span>
                            </div>
                            @if($peminjaman->catatan)
                            <div class="col-12">
                                <label class="text-muted small d-block">Catatan Peminjaman</label>
                                <div class="p-3 bg-light rounded small">{{ $peminjaman->catatan }}</div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Tabel Alat di Bawah Info Utama --}}
                <div class="card shadow-none border mt-3">
                    <div class="card-body p-4">
                        <h6 class="fw-semibold mb-3 text-dark border-bottom pb-2">Alat yang Dipinjam</h6>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr class="text-muted small">
                                        <th>Nama Alat</th>
                                        <th>Kode</th>
                                        <th class="text-center">Jumlah</th>
                                        <th>Kondisi Kembali</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($peminjaman->detail as $d)
                                    <tr>
                                        <td><span class="fw-bold">{{ $d->alat->nama_alat }}</span></td>
                                        <td><code>{{ $d->alat->kode_alat }}</code></td>
                                        <td class="text-center">{{ $d->jumlah }} Unit</td>
                                        <td>
                                            @if($d->kondisi_kembali)
                                                @php $k = ['baik'=>'success','rusak_ringan'=>'warning','rusak_berat'=>'danger'][$d->kondisi_kembali] ?? 'secondary' @endphp
                                                <span class="badge bg-{{ $k }}">{{ str_replace('_',' ', ucfirst($d->kondisi_kembali)) }}</span>
                                            @else
                                                <span class="text-muted small">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Pengembalian & Aksi --}}
            <div class="col-md-5">
                @if($peminjaman->pengembalian)
                <div class="card shadow-none border border-{{ $peminjaman->pengembalian->total_denda > 0 ? 'warning' : 'success' }} mb-3">
                    <div class="card-body p-4 text-center">
                        <h6 class="fw-semibold mb-4 text-muted">Data Pengembalian</h6>
                        <div class="mb-3">
                            <i class="ti ti-calendar-check fs-1 text-{{ $peminjaman->pengembalian->total_denda > 0 ? 'warning' : 'success' }}"></i>
                            <h3 class="mt-2 mb-0">{{ \Carbon\Carbon::parse($peminjaman->pengembalian->tgl_kembali)->format('d M Y') }}</h3>
                            <p class="text-muted small">Tanggal Kembali Aktual</p>
                        </div>
                        <div class="row border-top pt-3">
                            <div class="col-6 border-end text-center">
                                <span class="d-block text-muted small">Denda</span>
                                <h5 class="text-danger mb-0">Rp {{ number_format($peminjaman->pengembalian->total_denda, 0, ',', '.') }}</h5>
                            </div>
                            <div class="col-6 text-center">
                                <span class="d-block text-muted small">Status Bayar</span>
                                @php $sd = ['lunas'=>'success','belum_bayar'=>'danger','dibebaskan'=>'secondary'][$peminjaman->pengembalian->status_denda] ?? 'secondary' @endphp
                                <span class="badge bg-{{ $sd }} mt-1">{{ ucfirst(str_replace('_',' ',$peminjaman->pengembalian->status_denda)) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- Action Card --}}
                @if($peminjaman->status === 'menunggu')
                <div class="card shadow-none border bg-light bg-opacity-50">
                    <div class="card-body p-4 text-center">
                        <h6 class="fw-semibold mb-3">Konfirmasi Pengajuan</h6>
                        <p class="text-muted small mb-4">Pastikan ketersediaan fisik alat sebelum menyetujui peminjaman ini.</p>
                        <div class="d-grid gap-2">
                            <form action="{{ route('admin.peminjaman.update', $peminjaman->id) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="hidden" name="aksi" value="setujui">
                                <button class="btn btn-success w-100"><i class="ti ti-check me-2"></i>Setujui Peminjaman</button>
                            </form>
                            <form action="{{ route('admin.peminjaman.update', $peminjaman->id) }}" method="POST">
                                @csrf @method('PUT')
                                <input type="hidden" name="aksi" value="tolak">
                                <button class="btn btn-outline-danger w-100" onclick="return confirm('Tolak peminjaman ini?')"><i class="ti ti-x me-2"></i>Tolak Pengajuan</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
