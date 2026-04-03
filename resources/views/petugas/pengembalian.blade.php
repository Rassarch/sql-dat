@extends('layouts.app')
@section('title', 'Proses Pengembalian')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-body">

                {{-- Header & Title --}}
                <div class="d-md-flex align-items-center mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">
                            <i class="ti ti-arrow-back-up me-2"></i>Proses Pengembalian Alat
                        </h4>
                        <p class="card-subtitle text-muted mb-0">
                            Kelola penerimaan barang dan hitung denda keterlambatan
                        </p>
                    </div>
                </div>

                {{-- Table Body --}}
                <div class="table-responsive mt-2">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted">Peminjam</th>
                                <th scope="col" class="px-0 text-muted">Detail Alat & Waktu</th>
                                <th scope="col" class="px-0 text-muted">Status</th>
                                <th scope="col" class="px-0 text-muted text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                                <tr>
                                    {{-- Kolom 1: Avatar, Nama, Kode --}}
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($item->peminjam->nama ?? 'U') }}&background=random&color=fff"
                                                 class="rounded-circle" width="40" alt="avatar" />
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bolder">{{ $item->peminjam->nama ?? 'Tidak Diketahui' }}</h6>
                                                <span class="text-muted small">Kode: <code>{{ $item->kode_pinjam }}</code></span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom 2: Alat & Waktu --}}
                                    <td class="px-0">
                                        <div class="mb-1">
                                            @foreach ($item->detail as $d)
                                                <span class="badge bg-light text-dark border me-1">
                                                    {{ $d->alat->nama_alat }} ({{ $d->jumlah }})
                                                </span>
                                            @endforeach
                                        </div>
                                        <div class="text-muted small">
                                            <i class="ti ti-calendar-upload me-1"></i> Pinjam: {{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d M Y') }}
                                            <br>
                                            <i class="ti ti-calendar-download me-1"></i> Rencana:
                                            <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($item->tgl_kembali_rencana)->format('d M Y') }}</span>
                                        </div>
                                    </td>

                                    {{-- Kolom 3: Status & Indikator Terlambat --}}
                                    <td class="px-0">
                                        <span class="badge bg-info mb-1">{{ ucfirst($item->status) }}</span>
                                        <br>
                                        @if (\Carbon\Carbon::parse($item->tgl_kembali_rencana)->isPast() && \Carbon\Carbon::parse($item->tgl_kembali_rencana)->startOfDay()->lt(now()->startOfDay()))
                                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                                <i class="ti ti-alert-circle me-1"></i>Terlambat
                                            </span>
                                        @else
                                            <span class="text-success small"><i class="ti ti-check me-1"></i>Tepat Waktu</span>
                                        @endif
                                    </td>

                                    {{-- Kolom 4: Aksi (Trigger Modal) --}}
                                    <td class="px-0 text-end">
                                        <button class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalKembali{{ $item->id }}">
                                            <i class="ti ti-arrow-back-up"></i> Proses
                                        </button>
                                    </td>
                                </tr>

                                {{-- ========================================== --}}
                                {{-- Modal Proses Pengembalian (Tetap di dalam Loop) --}}
                                {{-- ========================================== --}}
                                <div class="modal fade" id="modalKembali{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg">

                                            <div class="modal-header bg-light">
                                                <h5 class="modal-title fw-semibold">
                                                    <i class="ti ti-arrow-back-up text-primary me-2"></i>Proses Pengembalian
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>

                                            <form method="POST" action="{{ route('petugas.pengembalian.proses', $item->id) }}">
                                                @csrf
                                                <div class="modal-body">
                                                    {{-- Info Peminjam Singkat --}}
                                                    <div class="alert alert-secondary py-2 px-3 mb-4 border-0 text-dark">
                                                        <span class="fw-semibold">{{ $item->peminjam->nama ?? 'Tidak Diketahui' }}</span> — <code>{{ $item->kode_pinjam }}</code>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">Tgl Kembali Aktual</label>
                                                            <input type="date" name="tgl_kembali" class="form-control"
                                                                value="{{ date('Y-m-d') }}" required>
                                                        </div>
                                                        <div class="col-md-6 mb-3">
                                                            <label class="form-label fw-semibold">Denda per Hari (Rp)</label>
                                                            <input type="number" name="denda_per_hari" class="form-control"
                                                                value="5000" min="0" required>
                                                        </div>
                                                    </div>

                                                    <div class="mb-3">
                                                        <div class="d-flex justify-content-between text-muted small mb-1">
                                                            <span>Rencana Kembali:</span>
                                                            <span class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($item->tgl_kembali_rencana)->format('d M Y') }}</span>
                                                        </div>
                                                    </div>

                                                    <hr>
                                                    <label class="form-label fw-semibold">Alat yang Dikembalikan:</label>
                                                    <ul class="list-group list-group-flush border rounded">
                                                        @foreach ($item->detail as $d)
                                                            <li class="list-group-item d-flex justify-content-between align-items-center bg-light bg-opacity-50">
                                                                <span class="text-dark">{{ $d->alat->nama_alat }}</span>
                                                                <span class="badge bg-primary rounded-pill">{{ $d->jumlah }} unit</span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>

                                                <div class="modal-footer border-top-0 pt-0">
                                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary d-flex align-items-center gap-1">
                                                        <i class="ti ti-device-floppy"></i> Konfirmasi Selesai
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                {{-- End Modal --}}

                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5 px-0">
                                        <i class="ti ti-checks fs-1 d-block mb-2 text-primary"></i>
                                        Semua bersih! Tidak ada barang yang perlu diproses pengembaliannya saat ini.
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
