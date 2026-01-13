@extends('layouts.dashboard')
@section('title', 'Daftar Transaksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-gray-800">Daftar Transaksi Sewa Kostum</h1>
    <a href="{{ route('transaksis.create') }}" class="btn btn-success btn-lg">
        <i class="fas fa-plus"></i> Transaksi Baru
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow">
    <div class="card-header bg-primary text-white py-3">
        <h6 class="m-0 font-weight-bold">Riwayat Transaksi</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Sewa</th>
                        <th>Jatuh Tempo</th>
                        <th>Total Sewa</th>
                        <th>Status</th>
                        <th>Telat</th>
                        <th>Denda</th>
                        <th>Kondisi</th>
                        <th>Kerusakan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $t)
                    @php
                        $pengembalian = $t->pengembalian;
                        $telat = $pengembalian?->keterlambatan_hari ?? now()->diffInDays($t->tanggal_jatuh_tempo, false) > 0 ? now()->diffInDays($t->tanggal_jatuh_tempo, false) : 0;
                        $isTelat = $telat > 0 && !$pengembalian;
                    @endphp
                    <tr class="{{ $pengembalian ? 'table-success' : ($isTelat ? 'table-danger' : 'table-warning') }}">
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $t->pelanggan->nama }}</strong></td>
                        <td>{{ $t->tanggal_sewa->format('d/m/Y') }}</td>
                        <td>{{ $t->tanggal_jatuh_tempo->format('d/m/Y') }}</td>
                        <td class="text-end fw-bold">Rp {{ number_format($t->total_biaya, 0, ',', '.') }}</td>

                        <td class="text-center">
                            @if($pengembalian)
                                <span class="badge bg-success fs-6">Dikembalikan</span>
                            @elseif($isTelat)
                                <span class="badge bg-danger fs-6">TELAT!</span>
                            @else
                                <span class="badge bg-warning text-dark fs-6">Dipinjam</span>
                            @endif
                        </td>

                        <td class="text-center">
                            @if($telat > 0)
                                <span class="badge bg-danger">{{ $telat }} hari</span>
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                        </td>

                        <td class="text-end fw-bold text-danger">
                            @if($pengembalian && $pengembalian->total_denda > 0)
                                Rp {{ number_format($pengembalian->total_denda, 0, ',', '.') }}
                            @else
                                -
                            @endif
                        </td>

                        <td class="text-center">
                            @if($pengembalian)
                                <span class="badge bg-info">{{ ucwords(str_replace('_', ' ', $pengembalian->kondisi_kembali)) }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td class="text-center">
                            @if($pengembalian)
                                @switch($pengembalian->jenis_kerusakan)
                                    @case('tidak_ada')   <span class="badge bg-success">Tidak Ada</span> @break
                                    @case('kecil')       <span class="badge bg-warning">Kecil</span> @break
                                    @case('sedang')      <span class="badge bg-orange text-white">Sedang</span> @break
                                    @case('besar')       <span class="badge bg-danger">Besar</span> @break
                                @endswitch
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('transaksis.show', $t) }}" class="btn btn-info btn-sm" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if(!$pengembalian)
                                    <a href="{{ route('pengembalians.create', $t->id) }}" class="btn btn-success btn-sm" title="Kembalikan">
                                        <i class="fas fa-undo"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="text-center py-5 text-muted">
                            <i class="fas fa-receipt fa-4x mb-3"></i><br>
                            Belum ada transaksi. Buat sekarang!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $transaksis->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection