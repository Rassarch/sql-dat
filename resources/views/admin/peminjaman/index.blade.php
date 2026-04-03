@extends('layouts.app')
@section('title', 'Data Peminjaman')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-md-flex align-items-center mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">
                            <i class="ti ti-clipboard-list me-2 text-primary"></i>Semua Data Peminjaman
                        </h4>
                        <p class="card-subtitle text-muted mb-0">Riwayat dan antrian transaksi peminjaman alat secara keseluruhan</p>
                    </div>
                </div>

                <div class="table-responsive mt-2">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted">Peminjam & Kode</th>
                                <th scope="col" class="px-0 text-muted">Alat yang Dipinjam</th>
                                <th scope="col" class="px-0 text-muted">Waktu Pinjam</th>
                                <th scope="col" class="px-0 text-muted">Status</th>
                                <th scope="col" class="px-0 text-muted text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                                <tr>
                                    {{-- Kolom 1: Avatar & Nama --}}
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($item->peminjam?->nama ?? 'Peminjam') }}&background=random&color=fff"
                                                 class="rounded-circle" width="40" alt="avatar" />
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bolder">{{ $item->peminjam->nama ?? $item->peminjam->nama ?? 'Peminjam' }}</h6>
                                                <span class="text-muted small"><code>{{ $item->kode_pinjam }}</code></span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom 2: Daftar Alat --}}
                                    <td class="px-0">
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($item->detail as $d)
                                                <span class="badge bg-light text-dark border border-secondary border-opacity-25 fw-normal">
                                                    {{ $d->alat->nama_alat }} ({{ $d->jumlah }})
                                                </span>
                                            @endforeach
                                        </div>
                                    </td>

                                    {{-- Kolom 3: Waktu --}}
                                    <td class="px-0">
                                        <div class="text-dark fw-medium">{{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d/m/Y') }}</div>
                                        <div class="text-muted small">Kembali: {{ \Carbon\Carbon::parse($item->tgl_kembali_rencana)->format('d/m/Y') }}</div>
                                    </td>

                                    {{-- Kolom 4: Status --}}
                                    <td class="px-0">
                                        @php
                                            $badge = [
                                                'menunggu' => 'warning',
                                                'disetujui' => 'info',
                                                'dipinjam' => 'primary',
                                                'dikembalikan' => 'success',
                                                'ditolak' => 'danger',
                                                'terlambat' => 'danger',
                                            ][$item->status] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $badge }} bg-opacity-10 text-{{ $badge }} border border-{{ $badge }} border-opacity-25">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>

                                    {{-- Kolom 5: Aksi --}}
                                    <td class="px-0 text-end">
                                        <a href="{{ route('admin.peminjaman.show', $item->id) }}" class="btn btn-sm btn-light text-primary">
                                            <i class="ti ti-eye fs-5"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="ti ti-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data peminjaman.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $data->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
