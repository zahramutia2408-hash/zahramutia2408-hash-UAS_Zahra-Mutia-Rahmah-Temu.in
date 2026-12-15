@extends('layouts.admin')

@section('title', 'Kelola Konfirmasi - Temu.in')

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
                            Kelola Konfirmasi
                        </li>
                    </ul>
                </div>

                <div class="col-md-12">
                    <div class="page-header-title">
                        <h2 class="mb-0">Kelola Konfirmasi</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">

            <h5 class="mb-3">Daftar Konfirmasi Penemuan Barang</h5>

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Nama Penemu</th>
                                    <th>Deskripsi Penemuan</th>
                                    <th>Foto Bukti</th>
                                    <th>Tanggal Konfirmasi</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($confirmations as $confirmation)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $confirmation->report->title ?? 'Barang tidak tersedia' }}
                                        </td>

                                        <td>
                                            {{ $confirmation->user->name ?? 'Pengguna tidak tersedia' }}
                                        </td>

                                        <td>
                                            {{ $confirmation->proof_description }}
                                        </td>

                                        <td>
                                            @if ($confirmation->proof_image)
                                                <a href="{{ asset('storage/' . $confirmation->proof_image) }}"
                                                    target="_blank">
                                                    <img src="{{ asset('storage/' . $confirmation->proof_image) }}"
                                                        alt="Foto bukti penemuan" width="80" class="rounded">
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>
                                            {{ $confirmation->created_at->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            @if ($confirmation->status === 'menunggu')
                                                <span class="badge bg-warning text-dark">
                                                    Menunggu
                                                </span>
                                            @elseif ($confirmation->status === 'disetujui')
                                                <span class="badge bg-success">
                                                    Disetujui
                                                </span>
                                            @elseif ($confirmation->status === 'ditolak')
                                                <span class="badge bg-danger">
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($confirmation->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($confirmation->status === 'menunggu')
                                                <div class="d-flex gap-2">

                                                    <form
                                                        action="{{ route('admin.confirmations.approve', $confirmation->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit" class="btn btn-success btn-sm"
                                                            onclick="return confirm('Apakah kamu yakin ingin menyetujui konfirmasi ini?')">
                                                            Setujui
                                                        </button>
                                                    </form>

                                                    <form
                                                        action="{{ route('admin.confirmations.reject', $confirmation->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit" class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Apakah kamu yakin ingin menolak konfirmasi ini?')">
                                                            Tolak
                                                        </button>
                                                    </form>

                                                </div>
                                            @else
                                                <span class="text-muted">Selesai</span>
                                            @endif
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            Belum ada konfirmasi penemuan barang.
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
