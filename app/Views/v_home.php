<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aurora Laundry | Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
        }

        /* Teks Bergradasi Aurora */
        .text-aurora {
            background: linear-gradient(to right, #d884cb, #89a8e0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }

        /* Navbar Kustom */
        .navbar-custom {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 15px rgba(166, 193, 238, 0.2);
        }
        .navbar-custom .nav-link {
            color: #4a5568;
            font-weight: 500;
            transition: color 0.3s;
        }
        .navbar-custom .nav-link:hover, .navbar-custom .nav-link.active {
            color: #d884cb;
        }

        /* Hero Section (Banner Utama) */
        .hero-section {
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            border-radius: 30px;
            padding: 5rem 2rem;
            margin-top: 2rem;
            color: white;
            box-shadow: 0 15px 35px rgba(166, 193, 238, 0.4);
            position: relative;
            overflow: hidden;
        }
        
        /* Aksen Lingkaran di Background Hero */
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            filter: blur(20px);
        }

        /* Tombol Aurora */
        .btn-aurora {
            background: white;
            color: #d884cb;
            border: none;
            border-radius: 15px;
            padding: 0.8rem 2rem;
            font-weight: bold;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
        .btn-aurora:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
            color: #89a8e0;
        }

        /* Kartu Fitur & Produk */
        .feature-card, .product-card {
            border: none;
            border-radius: 20px;
            transition: transform 0.3s ease;
            background-color: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .feature-card:hover, .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(166, 193, 238, 0.3);
        }
        .icon-box {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= base_url('/'); ?>">
                <i class="bi bi-droplet-fill fs-3 me-2" style="color: #d884cb;"></i>
                <span class="text-aurora fs-4">Aurora Laundry</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list fs-2 text-secondary"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('/'); ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('harga'); ?>">Daftar Harga</a></li>
                    
                    <?php if(session()->get('isLoggedIn')): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('layanan'); ?>">Kelola Layanan</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('pesanan'); ?>">Pesanan</a></li>
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <a href="<?= base_url('logout'); ?>" class="btn btn-outline-danger rounded-pill px-4 btn-sm fw-bold">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <a href="<?= base_url('login'); ?>" class="btn btn-aurora" style="padding: 0.5rem 1.5rem; background: linear-gradient(135deg, #fbc2eb, #a6c1ee); color: white;">Login Admin</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="hero-section text-center row align-items-center mx-0 justify-content-center">
            <div class="col-lg-8 z-1 py-4">
                <h1 class="display-4 fw-bold mb-3" style="text-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                    Cucian Bersih,<br>Secerah Langit Aurora.
                </h1>
                <p class="fs-5 mb-4 opacity-75">
                    Kami merawat pakaian Anda dengan kelembutan ekstra dan keharuman yang tahan lama. Tinggalkan cucian kotor Anda, biar kami yang urus sisanya.
                </p>
                <a href="<?= base_url('pesanan/tambah'); ?>" class="btn btn-aurora fs-5 mt-2">
                    <i class="bi bi-basket-fill me-2"></i> Buat Pesanan Sekarang
                </a>
            </div>
        </div>
    </div>

    <div class="container my-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-aurora">Mengapa Memilih Kami?</h2>
            <p class="text-muted">Pelayanan terbaik dengan sentuhan kelembutan.</p>
        </div>
       <div class="row g-4">
            <?php if (!empty($produk) && is_array($produk)): ?>
                <?php foreach ($produk as $p): ?>
                    <div class="col-md-4">
                        <div class="card product-card h-100 p-4 text-center">
                            <h5 class="fw-bolder mb-2" style="color: #4a5568;"><?= $p['nama_layanan']; ?></h5>
                            
                            <h4 class="fw-bold text-success mb-4">Rp <?= number_format($p['harga'], 0, ',', '.'); ?></h4>
                            
                            <p class="text-muted small">Waktu: <?= $p['estimasi_waktu']; ?></p>
                            
                            <div class="d-grid gap-2">
                                <a href="<?= base_url('pesanan/tambah_ke_cart/' . $p['id']); ?>" class="btn btn-outline-dark btn-sm rounded-pill">
                                    <i class="bi bi-cart-plus-fill"></i> Tambah ke Keranjang
                                </a>
                                
                                <a href="<?= base_url('produk/cetak-pdf/' . $p['id']); ?>" class="btn btn-danger btn-sm rounded-pill" target="_blank">
                                    <i class="bi bi-file-earmark-pdf-fill"></i> Cetak PDF
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p class="text-muted">Tidak ada data layanan yang tersedia saat ini.</p>
                </div>
            <?php endif; ?>
        </div>
            <div class="col-md-4">
                <div class="card feature-card h-100 p-4 text-center">
                    <div class="icon-box mx-auto">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <h5 class="fw-bold" style="color: #4a5568;">Perawatan Ekstra</h5>
                    <p class="text-muted small">Kami memisahkan pakaian berdasarkan warna dan bahan untuk mencegah kerusakan.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5 pb-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-aurora">Daftar Produk / Layanan Kami</h2>
            <p class="text-muted">Cetak detail informasi produk pilihan Anda langsung ke PDF.</p>
        </div>
        
        
    </div>

    <footer class="text-center py-4 mt-auto" style="background-color: white; border-top: 1px solid #edf2f7;">
        <div class="container text-muted small">
            &copy; 2026 <strong>Aurora Laundry</strong>. Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> untuk kebersihan pakaian Anda.
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>