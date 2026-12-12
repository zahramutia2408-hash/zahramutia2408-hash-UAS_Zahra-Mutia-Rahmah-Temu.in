<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan - Temu.in</title>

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

<body class="index-page" style="padding-top: 80px;">

    @include('layouts.user-navbar')

    <main class="main">

        @if (session('success'))
            <div class="container mt-3">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        @endif

        <section class="section">
            <div class="container section-title" data-aos="fade-up">
                <h2>Buat Laporan</h2>
                <p>
                    Sampaikan informasi barang secara jelas agar proses pencarian lebih mudah.
                </p>
            </div>
        </section>

        <section class="section report-form-section">
            <div class="container" data-aos="fade-up">

                <div class="row justify-content-center">
                    <div class="col-lg-8">

                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4 p-md-5">

                                <div class="mb-4">
                                    <h3 class="fw-bold">
                                        Formulir Laporan
                                    </h3>
                                    <p class="text-muted">
                                        Lengkapi informasi berikut dengan benar.
                                    </p>
                                </div>

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <strong>Periksa kembali data laporan:</strong>
                                        <ul class="mb-0 mt-2">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ url('/reports') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Jenis Laporan <span class="text-danger">*</span>
                                        </label>

                                        <select name="type" class="form-select" required>
                                            <option value="">Pilih jenis laporan</option>
                                            <option value="lost" {{ old('type') == 'lost' ? 'selected' : '' }}>
                                                Barang Hilang
                                            </option>
                                            <option value="found" {{ old('type') == 'found' ? 'selected' : '' }}>
                                                Barang Ditemukan
                                            </option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Kategori Barang <span class="text-danger">*</span>
                                        </label>
                                        <select name="category_id" class="form-select" required>
                                            <option value="">Pilih kategori</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Nama Barang <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ old('title') }}" placeholder="Contoh: Dompet warna hitam"
                                            required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Deskripsi Barang <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="description" class="form-control" rows="4" placeholder="Jelaskan ciri-ciri barang..." required>{{ old('description') }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Detail Khusus <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="private_details" class="form-control" rows="3"
                                            placeholder="Informasi khusus untuk verifikasi pemilik barang" required>{{ old('private_details') }}</textarea>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Lokasi Kejadian <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" name="location" class="form-control"
                                            value="{{ old('location') }}" placeholder="Contoh: Hexapark" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">
                                            Tanggal Kejadian <span class="text-danger">*</span>
                                        </label>
                                        <input type="date" name="incident_date" class="form-control"
                                            value="{{ old('incident_date') }}" required>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">
                                            Foto Barang <span class="text-danger">*</span>
                                        </label>
                                        <input type="file" name="image" class="form-control"
                                            accept=".jpg,.jpeg,.png" required>
                                        <small class="text-muted">
                                            Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                                        </small>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100 py-2">
                                        <i class="bi bi-send me-2"></i>
                                        Kirim Laporan
                                    </button>

                                </form>

                            </div>
                        </div>

                    </div>
                </div>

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
