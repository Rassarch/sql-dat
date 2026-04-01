<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Peminjaman Alat')</title>
  <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/favicon.png') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
</head>
<body>

<div id="main-wrapper" class="page-wrapper" layout="vertical" navbarbg="skin6"
     sidebartype="full" sidebar-position="fixed" header-position="fixed">

  {{-- ===== HEADER / NAVBAR ===== --}}
  <header class="app-header">
    <nav class="navbar navbar-expand-lg navbar-light">
      <ul class="navbar-nav">
        <li class="nav-item d-block d-xl-none">
          <a class="nav-link sidebartoggler" id="headerCollapse" href="javascript:void(0)">
            <i class="ti ti-menu-2"></i>
          </a>
        </li>
      </ul>
      <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
          <li class="nav-item">
            <span class="nav-link text-muted">
              <i class="ti ti-user me-1"></i>{{ auth()->user()->name }}
              <span class="badge bg-primary ms-1">{{ ucfirst(auth()->user()->role) }}</span>
            </span>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="ti ti-logout"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
            </form>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  {{-- ===== SIDEBAR ===== --}}
  <aside class="left-sidebar">
    <div>
      <div class="brand-logo d-flex align-items-center justify-content-between">
        <a href="#" class="text-nowrap logo-img">
          <span class="fw-bold fs-5 text-primary">Peminjaman Alat</span>
        </a>
        <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
          <i class="ti ti-x fs-6"></i>
        </div>
      </div>

      <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
        <ul id="sidebarnav">

          {{-- MENU ADMIN --}}
          @if(auth()->user()->role === 'admin')
          <li class="nav-small-cap">
            <span class="hide-menu">Admin</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
              <i class="ti ti-layout-dashboard"></i>
              <span class="hide-menu">Dashboard</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
               href="{{ route('admin.users.index') }}">
              <i class="ti ti-users"></i>
              <span class="hide-menu">Kelola User</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"
               href="{{ route('admin.kategori.index') }}">
              <i class="ti ti-category"></i>
              <span class="hide-menu">Kategori</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.alat.*') ? 'active' : '' }}"
               href="{{ route('admin.alat.index') }}">
              <i class="ti ti-tools"></i>
              <span class="hide-menu">Data Alat</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}"
               href="{{ route('admin.peminjaman.index') }}">
              <i class="ti ti-clipboard-list"></i>
              <span class="hide-menu">Peminjaman</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}"
               href="{{ route('admin.pengembalian.index') }}">
              <i class="ti ti-arrow-back-up"></i>
              <span class="hide-menu">Pengembalian</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.log.*') ? 'active' : '' }}"
               href="{{ route('admin.log.index') }}">
              <i class="ti ti-activity"></i>
              <span class="hide-menu">Log Aktivitas</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('admin.laporan') ? 'active' : '' }}"
               href="{{ route('admin.laporan') }}">
              <i class="ti ti-report"></i>
              <span class="hide-menu">Cetak Laporan</span>
            </a>
          </li>
          @endif

          {{-- MENU PETUGAS --}}
          @if(auth()->user()->role === 'petugas')
          <li class="nav-small-cap">
            <span class="hide-menu">Petugas</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('petugas.dashboard') ? 'active' : '' }}"
               href="{{ route('petugas.dashboard') }}">
              <i class="ti ti-layout-dashboard"></i>
              <span class="hide-menu">Dashboard</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('petugas.peminjaman.*') ? 'active' : '' }}"
               href="{{ route('petugas.peminjaman.index') }}">
              <i class="ti ti-clipboard-check"></i>
              <span class="hide-menu">Setujui Peminjaman</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('petugas.pengembalian.*') ? 'active' : '' }}"
               href="{{ route('petugas.pengembalian.index') }}">
              <i class="ti ti-arrow-back-up"></i>
              <span class="hide-menu">Pengembalian</span>
            </a>
          </li>
          @endif

          {{-- MENU PEMINJAM --}}
          @if(auth()->user()->role === 'peminjam')
          <li class="nav-small-cap">
            <span class="hide-menu">Peminjam</span>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('peminjam.dashboard') ? 'active' : '' }}"
               href="{{ route('peminjam.dashboard') }}">
              <i class="ti ti-layout-dashboard"></i>
              <span class="hide-menu">Dashboard</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('peminjam.alat.*') ? 'active' : '' }}"
               href="{{ route('peminjam.alat.index') }}">
              <i class="ti ti-tools"></i>
              <span class="hide-menu">Daftar Alat</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('peminjam.pinjam.*') ? 'active' : '' }}"
               href="{{ route('peminjam.pinjam.create') }}">
              <i class="ti ti-plus"></i>
              <span class="hide-menu">Ajukan Pinjam</span>
            </a>
          </li>
          <li class="sidebar-item">
            <a class="sidebar-link {{ request()->routeIs('peminjam.riwayat') ? 'active' : '' }}"
               href="{{ route('peminjam.riwayat') }}">
              <i class="ti ti-history"></i>
              <span class="hide-menu">Riwayat</span>
            </a>
          </li>
          @endif

        </ul>
      </nav>
    </div>
  </aside>

  {{-- ===== KONTEN UTAMA ===== --}}
  <div class="body-wrapper">
    <div class="container-fluid">

      {{-- Flash Message --}}
      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
          <i class="ti ti-circle-check me-2"></i>{{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
          <i class="ti ti-alert-circle me-2"></i>{{ session('error') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
      @endif

      @yield('content')

    </div>
  </div>

</div>{{-- end #main-wrapper --}}

<script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
<script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/libs/simplebar/dist/simplebar.js') }}"></script>
<script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
<script src="{{ asset('assets/js/app.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
@stack('scripts')
</body>
</html>
