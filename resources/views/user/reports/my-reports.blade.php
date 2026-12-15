<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan - Temu.in</title>

    <link href="{{ asset('template-user/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/css/main.css') }}" rel="stylesheet">


    <style>
        .my-reports-card {
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .my-reports-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.10) !important;
        }

        .my-reports-image,
        .my-reports-placeholder {
            width: 100%;
            height: 200px;
        }

        .my-reports-image {
            object-fit: cover;
            background-color: #f1f3f5;
            padding: 8px;
        }

        .my-reports-placeholder {
            background-color: #e9ecef;
        }

        .my-reports-card .card-body {
            padding: 14px;
        }

        .my-reports-card .card-title {
            font-size: 16px;
            overflow-wrap: anywhere;
        }

        .my-reports-description {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 60px;
        }

        .my-reports-button {
            font-size: 13px;
            padding: 6px 12px;
        }

        @media (max-width: 576px) {

            .my-reports-image,
            .my-reports-placeholder {
                height: 190px;
            }

            .my-reports-button {
                width: 100%;
                padding: 10px;
            }
        }
    </style>

</head>

<body class="index-page" style="padding-top: 80px;">

    @include('layouts.user-navbar')

    <main class="main">

        <!-- Page Title -->
        <section class="section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Riwayat Laporan</h2>
                <p>Daftar laporan kehilangan dan penemuan yang pernah kamu buat.</p>
            </div>
        </section>

        <!-- Reports Section -->

        <section class="section history-content-section">
            <div class="container" data-aos="fade-up">


                <div class="row g-3 g-md-4">

                    @forelse ($reports as $report)
                        <div class="col-6 col-md-4 col-lg-3">

                            <div class="card my-reports-card h-100 shadow-sm border-0">

                                {{-- Foto barang --}}
                                @if ($report->image_path)
                                    <img src="{{ asset('storage/' . $report->image_path) }}" class="my-reports-image"
                                        alt="{{ $report->title }}" loading="lazy">
                                @else
                                    <div
                                        class="my-reports-placeholder d-flex align-items-center justify-content-center">
                                        <span class="text-muted">Tidak ada foto</span>
                                    </div>
                                @endif

                                <div class="card-body d-flex flex-column">

                                    {{-- Nama barang dan jenis laporan --}}
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-3 flex-wrap">
                                        <h5 class="card-title fw-bold mb-0">
                                            {{ $report->title }}
                                        </h5>

                                        @if ($report->type === 'lost')
                                            <span class="badge bg-danger">Barang Hilang</span>
                                        @else
                                            <span class="badge bg-success">Barang Ditemukan</span>
                                        @endif
                                    </div>

                                    {{-- Informasi barang --}}
                                    <div class="small">
                                        <p class="mb-2">
                                            <strong>Lokasi:</strong> {{ $report->location }}
                                        </p>

                                        <p class="mb-2">
                                            <strong>Tanggal:</strong> {{ $report->incident_date->format('d-m-Y') }}
                                        </p>

                                        <p class="mb-0">
                                            <strong>Kategori:</strong> {{ $report->category->name }}
                                        </p>
                                    </div>

                                    <hr>

                                    {{-- Status laporan --}}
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

                                    {{-- Tombol detail --}}
                                    <div class="mt-auto pt-2">
                                        <a href="{{ route('reports.show', ['id' => $report->id, 'from' => 'my-reports']) }}"
                                            class="btn btn-primary w-100 my-reports-button">
                                            Lihat Detail Barang
                                        </a>
                                    </div>

                                </div>
                            </div>

                        </div>

                    @empty

                        <div class="card border-0 shadow-sm rounded-4 text-center py-5 px-3 mx-auto"
                            style="max-width: 410px;">
                            <i class="bi bi-clipboard-x display-3 text-secondary"></i>

                            <h4 class="mt-3 fw-bold">Riwayat Belum Ada</h4>
                            <p class="text-muted">
                                Kamu belum pernah membuat laporan.
                            </p>
                            <a href="{{ route('reports.create', ['type' => 'lost']) }}" class="btn btn-primary">
                                Buat Laporan
                            </a>
                        </div>
                    @endforelse

                </div>
            </div>
        </section>

    </main>

    <script src="{{ asset('template-user/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template-user/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('template-user/assets/js/main.js') }}"></script>

    <script>
        AOS.init();
    </script>

    @include('layouts.user-footer')

</body>

</html>
