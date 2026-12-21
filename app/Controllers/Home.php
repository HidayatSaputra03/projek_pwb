<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class Home extends BaseController
{
    protected $helpers = ['url', 'form', 'lapak'];

    public function index()
    {
        $q        = trim((string) $this->request->getGet('q'));
        $kategori = trim((string) $this->request->getGet('kategori'));
        $lokasi   = trim((string) $this->request->getGet('lokasi'));

        // simpan 4 pencarian terakhir di session (untuk dropdown riwayat pencarian)
        if ($q !== '' && ! $this->request->getGet('page')) {
            $recent = session()->get('recent_searches') ?? [];
            array_unshift($recent, $q);
            session()->set('recent_searches', array_slice(array_values(array_unique($recent)), 0, 4));
        }

        $productModel = new ProductModel();
        $products     = $productModel->listing($q, $kategori, $lokasi)->paginate(12);

        return view('home/index', [
            'title'      => 'Beranda',
            'products'   => $products,
            'pager'      => $productModel->pager,
            'categories' => (new CategoryModel())->orderBy('id')->findAll(),
            'locations'  => $productModel->daftarLokasi(),
            'q'          => $q,
            'kategori'   => $kategori,
            'lokasi'     => $lokasi,
        ]);
    }
}
