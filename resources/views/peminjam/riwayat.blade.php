@extends('layouts.app')
@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="row mt-4">
    <div class="col-12 mb-4">
        <div class="card border shadow-none mb-0">
            <div class="card-body">

                {{-- Header & Tombol Pinjam Baru --}}
                <div class="d-md-flex align-items-center mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">
                            <i class="ti ti-history me-2 text-primary"></i>Riwayat Peminjaman Saya
                        </h4>
                        <p class="card-subtitle text-muted mb-0">
                            Pantau status pengajuan dan histori peminjaman alatmu di sini.
                        </p>
                    </div>
                    <div class="ms-auto mt-3 mt-md-0">
                        <a href="{{ route('peminjam.pinjam.create') }}" class="btn btn-primary d-flex align-items-center gap-2 shadow-sm">
                            <i class="ti ti-plus"></i> Pinjam Alat Baru
                        </a>
                    </div>
                </div>

                {{-- Tabel Riwayat ala Flexy Admin --}}
                <div class="table-responsive mt-2">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted">Detail Transaksi</th>
                                <th scope="col" class="px-0 text-muted">Keranjang Alat & Waktu</th>
                                <th scope="col" class="px-0 text-muted">Status</th>
                                <th scope="col" class="px-0 text-muted text-end">Informasi Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                                <tr>
                                    {{-- Kolom 1: Ikon Transaksi & Kode --}}
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            <div class="p-2 bg-light border rounded text-center">
                                                <i class="ti ti-receipt fs-4 text-secondary"></i>
                                            </div>
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bolder"><code>{{ $item->kode_pinjam }}</code></h6>
                                                <span class="text-muted small">
                                                    Pinjam: {{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d M Y') }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom 2: Alat & Rencana Kembali --}}
                                    <td class="px-0">
                                        <div class="mb-1">
                                            @foreach($item->detail as $d)
                                                <span class="badge bg-light text-dark border me-1">
                                                    {{ $d->alat->nama_alat }} ({{ $d->jumlah }})
                                                </span>
                                            @endforeach
                                        </div>
                                        <div class="text-muted small">
                                            <i class="ti ti-calendar-event me-1"></i> Rencana Kembali:
                                            <span class="fw-medium text-dark">{{ \Carbon\Carbon::parse($item->tgl_kembali_rencana)->format('d M Y') }}</span>
                                        </div>
                                    </td>

                                    {{-- Kolom 3: Status --}}
                                    <td class="px-0">
                                        @php
                                            $badgeInfo = [
                                                'menunggu'     => ['color' => 'warning', 'icon' => 'ti-clock'],
                                                'disetujui'    => ['color' => 'info', 'icon' => 'ti-thumb-up'],
                                                'dipinjam'     => ['color' => 'primary', 'icon' => 'ti-truck-delivery'],
                                                'dikembalikan' => ['color' => 'success', 'icon' => 'ti-checks'],
                                                'ditolak'      => ['color' => 'danger', 'icon' => 'ti-x'],
                                                'terlambat'    => ['color' => 'danger', 'icon' => 'ti-alert-circle'],
                                            ][$item->status] ?? ['color' => 'secondary', 'icon' => 'ti-help'];
                                        @endphp

                                        <span class="badge bg-{{ $badgeInfo['color'] }} bg-opacity-10 text-{{ $badgeInfo['color'] }} border border-{{ $badgeInfo['color'] }} border-opacity-25 px-2 py-1">
                                            <i class="ti {{ $badgeInfo['icon'] }} me-1"></i>{{ ucfirst($item->status) }}
                                        </span>
                                    </td>

                                    {{-- Kolom 4: Informasi Denda (Rata Kanan) --}}
                                    <td class="px-0 text-end">
                                        @if($item->pengembalian && $item->pengembalian->total_denda > 0)
                                            <div class="d-flex flex-column align-items-end">
                                                <span class="text-danger fw-bold fs-4">
                                                    Rp {{ number_format($item->pengembalian->total_denda, 0, ',', '.') }}
                                                </span>
                                                @if($item->pengembalian->status_denda === 'lunas')
                                                    <span class="badge bg-success mt-1"><i class="ti ti-check me-1"></i>Lunas</span>
                                                @else
                                                    <span class="badge bg-danger mt-1"><i class="ti ti-wallet me-1"></i>Belum Bayar</span>
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-success small fw-medium">
                                                <i class="ti ti-mood-smile me-1"></i> Bebas Denda
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="ti ti-folder-off fs-1 d-block mb-3 text-muted"></i>
                                        <h5 class="fw-semibold text-muted">Belum Ada Riwayat</h5>
                                        <p class="text-muted mb-4">Kamu belum pernah mengajukan peminjaman alat apapun.</p>
                                        <a href="{{ route('peminjam.pinjam.create') }}" class="btn btn-outline-primary">
                                            Mulai Pinjam Sekarang
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-4">
                    {{ $data->links() }}
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
