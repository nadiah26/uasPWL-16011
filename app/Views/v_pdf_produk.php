<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title; ?></title>
    <style>
        body { font-family: Arial, sans-serif; color: #333; line-height: 1.5; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f5f5f5; width: 30%; }
        .harga { color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h2>SPACE LAUNDRY & STORE</h2>
        <p>Detail Data Informasi Layanan</p>
    </div>

    <table>
        <tr>
            <th>ID Layanan</th>
            <td><?= $produk['id'] ?? '-'; ?></td>
        </tr>
        <tr>
            <th>Nama Layanan</th>
            <td><?= $produk['nama_layanan'] ?? '-'; ?></td>
        </tr>
        <tr>
            <th>Harga / Tarif</th>
            <td class="harga">Rp <?= number_format($produk['harga'] ?? 0, 0, ',', '.'); ?></td>
        </tr>
        <tr>
            <th>Estimasi Waktu</th>
            <td><?= $produk['estimasi_waktu'] ?? '-'; ?></td>
        </tr>
    </table>

</body>
</html>