<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Klaim - Temu.in</title>

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link href="{{ asset('template-user/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/css/main.css') }}" rel="stylesheet">

    <style>
        .activity-image {
            width: 130px;
            height: 130px;
            object-fit: contain;
            background-color: #f8f9fa;
            border-radius: 10px;
        }

        .history-title {
            font-size: clamp(1.6rem, 5vw, 2.3rem);
        }

        .history-card {
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .history-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.10) !important;
        }

        .history-image,
        .history-image-placeholder {
            width: 100%;
            height: 200px;
        }

        .history-image {
            object-fit: cover;
            background-color: #f1f3f5;
            padding: 8px;
        }

        .history-image-placeholder {
            background-color: #e9ecef;
        }

        .history-card .card-body {
            padding: 14px;
        }

        .history-card .card-title {
            font-size: 16px;
            overflow-wrap: anywhere;
        }

        .history-description {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 60px;
        }

        .history-detail-button {
            font-size: 13px;
            padding: 6px 12px;
        }

        @media (max-width: 576px) {

            .history-image,
            .history-image-placeholder {
                height: 190px;
            }

            .history-card .card-body {
                padding: 14px;
            }

            .history-detail-button {
                width: 100%;
                padding: 10px;
            }
        }
    </style>

</head>

<body class="index-page" style="padding-top: 80px;">

    @include('layouts.user-navbar')

    <main class="main">

        <section class="section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Riwayat Klaim</h2>
                <p>Pantau pengajuan klaim barang yang pernah kamu lakukan.</p>
            </div>
        </section>

        <section class="section history-content-section">
            <div class="container" data-aos="fade-up">

                @forelse ($activities->where('activity_type', 'klaim') as $activity)
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body p-3 p-md-4">

                            <div class="row align-items-center g-3">

                                <div class="col-auto">
                                    @if ($activity->report && $activity->report->image_path)
                                        <img src="{{ asset('storage/' . $activity->report->image_path) }}"
                                            alt="Foto barang" class="activity-image">
                                    @else
                                        <div
                                            class="activity-image d-flex align-items-center justify-content-center text-muted">
                                            <small>Tanpa foto</small>
                                        </div>
                                    @endif
                                </div>

                                <div class="col">

                                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                        <div>
                                            <span class="badge bg-info text-dark">Klaim</span>
                                            <small class="text-muted ms-2">
                                                {{ $activity->created_at->format('d-m-Y H:i') }}
                                            </small>
                                        </div>

                                        <div>
                                            @if ($activity->status === 'menunggu')
                                                <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                            @elseif ($activity->status === 'disetujui')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif ($activity->status === 'ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @elseif ($activity->status === 'selesai')
                                                <span class="badge bg-secondary">Selesai</span>
                                            @endif
                                        </div>
                                    </div>

                                    <h5 class="fw-bold mb-2">
                                        {{ $activity->report->title ?? 'Laporan tidak tersedia' }}
                                    </h5>

                                    <p class="mb-1">
                                        <i class="bi bi-clipboard-check me-2"></i>
                                        Pengajuan klaim barang
                                    </p>

                                    <p class="mb-0">
                                        <i class="bi bi-card-text me-2"></i>
                                        {{ $activity->proof_description }}
                                    </p>

                                </div>

                            </div>

                        </div>
                    </div>

                @empty

                    <div class="text-center py-5">
                        <i class="bi bi-clipboard-x display-3 text-secondary"></i>
                        <h4 class="mt-3">Belum Ada Riwayat Klaim</h4>
                        <p class="text-muted">
                            Kamu belum pernah mengajukan klaim barang.
                        </p>
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            Jelajahi Laporan Barang
                        </a>
                    </div>
                @endforelse

            </div>
        </section>

    </main>

    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <div id="preloader"></div>

    <script src="{{ asset('template-user/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template-user/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('template-user/assets/js/main.js') }}"></script>

    <script>
        AOS.init();
    </script>

    @include('layouts.user-footer')

</body>

</html>
