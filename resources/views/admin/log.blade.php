@extends('layouts.app')
@section('title', 'Log Aktivitas')

@section('content')
<div class="row mt-4">
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-body">

                {{-- Header --}}
                <div class="d-md-flex align-items-center mb-4">
                    <div>
                        <h4 class="card-title fw-semibold mb-1">
                            <i class="ti ti-activity me-2 text-primary"></i>Audit Log Aktivitas
                        </h4>
                        <p class="card-subtitle text-muted mb-0">Catatan riwayat perubahan dan aksi seluruh pengguna sistem</p>
                    </div>
                </div>

                <div class="table-responsive mt-2">
                    <table class="table mb-0 text-nowrap varient-table align-middle fs-3">
                        <thead>
                            <tr>
                                <th scope="col" class="px-0 text-muted" width="180">Waktu & IP</th>
                                <th scope="col" class="px-0 text-muted">User</th>
                                <th scope="col" class="px-0 text-muted">Aksi & Tabel</th>
                                <th scope="col" class="px-0 text-muted">Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($data as $log)
                                <tr>
                                    {{-- Kolom 1: Waktu & IP (Digabung agar ringkas) --}}
                                    <td class="px-0">
                                        <div class="text-dark fw-medium">
                                            {{ \Carbon\Carbon::parse($log->created_at)->format('d M Y') }}
                                        </div>
                                        <div class="text-muted small">
                                            {{ \Carbon\Carbon::parse($log->created_at)->format('H:i') }} •
                                            <span class="text-primary">{{ $log->ip_address ?? '0.0.0.0' }}</span>
                                        </div>
                                    </td>

                                    {{-- Kolom 2: User dengan Avatar --}}
                                    <td class="px-0">
                                        <div class="d-flex align-items-center">
                                            @if($log->user)
                                                <img src="https://ui-avatars.com/api/?name={{ urlencode($log->user->nama ?? $log->user->name) }}&background=random&color=fff"
                                                     class="rounded-circle" width="35" alt="avatar" />
                                                <div class="ms-3">
                                                    <h6 class="mb-0 fw-bold">{{ $log->user->nama ?? $log->user->name }}</h6>
                                                    <span class="badge bg-light text-dark border border-opacity-25" style="font-size: 0.65rem;">
                                                        {{ strtoupper($log->user->role) }}
                                                    </span>
                                                </div>
                                            @else
                                                <div class="p-2 bg-light rounded-circle d-flex align-items-center justify-content-center" style="width:35px; height:35px;">
                                                    <i class="ti ti-settings text-muted"></i>
                                                </div>
                                                <div class="ms-3">
                                                    <h6 class="mb-0 fw-bold text-muted italic">System / Guest</h6>
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    {{-- Kolom 3: Badge Aksi & Nama Tabel --}}
                                    <td class="px-0">
                                        @php
                                            $aksi = strtoupper($log->aksi);
                                            $color = [
                                                'LOGIN' => 'success',
                                                'LOGOUT' => 'secondary',
                                                'CREATE' => 'primary',
                                                'UPDATE' => 'warning',
                                                'DELETE' => 'danger',
                                                'AJUKAN PINJAM' => 'info',
                                                'UPDATE STATUS' => 'info',
                                            ][$aksi] ?? 'dark';
                                        @endphp
                                        <div class="mb-1">
                                            <span class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }} border border-{{ $color }} border-opacity-25">
                                                {{ $aksi }}
                                            </span>
                                        </div>
                                        @if($log->tabel_terkait)
                                            <span class="text-muted small">Tabel: <code class="text-primary">{{ $log->tabel_terkait }}</code></span>
                                        @endif
                                    </td>

                                    {{-- Kolom 4: Deskripsi (Wrapped agar tidak kepanjangan) --}}
                                    <td class="px-0">
                                        <p class="mb-0 text-wrap text-muted small" style="max-width: 300px; line-height: 1.4;">
                                            {{ $log->deskripsi }}
                                        </p>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="ti ti-notes-off fs-1 d-block mb-2"></i>
                                        Belum ada rekaman aktivitas sistem.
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
