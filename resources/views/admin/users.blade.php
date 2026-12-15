@extends('layouts.admin')

@section('title', 'Kelola Pengguna - Temu.in')

@section('content')

    <div class="page-header">
        <div class="page-block">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}">Temu.in</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">
                            Kelola Pengguna
                        </li>
                    </ul>
                </div>

                <div class="col-md-12">
                    <div class="page-header-title">
                        <h2 class="mb-0">Kelola Pengguna</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">

            <h5 class="mb-3">Daftar Akun Pengguna yang Terdaftar</h5>

            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>No.</th>
                                    <th>Nama Pengguna</th>
                                    <th>NIM</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Role</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($users as $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->nim ?? '-' }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>{{ $user->phone ?? '-' }}</td>

                                        <td>
                                            @if ($user->role === 'admin')
                                                <span>Admin</span>
                                            @else
                                                <span>User</span>
                                            @endif
                                        </td>

                                        <td>{{ $user->created_at->format('d-m-Y') }}</td>

                                        <td>
                                            <div class="d-flex gap-2">

                                                @if ($user->id !== auth()->id())
                                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                                        class="btn btn-primary btn-sm">
                                                        Edit
                                                    </a>

                                                    <form action="{{ route('admin.users.delete', $user->id) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Yakin ingin menghapus akun {{ $user->name }}? Laporan dan klaim miliknya juga akan terhapus.')">

                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @else
                                                    <button type="button" class="btn btn-secondary btn-sm" disabled>
                                                        Edit
                                                    </button>

                                                    <button type="button" class="btn btn-secondary btn-sm" disabled>
                                                        Hapus
                                                    </button>
                                                @endif

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">
                                            Belum ada pengguna terdaftar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection
