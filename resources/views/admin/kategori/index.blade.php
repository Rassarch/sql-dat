@extends('layouts.app')
@section('title', 'Kelola Kategori')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-md-flex align-items-center mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">
                            <i class="ti ti-category me-2 text-primary"></i>Kategori Alat
                        </h4>
                        <p class="card-subtitle text-muted mb-0">Kelompokkan alat untuk memudahkan manajemen inventaris</p>
                    </div>
                    <div class="ms-auto mt-3 mt-md-0">
                        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="ti ti-plus"></i> Tambah Kategori
                        </a>
                    </div>
                </div>

                {{-- Table --}}
                <div class="table-responsive mt-2">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted" width="80">ID</th>
                                <th scope="col" class="px-0 text-muted">Nama Kategori</th>
                                <th scope="col" class="px-0 text-muted">Deskripsi</th>
                                <th scope="col" class="px-0 text-muted text-center">Jumlah Alat</th>
                                <th scope="col" class="px-0 text-muted text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $item)
                                <tr>
                                    {{-- Kolom ID --}}
                                    <td class="px-0 text-muted">#{{ $item->id }}</td>

                                    {{-- Kolom Nama Kategori --}}
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            <div class="p-2 bg-light rounded-circle text-primary me-3 border">
                                                <i class="ti ti-tag fs-5"></i>
                                            </div>
                                            <h6 class="mb-0 fw-bolder text-dark">{{ $item->nama_kategori }}</h6>
                                        </div>
                                    </td>

                                    {{-- Kolom Deskripsi --}}
                                    <td class="px-0">
                                        <span class="text-muted small">
                                            {{ $item->deskripsi ? Str::limit($item->deskripsi, 50) : '-' }}
                                        </span>
                                    </td>

                                    {{-- Kolom Jumlah Alat (Badge Opacity) --}}
                                    <td class="px-0 text-center">
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3">
                                            {{ $item->alat->count() }} Alat
                                        </span>
                                    </td>

                                    {{-- Kolom Aksi --}}
                                    <td class="px-0 text-end">
                                        <div class="d-flex justify-content-end gap-1">
                                            <a href="{{ route('admin.kategori.edit', $item->id) }}"
                                               class="btn btn-sm btn-light text-warning" title="Edit">
                                                <i class="ti ti-edit fs-5"></i>
                                            </a>
                                            <form action="{{ route('admin.kategori.destroy', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Menghapus kategori akan berdampak pada data alat terkait. Lanjutkan?')">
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
                                        <i class="ti ti-folder-off fs-1 d-block mb-2"></i>
                                        Belum ada kategori yang dibuat.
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
