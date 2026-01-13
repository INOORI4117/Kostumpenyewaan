@extends('layouts.dashboard')
@section('title', 'Pengembalian Kostum')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header bg-danger text-white">
        <h4>Pengembalian Kostum - Transaksi #{{ $transaksi->id }}</h4>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Pelanggan:</strong> {{ $transaksi->pelanggan->nama }}</p>
                <p><strong>Tanggal Sewa:</strong> {{ $transaksi->tanggal_sewa->format('d F Y') }}</p>
                <p><strong>Jatuh Tempo:</strong> {{ $transaksi->tanggal_jatuh_tempo->format('d F Y') }}</p>
                <p><strong>Total Sewa:</strong> Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}</p>
            </div>
        </div>

        <hr>

        <form action="{{ route('pengembalians.store', $transaksi->id) }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Kondisi Kostum Saat Dikembalikan</label>
                    <select name="kondisi_kembali" class="form-control" required>
                        <option value="baik">Baik</option>
                        <option value="rusak_ringan">Rusak Ringan</option>
                        <option value="rusak_berat">Rusak Berat</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jenis Kerusakan</label>
                    <select name="jenis_kerusakan" class="form-control" required>
                        <option value="tidak_ada">Tidak Ada</option>
                        <option value="kecil">Kecil (Rp 25.000)</option>
                        <option value="sedang">Sedang (Rp 75.000)</option>
                        <option value="besar">Besar (Rp 200.000)</option>
                    </select>
                </div>
                <div class="col-md-12 mb-3">
                    <label>Catatan (opsional)</label>
                    <textarea name="catatan" rows="3" class="form-control" placeholder="Contoh: Ada noda di bagian lengan, sudah dicuci, dll"></textarea>
                </div>
            </div>

            <div class="alert alert-info">
                <strong>Denda keterlambatan: Rp 15.000/hari</strong><br>
                Denda kerusakan akan otomatis ditambahkan sesuai pilihan.
            </div>

            <button type="submit" class="btn btn-success btn-lg">
                Proses Pengembalian & Hitung Denda
            </button>
            <a href="{{ route('transaksis.index') }}" class="btn btn-secondary btn-lg">Batal</a>
        </form>
    </div>
</div>
@endsection