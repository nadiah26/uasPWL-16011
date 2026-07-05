<?php

namespace App\Libraries;

class Cart
{
    protected $session;

    public function __construct()
    {
        $this->session = \Config\Services::session();
    }

    /**
     * 1. insert() : Menambah item ke keranjang belanja
     */
    public function insert($item)
    {
        // Ambil isi cart yang sudah ada saat ini
        $cart = $this->session->get('cart') ?? [];
        
        $id = $item['id'];

        // Jika produk sudah ada di cart, cukup tambahkan quantity-nya
        if (isset($cart[$id])) {
            $cart[$id]['qty'] += $item['qty'];
        } else {
            // Jika belum ada, masukkan sebagai item baru
            $cart[$id] = [
                'id'            => $item['id'],
                'nama_layanan'  => $item['nama_layanan'],
                'harga'         => $item['harga'],
                'qty'           => $item['qty']
            ];
        }

        // Simpan kembali ke session
        $this->session->set('cart', $cart);
        return true;
    }

    /**
     * 2. update() : Mengubah quantity barang/layanan yang dipesan
     */
    public function update($id, $qty)
    {
        $cart = $this->session->get('cart') ?? [];

        if (isset($cart[$id])) {
            // Jika quantity diubah menjadi 0 atau minus, hapus item dari cart
            if ($qty <= 0) {
                unset($cart[$id]);
            } else {
                $cart[$id]['qty'] = $qty;
            }
            
            $this->session->set('cart', $cart);
            return true;
        }

        return false;
    }

    /**
     * 3. total() : Menghitung total belanjaan (harga x qty)
     */
    public function total()
    {
        $cart = $this->session->get('cart') ?? [];
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['harga'] * $item['qty'];
        }

        return $total;
    }

    /**
     * 4. remove() : Menghapus satu item tertentu dari cart
     */
    public function remove($id)
    {
        $cart = $this->session->get('cart') ?? [];

        if (isset($cart[$id])) {
            unset($cart[$id]);
            $this->session->set('cart', $cart);
            return true;
        }

        return false;
    }

    /**
     * 5. destroy() : Mengosongkan seluruh isi keranjang belanja
     */
    public function destroy()
    {
        $this->session->remove('cart');
        return true;
    }

    /**
     * Mengambil semua isi item di cart saat ini
     */
    public function contents()
    {
        return $this->session->get('cart') ?? [];
    }
}