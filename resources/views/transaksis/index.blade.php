@extends('layouts.dashboard')
@section('title', 'Daftar Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-gray-800">Daftar Transaksi Sewa Kostum</h1>
    <a href="{{ route('transaksis.create') }}" class="btn btn-success btn-lg shadow">
        <i class="fas fa-plus"></i> Transaksi Baru
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow">
    <div class="card-header py-3 bg-success">
        <h6 class="m-0 font-weight-bold text-white">Riwayat Transaksi</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Sewa</th>
                        <th>Jatuh Tempo</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $t)
                    <tr class="{{ $t->pengembalian ? 'table-success' : ($t->tanggal_jatuh_tempo < now() ? 'table-danger' : '') }}">
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $t->pelanggan->nama }}</strong></td>
                        <td>{{ $t->tanggal_sewa->format('d/m/Y') }}</td>
                        <td>{{ $t->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                        <td>Rp {{ number_format($t->total_biaya, 0, ',', '.') }}</td>

                        <td>
                            @if($t->pengembalian)
                                <span class="badge bg-success">Dikembalikan</span>
                            @elseif($t->tanggal_jatuh_tempo < now())
                                <span class="badge bg-danger">Telat!</span>
                            @else
                                <span class="badge bg-warning text-dark">Sedang Dipinjam</span>
                            @endif
                        </td>

                        <td class="fw-bold text-danger">
                            @if($t->pengembalian && $t->pengembalian->total_denda > 0)
                                Rp {{ number_format($t->pengembalian->total_denda, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            <div class="btn-group" role="group">

                                {{-- Lihat Detail --}}
                                <a href="{{ route('transaksis.show', $t) }}" class="btn btn-info btn-sm" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                {{-- Tombol Kembalikan (hanya kalau belum dikembalikan) --}}
                                @if(!$t->pengembalian)
                                    <a href="{{ route('pengembalians.create', $t->id) }}" 
                                       class="btn btn-success btn-sm" title="Kembalikan">
                                        <i class="fas fa-undo"></i>
                                    </a>
                                @endif

                                {{-- Tombol HAPUS RIWAYAT (hanya kalau SUDAH dikembalikan) --}}
                                @if($t->pengembalian)
                                    <form action="{{ route('transaksis.hapus-riwayat', $t->id) }}" 
                                          method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin HAPUS riwayat transaksi ini?\nData akan hilang permanen!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Riwayat">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fas fa-receipt fa-3x mb-3"></i><br>
                            Belum ada transaksi. Buat sekarang!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $transaksis->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection