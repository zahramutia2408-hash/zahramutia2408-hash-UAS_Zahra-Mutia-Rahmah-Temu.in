<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin Temu.in')</title>

    <link rel="icon" href="{{ asset('template-admin/assets/images/favicon.svg') }}" type="image/x-icon">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&family=Raleway:wght@400;500;600;700;800&display=swap"
        id="main-font-link">

    <link rel="stylesheet" href="{{ asset('template-admin/assets/fonts/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('template-admin/assets/fonts/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('template-admin/assets/fonts/fontawesome.css') }}">
    <link rel="stylesheet" href="{{ asset('template-admin/assets/fonts/material.css') }}">

    <link rel="stylesheet" href="{{ asset('template-admin/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('template-admin/assets/css/style-preset.css') }}">
</head>

<body data-pc-preset="preset-1" data-pc-direction="ltr" data-pc-theme="light">


    {{-- Sidebar Admin --}}
    <nav class="pc-sidebar">
        <div class="navbar-wrapper">
            <div class="m-header">
                <a href="{{ route('admin.dashboard') }}" class="b-brand d-flex align-items-center text-decoration-none">

                    <img src="{{ asset('images/logo-temu.jpeg') }}" alt="Logo Temu.in"
                        style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%;">

                    <span class="ms-2 fw-bold text-white" style="font-size: 20px;">
                        Temu.in
                    </span>

                </a>
            </div>

            <div class="navbar-content">
                <ul class="pc-navbar">
                    <li class="pc-item">
                        <a href="{{ route('admin.dashboard') }}" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-dashboard"></i></span>
                            <span class="pc-mtext">Dashboard</span>
                        </a>
                    </li>

                    <li class="pc-item">
                        <a href="{{ route('admin.reports') }}" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-file-text"></i></span>
                            <span class="pc-mtext">Kelola Laporan</span>
                        </a>
                    </li>

                    <li class="pc-item">
                        <a href="{{ route('admin.claims') }}" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-clipboard-check"></i></span>
                            <span class="pc-mtext">Kelola Klaim</span>
                        </a>
                    </li>

                    <li class="pc-item">
                        <a href="{{ route('admin.confirmations') }}" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-search"></i></span>
                            <span class="pc-mtext">Kelola Konfirmasi</span>
                        </a>
                    </li>

                    <li class="pc-item">
                        <a href="{{ route('admin.users') }}" class="pc-link">
                            <span class="pc-micon"><i class="ti ti-users"></i></span>
                            <span class="pc-mtext">Kelola Pengguna</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Navbar Admin --}}
    <header class="pc-header">
        <div class="header-wrapper">
            <div class="me-auto pc-mob-drp">
                <ul class="list-unstyled">
                    <li class="pc-h-item pc-sidebar-collapse">
                        <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
                            <i class="ti ti-menu-2"></i>
                        </a>
                    </li>

                    <li class="pc-h-item pc-sidebar-popup">
                        <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
                            <i class="ti ti-menu-2"></i>
                        </a>
                    </li>

                    <li class="dropdown pc-h-item d-inline-flex d-md-none">
                        <a class="pc-head-link dropdown-toggle arrow-none m-0" data-bs-toggle="dropdown" href="#"
                            role="button" aria-haspopup="false" aria-expanded="false">
                            <i class="ti ti-search"></i>
                        </a>

                        <div class="dropdown-menu pc-h-dropdown drp-search">
                            <form action="{{ route('admin.search') }}" method="GET" class="px-3">
                                <div class="form-group mb-0 d-flex align-items-center">
                                    <i data-feather="search"></i>
                                    <input type="search" name="search" class="form-control border-0 shadow-none"
                                        placeholder="Cari laporan, klaim..." value="{{ request('search') }}">
                                </div>
                            </form>
                        </div>
                    </li>

                    <li class="pc-h-item d-none d-md-inline-flex">
                        <form action="{{ route('admin.search') }}" method="GET" class="header-search">
                            <i data-feather="search" class="icon-search"></i>
                            <input type="search" name="search" class="form-control"
                                placeholder="Cari laporan, klaim..." value="{{ request('search') }}">
                        </form>
                    </li>
                </ul>
            </div>

            {{-- Profile admin --}}

            <div class="ms-auto">
                <ul class="list-unstyled">
                    <li class="dropdown pc-h-item header-user-profile">
                        <a class="pc-head-link dropdown-toggle arrow-none me-0 d-flex align-items-center px-3 py-2"
                            style="border: 1px solid #000000; border-radius: 8px;" data-bs-toggle="dropdown"
                            href="#" role="button" aria-expanded="false" data-bs-auto-close="outside">

                            <i class="ti ti-user me-2" style="font-size: 20px; color: #0d6efd;"></i>

                            <span>{{ Auth::user()->name }}</span>
                        </a>


                        <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                            <div class="dropdown-header">
                                <div class="d-flex align-items-center">
                                    <i class="ti ti-user" style="font-size: 20px; color: #0d6efd;"></i>

                                    <div class="ms-3">
                                        <h6 class="mb-1">{{ Auth::user()->name }}</h6>
                                        <span>Administrator</span>
                                    </div>
                                </div>
                            </div>

                            <div class="dropdown-body">
                                <a href="{{ route('admin.profile.show') }}" class="dropdown-item">
                                    <i class="ti ti-user"></i>
                                    <span>View Profile</span>
                                </a>

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="ti ti-power"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </header>


    <div class="pc-container">
        <div class="pc-content">

            @yield('content')

        </div>
    </div>

    <script src="{{ asset('template-admin/assets/js/plugins/popper.min.js') }}"></script>
    <script src="{{ asset('template-admin/assets/js/plugins/simplebar.min.js') }}"></script>
    <script src="{{ asset('template-admin/assets/js/plugins/bootstrap.min.js') }}"></script>
    <script src="{{ asset('template-admin/assets/js/fonts/custom-font.js') }}"></script>
    <script src="{{ asset('template-admin/assets/js/pcoded.js') }}"></script>
    <script src="{{ asset('template-admin/assets/js/plugins/feather.min.js') }}"></script>

    @stack('scripts')

</body>

</html>
