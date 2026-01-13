@extends('layouts.pelanggan')

@section('title', 'Dashboard Pelanggan')

@section('content')
<div class="container py-5 text-center">
    <h1 class="mb-4">Selamat Datang, {{ auth()->user()->name }}!</h1>
    <p class="lead mb-5">Mulai sewa kostum favoritmu sekarang. Kami punya banyak pilihan keren!</p>

    <a href="{{ route('transaksis.create') }}" class="btn btn-primary btn-lg px-5 py-3">
        <i class="fas fa-shopping-cart me-2"></i> Sewa Kostum Sekarang
    </a>

    <div class="mt-5">
        <h4>Riwayat Sewa Kamu</h4>
        <!-- Nanti bisa tambah list riwayat transaksi pelanggan sendiri -->
        <p class="text-muted">Belum ada riwayat sewa. Yuk mulai sekarang!</p>
    </div>
</div>
@endsection
