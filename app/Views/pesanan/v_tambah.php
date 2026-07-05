<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Buat Pesanan | Aurora Laundry'); ?></title>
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
        .bg-aurora {
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            color: white;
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

        /* Form Kustom */
        .form-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(166, 193, 238, 0.2);
            overflow: hidden;
            background-color: white;
        }
        .form-control:focus, .form-select:focus {
            border-color: #d884cb;
            box-shadow: 0 0 0 0.25rem rgba(216, 132, 203, 0.25);
        }
        .form-label {
            color: #4a5568;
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
                        <li class="nav-item"><a class="nav-link active" href="<?= base_url('pesanan'); ?>">Pesanan</a></li>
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

    <div class="container my-5" style="max-width: 650px;">
        <div class="card form-card">
            <div class="card-header bg-aurora py-4 text-center border-0">
                <i class="bi bi-basket2-fill fs-1 mb-2"></i>
                <h3 class="mb-0 fw-bold">Buat Pesanan Laundry</h3>
                <p class="mb-0 mt-1 opacity-75 small">Masukkan detail pesanan dengan lengkap</p>
            </div>
            
            <div class="card-body p-4 p-md-5">
                
                <?php $validation = \Config\Services::validation(); ?>
                <?php if ($validation->getErrors()) : ?>
                    <div class="alert alert-danger" style="border-radius: 10px;" role="alert">
                        <strong>Gagal Menyimpan!</strong> Periksa kembali isian Anda:
                        <ul class="mb-0 mt-2">
                            <?php foreach ($validation->getErrors() as $error) : ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('pesanan/simpan'); ?>" method="post">
                    <?= csrf_field(); ?>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Pelanggan</label>
                        <input type="text" class="form-control" name="nama_pelanggan" value="<?= old('nama_pelanggan'); ?>" required placeholder="Masukkan nama lengkap">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nomor HP / WhatsApp</label>
                        <input type="number" class="form-control" name="no_hp" placeholder="Contoh: 081234567890 (Tanpa spasi)" value="<?= old('no_hp'); ?>" required>
                        <small class="text-muted">Pastikan hanya berisi angka agar mudah dihubungi.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Pilih Jenis Layanan</label>
                        <select class="form-select" id="layanan_id" name="layanan_id" required>
                            <option value="">-- Pilih Layanan --</option>
                            <?php foreach ($layanan as $l) : ?>
                                <option value="<?= $l['id']; ?>" data-harga="<?= $l['harga']; ?>" <?= old('layanan_id') == $l['id'] ? 'selected' : ''; ?>>
                                    <?= esc($l['nama_layanan']); ?> (Rp <?= number_format($l['harga'], 0, ',', '.'); ?>/kg)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Berat Pakaian (Kg)</label>
                        <input type="number" step="0.1" class="form-control" id="berat" name="berat" placeholder="Contoh: 2.5 (Gunakan titik)" value="<?= old('berat'); ?>" required>
                    </div>

                    <div class="mb-5 p-3 rounded-3" style="background-color: #fdf2f8; border: 1px dashed #d884cb;">
                        <label class="form-label fw-bold text-muted mb-1">Estimasi Total Harga</label>
                        <input type="text" class="form-control form-control-lg bg-transparent border-0 px-0 fw-bold fs-3 text-aurora" id="tampil_total" readonly placeholder="Rp 0">
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="<?= base_url('pesanan'); ?>" class="text-decoration-none text-muted fw-semibold" style="transition: color 0.3s;"><i class="bi bi-arrow-left"></i> Kembali</a>
                        <button type="submit" class="btn btn-aurora px-4">Proses Pesanan <i class="bi bi-check2-circle ms-1"></i></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const layananSelect = document.getElementById('layanan_id');
        const beratInput = document.getElementById('berat');
        const tampilTotal = document.getElementById('tampil_total');

        function hitungTotal() {
            const harga = layananSelect.options[layananSelect.selectedIndex]?.getAttribute('data-harga') || 0;
            const berat = beratInput.value || 0;
            const total = parseFloat(harga) * parseFloat(berat);
            
            if (!isNaN(total)) {
                tampilTotal.value = 'Rp ' + total.toLocaleString('id-ID');
            } else {
                tampilTotal.value = 'Rp 0';
            }
        }

        layananSelect.addEventListener('change', hitungTotal);
        beratInput.addEventListener('input', hitungTotal);
        
        window.onload = hitungTotal;
    </script>
</body>
</html>