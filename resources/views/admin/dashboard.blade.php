@extends('layouts.admin')

@section('title', 'Dashboard Admin - Temu.in')

@section('content')

    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Temu.in</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">
                            Dashboard Admin
                        </li>
                    </ul>
                </div>

                <div class="col-md-12">
                    <div class="page-header-title">
                        <h2 class="fw-bold mb-2">
                            Halo, {{ Auth::user()->name }}!
                        </h2>
                        <h5 class="mb-3">Selamat datang di dashboard Temu.in.
                            Kelola laporan barang hilang dan ditemukan,
                            pantau pengajuan klaim serta konfirmasi penemuan,
                            dan bantu proses pengembalian barang kepada pemiliknya.
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- [ Main Content ] start -->
    <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-stat-card h-100">
                <div class="card-body">
                    <h3 class="mb-4 f-w-800 text-muted">Total Pengguna</h3>
                    <h4 class="mb-4">
                        {{ number_format($totalUsers, 0, ',', '.') }}
                        <span class="badge bg-light-primary border border-primary">
                            <i class="ti ti-users"></i> User
                        </span>
                    </h4>
                    <p class="mb-0 text-muted fs-6">
                        Jumlah seluruh pengguna terdaftar di Temu.in
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-stat-card h-100">
                <div class="card-body">
                    <h3 class="mb-4 f-w-800 text-muted">Total Laporan</h3>
                    <h4 class="mb-4">
                        {{ number_format($totalReports, 0, ',', '.') }}
                        <span class="badge bg-light-success border border-success">
                            <i class="ti ti-file-text"></i> Laporan
                        </span>
                    </h4>
                    <p class="mb-0 text-muted fs-6">
                        Jumlah seluruh laporan yang masuk ke Temu.in
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-stat-card h-100">
                <div class="card-body">
                    <h3 class="mb-4 f-w-800 text-muted">Total Konfirmasi</h3>
                    <h4 class="mb-4">
                        {{ number_format($totalConfirmations, 0, ',', '.') }}
                        <span class="badge bg-light-primary border border-primary">
                            <i class="ti ti-search"></i> Konfirmasi
                        </span>
                    </h4>
                    <p class="mb-0 text-muted fs-6">
                        Jumlah seluruh konfirmasi penemuan barang
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card dashboard-stat-card h-100">
                <div class="card-body">
                    <h3 class="mb-4 f-w-800 text-muted">Total Klaim</h3>
                    <h4 class="mb-4">
                        {{ number_format($totalClaims, 0, ',', '.') }}
                        <span class="badge bg-light-danger border border-danger">
                            <i class="ti ti-hand-grab"></i> Klaim
                        </span>
                    </h4>
                    <p class="mb-0 text-muted fs-6">
                        Jumlah seluruh klaim barang di Temu.in
                    </p>
                </div>
            </div>
        </div>

    </div> {{-- Penutup row --}}

@endsection

@push('scripts')
    <script src="{{ asset('template-admin/assets/js/plugins/apexcharts.min.js') }}"></script>

    <script>
        layout_change('light');
        change_box_container('false');
        layout_rtl_change('false');
        preset_change("preset-1");
        font_change("Public-Sans");
    </script>
@endpush
