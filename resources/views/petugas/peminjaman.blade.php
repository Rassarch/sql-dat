@extends('layouts.app')
@section('title', 'Setujui Peminjaman')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-body">

                {{-- Header & Filter --}}
                <div class="d-md-flex align-items-center mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">
                            <i class="ti ti-clipboard-check me-2"></i>Persetujuan Peminjaman
                        </h4>
                        <p class="card-subtitle text-muted mb-0">
                            Kelola antrian pengajuan alat dari peminjam
                        </p>
                    </div>

                    {{-- Filter Buttons (Dipindah ke kanan atas) --}}
                    <div class="ms-auto mt-3 mt-md-0 d-flex gap-2">
                        <a href="{{ route('petugas.peminjaman.index') }}"
                            class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">
                            Menunggu
                        </a>
                        <a href="{{ route('petugas.peminjaman.index') }}?status=disetujui"
                            class="btn btn-sm {{ request('status') === 'disetujui' ? 'btn-info' : 'btn-outline-info' }}">
                            Disetujui
                        </a>
                        <a href="{{ route('petugas.peminjaman.index') }}?status=ditolak"
                            class="btn btn-sm {{ request('status') === 'ditolak' ? 'btn-danger' : 'btn-outline-danger' }}">
                            Ditolak
                        </a>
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
                                    {{-- Kolom 1: Avatar, Nama, dan Kode --}}
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            {{-- Generate Inisial Avatar Otomatis dari API --}}
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($item->peminjam->nama ?? 'Peminjam') }}&background=random&color=fff"
                                                 class="rounded-circle" width="40" alt="avatar" />
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bolder">{{ $item->peminjam->nama ?? 'Peminjam' }}</h6>
                                                <span class="text-muted small">Kode: <code>{{ $item->kode_pinjam }}</code></span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom 2: Alat yang dipinjam & Tanggal --}}
                                    <td class="px-0">
                                        <div class="mb-1">
                                            @foreach ($item->detail as $d)
                                                <span class="badge bg-light text-dark border me-1">
                                                    {{ $d->alat->nama_alat }} ({{ $d->jumlah }})
                                                </span>
                                            @endforeach
                                        </div>
                                        <div class="text-muted small">
                                            <i class="ti ti-calendar-event me-1"></i>
                                            {{ \Carbon\Carbon::parse($item->tgl_pinjam)->format('d M') }} - {{ \Carbon\Carbon::parse($item->tgl_kembali_rencana)->format('d M Y') }}
                                        </div>
                                    </td>

                                    {{-- Kolom 3: Status --}}
                                    <td class="px-0">
                                        @php
                                            $badge = ['menunggu'=>'warning', 'disetujui'=>'primary', 'ditolak'=>'danger'][$item->status] ?? 'secondary'
                                        @endphp
                                        <span class="badge bg-{{ $badge }}">{{ ucfirst($item->status) }}</span>
                                    </td>

                                    {{-- Kolom 4: Aksi (Rata Kanan) --}}
                                    <td class="px-0 text-end">
                                        @if ($item->status === 'menunggu')
                                            <form action="{{ route('petugas.peminjaman.setujui', $item->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="aksi" value="setujui">
                                                <button class="btn btn-sm btn-success me-1" title="Setujui">
                                                    <i class="ti ti-check"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('petugas.peminjaman.setujui', $item->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Tolak peminjaman ini?')">
                                                @csrf
                                                <input type="hidden" name="aksi" value="tolak">
                                                <button class="btn btn-sm btn-danger" title="Tolak">
                                                    <i class="ti ti-x"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-muted small">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-5 px-0">
                                        <i class="ti ti-inbox fs-1 d-block mb-2"></i>
                                        Tidak ada pengajuan peminjaman saat ini.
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
