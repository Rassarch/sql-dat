@extends('layouts.app')
@section('title', isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="row mt-4 justify-content-center">
    <div class="col-md-8 col-lg-6">

        {{-- Breadcrumb/Header --}}
        <div class="mb-4">
            <h4 class="fw-semibold mb-1">
                <i class="ti ti-{{ isset($kategori) ? 'edit' : 'plus' }} me-2 text-primary"></i>
                {{ isset($kategori) ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
            </h4>
            <p class="text-muted mb-0">Pastikan penamaan kategori jelas untuk mempermudah klasifikasi alat.</p>
        </div>

        <div class="card shadow-none border">
            <div class="card-body p-4">
                <form method="POST"
                      action="{{ isset($kategori) ? route('admin.kategori.update', $kategori->id) : route('admin.kategori.store') }}">
                    @csrf
                    @if(isset($kategori)) @method('PUT') @endif

                    {{-- Nama Kategori --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="ti ti-tag"></i></span>
                            <input type="text" name="nama_kategori"
                                   class="form-control @error('nama_kategori') is-invalid @enderror"
                                   value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}"
                                   placeholder="Contoh: Elektronik, Alat Ukur, dll." required>
                        </div>
                        @error('nama_kategori')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="ti ti-notes"></i></span>
                            <textarea name="deskripsi" rows="4"
                                      class="form-control @error('deskripsi') is-invalid @enderror"
                                      placeholder="Penjelasan singkat mengenai kategori ini...">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
                        </div>
                        @error('deskripsi')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex gap-2 pt-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="ti ti-device-floppy me-1"></i>
                            {{ isset($kategori) ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                        </button>
                        <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-secondary px-4">
                            Batal
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
