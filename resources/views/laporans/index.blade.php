@extends('layouts.dashboard')
@section('title', 'Laporan Pendapatan')

@section('content')
<h1 class="h3 mb-4">Laporan Pendapatan Bulan Ini</h1>

<div class="row">
    <div class="col-md-4">
        <div class="card bg-success text-white shadow">
            <div class="card-body">
                <h4>Pendapatan Sewa</h4>
                <h2>Rp {{ number_format(\App\Models\Transaksi::whereMonth('created_at', now()->month)->sum('total_biaya'), 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-danger text-white shadow">
            <div class="card-body">
                <h4>Total Denda</h4>
                <h2>Rp {{ number_format(\App\Models\Pengembalian::whereMonth('created_at', now()->month)->sum('total_denda'), 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-primary text-white shadow">
            <div class="card-body">
                <h4>Total Pemasukan</h4>
                <h2>Rp {{ number_format(\App\Models\Transaksi::whereMonth('created_at', now()->month)->sum('total_biaya') + \App\Models\Pengembalian::whereMonth('created_at', now()->month)->sum('total_denda'), 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
</div>
@endsection