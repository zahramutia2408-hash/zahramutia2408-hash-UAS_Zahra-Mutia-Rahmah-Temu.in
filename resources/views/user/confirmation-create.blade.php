<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Barang Ditemukan - Temu.in</title>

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

            <a href="{{ route('reports.show', $report->id) }}" class="btn btn-primary btn-sm detail-button mb-3">
                <i class="bi bi-arrow-left"></i> Kembali ke Detail Barang
            </a>

            <div class="card border-0 shadow-sm mx-auto" style="max-width: 700px;">
                <div class="card-body p-4 p-lg-5">

                    <h3 class="fw-bold mb-2">Formulir Konfirmasi Barang Ditemukan</h3>
                    <p class="text-muted mb-4">
                        Lengkapi informasi penemuan agar admin dapat membantu proses pengembalian barang kepada
                        pemiliknya.
                    </p>

                    <div class="alert alert-info">
                        <strong>Barang:</strong> {{ $report->title }}
                        <br>
                        <strong>Lokasi kehilangan:</strong> {{ $report->location }}
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('user.confirmations.store', $report->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Deskripsi Temuan <span class="text-danger">*</span>
                            </label>
                            <textarea name="proof_description" class="form-control" rows="5"
                                placeholder="Jelaskan kapan, di mana, dan bagaimana kamu menemukan barang tersebut..." required>{{ old('proof_description') }}</textarea>
                            <small class="text-muted">
                                Sertakan lokasi temuan, waktu, dan kondisi barang.
                            </small>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Foto Barang yang Ditemukan <span class="text-danger">*</span>
                            </label>
                            <input type="file" name="proof_image" class="form-control" accept=".jpg,.jpeg,.png"
                                required>
                            <small class="text-muted">
                                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                            </small>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary btn-sm detail-button">
                                Kirim Konfirmasi
                            </button>

                            <a href="{{ route('reports.show', $report->id) }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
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
