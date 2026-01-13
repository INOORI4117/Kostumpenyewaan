<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Penyewaan Kostum')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; background: #f4f6f9; }
        .sidebar {
            position: fixed; top: 0; left: 0; width: 260px; height: 100vh;
            background: #343a40; color: white; padding: 20px; overflow-y: auto;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
        .sidebar h4 { color: #fff; margin-bottom: 30px; text-align: center; }
        .sidebar a {
            color: #adb5bd; display: block; padding: 12px 15px;
            border-radius: 8px; margin-bottom: 8px; text-decoration: none;
            transition: all 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: #495057; color: white;
        }
        .content { margin-left: 260px; padding: 30px; min-height: 100vh; }
        @media (max-width: 768px) {
            .sidebar { width: 100%; height: auto; position: relative; }
            .content { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h4><i class="fas fa-tshirt"></i> Rentalan Nerucosrent</h4>
    <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
        <i class="fas fa-home"></i> Dashboard
    </a>
    <a href="{{ route('kostums.index') }}" class="{{ request()->is('kostums*') ? 'active' : '' }}">
        <i class="fas fa-tshirt"></i> Kostum
    </a>
    <a href="{{ route('pelanggans.index') }}" class="{{ request()->is('pelanggans*') ? 'active' : '' }}">
        <i class="fas fa-users"></i> Pelanggan
    </a>
    <a href="{{ route('transaksis.index') }}" class="{{ request()->is('transaksis*') || request()->is('pengembalian*') ? 'active' : '' }}">
    <i class="fas fa-exchange-alt"></i> Transaksi sewa & Pengembalian
    </a>
    <a href="{{ route('laporans.index') }}" class="{{ request()->is('laporans*') ? 'active' : '' }}">
        <i class="fas fa-file-invoice-dollar"></i> Laporan
    </a>

    <hr style="border-color: #495057; margin: 30px 0;">

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100">
            <i class="fas fa-sign-out-alt"></i> keluar
        </button>
    </form>
</div>

<div class="content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>