@extends('layouts.admin')

@section('title', 'Kelola Laporan - Temu.in')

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
                            Kelola Laporan
                        </li>
                    </ul>
                </div>

                <div class="col-md-12">
                    <div class="page-header-title">
                        <h2 class="mb-0">Kelola Laporan</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Daftar Laporan Barang</h5>

                <a href="{{ route('admin.reports.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-1"></i>
                    Tambah Data
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Barang</th>
                                    <th>Jenis Laporan</th>
                                    <th>Nama Pelapor</th>
                                    <th>Kategori</th>
                                    <th>Tanggal Laporan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($reports as $report)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $report->title }}</td>

                                        <td>
                                            @if ($report->type === 'lost')
                                                <span>Barang Hilang</span>
                                            @else
                                                <span>Barang Ditemukan</span>
                                            @endif
                                        </td>

                                        <td>{{ $report->user->name }}</td>

                                        <td>{{ $report->category->name }}</td>

                                        <td>{{ $report->incident_date->format('d-m-Y') }}</td>
                                        {{-- Status laporan --}}
                                        <td>
                                            @if ($report->status === 'menunggu')
                                                <span class="badge bg-warning text-white">
                                                    Menunggu
                                                </span>
                                            @elseif ($report->status === 'dipublikasikan')
                                                <span class="badge bg-success">
                                                    Disetujui
                                                </span>
                                            @elseif ($report->status === 'ditolak')
                                                <span class="badge bg-danger">
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Aksi admin --}}
                                        <td>
                                            @if ($report->status === 'menunggu')
                                                <div class="d-flex flex-column gap-2">

                                                    {{-- Tombol Setujui --}}
                                                    <form action="{{ route('admin.reports.approve', $report->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menyetujui laporan ini?')">
                                                        @csrf

                                                        <button type="submit" class="btn btn-admin-approve btn-sm w-100">
                                                            Setujui
                                                        </button>
                                                    </form>


                                                    {{-- Tombol Tolak --}}
                                                    <form action="{{ route('admin.reports.reject', $report->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menolak laporan ini?')">
                                                        @csrf

                                                        <button type="submit" class="btn btn-admin-reject btn-sm w-100">
                                                            Tolak
                                                        </button>
                                                    </form>

                                                </div>
                                            @else
                                                <span class="text-muted">
                                                    Selesai
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            Belum ada laporan barang.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection
