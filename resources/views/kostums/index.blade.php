@extends('layouts.dashboard')
@section('title', 'Daftar Kostum')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-gray-800">Daftar Kostum</h1>
    <a href="{{ route('kostums.create') }}" class="btn btn-primary btn-lg shadow-sm">
        <i class="fas fa-plus"></i> Tambah Kostum
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow">
    <div class="card-header py-3 bg-primary">
        <h6 class="m-0 font-weight-bold text-white">Data Kostum</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">#</th>
                        <th width="10%">Foto</th>
                        <th>Nama Kostum</th>
                        <th width="12%">Kategori</th>
                        <th width="12%">Harga/Hari</th>
                        <th width="10%">Stok</th>
                        <th width="8%">Ukuran</th>
                        <th width="10%">Kondisi</th>
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kostums as $kostum)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        
                        <!-- Foto -->
                        <td>
                            @if($kostum->foto && file_exists(storage_path('app/public/' . $kostum->foto)))
                                <img src="{{ asset('storage/' . $kostum->foto) }}" 
                                    alt="{{ $kostum->nama_kostum }}" 
                                    class="rounded shadow-sm" 
                                    style="width: 90px; height: 90px; object-fit: cover;">
                            @else
                                <div class="bg-light border rounded d-flex align-items-center justify-content-center" 
                                    style="width:90px; height:90px;">
                                    <i class="fas fa-image text-muted fa-2x"></i>
                                </div>
                            @endif
                        </td>

                        <!-- Nama Kostum -->
                        <td class="fw-bold">{{ $kostum->nama_kostum }}</td>

                        <!-- Kategori -->
                        <td>
                            <span class="badge bg-info fs-6">{{ $kostum->kategori_kostum }}</span>
                        </td>

                        <!-- Harga -->
                        <td class="text-end fw-bold text-primary">
                            Rp {{ number_format($kostum->harga_sewa, 0, ',', '.') }}
                        </td>

                        <!-- Stok -->
                        <td class="text-center">
                            @if($kostum->stok > 0)
                                <span class="badge bg-success fs-6">{{ $kostum->stok }}</span>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </td>

                        <!-- Ukuran -->
                        <td class="text-center">
                            <span class="badge bg-secondary fs-6 fw-bold">{{ $kostum->ukuran ?? '-' }}</span>
                        </td>

                        <!-- Kondisi -->
                        <td class="text-center">
                            @switch($kostum->kondisi)
                                @case('baru')
                                    <span class="badge bg-success">Baru</span>
                                    @break
                                @case('baik')
                                    <span class="badge bg-primary">Baik</span>
                                    @break
                                @default
                                    <span class="badge bg-warning text-dark">Rusak Ringan</span>
                            @endswitch
                        </td>

                        <!-- Aksi -->
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('kostums.show', $kostum) }}" class="btn btn-info btn-sm" title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('kostums.edit', $kostum) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('kostums.destroy', $kostum) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus"
                                            onclick="return confirm('Yakin hapus {{ addslashes($kostum->nama_kostum) }}?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fas fa-tshirt fa-4x mb-3 text-muted"></i><br>
                            Belum ada kostum. Tambah sekarang!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $kostums->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection