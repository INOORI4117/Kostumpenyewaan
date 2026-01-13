{{-- resources/views/pelanggans/index.blade.php --}}
@extends('layouts.dashboard')

@section('title', 'Daftar Pelanggan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-gray-800">Daftar Pelanggan</h1>
    <a href="{{ route('pelanggans.create') }}" class="btn btn-primary btn-lg shadow-sm">
        <i class="fas fa-user-plus"></i> Tambah Pelanggan
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow mb-4">
    <div class="card-header py-3 bg-primary">
        <h6 class="m-0 font-weight-bold text-white">Data Pelanggan</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Nama Lengkap</th>
                        <th>No HP</th>
                        <th>Alamat</th>
                        <th>Email</th>
                        <th>Tanggal Daftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pelanggans as $pelanggan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="fw-bold">{{ $pelanggan->nama }}</td>
                        <td>{{ $pelanggan->no_hp }}</td>
                        <td>{{ Str::limit($pelanggan->alamat_pelanggan, 40) }}</td>
                        <td>{{ $pelanggan->email ?? '-' }}</td>
                        <td>{{ $pelanggan->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('pelanggans.show', $pelanggan) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('pelanggans.edit', $pelanggan) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('pelanggans.destroy', $pelanggan) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin hapus {{ $pelanggan->nama }}?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fas fa-users fa-3x mb-3"></i><br>
                            Belum ada pelanggan. Tambah sekarang!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-3">
            {{ $pelanggans->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection