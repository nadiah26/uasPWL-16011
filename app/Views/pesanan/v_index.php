<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pesanan | Aurora Laundry</title>
    <!-- Bootstrap 5 -->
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

        .bg-aurora {
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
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
            border-radius: 10px;
            padding: 0.6rem 1.5rem;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-aurora:hover {
            background: linear-gradient(135deg, #9796f0, #f38cb8);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(151, 150, 240, 0.4);
        }

        /* Desain Card & Tabel */
        .table-card {
            border: none;
            border-radius: 20px;
            overflow: hidden; /* Penting: agar sudut tabel mengikuti radius card */
            box-shadow: 0 10px 30px rgba(166, 193, 238, 0.15);
            background-color: white;
        }
        
        .table-aurora thead th {
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            color: white;
            border-bottom: none;
            font-weight: 600;
            letter-spacing: 0.5px;
            padding: 1rem;
        }

        .table tbody td {
            padding: 1rem;
            color: #4a5568;
            vertical-align: middle;
        }

        /* Badge Status Kustom */
        .badge-kustom {
            padding: 0.5rem 0.8rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .text-harga {
            color: #d884cb;
            font-weight: 700;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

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
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('harga'); ?>">Daftar Harga</a></li>
                    
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('layanan'); ?>">Kelola Layanan</a></li>
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('pesanan'); ?>">Pesanan</a></li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a href="<?= base_url('logout'); ?>" class="btn btn-outline-danger rounded-pill px-4 btn-sm fw-bold">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Utama: Manajemen Pesanan -->
    <div class="container my-5 flex-grow-1">
        
        <!-- Header Halaman -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-aurora mb-3 mb-md-0">Manajemen Pesanan</h2>
            <a href="<?= base_url('pesanan/tambah'); ?>" class="btn btn-aurora shadow-sm">
                <i class="bi bi-cart-plus-fill me-1"></i> Buat Order Baru
            </a>
        </div>

        <!-- Alert Notifikasi (Jika ada pesan sukses) -->
        <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('pesan'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Kartu Tabel Pesanan -->
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 table-aurora">
                    <thead>
                        <tr>
                            <th class="ps-4">Tgl Order</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pesanan)) : ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted py-5">
                                    <i class="bi bi-inbox fs-1 text-light mb-2 d-block"></i>
                                    Belum ada data pesanan masuk.
                                </td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ($pesanan as $p) : ?>
                            <tr>
                                <!-- Tanggal: Pastikan kolom tanggal di database Anda bernama created_at atau tgl_order -->
                                <td class="ps-4 text-muted">
                                    <?= date('d M Y', strtotime($p['created_at'] ?? $p['tgl_order'] ?? 'today')); ?>
                                </td>
                                
                                <td class="fw-bold" style="color: #4a5568;">
                                    <?= esc($p['nama_pelanggan']); ?>
                                </td>
                                
                                <td>
                                    <?= esc($p['nama_layanan'] ?? $p['layanan']); ?>
                                </td>
                                
                                <td>
                                    <?= number_format($p['berat'], 2, ',', '.'); ?> Kg
                                </td>
                                
                                <!-- Harga: Menggunakan warna pink pastel -->
                                <td class="text-harga">
                                    Rp <?= number_format($p['total_harga'], 0, ',', '.'); ?>
                                </td>
                                
                                <td>
                                    <!-- Logika sederhana untuk mempercantik warna status -->
                                    <?php 
                                        $status = strtolower($p['status'] ?? 'menunggu');
                                        if ($status == 'selesai') {
                                            $bg = 'bg-success bg-opacity-10 text-success border border-success';
                                        } elseif ($status == 'proses cuci' || $status == 'proses') {
                                            $bg = 'bg-info bg-opacity-10 text-info border border-info';
                                        } else {
                                            $bg = 'bg-secondary bg-opacity-10 text-secondary border border-secondary';
                                        }
                                    ?>
                                    <span class="badge badge-kustom <?= $bg; ?>">
                                        <?= esc(ucwords($p['status'] ?? 'Menunggu')); ?>
                                    </span>
                                </td>
                                
                                <td class="text-center pe-4">
                                    <a href="<?= base_url('pesanan/ubah/' . $p['id']); ?>" class="btn btn-sm btn-warning text-white shadow-sm me-1 rounded-3">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <a href="<?= base_url('pesanan/hapus/' . $p['id']); ?>" class="btn btn-sm btn-danger shadow-sm rounded-3" onclick="return confirm('Apakah Anda yakin ingin menghapus pesanan ini?')">
                                        <i class="bi bi-trash-fill"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>

    <!-- Footer -->
    <footer class="text-center py-4 mt-auto" style="background-color: white; border-top: 1px solid #edf2f7;">
        <div class="container text-muted small">
            &copy; 2026 <strong>Aurora Laundry</strong>. Dibuat dengan <i class="bi bi-heart-fill text-danger"></i> untuk kebersihan pakaian Anda.
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>