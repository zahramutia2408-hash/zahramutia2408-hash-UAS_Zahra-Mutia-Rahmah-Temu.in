@extends('layouts.admin')

@section('title', 'Tambah Laporan - Admin Temu.in')

@section('content')
    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.reports') }}">Kelola Laporan</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Tambah Laporan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="fw-bold">Formulir Laporan Baru</h5>
                    <p class="mb-0 text-muted">
                        Laporan yang dibuat admin akan langsung dipublikasikan.
                    </p>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali data yang dimasukkan.</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.reports.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Jenis Laporan</label>
                                <select name="type" class="form-select" required>
                                    <option value="">Pilih jenis laporan</option>
                                    <option value="lost" {{ old('type') == 'lost' ? 'selected' : '' }}>
                                        Barang Hilang
                                    </option>
                                    <option value="found" {{ old('type') == 'found' ? 'selected' : '' }}>
                                        Barang Temuan
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Kategori</label>
                                <select name="category_id" class="form-select" required>
                                    <option value="">Pilih kategori</option>
                                    @foreach ($categories as $category)
                                        @if ($category)
                                            <option value="{{ $category->id }}"
                                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Judul Laporan</label>
                                <input type="text" name="title" class="form-control" value="{{ old('title') }}"
                                    required>
                            </div>

                            <div class="col-12 mb-3">
                                <label class="form-label fw-bold">Deskripsi Laporan</label>
                                <textarea name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Lokasi Kejadian</label>
                                <input type="text" name="location" class="form-control" value="{{ old('location') }}"
                                    required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Tanggal Kejadian</label>
                                <input type="date" name="incident_date" class="form-control"
                                    value="{{ old('incident_date') }}" required>
                            </div>

                            <div class="col-12 mb-4">
                                <label class="form-label fw-bold">Foto Barang</label>
                                <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png" required>
                                <small class="text-muted">
                                    Format JPG, JPEG, atau PNG. Maksimal 2 MB.
                                </small>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-device-floppy me-1"></i>
                                Simpan dan Publikasikan
                            </button>

                            <a href="{{ route('admin.reports') }}" class="btn btn-danger">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
