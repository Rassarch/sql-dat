@extends('layouts.app')
@section('title', 'Data Alat')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-md-flex align-items-center mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">
                            <i class="ti ti-tools me-2 text-primary"></i>Inventaris Alat
                        </h4>
                        <p class="card-subtitle text-muted mb-0">Kelola stok, kondisi, dan informasi alat laboratorium</p>
                    </div>
                    <div class="ms-auto mt-3 mt-md-0">
                        <a href="{{ route('admin.alat.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="ti ti-plus"></i> Tambah Alat
                        </a>
                    </div>
                </div>

                {{-- Table --}}
                <div class="table-responsive mt-2">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted">Alat</th>
                                <th scope="col" class="px-0 text-muted">Kategori</th>
                                <th scope="col" class="px-0 text-muted">Stok (Total/Sisa)</th>
                                <th scope="col" class="px-0 text-muted">Kondisi</th>
                                <th scope="col" class="px-0 text-muted text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                                <tr>
                                    {{-- Kolom Alat dengan Ikon --}}
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            <div class="p-2 bg-light rounded text-primary border">
                                                <i class="ti ti-package fs-6"></i>
                                            </div>
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bolder text-dark">{{ $item->nama_alat }}</h6>
                                                <span class="text-muted small"><code>{{ $item->kode_alat }}</code></span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom Kategori --}}
                                    <td class="px-0">
                                        <span class="text-dark">{{ $item->kategori->nama_kategori }}</span>
                                    </td>

                                    {{-- Kolom Stok --}}
                                    <td class="px-0">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-muted small">{{ $item->stok_total }} Total</span>
                                            <i class="ti ti-arrow-right text-muted small"></i>
                                            <span class="badge bg-{{ $item->stok_tersedia > 0 ? 'success' : 'danger' }} bg-opacity-10 text-{{ $item->stok_tersedia > 0 ? 'success' : 'danger' }} border border-{{ $item->stok_tersedia > 0 ? 'success' : 'danger' }} border-opacity-25 px-2">
                                                {{ $item->stok_tersedia }} Tersedia
                                            </span>
                                        </div>
                                    </td>

                                    {{-- Kolom Kondisi --}}
                                    <td class="px-0">
                                        @php
                                            $k = ['baik' => 'success', 'rusak_ringan' => 'warning', 'rusak_berat' => 'danger'][$item->kondisi] ?? 'secondary';
                                        @endphp
                                        <span class="badge bg-{{ $k }}">{{ str_replace('_', ' ', ucfirst($item->kondisi)) }}</span>
                                    </td>

                                    {{-- Kolom Aksi --}}
                                    <td class="px-0 text-end">
                                        <div class="d-flex justify-content-end gap-1">
                                            <a href="{{ route('admin.alat.edit', $item->id) }}" class="btn btn-sm btn-light text-warning" title="Edit">
                                                <i class="ti ti-edit fs-5"></i>
                                            </a>
                                            <form action="{{ route('admin.alat.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus alat ini?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-light text-danger" title="Hapus">
                                                    <i class="ti ti-trash fs-5"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="ti ti-inbox fs-1 d-block mb-2"></i>
                                        Belum ada data alat tersedia.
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
