@extends('layouts.admin')

@section('title', 'Kelola Klaim - Temu.in')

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
                            Kelola Klaim
                        </li>
                    </ul>
                </div>

                <div class="col-md-12">
                    <div class="page-header-title">
                        <h2 class="mb-0">Kelola Klaim</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">

            <h5 class="mb-3">Daftar Pengajuan Klaim Barang</h5>

            {{-- Pesan berhasil --}}
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan gagal --}}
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
                                    <th>Nama Pengaju</th>
                                    <th>Deskripsi Kepemilikan</th>
                                    <th>Foto Bukti</th>
                                    <th>Tanggal Pengajuan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($claims as $claim)
                                    <tr>
                                        {{-- Nomor --}}
                                        <td>{{ $loop->iteration }}</td>

                                        {{-- Nama barang --}}
                                        <td>
                                            {{ $claim->report->title }}
                                        </td>

                                        {{-- Data pengaju --}}
                                        <td>
                                            {{ $claim->user->name }}
                                        </td>

                                        {{-- Deskripsi bukti --}}
                                        <td>
                                            {{ $claim->proof_description }}
                                        </td>

                                        {{-- Foto bukti --}}
                                        <td>
                                            @if ($claim->proof_image)
                                                <a href="{{ asset('storage/' . $claim->proof_image) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $claim->proof_image) }}"
                                                        alt="Foto bukti klaim" width="80" class="rounded">
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>

                                        <td>{{ $claim->created_at->format('d-m-Y') }}</td>

                                        {{-- Status klaim --}}
                                        <td>
                                            @if ($claim->status === 'menunggu')
                                                <span class="badge bg-warning text-white">
                                                    Menunggu
                                                </span>
                                            @elseif ($claim->status === 'disetujui')
                                                <span class="badge bg-success">
                                                    Disetujui
                                                </span>
                                            @elseif ($claim->status === 'ditolak')
                                                <span class="badge bg-danger">
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ ucfirst($claim->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Aksi admin --}}
                                        <td>
                                            @if ($claim->status === 'menunggu')
                                                <div class="d-flex flex-column gap-2">

                                                    {{-- Tombol Setujui --}}
                                                    <form action="{{ route('admin.claims.approve', $claim->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menyetujui klaim ini?')">
                                                        @csrf

                                                        <button type="submit" class="btn btn-admin-approve btn-sm w-100">
                                                            Setujui
                                                        </button>
                                                    </form>

                                                    {{-- Tombol Tolak --}}
                                                    <form action="{{ route('admin.claims.reject', $claim->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menolak klaim ini?')">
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
                                        <td colspan="8" class="text-center text-muted">
                                            Belum ada pengajuan klaim.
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
