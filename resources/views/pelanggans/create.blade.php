{{-- resources/views/pelanggans/create.blade.php --}}
@extends('layouts.dashboard')
@section('title', 'Tambah Pelanggan Baru')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-gray-800">Tambah Pelanggan Baru</h1>
    <a href="{{ route('pelanggans.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <form action="{{ route('pelanggans.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" 
                           value="{{ old('nama') }}" required>
                    @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label>No HP / WhatsApp <span class="text-danger">*</span></label>
                    <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" 
                           value="{{ old('no_hp') }}" required>
                    @error('no_hp') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                </div>
                <div class="col-md-12 mb-3">
                    <label>Alamat Lengkap</label>
                    <textarea name="alamat_pelanggan" rows="3" class="form-control">{{ old('alamat_pelanggan') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> Simpan Pelanggan
            </button>
        </form>
    </div>
</div>
@endsection