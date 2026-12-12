<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Temu.in</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Poppins:wght@400;500;600;700&family=Raleway:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Template CSS -->
    <link href="{{ asset('template-user/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/css/main.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/css/style.css') }}" rel="stylesheet">
</head>

<body class="index-page">

    @include('layouts.user-navbar')

    <main class="main" style="padding-top: 80px;">

        @if (session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        <!-- Hero Section -->
        <section class="hero section dark-background">

            <div class="container">
                <div class="row gy-4">
                    <div class="col-lg-8 d-flex flex-column justify-content-center text-center text-md-start"
                        data-aos="fade-up">

                        <h2>Halo, {{ Auth::user()->name }}!</h2>

                        <p>
                            Selamat datang di Temu.in.
                            Temukan kembali barang yang hilang dan bantu orang lain
                            menemukan barang miliknya.
                        </p>

                        <div class="d-flex mt-4 justify-content-center justify-content-md-start gap-3 flex-wrap">

                            <a href="{{ route('reports.create') }}" class="download-btn">
                                <i class="bi bi-search"></i>
                                <span>Laporkan Barang Hilang</span>
                            </a>

                            <a href="{{ route('reports.create') }}" class="download-btn">
                                <i class="bi bi-box-seam"></i>
                                <span>Laporkan Barang Ditemukan</span>
                            </a>

                        </div>
                    </div>

                    <div class="col-lg-4 d-flex align-items-center justify-content-center" data-aos="zoom-out">
                        <img src="{{ asset('images/logo-temu.jpeg') }}" alt="Temu.in" class="img-fluid"
                            style="max-width: 220px; border-radius: 50%;">
                    </div>
                </div>
            </div>

        </section>
        <!-- End Hero Section -->


        <!-- Cara Kerja Temu.in -->
        <section class="featured section">
            <div class="container" data-aos="fade-up">

                <div class="text-center section-title mb-4">
                    <h2>Cara kerja Temu.in</h2>
                    <p>Empat langkah sederhana, dari melapor sampai barang kembali ke tangan pemiliknya.</p>
                </div>

                <div class="row g-4">

                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100 text-center p-1 shadow-sm">
                            <div class="mb-4">
                                <i class="bi bi-search" style="font-size: 42px; color: #142e6c;"></i>
                            </div>
                            <h5 class="fw-bold">Buat laporan</h5>
                            <p class="mb-0">Isi nama, ciri, lokasi, dan foto barang yang hilang atau kamu temukan.</p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100 text-center p-4 shadow-sm">
                            <div class="mb-4">
                                <i class="bi bi-search" style="font-size: 42px; color: #142e6c;"></i>
                            </div>
                            <h5 class="fw-bold">Cari di katalog</h5>

                            <p class="mb-0">Telusuri semua laporan berdasarkan kategori, lokasi, atau tanggal.</p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100 text-center p-4 shadow-sm">
                            <div class="mb-4">
                                <i class="bi bi-clipboard-check" style="font-size: 42px; color: #142e6c;"></i>
                            </div>
                            <h5 class="fw-bold">Ajukan klaim</h5>
                            <p class="mb-0">Pemilik menjawab pertanyaan verifikasi agar barang tidak jatuh ke orang
                                lain.</p>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="card h-100 text-center p-4 shadow-sm">
                            <div class="mb-4">
                                <i class="bi bi-box-seam" style="font-size: 42px; color: #142e6c;"></i>
                            </div>
                            <h5 class="fw-bold">Barang kembali</h5>
                            <p class="mb-0">Setelah disetujui admin, barang diserahkan dan laporan ditandai selesai.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- Akhir Cara Kerja Temu.in -->


        <!-- Dashboard Cards -->
        <section class="featured section">

            <div class="container section-title" data-aos="fade-up">
                <h2>Menu Utama</h2>
                <p>Kelola laporan dan aktivitas barangmu melalui Temu.in.</p>
            </div>

            <div class="container">
                <div class="row gy-4">

                    <!-- Barang Hilang -->
                    <div class="col-md-6 col-lg-3" data-aos="fade-up">
                        <div class="card h-100">
                            <div class="img">
                                <img src="{{ asset('template-user/assets/img/cards-4.png') }}" alt="Barang Hilang"
                                    class="img-fluid">
                                <div class="icon">
                                    <i class="bi bi-search"></i>
                                </div>
                            </div>
                            <h2 class="title">Barang Hilang</h2>
                            <p>Laporkan barang milikmu yang hilang agar dapat ditemukan kembali.</p>
                            <div class="p-3 pt-0">
                                <a href="{{ route('reports.create') }}" class="btn btn-primary w-100">
                                    Buat Laporan
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Barang Ditemukan -->
                    <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                        <div class="card h-100">
                            <div class="img">
                                <img src="{{ asset('template-user/assets/img/cards-2.png') }}" alt="Barang Ditemukan"
                                    class="img-fluid">
                                <div class="icon">
                                    <i class="bi bi-box-seam"></i>
                                </div>
                            </div>
                            <h2 class="title">Barang Ditemukan</h2>
                            <p>Laporkan barang yang kamu temukan agar pemiliknya dapat menemukannya.</p>
                            <div class="p-3 pt-0">
                                <a href="{{ route('reports.create') }}" class="btn btn-primary w-100">
                                    Buat Laporan
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Riwayat -->
                    <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                        <div class="card h-100">
                            <div class="img">
                                <img src="{{ asset('template-user/assets/img/cards-6.png') }}"
                                    alt="Riwayat Aktivitas" class="img-fluid">
                                <div class="icon">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                            </div>
                            <h2 class="title">Riwayat Aktivitas</h2>
                            <p>Pantau seluruh aktivitas laporan dan klaim beserta statusnya.</p>
                            <div class="p-3 pt-0">
                                <a href="{{ route('history.index') }}" class="btn btn-primary w-100">
                                    Lihat Riwayat
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Katalog -->
                    <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                        <div class="card h-100">
                            <div class="img">
                                <img src="{{ asset('template-user/assets/img/cards-4.png') }}" alt="Katalog Barang"
                                    class="img-fluid">
                                <div class="icon">
                                    <i class="bi bi-grid"></i>
                                </div>
                            </div>
                            <h2 class="title">Jelajahi Katalog</h2>
                            <p>Lihat berbagai barang hilang dan ditemukan yang telah dipublikasikan.</p>
                            <div class="p-3 pt-0">
                                <a href="{{ route('home') }}" class="btn btn-primary w-100">
                                    Lihat Katalog
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </section>
        <!-- End Dashboard Cards -->


        <!-- Tips dan Keamanan -->
        <section class="featured section">
            <div class="container" data-aos="fade-up">
                <div class="row g-4">

                    <!-- Tips Melapor -->
                    <div class="col-lg-6">
                        <div class="card h-100 p-4 shadow-sm">
                            <h4 class="fw-bold" class="mb-4">
                                <i class="bi bi-lightbulb me-2" style="color: #f5c542;"></i>
                                Tips melapor yang efektif
                            </h4>

                            <ul class="list-unstyled mb-0">
                                <li class="d-flex gap-3 mb-3">
                                    <i class="bi bi-camera-fill" style="color: #142e6c;"></i>
                                    <span>Sertakan foto yang jelas dan sebutkan ciri khusus barang.</span>
                                </li>
                                <li class="d-flex gap-3 mb-3">
                                    <i class="bi bi-geo-alt-fill" style="color: #142e6c;"></i>
                                    <span>Tulis lokasi dan waktu sedetail mungkin.</span>
                                </li>
                                <li class="d-flex gap-3">
                                    <i class="bi bi-search" style="color: #142e6c;"></i>
                                    <span>Cek katalog dulu sebelum membuat laporan baru.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Keamanan Bersama -->
                    <div class="col-lg-6">
                        <div class="card h-100 p-4 shadow-sm">
                            <h4 class="fw-bold" class="mb-4">
                                <i class="bi bi-shield-check me-2" style="color: #f5c542;"></i>
                                Demi keamanan bersama
                            </h4>

                            <ul class="list-unstyled mb-0">
                                <li class="d-flex gap-3 mb-3">
                                    <i class="bi bi-person-check-fill" style="color: #142e6c;"></i>
                                    <span>Barang hanya diserahkan setelah klaim diverifikasi admin.</span>
                                </li>
                                <li class="d-flex gap-3 mb-3">
                                    <i class="bi bi-lock-fill" style="color: #142e6c;"></i>
                                    <span>Jangan bagikan info pribadi sensitif di deskripsi laporan.</span>
                                </li>
                                <li class="d-flex gap-3">
                                    <i class="bi bi-people-fill" style="color: #142e6c;"></i>
                                    <span>Serah terima sebaiknya dilakukan di area kampus.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- Akhir Tips dan Keamanan -->


    </main>

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    <!-- Preloader -->
    <div id="preloader"></div>

    <!-- Template JS -->
    <script src="{{ asset('template-user/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template-user/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('template-user/assets/js/main.js') }}"></script>

    @include('layouts.user-footer')

</body>

</html>
