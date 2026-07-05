<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ProdukController extends BaseController
{
    public function index()
    {
        return view('v_produk');
    }
    public function generatePdf($id)
    {
        $model = new \App\Models\LayananModel(); 
        $produk = $model->find($id);

        if (!$produk) {
            return redirect()->back()->with('error', 'Data tidak ditemukan');
        }

        $data = [
            'title'  => 'Detail Layanan - ' . $produk['nama_layanan'],
            'produk' => $produk
        ];

        $html = view('v_pdf_produk', $data);

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream("Detail-Layanan-" . $id . ".pdf", ["Attachment" => true]);
    }
}
