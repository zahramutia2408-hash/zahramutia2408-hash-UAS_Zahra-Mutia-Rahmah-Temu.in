<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Aktivitas - Temu.in</title>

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
            width: 110px;
            height: 110px;
            object-fit: cover;
            background-color: #f8f9fa;
            border-radius: 10px;
        }
    </style>

</head>

<body class="index-page" style="padding-top: 80px;">

    @include('layouts.user-navbar')

    <main class="main">

        <section class="section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Riwayat Aktivitas</h2>
                <p>Pantau aktivitas laporan, pengajuan klaim, dan konfirmasi penemuan barangmu.</p>
            </div>
        </section>

        <section class="section history-content-section">
            <div class="container" data-aos="fade-up">

                @forelse ($activities as $activity)
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body p-3 p-md-4">

                            <div class="row align-items-center g-3">


                                <div class="col-auto">
                                    @php
                                        $image = null;

                                        if ($activity->activity_type === 'klaim') {
                                            $image = $activity->report->image_path ?? null;
                                        } elseif ($activity->activity_type === 'konfirmasi') {
                                            $image = $activity->proof_image;
                                        } else {
                                            $image = $activity->image_path;
                                        }
                                    @endphp

                                    @if ($image)
                                        <img src="{{ asset('storage/' . $image) }}" alt="Foto barang"
                                            class="activity-image">
                                    @else
                                        <div
                                            class="activity-image d-flex align-items-center justify-content-center text-muted">
                                            <small>Tanpa foto</small>
                                        </div>
                                    @endif
                                </div>

                                <div class="col">

                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                        <small class="text-muted">
                                            {{ $activity->created_at->format('d-m-Y') }}
                                        </small>

                                        <div>
                                            @if ($activity->status === 'menunggu')
                                                <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                            @elseif ($activity->status === 'disetujui' || $activity->status === 'dipublikasikan')
                                                <span class="badge bg-success">Disetujui</span>
                                            @elseif ($activity->status === 'ditolak')
                                                <span class="badge bg-danger">Ditolak</span>
                                            @elseif ($activity->status === 'selesai')
                                                <span class="badge bg-secondary">Selesai</span>
                                            @endif
                                        </div>
                                    </div>

                                    <h5 class="fw-bold mb-2">
                                        @if ($activity->activity_type === 'klaim' || $activity->activity_type === 'konfirmasi')
                                            {{ $activity->report->title ?? 'Barang tidak tersedia' }}
                                        @else
                                            {{ $activity->title ?? 'Barang tidak tersedia' }}
                                        @endif
                                    </h5>

                                    <p class="mb-1">
                                        @if ($activity->activity_type === 'klaim')
                                            <i class="bi bi-clipboard-check me-6"></i>
                                            Pengajuan Klaim
                                        @elseif ($activity->activity_type === 'konfirmasi')
                                            <i class="bi bi-search me-2"></i>
                                            Konfirmasi Penemuan
                                        @elseif ($activity->activity_type === 'laporan')
                                            <i class="bi bi-file-earmark-text me-6"></i>
                                            @if ($activity->type === 'lost')
                                                <span>Laporan Barang Hilang</span>
                                            @elseif ($activity->type === 'found')
                                                <span>Laporan Barang Ditemukan</span>
                                            @endif
                                        @endif
                                    </p>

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
                            Belum ada aktivitas laporan atau pengajuan klaim.
                        </p>
                        <a href="{{ route('home') }}" class="btn btn-primary">
                            Jelajahi Katalog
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
