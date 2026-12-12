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
                        <h2 class="mb-0">Dashboard Admin</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- [ breadcrumb ] end -->
    <!-- [ Main Content ] start -->
    <div class="row">
        <!-- [ sample-page ] start -->
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2 f-w-400 text-muted">Total Pengguna</h6>
                    <h4 class="mb-3">
                        {{ number_format($totalUsers, 0, ',', '.') }}
                        <span class="badge bg-light-primary border border-primary">
                            <i class="ti ti-users"></i> User
                        </span>
                    </h4>
                    <p class="mb-0 text-muted text-sm">
                        Jumlah seluruh pengguna terdaftar di Temu.in
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2 f-w-400 text-muted">Total Laporan</h6>
                    <h4 class="mb-3">
                        {{ number_format($totalReports, 0, ',', '.') }}
                        <span class="badge bg-light-success border border-success">
                            <i class="ti ti-file-text"></i> Laporan
                        </span>
                    </h4>
                    <p class="mb-0 text-muted text-sm">
                        Jumlah seluruh laporan yang masuk ke Temu.in
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2 f-w-400 text-muted">Laporan Menunggu Verifikasi</h6>
                    <h4 class="mb-3">
                        {{ number_format($pendingReports, 0, ',', '.') }}
                        <span class="badge bg-light-warning border border-warning">
                            <i class="ti ti-clock"></i> Menunggu
                        </span>
                    </h4>
                    <p class="mb-0 text-muted text-sm">
                        Jumlah laporan yang belum diverifikasi admin
                    </p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <h6 class="mb-2 f-w-400 text-muted">Total Klaim</h6>
                    <h4 class="mb-3">
                        {{ number_format($totalClaims, 0, ',', '.') }}
                        <span class="badge bg-light-danger border border-danger">
                            <i class="ti ti-hand-grab"></i> Klaim
                        </span>
                    </h4>
                    <p class="mb-0 text-muted text-sm">
                        Jumlah seluruh klaim barang di Temu.in
                    </p>
                </div>
            </div>
        </div>

        <!-- Grafik Jumlah Laporan per Bulan -->
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Jumlah Laporan per Bulan</h5>
                </div>
                <div class="card-body">
                    <div id="report-monthly-chart"></div>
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
