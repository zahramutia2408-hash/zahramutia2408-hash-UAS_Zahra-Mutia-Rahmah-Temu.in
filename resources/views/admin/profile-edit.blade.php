@extends('layouts.admin')

@section('title', 'Edit Profil Admin - Temu.in')

@section('content')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Edit Profil Admin</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.profile.show') }}">Profil Admin</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Edit Profil</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5>Formulir Edit Profil</h5>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Foto Profil Saat Ini --}}
                        <div class="text-center mb-4">
                            @if ($user->photo)
                                <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto Profil" class="rounded-circle"
                                    style="width: 110px; height: 110px; object-fit: cover;">
                            @else
                                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center"
                                    style="width: 110px; height: 110px;">
                                    <i class="ti ti-user" style="font-size: 48px;"></i>
                                </div>
                            @endif

                            <h5 class="mt-3 mb-1">{{ $user->name }}</h5>
                            <span class="text-muted">Administrator</span>
                        </div>

                        {{-- Kolom Ganti Foto --}}
                        <div class="mb-3">
                            <label for="photo" class="form-label">Ganti Foto Profil</label>
                            <input type="file" name="photo" id="photo" class="form-control"
                                accept=".jpg,.jpeg,.png">
                            <small class="text-muted">
                                Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                            </small>
                        </div>

                        {{-- Nama Lengkap --}}
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" id="name" class="form-control"
                                value="{{ old('name', $user->name) }}" required>
                        </div>

                        {{-- NIM --}}
                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" name="nim" id="nim" class="form-control"
                                value="{{ old('nim', $user->nim) }}" required>
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div class="mb-3">
                            <label for="gender" class="form-label">Jenis Kelamin</label>
                            <select name="gender" id="gender" class="form-select" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki"
                                    {{ old('gender', $user->gender) == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki
                                </option>
                                <option value="Perempuan"
                                    {{ old('gender', $user->gender) == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan
                                </option>
                            </select>
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-control"
                                value="{{ old('email', $user->email) }}" required>
                        </div>

                        {{-- Nomor Telepon --}}
                        <div class="mb-3">
                            <label for="phone" class="form-label">Nomor Telepon</label>
                            <input type="text" name="phone" id="phone" class="form-control"
                                value="{{ old('phone', $user->phone) }}" required>
                        </div>

                        {{-- Tombol --}}
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>

                            <a href="{{ route('admin.profile.show') }}" class="btn btn-light">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
