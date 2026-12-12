@extends('layouts.admin')

@section('title', 'Profil Admin - Temu.in')

@section('content')
    <div class="page-header">
        <div class="page-block">
            <div class="page-header-title">
                <h5 class="m-b-10">Profil Admin</h5>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5>Informasi Profil</h5>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="text-center mb-4">
                        @if ($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto Admin" class="rounded-circle"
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

                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <p class="form-control-plaintext">{{ $user->name }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <p class="form-control-plaintext">{{ $user->nim }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jenis Kelamin</label>
                        <p class="form-control-plaintext">{{ $user->gender }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <p class="form-control-plaintext">{{ $user->email }}</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nomor Telepon</label>
                        <p class="form-control-plaintext">{{ $user->phone }}</p>
                    </div>

                    <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary">
                        <i class="ti ti-edit"></i> Edit Profil
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
