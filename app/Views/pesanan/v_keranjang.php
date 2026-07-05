<?= $this->extend('layout'); ?> 

<?= $this->section('content'); ?>
<div class="container mt-5">
    <h2 class="mb-4 fw-bold">Keranjang Belanja Laundry</h2>

    <?php if (session()->getFlashdata('pesan')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('pesan'); ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th width="180">Jumlah (Qty)</th>
                    <th>Total Harga</th>
                    <th width="100">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($cart_items)) : ?>
                    <?php foreach ($cart_items as $item) : ?>
                        <tr>
                            <td><?= $item['nama_layanan']; ?></td>
                            <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                            <td>
                                <form action="<?= base_url('pesanan/ubah_qty_cart'); ?>" method="post" class="d-flex align-items-center">
                                    <input type="hidden" name="id" value="<?= $item['id']; ?>">
                                    <input type="number" name="qty" class="form-control form-control-sm me-2" value="<?= $item['qty']; ?>" min="1" style="width: 70px;">
                                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                                </form>
                            </td>
                            <td>Rp <?= number_format($item['harga'] * $item['qty'], 0, ',', '.'); ?></td>
                            <td>
                                <a href="<?= base_url('pesanan/hapus_item_cart/' . $item['id']); ?>" class="btn btn-danger btn-sm rounded-pill">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Keranjang belanja masih kosong.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="3" class="text-end">Grand Total Belanja:</th>
                    <th colspan="2" class="text-danger fs-5">Rp <?= number_format($total, 0, ',', '.'); ?></th>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="d-flex justify-content-between mt-4">
        <a href="<?= base_url('pesanan/bersihkan_cart'); ?>" class="btn btn-warning text-white rounded-pill" onclick="return confirm('Apakah Anda yakin ingin mengosongkan keranjang?')">
            <i class="bi bi-trash"></i> Kosongkan Keranjang
        </a>
        <a href="<?= base_url('/'); ?>" class="btn btn-secondary rounded-pill">Kembali Pilih Layanan</a>
    </div>
</div>
<?= $this->endSection(); ?>