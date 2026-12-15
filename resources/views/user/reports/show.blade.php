<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Barang - Temu.in</title>

    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link href="{{ asset('template-user/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/css/main.css') }}" rel="stylesheet">
</head>

<body class="index-page">

    @include('layouts.user-navbar')

    <main class="main" style="padding-top: 80px;">

        <div class="container py-5">

            @if (request('from') === 'my-reports')
                <a href="{{ route('user.reports.my') }}" class="btn btn-outline-secondary mb-4">
                    &larr; Kembali ke Riwayat Laporan
                </a>
            @else
                <a href="{{ route('home') }}" class="btn btn-outline-secondary mb-4">
                    &larr; Kembali ke Katalog
                </a>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="row g-0">


                    <div class="col-md-4 d-flex align-items-center justify-content-center p-3">
                        @if ($report->image_path)
                            <img src="{{ asset('storage/' . $report->image_path) }}" alt="{{ $report->title }}"
                                class="img-fluid rounded" style="width: 100%; height: 400px; object-fit: contain;">
                        @else
                            <div class="bg-secondary-subtle d-flex align-items-center justify-content-center w-100"
                                style="height: 250px;">
                                <span class="text-muted">Tidak ada foto</span>
                            </div>
                        @endif
                    </div>

                    <div class="col-md-8">
                        <div class="card-body p-4 p-lg-5">

                            <h2 class="fw-bold mb-3">
                                {{ $report->title }}
                            </h2>

                            @if ($report->type === 'lost')
                                <span class="badge bg-danger mb-3">
                                    Barang Hilang
                                </span>
                            @else
                                <span class="badge bg-success mb-3">
                                    Barang Ditemukan
                                </span>
                            @endif

                            <h5 class="fw-bold mt-3">Deskripsi Barang</h5>
                            <p class="text-muted">
                                {{ $report->description }}
                            </p>

                            <hr>

                            <p>
                                <strong>Kategori:</strong>
                                {{ $report->category->name }}
                            </p>

                            <p>
                                <strong>Lokasi:</strong>
                                {{ $report->location }}
                            </p>

                            <p>
                                <strong>Tanggal Kejadian:</strong>
                                {{ $report->incident_date->format('d-m-Y') }}
                            </p>

                            <p>
                                <strong>Pelapor:</strong>
                                {{ $report->user->name }}
                            </p>


                            @if ($report->type === 'found')
                                <hr>

                                @auth
                                    @if (auth()->id() !== $report->user_id)
                                        <a href="{{ route('user.claims.create', $report->id) }}" class="btn btn-success">
                                            Ajukan Klaim Barang
                                        </a>
                                    @else
                                        <p class="text-muted mb-0">
                                            Ini adalah laporan barang yang kamu buat.
                                        </p>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-success">
                                        Login untuk Mengajukan Klaim
                                    </a>
                                @endauth
                            @elseif ($report->type === 'lost')
                                <hr>

                                @auth
                                    @if (auth()->id() !== $report->user_id)
                                        <a href="{{ route('user.confirmations.create', $report->id) }}"
                                            class="btn btn-success">
                                            Saya Menemukan Barang Ini
                                        </a>
                                    @else
                                        <p class="text-muted mb-0">
                                            Ini adalah laporan barang hilang yang kamu buat.
                                        </p>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-success">
                                        Login untuk Mengonfirmasi Penemuan
                                    </a>
                                @endauth
                            @endif


                        </div>
                    </div>

                </div>
            </div>

        </div>
    </main>

    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <div id="preloader"></div>

    <script src="{{ asset('template-user/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template-user/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('template-user/assets/js/main.js') }}"></script>

    @include('layouts.user-footer')

</body>

</html>
