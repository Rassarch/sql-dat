@extends('layouts.app')
@section('title', 'Data Pengembalian')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-md-flex align-items-center mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">
                            <i class="ti ti-arrow-back-up me-2 text-primary"></i>Log Pengembalian & Denda
                        </h4>
                        <p class="card-subtitle text-muted mb-0">Catatan alat yang telah dikembalikan beserta status denda terkait</p>
                    </div>
                </div>

                <div class="table-responsive mt-2">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted">Peminjam & Kode</th>
                                <th scope="col" class="px-0 text-muted">Waktu Kembali</th>
                                <th scope="col" class="px-0 text-muted">Keterlambatan</th>
                                <th scope="col" class="px-0 text-muted">Denda & Status</th>
                                <th scope="col" class="px-0 text-muted text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                                <tr>
                                    {{-- Kolom 1: Avatar & Nama Peminjam --}}
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($item->peminjaman->peminjam->nama ?? $item->peminjaman->peminjam->name) }}&background=random&color=fff"
                                                 class="rounded-circle" width="40" alt="avatar" />
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bolder text-dark">{{ $item->peminjaman->peminjam->nama ?? $item->peminjaman->peminjam->name ?? 'User Terhapus' }}</h6>
                                                <span class="text-muted small">ID Pinjam: <code>{{ $item->peminjaman->kode_pinjam }}</code></span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom 2: Tanggal Kembali --}}
                                    <td class="px-0">
                                        <div class="text-dark fw-medium">{{ \Carbon\Carbon::parse($item->tgl_kembali)->format('d M Y') }}</div>
                                        <span class="text-muted small">Jam: {{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}</span>
                                    </td>

                                    {{-- Kolom 3: Indikator Terlambat --}}
                                    <td class="px-0">
                                        @if($item->hari_terlambat > 0)
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2">
                                                <i class="ti ti-clock-pause me-1"></i>{{ $item->hari_terlambat }} Hari
                                            </span>
                                        @else
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-2">
                                                <i class="ti ti-check me-1"></i>Tepat Waktu
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kolom 4: Denda & Status --}}
                                    <td class="px-0">
                                        <div class="mb-1 fw-bold {{ $item->total_denda > 0 ? 'text-danger' : 'text-muted' }}">
                                            Rp {{ number_format($item->total_denda, 0, ',', '.') }}
                                        </div>
                                        @php
                                            $sd = [
                                                'lunas' => 'success',
                                                'belum_bayar' => 'danger',
                                                'dibebaskan' => 'secondary'
                                            ][$item->status_denda] ?? 'secondary'
                                        @endphp
                                        <span class="badge bg-{{ $sd }} px-2" style="font-size: 0.7rem;">
                                            {{ str_replace('_', ' ', strtoupper($item->status_denda)) }}
                                        </span>
                                    </td>

                                    {{-- Kolom 5: Aksi --}}
                                    <td class="px-0 text-end">
                                        @if($item->status_denda === 'belum_bayar')
                                            <form action="{{ route('admin.pengembalian.update', $item->id) }}" method="POST" class="d-inline">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="status_denda" value="lunas">
                                                <button class="btn btn-sm btn-success d-inline-flex align-items-center gap-1"
                                                        onclick="return confirm('Konfirmasi pelunasan denda?')">
                                                    <i class="ti ti-cash"></i> Lunaskan
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-sm btn-light text-muted" disabled>
                                                <i class="ti ti-circle-check"></i> Selesai
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="ti ti-archive fs-1 d-block mb-2"></i>
                                        Belum ada riwayat pengembalian alat.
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
