{{-- resources/views/pelanggans/show.blade.php --}}
@extends('layouts.dashboard')
@section('title', 'Detail Pelanggan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 text-gray-800">Detail Pelanggan</h1>
    <a href="{{ route('pelanggans.index') }}" class="btn btn-secondary">Kembali</a>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">Nama Lengkap</th>
                        <td><strong>{{ $pelanggan->nama }}</strong></td>
                    </tr>
                    <tr>
                        <th>No HP / WhatsApp</th>
                        <td>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pelanggan->no_hp) }}" 
                               target="_blank" class="text-success">
                                <i class="fab fa-whatsapp fa-2x"></i> {{ $pelanggan->no_hp }}
                            </a>
                        </td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td>{{ $pelanggan->email ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>{{ $pelanggan->alamat_pelanggan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Bergabung Sejak</th>
                        <td>{{ $pelanggan->created_at->format('d F Y') }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <a href="{{ route('pelanggans.edit', $pelanggan) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit Pelanggan
        </a>
    </div>
</div>
@endsection