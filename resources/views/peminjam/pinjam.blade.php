@extends('layouts.app')
@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="row mt-4 justify-content-center">
    <div class="col-lg-9 mb-4">

        {{-- Header Form --}}
        <div class="mb-4">
            <h4 class="fw-semibold mb-1">
                <i class="ti ti-shopping-cart-plus me-2 text-primary"></i>Ajukan Peminjaman
            </h4>
            <p class="text-muted mb-0">Isi detail tanggal dan pilih alat-alat yang ingin kamu pinjam.</p>
        </div>

        <div class="card shadow-none border">
            <div class="card-body p-4">
                <form method="POST" action="{{ route('peminjam.pinjam.store') }}" id="formPinjam">
                    @csrf

                    {{-- Bagian 1: Detail Peminjaman --}}
                    <h5 class="fw-semibold text-dark mb-3">Detail Peminjaman</h5>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label fw-semibold">Tanggal Rencana Kembali <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="ti ti-calendar"></i></span>
                                <input type="date" name="tgl_kembali_rencana"
                                    class="form-control @error('tgl_kembali_rencana') is-invalid @enderror"
                                    value="{{ old('tgl_kembali_rencana') }}"
                                    min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                            </div>
                            @error('tgl_kembali_rencana')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-4">
                            <label class="form-label fw-semibold">Catatan Peminjaman <span class="text-muted fw-normal">(Opsional)</span></label>
                            <textarea name="catatan" rows="3" class="form-control" placeholder="Contoh: Digunakan untuk acara seminar kampus di Aula.">{{ old('catatan') }}</textarea>
                        </div>
                    </div>

                    <hr class="border-secondary border-opacity-25 my-4">

                    {{-- Bagian 2: Daftar Alat --}}
                    <h5 class="fw-semibold text-dark mb-3">Keranjang Alat <span class="text-danger">*</span></h5>

                    <div id="alat-list">
                        {{-- Baris Alat Pertama --}}
                        <div class="row alat-row mb-3 align-items-end bg-light bg-opacity-50 border rounded p-3 mx-0 hover-effect">
                            <div class="col-md-7 mb-3 mb-md-0 px-2">
                                <label class="form-label text-muted small fw-semibold">Pilih Alat</label>
                                <select name="alat_id[]" class="form-select border-secondary border-opacity-25" required>
                                    <option value="">-- Pilih Alat --</option>
                                    @foreach ($alat as $a)
                                        <option value="{{ $a->id }}" {{ request('alat_id') == $a->id ? 'selected' : '' }}>
                                            {{ $a->nama_alat }} (Tersedia: {{ $a->stok_tersedia }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 mb-3 mb-md-0 px-2">
                                <label class="form-label text-muted small fw-semibold">Jumlah</label>
                                <input type="number" name="jumlah[]" class="form-control border-secondary border-opacity-25" min="1" value="1" required>
                            </div>
                            <div class="col-md-2 px-2">
                                <button type="button" class="btn btn-outline-danger btn-hapus-alat w-100" disabled title="Hapus Alat">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Tambah Baris --}}
                    <button type="button" id="btn-tambah-alat" class="btn btn-light w-100 border border-dashed text-primary mb-4 py-2 hover-effect">
                        <i class="ti ti-plus me-1"></i> Tambah Alat Lainnya
                    </button>

                    <hr class="border-secondary border-opacity-25 my-4">

                    {{-- Bagian 3: Tombol Aksi Akhir --}}
                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('peminjam.alat.index') }}" class="btn btn-outline-secondary px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm">
                            <i class="ti ti-send me-2"></i>Kirim Pengajuan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<style>
    /* Utility Class untuk form modern */
    .border-dashed { border-style: dashed !important; border-width: 2px !important; }
    .hover-effect { transition: background-color 0.2s ease, border-color 0.2s ease; }
    .hover-effect:hover { border-color: var(--bs-primary) !important; }
    #btn-tambah-alat:hover { background-color: var(--bs-primary-light); }
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const btnTambah = document.getElementById('btn-tambah-alat');
    const list = document.getElementById('alat-list');

    if(!btnTambah || !list) return;

    // Template option dikompres agar rapi
    const alatOptions = `@foreach($alat as $a)<option value="{{ $a->id }}">{{ $a->nama_alat }} (Tersedia: {{ $a->stok_tersedia }})</option>@endforeach`;

    btnTambah.addEventListener('click', function () {
      const row  = document.createElement('div');
      // Pastikan class ini SAMA PERSIS dengan baris pertama di atas agar bentuknya tidak belang
      row.className = 'row alat-row mb-3 align-items-end bg-light bg-opacity-50 border rounded p-3 mx-0 hover-effect';
      row.innerHTML = `
        <div class="col-md-7 mb-3 mb-md-0 px-2">
            <label class="form-label text-muted small fw-semibold">Pilih Alat</label>
            <select name="alat_id[]" class="form-select border-secondary border-opacity-25" required>
                <option value="">-- Pilih Alat --</option>
                ${alatOptions}
            </select>
        </div>
        <div class="col-md-3 mb-3 mb-md-0 px-2">
            <label class="form-label text-muted small fw-semibold">Jumlah</label>
            <input type="number" name="jumlah[]" class="form-control border-secondary border-opacity-25" min="1" value="1" required>
        </div>
        <div class="col-md-2 px-2">
            <button type="button" class="btn btn-outline-danger btn-hapus-alat w-100" title="Hapus Alat">
                <i class="ti ti-trash"></i>
            </button>
        </div>`;

      list.appendChild(row);
      updateHapusButtons();
    });

    list.addEventListener('click', function (e) {
      const btnHapus = e.target.closest('.btn-hapus-alat');
      if (btnHapus) {
        e.target.closest('.alat-row').remove();
        updateHapusButtons();
      }
    });

    function updateHapusButtons() {
      const rows = document.querySelectorAll('.alat-row');
      rows.forEach((row) => {
        const btn = row.querySelector('.btn-hapus-alat');
        if(btn) {
            btn.disabled = rows.length === 1;
        }
      });
    }
});
</script>
@endpush
