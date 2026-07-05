<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Aurora Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        /* Latar belakang dengan efek Aurora Pastel */
        body {
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Kotak Login */
        .login-card {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(166, 193, 238, 0.5);
            border: none;
            width: 100%;
            max-width: 420px;
            padding: 2.5rem 2rem;
        }

        /* --- DESAIN LOGO CSS KUSTOM --- */
        .logo-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px auto;
            box-shadow: 0 8px 20px rgba(216, 132, 203, 0.5);
            border: 3px solid white;
        }
        .logo-circle i {
            font-size: 2.5rem;
            color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        /* Judul Brand */
        .brand-title {
            font-weight: 800;
            background: linear-gradient(to right, #d884cb, #89a8e0);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0;
        }

        /* Input Form */
        .form-control {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }
        .form-control:focus {
            border-color: #d884cb;
            box-shadow: 0 0 0 0.25rem rgba(216, 132, 203, 0.25);
            background-color: #ffffff;
        }

        /* Tombol Aurora */
        .btn-aurora {
            background: linear-gradient(135deg, #f38cb8, #9796f0);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 0.75rem;
            font-weight: bold;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-aurora:hover {
            background: linear-gradient(135deg, #9796f0, #f38cb8);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(151, 150, 240, 0.4);
        }

        /* Link Kembali */
        .link-kembali {
            color: #89a8e0;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }
        .link-kembali:hover {
            color: #d884cb;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center mb-4">
            
            <div class="logo-circle">
                <i class="bi bi-droplet-fill"></i>
            </div>
            
            <h3 class="brand-title">Aurora Laundry</h3>
            <p class="text-muted small mt-1">Sistem Manajemen Administrator</p>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger" style="border-radius: 10px; font-size: 0.9rem;" role="alert">
                <?= session()->getFlashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login/proses'); ?>" method="post">
            <?= csrf_field(); ?>
            
            <div class="mb-3">
                <label class="form-label fw-semibold" style="color: #4a5568; font-size: 0.9rem;">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted" style="border-radius: 10px 0 0 10px;">
                        <i class="bi bi-person-fill"></i>
                    </span>
                    <input type="text" class="form-control border-start-0 ps-0" name="username" required placeholder="Masukkan username">
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label fw-semibold" style="color: #4a5568; font-size: 0.9rem;">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-transparent border-end-0 text-muted" style="border-radius: 10px 0 0 10px;">
                        <i class="bi bi-lock-fill"></i>
                    </span>
                    <input type="password" class="form-control border-start-0 ps-0" name="password" required placeholder="Masukkan password">
                </div>
            </div>
            
            <button type="submit" class="btn btn-aurora w-100 mb-3">Masuk Sistem</button>
            
            <div class="text-center">
                <a href="<?= base_url('/'); ?>" class="link-kembali">
                    <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                </a>
            </div>
        </form>
    </div>

</body>
</html>