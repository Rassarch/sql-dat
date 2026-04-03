@extends('layouts.app')
@section('title', isset($alat) ? 'Edit Alat' : 'Tambah Alat')

@section('content')
<div class="row mt-4 justify-content-center">
    <div class="col-md-10 col-lg-8">

        {{-- Breadcrumb/Header --}}
        <div class="mb-4">
            <h4 class="fw-semibold mb-1">
                <i class="ti ti-{{ isset($alat) ? 'edit' : 'plus' }} me-2 text-primary"></i>
                {{ isset($alat) ? 'Perbarui Data Alat' : 'Tambah Alat Baru' }}
            </h4>
            <p class="text-muted mb-0">Pastikan informasi kode dan stok alat sudah sesuai dengan inventaris fisik.</p>
        </div>

        <div class="card shadow-none border">
            <div class="card-body p-4">
                <form method="POST" action="{{ isset($alat) ? route('admin.alat.update', $alat->id) : route('admin.alat.store') }}">
                    @csrf
                    @if(isset($alat)) @method('PUT') @endif

                    <div class="row">
                        {{-- Nama Alat --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Alat <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-package"></i></span>
                                <input type="text" name="nama_alat" class="form-control @error('nama_alat') is-invalid @enderror"
                                       value="{{ old('nama_alat', $alat->nama_alat ?? '') }}" placeholder="Contoh: Laptop Acer" required>
                            </div>
                            @error('nama_alat')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        {{-- Kode Alat --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kode Alat <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-barcode"></i></span>
                                <input type="text" name="kode_alat" class="form-control @error('kode_alat') is-invalid @enderror"
                                       value="{{ old('kode_alat', $alat->kode_alat ?? '') }}" placeholder="ELK-001" required>
                            </div>
                            @error('kode_alat')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        {{-- Kategori --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-category"></i></span>
                                <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach($kategori as $k)
                                        <option value="{{ $k->id }}" {{ old('kategori_id', $alat->kategori_id ?? '') == $k->id ? 'selected' : '' }}>
                                            {{ $k->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('kategori_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        {{-- Kondisi --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Kondisi Alat <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-shield-check"></i></span>
                                <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                                    <option value="baik" {{ old('kondisi', $alat->kondisi ?? '') === 'baik' ? 'selected' : '' }}>Baik</option>
                                    <option value="rusak_ringan" {{ old('kondisi', $alat->kondisi ?? '') === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                                    <option value="rusak_berat" {{ old('kondisi', $alat->kondisi ?? '') === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                                </select>
                            </div>
                            @error('kondisi')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        {{-- Stok Total --}}
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Stok Total <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-stack"></i></span>
                                <input type="number" name="stok_total" min="1" class="form-control @error('stok_total') is-invalid @enderror"
                                       value="{{ old('stok_total', $alat->stok_total ?? '') }}" required>
                            </div>
                            @error('stok_total')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        {{-- Deskripsi --}}
                        <div class="col-12 mb-4">
                            <label class="form-label fw-semibold">Deskripsi / Spesifikasi Alat</label>
                            <textarea name="deskripsi" rows="4" class="form-control" placeholder="Masukkan spesifikasi alat atau catatan tambahan...">{{ old('deskripsi', $alat->deskripsi ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex gap-2 pt-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="ti ti-device-floppy me-1"></i>
                            {{ isset($alat) ? 'Simpan Perubahan' : 'Tambah Alat' }}
                        </button>
                        <a href="{{ route('admin.alat.index') }}" class="btn btn-outline-secondary px-4">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
