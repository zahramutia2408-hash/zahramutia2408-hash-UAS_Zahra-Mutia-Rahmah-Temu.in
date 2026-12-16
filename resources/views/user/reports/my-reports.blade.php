<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya - Temu.in</title>

    <link href="{{ asset('template-user/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/css/main.css') }}" rel="stylesheet">
</head>

<body class="index-page" style="padding-top: 80px;">

    @include('layouts.user-navbar')

    <main class="main">
        <section class="section">
            <div class="container">

                <div class="mb-4">
                    <h2 class="fw-bold">Laporan Saya</h2>
                    <p class="text-muted">
                        Daftar laporan barang hilang dan ditemukan yang telah kamu buat.
                    </p>
                </div>

                <div class="row g-4">

                    @forelse ($reports as $report)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="card h-100 shadow-sm border-0">

                                @if ($report->image_path)
                                    <img src="{{ asset('storage/' . $report->image_path) }}" class="card-img-top"
                                        alt="{{ $report->title }}" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center"
                                        style="height: 200px;">
                                        <span class="text-muted">Tidak ada foto</span>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column">

                                    <h5 class="card-title fw-bold">
                                        {{ $report->title }}
                                    </h5>

                                    <div class="mb-3">
                                        @if ($report->type === 'lost')
                                            <span class="badge bg-danger">Barang Hilang</span>
                                        @else
                                            <span class="badge bg-success">Barang Ditemukan</span>
                                        @endif
                                    </div>

                                    <p class="small mb-2">
                                        <strong>Lokasi:</strong> {{ $report->location }}
                                    </p>

                                    <p class="small mb-2">
                                        <strong>Tanggal:</strong>
                                        {{ $report->incident_date->format('d-m-Y') }}
                                    </p>

                                    <p class="small mb-3">
                                        <strong>Kategori:</strong>
                                        {{ $report->category->name ?? '-' }}
                                    </p>

                                    <hr>

                                    <div class="mb-3">
                                        <strong class="small">Status Laporan</strong>
                                        <div class="mt-2">
                                            @if ($report->status === 'menunggu')
                                                <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                            @elseif ($report->status === 'dipublikasikan')
                                                <span class="badge bg-primary">Disetujui</span>
                                            @elseif ($report->status === 'dalam_klaim')
                                                <span class="badge bg-info text-dark">Dalam Proses Klaim</span>
                                            @elseif ($report->status === 'selesai')
                                                <span class="badge bg-success">Selesai</span>
                                            @elseif ($report->status === 'ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="mt-auto">
                                        <a href="{{ route('reports.show', ['id' => $report->id, 'from' => 'my-reports']) }}"
                                            class="btn btn-primary w-100">
                                            Lihat Detail Barang
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </div>

                    @empty
                        <div class="col-12">
                            <div class="text-center py-5">
                                <i class="bi bi-clipboard-x display-3 text-secondary"></i>
                                <h4 class="mt-3 fw-bold">Belum Ada Laporan</h4>
                                <p class="text-muted">
                                    Kamu belum pernah membuat laporan.
                                </p>
                                <a href="{{ route('user.reports.create') }}" class="btn btn-primary">
                                    Buat Laporan
                                </a>
                            </div>
                        </div>
                    @endforelse

                </div>
            </div>
        </section>
    </main>

    <script src="{{ asset('template-user/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @include('layouts.user-footer')

</body>

</html>
