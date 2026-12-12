<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Temu.in</title>

    <link href="{{ asset('template-user/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('template-user/assets/css/main.css') }}" rel="stylesheet">

    <style>
        .profile-photo {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.12);
        }

        .profile-placeholder {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            color: #6c757d;
            margin: auto;
        }
    </style>
</head>

<body class="index-page">

    @include('layouts.user-navbar')

    <main class="main" style="padding-top: 80px;">

        <section class="section">
            <div class="container" data-aos="fade-up">

                <div class="text-center section-title mb-4">
                    <h2>Edit Profil</h2>
                    <p>Perbarui informasi akun kamu.</p>
                </div>

                <div class="row justify-content-center">
                    <div class="col-12 col-md-9 col-lg-7">

                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4 p-md-5">

                                @if ($errors->any())
                                    <div class="alert alert-danger">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('profile.update') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="text-center mb-4">

                                        @if ($user->photo)
                                            <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto profil"
                                                class="profile-photo">
                                        @else
                                            <div class="profile-placeholder">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                        @endif

                                        <div class="mt-3">
                                            <label for="photo" class="form-label fw-semibold">
                                                Ganti Foto Profil
                                            </label>

                                            <input type="file" name="photo" id="photo" class="form-control"
                                                accept=".jpg,.jpeg,.png">

                                            <small class="text-muted">
                                                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                                            </small>
                                        </div>

                                    </div>

                                    <hr>

                                    <div class="mb-3">
                                        <label for="name" class="form-label fw-semibold">
                                            Nama Lengkap
                                        </label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            value="{{ old('name', $user->name) }}" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="nim" class="form-label fw-semibold">
                                            NIM
                                        </label>
                                        <input type="text" name="nim" id="nim" class="form-control"
                                            value="{{ old('nim', $user->nim) }}">
                                    </div>

                                    <div class="mb-3">
                                        <label for="gender" class="form-label fw-semibold">
                                            Jenis Kelamin
                                        </label>
                                        <select name="gender" id="gender" class="form-select">
                                            <option value="">Pilih Jenis Kelamin</option>
                                            <option value="Laki-laki"
                                                {{ old('gender', $user->gender) === 'Laki-laki' ? 'selected' : '' }}>
                                                Laki-laki
                                            </option>
                                            <option value="Perempuan"
                                                {{ old('gender', $user->gender) === 'Perempuan' ? 'selected' : '' }}>
                                                Perempuan
                                            </option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-semibold">
                                            Email
                                        </label>
                                        <input type="email" name="email" id="email" class="form-control"
                                            value="{{ old('email', $user->email) }}" required>
                                    </div>

                                    <div class="mb-4">
                                        <label for="phone" class="form-label fw-semibold">
                                            Nomor HP
                                        </label>
                                        <input type="text" name="phone" id="phone" class="form-control"
                                            value="{{ old('phone', $user->phone) }}">
                                    </div>

                                    <div class="d-flex flex-column flex-sm-row gap-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Simpan Perubahan
                                        </button>

                                        <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary">
                                            Batal
                                        </a>
                                    </div>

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
