<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Barang - Temu.in</title>

    <link href="{{ asset('template-user/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/css/main.css') }}" rel="stylesheet">

    <style>
        .catalog-title {
            font-size: clamp(1.6rem, 5vw, 2.3rem);
        }

        .item-card {
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .item-card .card-body {
            padding: 14px;
        }

        .item-card .card-title {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .item-card .detail-button {
            font-size: 13px;
            padding: 6px 12px;
        }

        .item-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.10) !important;
        }

        .item-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background-color: #f1f3f5;
            padding: 8px;
        }

        .image-placeholder {
            width: 100%;
            height: 200px;
            background-color: #e9ecef;
        }

        .item-description {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 72px;
        }

        .item-title {
            overflow-wrap: anywhere;
        }

        @media (max-width: 576px) {
            .catalog-container {
                padding-top: 28px !important;
                padding-bottom: 28px !important;
            }

            .catalog-heading {
                margin-bottom: 28px !important;
            }

            .item-image,
            .image-placeholder {
                height: 190px;
            }

            .card-body {
                padding: 16px;
            }

            .item-description {
                min-height: auto;
            }

            .detail-button {
                width: 100%;
                padding: 10px;
            }
        }
    </style>
</head>

<body class="index-page" style="padding-top: 80px;">

    {{-- navbar --}}
    @include('layouts.user-navbar')

    {{-- Katalog --}}
    <main class="container catalog-container py-5">

        <div class="text-center catalog-heading mb-5" data-aos="fade-up">
            <h1 class="fw-bold catalog-title">
                Katalog Barang
            </h1>

            <p class="text-muted mb-0">
                Temukan barang hilang atau barang yang telah ditemukan.
            </p>
        </div>

        {{-- Form Pencarian --}}
        <form action="{{ route('home') }}" method="GET" class="mb-4" data-aos="fade-up">
            <div class="row g-2 justify-content-center">
                <div class="col-12 col-md-8">
                    <input type="search" name="search" class="form-control"
                        placeholder="Cari nama barang, lokasi, atau kategori..." value="{{ $search ?? '' }}">
                </div>

                <div class="col-6 col-md-auto">
                    <button type="submit" class="btn btn-primary w-100">
                        Cari
                    </button>
                </div>

                <div class="col-6 col-md-auto">
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100">
                        Reset
                    </a>
                </div>
            </div>
        </form>


        <div class="row g-3 g-md-4" data-aos="fade-up">

            @forelse ($reports as $report)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card item-card h-100 shadow-sm border-0">

                        {{-- Foto barang --}}
                        @if ($report->image_path)
                            <img src="{{ asset('storage/' . $report->image_path) }}" class="item-image"
                                alt="{{ $report->title }}" loading="lazy">
                        @else
                            <div class="image-placeholder d-flex align-items-center justify-content-center">
                                <span class="text-muted">Tidak ada foto</span>
                            </div>
                        @endif

                        <div class="card-body d-flex flex-column">

                            {{-- Judul dan jenis barang --}}
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-3 flex-wrap">
                                <h5 class="card-title fw-bold item-title mb-0">
                                    <a href="{{ route('reports.show', $report->id) }}"
                                        class="text-decoration-none text-dark">
                                        {{ $report->title }}
                                    </a>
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

                            {{-- Tombol detail --}}
                            <div class="mt-auto pt-3">
                                <a href="{{ route('reports.show', ['id' => $report->id, 'from' => 'catalog']) }}"
                                    class="btn btn-primary btn-sm detail-button">
                                    Lihat Detail Barang
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        @if (!empty($search))
                            Tidak ditemukan barang dengan kata kunci
                            <strong>{{ $search }}</strong>.
                            <br>
                            Silakan coba kata kunci lainnya.
                        @else
                            Belum ada barang yang dipublikasikan.
                        @endif
                    </div>
                </div>
            @endforelse

    </main>


    @include('layouts.user-footer')

    <script src="{{ asset('template-user/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template-user/assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('template-user/assets/js/main.js') }}"></script>

    <script>
        AOS.init();
    </script>

</body>

</html>
