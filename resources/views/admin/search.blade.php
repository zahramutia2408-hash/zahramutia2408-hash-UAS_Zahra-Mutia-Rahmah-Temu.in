@extends('layouts.admin')

@section('title', 'Pencarian Global - Admin Temu.in')

@section('content')

    <div class="py-3">

        <h3 class="fw-bold mb-2">Pencarian Global</h3>

        <p class="text-muted mb-4">
            Cari data laporan, klaim, dan pengguna dalam satu tempat.
        </p>

        @if ($search !== '')

            <div class="alert alert-info">
                Hasil pencarian untuk: <strong>{{ $search }}</strong>
                <br>
                Total:
                {{ $reports->count() }} laporan,
                {{ $claims->count() }} klaim,
                {{ $users->count() }} pengguna.
            </div>

            {{-- hasil laporan --}}
            <section class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Data Laporan</h5>
                    <span class="badge bg-primary">{{ $reports->count() }} hasil</span>
                </div>

                @forelse ($reports as $report)
                    <div class="card result-card mb-3">
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between gap-2">
                                <h6 class="fw-bold mb-1">{{ $report->title }}</h6>

                                <span
                                    class="badge
                                            @if ($report->status === 'dipublikasikan') bg-success
                                            @elseif ($report->status === 'menunggu') bg-warning text-white
                                            @elseif ($report->status === 'ditolak') bg-danger
                                            @else bg-secondary @endif">
                                    {{ $report->status === 'dipublikasikan' ? 'Disetujui' : ucfirst(str_replace('_', ' ', $report->status)) }}
                                </span>
                            </div>

                            <p class="text-muted small mb-2">
                                {{ $report->type === 'lost' ? 'Barang Hilang' : 'Barang Ditemukan' }}
                                · {{ $report->category->name }}
                            </p>

                            <p class="mb-1">
                                <strong>Pelapor:</strong> {{ $report->user->name }}
                            </p>

                            <p class="mb-1">
                                <strong>Lokasi:</strong> {{ $report->location }}
                            </p>

                            <p class="mb-3">
                                <strong>Tanggal:</strong>
                                {{ $report->incident_date->format('d-m-Y') }}
                            </p>

                            <a href="{{ route('admin.reports') }}" class="btn btn-primary btn-sm">
                                Buka Kelola Laporan
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Tidak ada laporan yang cocok.</p>
                @endforelse
            </section>

            {{-- hasil klaim --}}
            <section class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Data Klaim</h5>
                    <span class="badge bg-primary">{{ $claims->count() }} hasil</span>
                </div>

                @forelse ($claims as $claim)
                    <div class="card result-card mb-3">
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between gap-2">
                                <h6 class="fw-bold mb-1">
                                    {{ $claim->report->title ?? 'Laporan tidak tersedia' }}
                                </h6>

                                <span
                                    class="badge
                                            @if ($claim->status === 'disetujui') bg-success
                                            @elseif ($claim->status === 'menunggu') bg-warning text-dark
                                            @elseif ($claim->status === 'ditolak') bg-danger
                                            @else bg-secondary @endif">
                                    {{ ucfirst($claim->status) }}
                                </span>
                            </div>

                            <p class="mb-1">
                                <strong>Pengaju:</strong> {{ $claim->user->name }}
                            </p>

                            <p class="mb-3">
                                <strong>Bukti:</strong>
                                {{ \Illuminate\Support\Str::limit($claim->proof_description, 120) }}
                            </p>

                            <a href="{{ route('admin.claims') }}" class="btn btn-primary btn-sm">
                                Buka Verifikasi Klaim
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Tidak ada klaim yang cocok.</p>
                @endforelse
            </section>

            {{-- Hasil pengguna --}}
            <section class="mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Data Pengguna</h5>
                    <span class="badge bg-primary">{{ $users->count() }} hasil</span>
                </div>

                @forelse ($users as $user)
                    <div class="card result-card mb-3">
                        <div class="card-body">
                            <h6 class="fw-bold">{{ $user->name }}</h6>

                            <p class="mb-1">
                                <strong>Email:</strong> {{ $user->email }}
                            </p>

                            <p class="mb-1">
                                <strong>NIM:</strong> {{ $user->nim ?? '-' }}
                            </p>

                            <p class="mb-0">
                                <strong>Telepon:</strong> {{ $user->phone ?? '-' }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Tidak ada pengguna yang cocok.</p>
                @endforelse
            </section>
        @else
            <div class="alert alert-secondary text-center">
                Masukkan kata kunci untuk mulai mencari data.
            </div>

        @endif

    </div>

@endsection
