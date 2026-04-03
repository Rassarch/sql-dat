@extends('layouts.app')
@section('title', 'Laporan Peminjaman')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card border shadow-none overflow-hidden">
            <div class="card-body p-4">

                {{-- Header (Sembunyi saat print jika ingin pakai Header Khusus, tapi biasanya dibiarkan) --}}
                <div class="d-md-flex align-items-center justify-content-between mb-4 no-print">
                    <div>
                        <h4 class="fw-semibold mb-1">
                            <i class="ti ti-file-analytics me-2 text-primary"></i>Laporan Peminjaman
                        </h4>
                        <p class="text-muted mb-0">Rekapitulasi seluruh riwayat transaksi peminjaman alat.</p>
                    </div>
                    <button onclick="window.print()" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
                        <i class="ti ti-printer fs-5"></i> Cetak Laporan
                    </button>
                </div>

                {{-- Judul Khusus Saat Print --}}
                <div class="d-none d-print-block text-center mb-4">
                    <h3 class="fw-bold mb-1">LAPORAN PEMINJAMAN ALAT</h3>
                    <p class="mb-0">Dicetak pada: {{ now()->format('d/m/Y H:i') }} oleh {{ auth()->user()->nama ?? auth()->user()->name }}</p>
                    <hr>
                </div>

                <div class="table-responsive">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted">Peminjam & Kode</th>
                                <th scope="col" class="px-0 text-muted">Alat Dipinjam</th>
                                <th scope="col" class="px-0 text-muted text-center">Durasi</th>
                                <th scope="col" class="px-0 text-muted text-center">Status</th>
                                <th scope="col" class="px-0 text-muted text-end">Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                                <tr>
                                    {{-- Peminjam --}}
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($item->peminjam->nama ?? 'U') }}&background=random&color=fff"
                                                 class="rounded-circle" width="35" alt="user" />
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bolder">{{ $item->peminjam->nama ?? $item->peminjam->name ?? 'Peminjam' }}</h6>
                                                <span class="text-muted small"><code>{{ $item->kode_pinjam }}</code></span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Daftar Alat --}}
                                    <td class="px-0">
                                        @foreach($item->detail as $d)
                                            <span class="d-block small text-dark">
                                                • {{ $d->alat->nama_alat }} ({{ $d->jumlah }} unit)
                                            </span>
                                        @endforeach
                                    </td>

                                    {{-- Durasi --}}
                                    <td class="px-0 text-center">
                                        <div class="fw-medium text-dark">{{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d/m/y') }}</div>
                                        <div class="text-muted x-small">s.d {{ $item->tgl_kembali_aktual ? \Carbon\Carbon::parse($item->tgl_kembali_aktual)->format('d/m/y') : \Carbon\Carbon::parse($item->tgl_kembali_rencana)->format('d/m/y') }}</div>
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-0 text-center">
                                        @php
                                            $color = match($item->status) {
                                                'menunggu' => 'warning',
                                                'disetujui', 'dipinjam' => 'primary',
                                                'dikembalikan' => 'success',
                                                'ditolak' => 'danger',
                                                default => 'secondary'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} border border-{{ $color }} border-opacity-25 px-2 py-1 text-capitalize" style="font-size: 0.7rem;">
                                            {{ $item->status }}
                                        </span>
                                    </td>

                                    {{-- Denda --}}
                                    <td class="px-0 text-end fw-bold {{ $item->pengembalian && $item->pengembalian->total_denda > 0 ? 'text-danger' : 'text-muted' }}">
                                        {{ $item->pengembalian && $item->pengembalian->total_denda > 0 ? 'Rp ' . number_format($item->pengembalian->total_denda, 0, ',', '.') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted small italic">Belum ada data laporan tersedia.</td>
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
    @media print {
        /* Sembunyikan navigasi & tombol */
        .left-sidebar, .app-header, .no-print, .btn, .breadcrumb { display: none !important; }
        .body-wrapper { margin: 0 !important; padding: 0 !important; width: 100% !important; }
        .container-fluid { max-width: 100% !important; padding: 0 !important; }
        /* Rapikan Tabel untuk kertas */
        .card { border: none !important; }
        .table { width: 100% !important; border-collapse: collapse !important; }
        .badge { border: 1px solid #ccc !important; color: #000 !important; background: transparent !important; }
    }
    .x-small { font-size: 0.75rem; }
</style>
@endsection
