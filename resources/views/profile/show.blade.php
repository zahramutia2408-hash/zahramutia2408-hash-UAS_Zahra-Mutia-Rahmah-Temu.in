<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Temu.in</title>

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

        .profile-label {
            color: #142e6c;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 5px;
            text-transform: none;
        }

        .profile-value {
            font-weight: 500;
            overflow-wrap: anywhere;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 10px 12px;
            background-color: #ffffff;
        }
    </style>
</head>

<body class="index-page" style="padding-top: 80px;">

    @include('layouts.user-navbar')

    <main class="main">

        <section class="section">
            <div class="container" data-aos="fade-up">

                <div class="text-center section-title mb-4">
                    <h2>Profil Saya</h2>
                    <p>Informasi akun Temu.in</p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row justify-content-center">
                    <div class="col-12 col-md-9 col-lg-7">

                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4 p-md-5">

                                <div class="text-center mb-4">

                                    @if ($user->photo)
                                        <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto profil"
                                            class="profile-photo">
                                    @else
                                        <div class="profile-placeholder">
                                            <span>{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                        </div>
                                    @endif

                                    <h4 class="fw-bold mt-3 mb-1">
                                        {{ $user->name }}
                                    </h4>

                                </div>

                                <hr>

                                <div class="mb-3">
                                    <div class="profile-label fw-bold">Nama Lengkap</div>
                                    <div class="profile-value">{{ $user->name }}</div>
                                </div>

                                <div class="mb-3">
                                    <div class="profile-label fw-bold">NIM</div>
                                    <div class="profile-value">{{ $user->nim ?: '-' }}</div>
                                </div>

                                <div class="mb-3">
                                    <div class="profile-label fw-bold">Jenis Kelamin</div>
                                    <div class="profile-value">{{ $user->gender ?: '-' }}</div>
                                </div>

                                <div class="mb-3">
                                    <div class="profile-label fw-bold">Email</div>
                                    <div class="profile-value">{{ $user->email }}</div>
                                </div>

                                <div class="mb-4">
                                    <div class="profile-label fw-bold">Nomor HP</div>
                                    <div class="profile-value">{{ $user->phone ?: '-' }}</div>
                                </div>

                                <a href="{{ route('profile.edit') }}" class="btn btn-primary w-100">
                                    <i class="bi bi-pencil-square me-1"></i>
                                    Edit Profil
                                </a>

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
