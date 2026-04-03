<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Peminjaman Alat')</title>
    <link rel="shortcut icon" type="{{ asset('assets/image/png') }}"
        href="{{ asset('assets/images/logos/favicon.png') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
</head>

<body>
    <!--  Body Wrapper -->
    <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
        data-sidebar-position="fixed" data-header-position="fixed">

        <!--  App Topstrip -->
        <div class="app-topstrip bg-dark py-6 px-3 w-100 d-lg-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center justify-content-center gap-5 mb-2 mb-lg-0">
                <a class="d-flex justify-content-center" href="#">
                    <img src="{{ asset('assets/images/logos/logo-wrappixel.svg') }}" alt="" width="150">
                </a>


            </div>

            <div class="d-lg-flex align-items-center gap-2">
                <h3 class="text-white mb-2 mb-lg-0 fs-5 text-center">Check Flexy Premium Version</h3>
                <div class="d-flex align-items-center justify-content-center gap-2">

                    <div class="dropdown d-flex">
                        <a class="btn btn-primary d-flex align-items-center gap-1 " href="javascript:void(0)"
                            id="drop4" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-shopping-cart fs-5"></i>
                            Buy Now
                            <i class="ti ti-chevron-down fs-5"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>
        <!-- Sidebar Start -->
        <aside class="left-sidebar">
            <!-- Sidebar scroll-->
            <div>
                <div class="brand-logo d-flex align-items-center justify-content-between">
                    <a href="./index.html" class="text-nowrap logo-img">
                        <img src="{{ asset('assets/images/logos/logo.svg')  }}" alt="" />
                    </a>
                    <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                        <i class="ti ti-x fs-6"></i>
                    </div>
                </div>
                <!-- Sidebar navigation-->
                <!-- ---------------------------------- -->
                <!-- Dashboard -->
                <!-- ---------------------------------- -->
                <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
                    <ul id="sidebarnav">
                        @if (auth()->user()->role === 'admin')
                            <li class="nav-small-cap">
                                <iconify-icon icon="solar:menu-dots-linear"
                                    class="nav-small-cap-icon fs-4"></iconify-icon>
                                <span class="hide-menu">Admin</span>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                    href="{{ route('admin.dashboard') }}">
                                    <i class="ti ti-atom"></i>
                                    <span class="hide-menu">Dashboard</span>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link justify-content-between {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                                    href="{{ route('admin.users.index') }}" aria-expanded="false">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="d-flex">
                                            <i class="ti ti-user"></i>
                                        </span>
                                        <span class="hide-menu">User</span>
                                    </div>

                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link justify-content-between {{ request()->routeIs('admin.alat.*') ? 'active' : '' }}"
                                    href="{{ route('admin.alat.index') }}" aria-expanded="false">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="d-flex">
                                            <i class="ti ti-tools"></i>
                                        </span>
                                        <span class="hide-menu">Data Alat</span>
                                    </div>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link justify-content-between {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}"
                                    href="{{ route('admin.kategori.index') }}" aria-expanded="false">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="d-flex">
                                            <i class="ti ti-category"></i>
                                        </span>
                                        <span class="hide-menu">Kategori</span>
                                    </div>

                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link justify-content-between {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}"
                                    href="{{ route('admin.peminjaman.index') }}" aria-expanded="false">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="d-flex">
                                            <i class="ti ti-clipboard-list"></i>
                                        </span>
                                        <span class="hide-menu">Peminjaman</span>
                                    </div>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link justify-content-between {{ request()->routeIs('admin.pengembalian.*') ? 'active' : '' }}"
                                    href="{{ route('admin.pengembalian.index') }}" aria-expanded="false">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="d-flex">
                                            <i class="ti ti-arrow-back-up"></i>
                                        </span>
                                        <span class="hide-menu">Pengembalian</span>
                                    </div>
                                </a>
                            </li>
                            <li class="sidebar-item">
                                <a class="sidebar-link justify-content-between {{ request()->routeIs('admin.log.*') ? 'active' : '' }}"
                                    href="{{ route('admin.log.index') }}" aria-expanded="false">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="d-flex">
                                            <i class="ti ti-activity"></i>
                                        </span>
                                        <span class="hide-menu">Log Aktivitas</span>
                                    </div>
                                </a>
                            </li>
                        @endif

                        {{-- Petugas --}}
                        @if (auth()->user()->role === 'petugas')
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
                            <li class="sidebar-item">
                                <a class="sidebar-link justify-content-between {{ request()->routeIs('petugas.laporan') ? 'active' : '' }}"
                                    href="{{ route('petugas.laporan') }}" aria-expanded="false">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="d-flex">
                                            <i class="ti ti-report"></i>
                                        </span>
                                        <span class="hide-menu">Cetak Laporan</span>
                                    </div>
                                </a>
                            </li>
                        @endif

                        {{-- Peminjam --}}
                        @if (auth()->user()->role === 'peminjam')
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
                                <a class="sidebar-link {{ request()->routeIs('peminjam.pengembalian.index') ? 'active' : '' }}"
                                    href="{{ route('peminjam.pengembalian.index') }}">
                                    <i class="ti ti-arrow-back-up"></i>
                                    <span class="hide-menu">Pengembalian</span>
                                </a>
                            </li>
                        @endif
                        <!-- End Sidebar navigation -->
            </div>
            <!-- End Sidebar scroll-->
        </aside>
        <!--  Sidebar End -->
        <!--  Main wrapper -->
        <div class="body-wrapper">
            <!--  Header Start -->
            <header class="app-header">
                <nav class="navbar navbar-expand-lg navbar-light">
                    <ul class="navbar-nav">
                        <li class="nav-item d-block d-xl-none">
                            <a class="nav-link sidebartoggler " id="headerCollapse" href="javascript:void(0)">
                                <i class="ti ti-menu-2"></i>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link " href="javascript:void(0)" id="drop1" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <i class="ti ti-bell"></i>
                                <div class="notification bg-primary rounded-circle"></div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-animate-up" aria-labelledby="drop1">
                                <div class="message-body">
                                    <a href="javascript:void(0)" class="dropdown-item">
                                        Item 1
                                    </a>
                                    <a href="javascript:void(0)" class="dropdown-item">
                                        Item 2
                                    </a>
                                </div>
                            </div>
                        </li>
                    </ul>
                    <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
                        <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">

                            <li class="nav-item dropdown">
                                <a class="nav-link " href="javascript:void(0)" id="drop2"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <img src="{{ asset('assets/images/profile/user-1.jpg') }}" alt=""
                                        width="35" height="35" class="rounded-circle">
                                </a>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up"
                                    aria-labelledby="drop2">
                                    <div class="message-body">
                                        <a href="javascript:void(0)"
                                            class="d-flex align-items-center gap-2 dropdown-item">
                                            <i class="ti ti-user fs-6"></i>
                                            <p class="mb-0 fs-3">{{ auth()->user()->nama }}</p>
                                        </a>
                                        <a href="{{ route('logout') }}"
                                            class="d-flex align-items-center gap-2 dropdown-item"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="ti ti-logout fs-6"></i>
                                            <p class="mb-0 fs-3">Logout</p>
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            class="d-none">
                                            @csrf
                                        </form>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </header>
            <!--  Header End -->
            <div class="body-wrapper-inner">
                <div class="container-fluid">
                    <!--  Row 1 -->
                    {{-- Segala macam pesan --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            <i class="ti ti-circle-check me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            <i class="ti ti-alert-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                    <div class="py-6 px-6 text-center">
                        <p class="mb-0 fs-4">Design and Developed by <a href="#"
                                class="pe-1 text-primary text-decoration-underline">Wrappixel.com</a> Distributed by <a
                                href="https://themewagon.com" target="_blank">ThemeWagon</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
    <script src="{{ asset('assets/libs/apexcharts/dist/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/libs/simplebar/dist/simplebar.js') }}"></script>
    <script src="{{ asset('assets/js/dashboard.js') }}"></script>
    <!-- solar icons -->
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>

    @stack('scripts')

</body>

</html>
