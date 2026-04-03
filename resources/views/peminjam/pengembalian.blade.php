@extends('layouts.app')
@section('title', 'Kembalikan Alat')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-md-flex align-items-center mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">
                            <i class="ti ti-arrow-back-up me-2 text-primary"></i>Pengembalian Alat
                        </h4>
                        <p class="card-subtitle text-muted mb-0">Daftar alat yang sedang kamu bawa dan perlu dikembalikan.</p>
                    </div>
                </div>

                <div class="table-responsive mt-2">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted">Kode Pinjam</th>
                                <th scope="col" class="px-0 text-muted">Alat yang Dipinjam</th>
                                <th scope="col" class="px-0 text-muted">Batas Kembali</th>
                                <th scope="col" class="px-0 text-muted text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                                <tr>
                                    {{-- Kode --}}
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            <div class="p-2 bg-light border rounded text-center">
                                                <i class="ti ti-package fs-4 text-primary"></i>
                                            </div>
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bolder"><code>{{ $item->kode_pinjam }}</code></h6>
                                                <span class="text-muted small">Pinjam: {{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Alat --}}
                                    <td class="px-0">
                                        @foreach ($item->detail as $d)
                                            <span class="badge bg-light text-dark border me-1 fw-normal">
                                                {{ $d->alat->nama_alat }} ({{ $d->jumlah }})
                                            </span>
                                        @endforeach
                                    </td>

                                    {{-- Waktu --}}
                                    <td class="px-0">
                                        @php
                                            $isTerlambat = \Carbon\Carbon::parse($item->tgl_kembali_rencana)->isPast();
                                        @endphp
                                        <div class="fw-medium {{ $isTerlambat ? 'text-danger' : 'text-dark' }}">
                                            {{ \Carbon\Carbon::parse($item->tgl_kembali_rencana)->format('d M Y') }}
                                        </div>
                                        @if($isTerlambat)
                                            <span class="text-danger small"><i class="ti ti-alert-circle me-1"></i>Terlambat</span>
                                        @else
                                            <span class="text-success small"><i class="ti ti-clock me-1"></i>Masih ada waktu</span>
                                        @endif
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-0 text-end">
                                        <button class="btn btn-primary btn-sm d-inline-flex align-items-center gap-1 shadow-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#modalKembali{{ $item->id }}">
                                            <i class="ti ti-arrow-back-up"></i> Kembalikan Sekarang
                                        </button>
                                    </td>
                                </tr>

                                {{-- Modal Konfirmasi Peminjam --}}
                                <div class="modal fade" id="modalKembali{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg">
                                            <div class="modal-header bg-light">
                                                <h5 class="modal-title fw-semibold">Konfirmasi Pengembalian</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form method="POST" action="{{ route('peminjam.pengembalian.proses', $item->id) }}">
                                                @csrf
                                                <div class="modal-body text-center p-4">
                                                    <i class="ti ti-info-circle text-warning mb-3" style="font-size: 50px;"></i>
                                                    <h5>Kamu akan mengembalikan alat ini?</h5>
                                                    <p class="text-muted">Pastikan alat dalam kondisi baik dan lengkap sebelum dikembalikan ke petugas.</p>

                                                    {{-- Input Tersembunyi (Default) --}}
                                                    <input type="hidden" name="tgl_kembali" value="{{ date('Y-m-d') }}">
                                                    <input type="hidden" name="denda_per_hari" value="5000"> {{-- Bisa disesuaikan --}}
                                                </div>
                                                <div class="modal-footer border-0 pt-0 justify-content-center">
                                                    <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary px-4 shadow-sm">Ya, Kembalikan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="mb-3">
                                            <i class="ti ti-mood-smile text-success" style="font-size: 50px;"></i>
                                        </div>
                                        <h5 class="fw-semibold">Tidak Ada Tanggungan!</h5>
                                        <p class="text-muted">Kamu tidak memiliki alat yang sedang dipinjam saat ini.</p>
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
