{{-- resources/views/kostums/edit.blade.php --}}
@extends('layouts.dashboard')
@section('title', 'Edit Kostum')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-gray-800">Edit Kostum #{{ $kostum->id }}</h1>
    <a href="{{ route('kostums.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="{{ route('kostums.update', $kostum) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')

            <!-- Nama, Kategori, Harga, Stok, Kondisi, Ukuran (sama seperti sebelumnya) -->
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nama Kostum</label>
                    <input type="text" name="nama_kostum" class="form-control" value="{{ old('nama_kostum', $kostum->nama_kostum) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kategori</label>
                    <input type="text" name="kategori_kostum" class="form-control" value="{{ old('kategori_kostum', $kostum->kategori_kostum) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Harga Sewa (per hari)</label>
                    <input type="number" name="harga_sewa" class="form-control" value="{{ old('harga_sewa', $kostum->harga_sewa) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Stok</label>
                    <input type="number" name="stok" class="form-control" value="{{ old('stok', $kostum->stok) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kondisi</label>
                    <select name="kondisi" class="form-control" required>
                        <option value="baru" {{ $kostum->kondisi == 'baru' ? 'selected' : '' }}>Baru</option>
                        <option value="baik" {{ $kostum->kondisi == 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="rusak ringan" {{ $kostum->kondisi == 'rusak ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Ukuran</label>
                    <select name="ukuran" class="form-control" required>
                        <option value="S" {{ $kostum->ukuran == 'S' ? 'selected' : '' }}>S</option>
                        <option value="M" {{ $kostum->ukuran == 'M' ? 'selected' : '' }}>M</option>
                        <option value="L" {{ $kostum->ukuran == 'L' ? 'selected' : '' }}>L</option>
                        <option value="XL" {{ $kostum->ukuran == 'XL' ? 'selected' : '' }}>XL</option>
                        <option value="XXL" {{ $kostum->ukuran == 'XXL' ? 'selected' : '' }}>XXL</option>
                    </select>
                </div>

                <!-- FOTO: BISA DIGANTI ATAU TIDAK -->
                <div class="mb-4">
                    <label class="form-label fw-bold">Foto Kostum Saat Ini</label>
                    @if($kostum->foto && file_exists(storage_path('app/public/' . $kostum->foto)))
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $kostum->foto) }}" 
                                alt="Foto Kostum Saat Ini" 
                                class="img-thumbnail shadow-sm" 
                                style="max-width: 250px; height: auto; object-fit: cover;">
                        </div>
                    @else
                        <p class="text-muted">Belum ada foto terupload.</p>
                    @endif

                    <label class="form-label">Ganti Foto (opsional)</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                    @error('foto')
                        <div class="text-danger mt-1 small">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endsection