<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Harga | Aurora Laundry</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
        }

        .text-aurora {
            background: linear-gradient(to right, #d884cb, #89a8e0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }

        .bg-aurora {
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
        }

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

        .btn-aurora {
            background: linear-gradient(135deg, #f38cb8, #9796f0);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 0.6rem 1.5rem;
            font-weight: bold;
            transition: all 0.3s ease;
            width: 100%;
        }
        .btn-aurora:hover {
            background: linear-gradient(135deg, #9796f0, #f38cb8);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(151, 150, 240, 0.4);
        }

        .pricing-card {
            border: none;
            border-radius: 20px;
            overflow: hidden; 
            background-color: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(166, 193, 238, 0.4); 
        }
        
        .pricing-header {
            padding: 1.5rem;
            text-align: center;
            color: white;
        }

        .pricing-body {
            padding: 2rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin-bottom: 2rem;
            flex-grow: 1;
        }
        .feature-list li {
            margin-bottom: 0.8rem;
            color: #4a5568;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
        }
        .feature-list li i {
            color: #d884cb; 
            font-size: 1.2rem;
            margin-right: 10px;
        }
        
        .page-banner {
            padding: 4rem 0;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
            margin-bottom: -3rem; 
            box-shadow: 0 10px 20px rgba(166, 193, 238, 0.2);
        }
    </style>
</head>
<body>

    <!-- Navbar -->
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
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/'); ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('harga'); ?>">Daftar Harga</a></li>
                    
                    <?php if(session()->get('isLoggedIn')): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('layanan'); ?>">Kelola Layanan</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('pesanan'); ?>">Pesanan</a></li>
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <a href="<?= base_url('logout'); ?>" class="btn btn-outline-danger rounded-pill px-4 btn-sm fw-bold">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <a href="<?= base_url('login'); ?>" class="btn btn-aurora" style="padding: 0.5rem 1.5rem; width: auto;">Login Admin</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Banner Judul Halaman -->
    <div class="bg-aurora page-banner text-center text-white pb-5">
        <div class="container pb-4">
            <h1 class="fw-bold display-5 mb-3" style="text-shadow: 0 2px 4px rgba(0,0,0,0.1);">Daftar Harga Transparan</h1>
            <p class="fs-5 opacity-75">Pilih layanan yang paling sesuai dengan kebutuhan Anda. Tanpa biaya tersembunyi.</p>
        </div>
    </div>

    <!-- Section Kartu Harga -->
    <div class="container mb-5" style="position: relative; z-index: 5;">
        <div class="row g-4 justify-content-center">
            
            <?php 
            // KODE PINTAR: Memanggil database Layanan langsung dari dalam View
            $layananModel = new \App\Models\LayananModel();
            $layananTersedia = $layananModel->findAll();
            ?>

            <?php if (empty($layananTersedia)) : ?>
                <div class="col-12 text-center mt-5">
                    <div class="card p-5 border-0 shadow-sm rounded-4">
                        <i class="bi bi-box-seam fs-1 text-muted mb-3"></i>
                        <h4 class="text-muted">Belum ada layanan yang tersedia saat ini.</h4>
                        <p class="text-muted">Silakan tambahkan layanan di menu Kelola Layanan.</p>
                    </div>
                </div>
            <?php else : ?>
                <?php foreach ($layananTersedia as $l) : ?>
                <div class="col-md-6 col-lg-4">
                    <div class="pricing-card">
                        <!-- Header Kartu: Gradasi Aurora -->
                        <div class="pricing-header bg-aurora">
                            <h4 class="fw-bold mb-0"><?= esc($l['nama_layanan']); ?></h4>
                        </div>
                        
                        <!-- Isi Kartu -->
                        <div class="pricing-body text-center">
                            <h2 class="fw-bold mb-3" style="color: #4a5568;">
                                Rp <?= number_format($l['harga'], 0, ',', '.'); ?>
                            </h2>
                            <p class="text-muted small mb-4" style="min-height: 40px;">
                                <?= esc($l['deskripsi']); ?>
                            </p>
                            
                            <!-- Daftar Fitur / Estimasi -->
                            <ul class="feature-list text-start">
                                <li>
                                    <i class="bi bi-clock-history text-warning"></i> 
                                    Estimasi: <strong class="ms-1"><?= esc($l['estimasi_waktu']); ?></strong>
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill"></i> Cuci Bersih & Wangi
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill"></i> Setrika Rapi Anti Kusut
                                </li>
                                <li>
                                    <i class="bi bi-check-circle-fill"></i> Parfum Premium
                                </li>
                            </ul>
                            
                            <!-- Tombol Pilih Layanan -->
                            <a href="<?= base_url('pesanan/tambah'); ?>" class="btn btn-aurora mt-auto">
                                Pesan Layanan Ini
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
            
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center py-4 mt-5" style="background-color: white; border-top: 1px solid #edf2f7;">
        <div class="container text-muted small">
            &copy; 2026 <strong>Aurora Laundry</strong>. Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> untuk kebersihan pakaian Anda.
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>