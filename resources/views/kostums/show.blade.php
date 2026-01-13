@extends('layouts.dashboard')

@section('title', 'Detail Kostum: ' . $kostum->nama_kostum)

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-gray-800">Detail Kostum: {{ $kostum->nama_kostum }}</h1>
        <a href="{{ route('kostums.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>

    <div class="row">
        <!-- Kolom Foto (kiri) -->
        <div class="col-lg-5 mb-4">
            <div class="card shadow border-0">
                <div class="card-body text-center p-4">
                    @if($kostum->foto && file_exists(storage_path('app/public/' . $kostum->foto)))
                        <img src="{{ asset('storage/' . $kostum->foto) }}" 
                             alt="{{ $kostum->nama_kostum }}" 
                             class="img-fluid rounded shadow-lg" 
                             style="max-height: 500px; object-fit: contain;">
                    @else
                        <div class="bg-light border rounded d-flex align-items-center justify-content-center" 
                             style="height: 400px;">
                            <div class="text-center text-muted">
                                <i class="fas fa-image fa-5x mb-3"></i>
                                <p class="lead">Belum ada foto</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Kolom Informasi (kanan) -->
        <div class="col-lg-7">
            <div class="card shadow border-0 h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Informasi Kostum</h5>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 fw-bold">Nama Kostum</dt>
                        <dd class="col-sm-8">{{ $kostum->nama_kostum }}</dd>

                        <dt class="col-sm-4 fw-bold">Kategori</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-info fs-6">{{ $kostum->kategori_kostum }}</span>
                        </dd>

                        <dt class="col-sm-4 fw-bold">Ukuran</dt>
                        <dd class="col-sm-8">
                            <span class="badge bg-secondary fs-6 fw-bold">{{ $kostum->ukuran ?? '-' }}</span>
                        </dd>

                        <dt class="col-sm-4 fw-bold">Harga Sewa</dt>
                        <dd class="col-sm-8">
                            <span class="fs-5 fw-bold text-primary">
                                Rp {{ number_format($kostum->harga_sewa, 0, ',', '.') }}/hari
                            </span>
                        </dd>

                        <dt class="col-sm-4 fw-bold">Stok Tersedia</dt>
                        <dd class="col-sm-8">
                            @if($kostum->stok > 0)
                                <span class="badge bg-success fs-5">{{ $kostum->stok }} pcs</span>
                            @else
                                <span class="badge bg-danger fs-5">Habis</span>
                            @endif
                        </dd>

                        <dt class="col-sm-4 fw-bold">Kondisi</dt>
                        <dd class="col-sm-8">
                            <span class="badge {{ $kostum->kondisi == 'baru' ? 'bg-success' : ($kostum->kondisi == 'baik' ? 'bg-primary' : 'bg-warning') }} fs-6">
                                {{ ucfirst($kostum->kondisi) }}
                            </span>
                        </dd>
                    </dl>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="mt-4 text-end">
                <a href="{{ route('kostums.edit', $kostum) }}" class="btn btn-warning btn-lg me-2">
                    <i class="fas fa-edit"></i> Edit Kostum
                </a>
                <form action="{{ route('kostums.destroy', $kostum) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-lg" 
                            onclick="return confirm('Yakin ingin menghapus kostum {{ addslashes($kostum->nama_kostum) }}?')">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection