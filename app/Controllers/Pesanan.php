<?php

namespace App\Controllers;

use App\Models\PesananModel;
use App\Models\LayananModel;
use App\Libraries\Cart; // Ambil library Cart yang dibuat di langkah 1

class Pesanan extends BaseController
{
    protected $pesananModel;
    protected $layananModel;
    protected $cart; // Tambahkan properti cart

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
        $this->layananModel = new LayananModel();
        $this->cart = new Cart(); // Inisialisasi library cart di sini
    }

    // Tampil Data (READ)
    public function index()
    {
        $data = [
            'title'   => 'Daftar Pesanan | Space Laundry',
            'pesanan' => $this->pesananModel->getPesanan()
        ];
        return view('pesanan/v_index', $data);
    }

    // Form Tambah / Order (CREATE)
    public function tambah()
    {
        session();
        $data = [
            'title'      => 'Buat Pesanan Baru | Space Laundry',
            'layanan'    => $this->layananModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('pesanan/v_tambah', $data);
    }

    // Proses Simpan
    public function simpan()
    {
        $rules = [
            'nama_pelanggan' => 'required',
            'no_hp'          => 'required|numeric', // Validasi nomor HP
            'layanan_id'     => 'required',
            'berat'          => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(base_url('pesanan/tambah'))->withInput();
        }

        // Kalkulasi Total Harga (Harga x Berat)
        $layanan_id = $this->request->getPost('layanan_id');
        $berat = $this->request->getPost('berat');
        $data_layanan = $this->layananModel->find($layanan_id);
        $total_harga = $data_layanan['harga'] * $berat;

        $this->pesananModel->save([
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'no_hp'          => $this->request->getPost('no_hp'), // Simpan nomor HP
            'layanan_id'     => $layanan_id,
            'berat'          => $berat,
            'total_harga'    => $total_harga,
            'status'         => 'Menunggu'
        ]);

        session()->setFlashdata('pesan', 'Pesanan berhasil dibuat!');
        return redirect()->to(base_url('pesanan/sukses'));
    }

    // Halaman Notifikasi Sukses
    public function sukses()
    {
        $data = [
            'title' => 'Pesanan Berhasil | Space Laundry'
        ];
        return view('pesanan/v_sukses', $data);
    }

    // Form Ubah (UPDATE)
    public function ubah($id)
    {
        $data = [
            'title'      => 'Ubah Pesanan | Space Laundry',
            'layanan'    => $this->layananModel->findAll(),
            'pesanan'    => $this->pesananModel->getPesanan($id),
            'validation' => \Config\Services::validation()
        ];
        return view('pesanan/v_ubah', $data);
    }

    // Proses Update
    public function update($id)
    {
        // Kalkulasi ulang total harga
        $layanan_id = $this->request->getPost('layanan_id');
        $berat = $this->request->getPost('berat');
        $data_layanan = $this->layananModel->find($layanan_id);
        $total_harga = $data_layanan['harga'] * $berat;

        $this->pesananModel->update($id, [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'no_hp'          => $this->request->getPost('no_hp'), // Update nomor HP
            'layanan_id'     => $layanan_id,
            'berat'          => $berat,
            'total_harga'    => $total_harga,
            'status'         => $this->request->getPost('status')
        ]);

        session()->setFlashdata('pesan', 'Data pesanan berhasil diperbarui.');
        return redirect()->to(base_url('pesanan'));
    }

    // Hapus (DELETE)
    public function hapus($id)
    {
        $this->pesananModel->delete($id);
        session()->setFlashdata('pesan', 'Pesanan berhasil dibatalkan/dihapus.');
        return redirect()->to(base_url('pesanan'));
    }


    /* =========================================================================
       TEMPAT CODING FITUR CART (KERANJANG BELANJA) SESUAI SOAL UJIAN
       ========================================================================= */

    // Halaman untuk melihat isi keranjang belanja
    public function keranjang()
    {
        $data = [
            'title'      => 'Keranjang Belanja | Space Laundry',
            'cart_items' => $this->cart->contents(), // Mengambil isi cart
            'total'      => $this->cart->total()     // Menghitung total()
        ];
        return view('pesanan/v_keranjang', $data); // Diarahkan ke file baru v_keranjang
    }

    // 1. insert() : Menambah item ke keranjang belanja
    public function tambah_ke_cart($id)
    {
        $layanan = $this->layananModel->find($id);

        if ($layanan) {
            $item = [
                'id'           => $layanan['id'],
                'nama_layanan' => $layanan['nama_layanan'],
                'harga'        => $layanan['harga'],
                'qty'          => 1 // Default tambah 1 item
            ];

            $this->cart->insert($item);
            session()->setFlashdata('pesan', 'Layanan berhasil dimasukkan ke keranjang!');
        }

        return redirect()->to(base_url('pesanan/keranjang'));
    }

    // 2. update() : Mengubah quantity barang/layanan yang dipesan
    public function ubah_qty_cart()
    {
        $id = $this->request->getPost('id');
        $qty = $this->request->getPost('qty');

        $this->cart->update($id, $qty);

        session()->setFlashdata('pesan', 'Jumlah pesanan keranjang berhasil diperbarui.');
        return redirect()->to(base_url('pesanan/keranjang'));
    }

    // 4. remove() : Menghapus item dari cart
    public function hapus_item_cart($id)
    {
        $this->cart->remove($id);

        session()->setFlashdata('pesan', 'Item berhasil dihapus dari keranjang.');
        return redirect()->to(base_url('pesanan/keranjang'));
    }

    // 5. destroy() : Mengosongkan keranjang belanja
    public function bersihkan_cart()
    {
        $this->cart->destroy();

        session()->setFlashdata('pesan', 'Keranjang belanja Anda telah dikosongkan.');
        return redirect()->to(base_url('pesanan/keranjang'));
    }
}