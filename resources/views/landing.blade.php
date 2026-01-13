<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sewa Kostum Nerucosrent - Kostum Terbaik untuk cosplay</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
            overflow-x: hidden;
        }
        .hero {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.95) 0%, rgba(118, 75, 162, 0.95) 100%),
                        url('https://images.unsplash.com/photo-1601924994987-69e26d50dc26?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80') center/cover no-repeat;
            padding: 180px 0 120px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%; left: -50%;
            width: 200%; height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 25s linear infinite;
        }
        @keyframes moveBackground {
            0% { transform: translate(0, 0); }
            100% { transform: translate(50px, 50px); }
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }
        .hero h1 {
            font-size: 4.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            text-shadow: 3px 3px 10px rgba(0,0,0,0.4);
            animation: fadeInUp 1s ease-out;
        }
        .hero p {
            font-size: 1.5rem;
            font-weight: 300;
            margin-bottom: 40px;
            animation: fadeInUp 1.2s ease-out;
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .btn-custom {
            border-radius: 50px;
            padding: 15px 45px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.4s ease;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }
        .btn-primary-custom {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
        }
        .btn-outline-custom {
            border: 2px solid white;
            color: white;
        }
        .btn-outline-custom:hover {
            background: white;
            color: #667eea;
            transform: translateY(-3px);
        }
        .stats-section {
            background: white;
            padding: 100px 0;
            color: #333;
        }
        .stat-card {
            border: none;
            border-radius: 20px;
            padding: 40px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transition: all 0.5s ease;
            animation: scaleIn 0.8s ease-out;
        }
        .stat-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(102, 126, 234, 0.4);
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.85); }
            to { opacity: 1; transform: scale(1); }
        }
        .gallery-section {
            padding: 100px 0;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            color: #333;
        }
        .gallery-section h2 {
            font-weight: 700;
            color: #667eea;
            margin-bottom: 60px;
        }
        .kostum-card {
            border: none;
            border-radius: 25px;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            background: white;
            height: 100%;
            text-align: center;
            padding: 30px 20px;
        }
        .kostum-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 30px 60px rgba(102, 126, 234, 0.25);
        }
        .kostum-card .card-title {
            font-weight: 700;
            color: #667eea;
            font-size: 1.4rem;
            margin-bottom: 10px;
        }
        .kostum-card .price {
            font-size: 1.6rem;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        footer {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            padding: 80px 0 40px;
            color: white;
        }
        footer .btn {
            border-radius: 50px;
            padding: 15px 40px;
            font-weight: 600;
            transition: all 0.4s ease;
        }
        footer .btn:hover {
            transform: scale(1.1);
        }
        @media (max-width: 768px) {
            .hero h1 { font-size: 3rem; }
            .hero p { font-size: 1.2rem; }
            .stat-card h3 { font-size: 3.5rem; }
        }
    </style>
</head>
<body>

<!-- HERO -->
<section class="hero">
    <div class="container hero-content">
        <h1>Selamat Datang di Nerucosrent</h1>
        <p>Temukan kostum yang kamu sukai untuk bercosplay!</p>
        <div class="mt-5">
            <a href="{{ route('login') }}" class="btn btn-lg btn-primary-custom btn-custom me-3">Login</a>
            <a href="{{ route('register') }}" class="btn btn-lg btn-outline-custom btn-custom">Daftar Sekarang</a>
        </div>
    </div>
</section>

<!-- STATISTIK -->
<section class="stats-section">
    <div class="container text-center">
        <h2>Sudah Ada</h2>
        <div class="row justify-content-center g-5">
            <div class="col-md-5">
                <div class="stat-card shadow-lg">
                    <h3>{{ $totalPelanggan ?? '150+' }}</h3>
                    <p>Pelanggan Puas</p>
                </div>
            </div>
            <div class="col-md-5">
                <div class="stat-card shadow-lg">
                    <h3>{{ $kostums->count() ?? '50+' }}</h3>
                    <p>Kostum Tersedia</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- GALERI KOSTUM (TANPA FOTO) -->
<section class="gallery-section">
    <div class="container">
        <h2 class="text-center">Kostum Unggulan Kami</h2>
        <div class="row g-4 justify-content-center">
            @forelse($kostums as $kostum)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="kostum-card shadow">
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $kostum->nama_kostum }}</h5>
                            <p class="text-muted mb-2">{{ $kostum->kategori_kostum }}</p>
                            <p class="text-muted mb-3">Ukuran: {{ $kostum->ukuran ?? '-' }}</p>
                            <p class="price">Rp {{ number_format($kostum->harga_sewa, 0, ',', '.') }}/hari</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <h4 class="text-muted">Belum ada kostum tersedia</h4>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="text-center">
    <div class="container">
        <p class="mb-4">Ikuti kami di Instagram untuk update kostum terbaru!</p>
        <a href="https://www.instagram.com/neru.cosrent?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" class="btn btn-outline-light btn-lg mb-4" target="_blank">
            <i class="fab fa-instagram me-2"></i> @Nerucosrent
        </a>
        <p class="copyright">© {{ date('Y') }} Nerucosrent. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>