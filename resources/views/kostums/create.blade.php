@extends('layouts.dashboard')

@section('content')
<h1>Tambah Kostum</h1>
<form action="{{ route('kostums.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Nama Kostum</label>
        <input type="text" name="nama_kostum" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Kategori</label>
        <input type="text" name="kategori_kostum" class="form-control" required>
    </div>
    <div class="mb-3">
    <label>Ukuran</label>
        <select name="ukuran" class="form-control" required>
            <option value="">Pilih Ukuran</option>
            <option value="S">S</option>
            <option value="M">M</option>
            <option value="L">L</option>
            <option value="XL">XL</option>
            <option value="XXL">XXL</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Harga Sewa</label>
        <input type="number" name="harga_sewa" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Stok</label>
        <input type="number" name="stok" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Kondisi</label>
        <input type="text" name="kondisi" class="form-control" required>
    </div>
    <div class="mb-4">
        <label class="form-label fw-bold">Foto Kostum</label>
        <input type="file" name="foto" id="fotoInput" class="form-control" accept="image/*">
        @error('foto')
            <div class="text-danger mt-1 small">{{ $message }}</div>
        @enderror

        <div class="mt-3">
            <img id="fotoPreview" src="" alt="Preview Foto" 
                class="img-thumbnail shadow-sm" 
                style="max-width: 300px; height: auto; object-fit: cover; display: none;">
        </div>
    </div>

    <script>
    document.getElementById('fotoInput').addEventListener('change', function(e) {
        const preview = document.getElementById('fotoPreview');
        if (e.target.files && e.target.files[0]) {
            preview.src = URL.createObjectURL(e.target.files[0]);
            preview.style.display = 'block';
        }
    });
    </script>
    <button type="submit" class="btn btn-success">Simpan</button>
</form>
@endsection