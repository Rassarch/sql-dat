@extends('layouts.app')
@section('title', 'Kelola User')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-md-flex align-items-center mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">
                            <i class="ti ti-users me-2"></i>Kelola User
                        </h4>
                        <p class="card-subtitle text-muted mb-0">Manajemen hak akses dan akun pengguna sistem</p>
                    </div>
                    <div class="ms-auto mt-3 mt-md-0">
                        <button class="btn btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
                            <i class="ti ti-plus"></i> Tambah User
                        </button>
                    </div>
                </div>

                {{-- Table --}}
                <div class="table-responsive mt-2">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted">Pengguna</th>
                                <th scope="col" class="px-0 text-muted">Email</th>
                                <th scope="col" class="px-0 text-muted">Role</th>
                                <th scope="col" class="px-0 text-muted">Status</th>
                                <th scope="col" class="px-0 text-muted text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $user)
                                <tr>
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=random&color=fff"
                                                 class="rounded-circle" width="40" alt="avatar" />
                                            <div class="ms-3">
                                                <h6 class="mb-0 fw-bolder">{{ $user->name }}</h6>
                                                <span class="text-muted small">ID: #{{ $user->id }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-0 text-muted">{{ $user->email }}</td>
                                    <td class="px-0">
                                        @php
                                            $rb = ['admin'=>'danger','petugas'=>'warning','peminjam'=>'primary'][$user->role] ?? 'secondary'
                                        @endphp
                                        <span class="badge bg-{{ $rb }} bg-opacity-10 text-{{ $rb }} border border-{{ $rb }} border-opacity-25">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </td>
                                    <td class="px-0">
                                        <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                                            {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="px-0 text-end">
                                        <div class="d-flex justify-content-end gap-1">
                                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-light text-warning" title="Edit">
                                                <i class="ti ti-edit fs-5"></i>
                                            </a>
                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-light text-danger" title="Hapus">
                                                        <i class="ti ti-trash fs-5"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center py-5 text-muted">Belum ada data user.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $data->links() }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah User (Tetap sama, hanya poles sedikit) --}}
<div class="modal fade" id="modalTambahUser" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-semibold"><i class="ti ti-user-plus me-2 text-primary"></i>Tambah User Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Role / Hak Akses</label>
                        <select name="role" class="form-select" required>
                            <option value="peminjam">Peminjam (Siswa/Anggota)</option>
                            <option value="petugas">Petugas (Staff)</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="ti ti-device-floppy me-1"></i> Simman Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
