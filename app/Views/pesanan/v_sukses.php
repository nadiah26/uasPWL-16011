<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil | Aurora Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8fafc;
        }

        /* --- TEMA AURORA --- */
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

        /* Tombol Aurora */
        .btn-aurora {
            background: linear-gradient(135deg, #f38cb8, #9796f0);
            color: white;
            border: none;
            border-radius: 50px; /* Dibuat lebih membulat (pill) */
            padding: 0.6rem 2rem;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-aurora:hover {
            background: linear-gradient(135deg, #9796f0, #f38cb8);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(151, 150, 240, 0.4);
        }

        /* Kartu Sukses */
        .success-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(166, 193, 238, 0.25);
            background-color: white;
            max-width: 550px;
            margin: 0 auto;
        }

        /* Ikon Centang Aurora */
        .icon-circle {
            width: 90px;
            height: 90px;
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            box-shadow: 0 10px 25px rgba(216, 132, 203, 0.4);
            border: 4px solid white;
        }
        .icon-circle i {
            font-size: 3rem;
            color: white;
        }

        /* Kotak Info WhatsApp */
        .alert-aurora {
            background-color: #fdf2f8;
            border: 1px dashed #d884cb;
            border-radius: 12px;
            color: #4a5568;
            font-size: 0.95rem;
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
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/'); ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('harga'); ?>">Daftar Harga</a></li>
                    
                    <?php if(session()->get('isLoggedIn')): ?>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('layanan'); ?>">Kelola Layanan</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('pesanan'); ?>">Pesanan</a></li>
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <a href="<?= base_url('logout'); ?>" class="btn btn-outline-danger rounded-pill px-4 btn-sm fw-bold">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                            <a href="<?= base_url('login'); ?>" class="btn btn-aurora" style="padding: 0.5rem 1.5rem;">Login Admin</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5 py-4">
        <div class="card success-card text-center p-4 p-md-5">
            <div class="card-body">
                
                <div class="icon-circle mb-4">
                    <i class="bi bi-check-lg"></i>
                </div>

                <h2 class="text-aurora mb-3">Pesanan Berhasil Dibuat!</h2>
                <p class="text-muted mb-4