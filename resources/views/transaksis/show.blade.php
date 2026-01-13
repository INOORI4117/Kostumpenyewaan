@extends('layouts.dashboard')
@section('title', 'Detail Transaksi #{{ $transaksi->id }}')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-gray-800">Detail Transaksi #{{ $transaksi->id }}</h1>
    <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="m-0 font-weight-bold">Informasi Pelanggan & Sewa</h6>
            </div>
            <div class="card-body">
                <p><strong>Pelanggan:</strong> {{ $transaksi->pelanggan->nama }} ({{ $transaksi->pelanggan->no_hp }})</p>
                <p><strong>Tanggal Sewa:</strong> {{ $transaksi->tanggal_sewa->format('d F Y') }}</p>
                <p><strong>Jatuh Tempo:</strong> {{ $transaksi->tanggal_jatuh_tempo->format('d F Y') }}</p>
                <p><strong>Status:</strong>
                    @if($transaksi->pengembalian)
                        <span class="badge bg-success">Sudah Dikembalikan</span>
                    @else
                        <span class="badge bg-warning">Sedang Dipinjam</span>
                    @endif
                </p>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header bg-info text-white">
                <h6 class="m-0 font-weight-bold">Daftar Kostum yang Disewa</h6>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Kostum</th>
                            <th>Ukuran</th>
                            <th>Jumlah</th>
                            <th>Harga/hari</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi->detailTransaksis as $d)
                        <tr>
                            <td>{{ $d->kostum->nama_kostum }}</td>
                            <td>{{ $d->kostum->ukuran }}</td>
                            <td>{{ $d->jumlah }}</td>
                            <td>Rp {{ number_format($d->harga_sewa, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                        <tr class="table-primary">
                            <td colspan="4" class="text-end fw-bold">Total Biaya Sewa:</td>
                            <td class="fw-bold">Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection