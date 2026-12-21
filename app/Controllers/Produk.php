<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Produk extends BaseController
{
    protected $helpers = ['url', 'form', 'lapak'];

    private const FOLDER = 'uploads/products';

    // ---------- READ ----------

    public function detail(int $id)
    {
        $product = (new ProductModel())->detail($id);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Iklan tidak ditemukan.');
        }

        return view('produk/detail', [
            'title'   => $product['title'],
            'product' => $product,
            'isOwner' => (int) session()->get('user_id') === (int) $product['user_id'],
        ]);
    }

    public function mine()
    {
        $products = (new ProductModel())
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.user_id', (int) session()->get('user_id'))
            ->orderBy('products.created_at', 'DESC')
            ->findAll();

        return view('produk/mine', ['title' => 'Iklan saya', 'products' => $products]);
    }

    // ---------- CREATE ----------

    public function create()
    {
        return view('produk/form', [
            'title'      => 'Post an Ad',
            'product'    => null,
            'categories' => (new CategoryModel())->orderBy('id')->findAll(),
        ]);
    }

    public function store()
    {
        $file  = $this->request->getFile('image');
        $rules = $this->rules(true);

        if (! $this->validate($rules, $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $namaFile = $file->getRandomName();
        $file->move(FCPATH . self::FOLDER, $namaFile);

        (new ProductModel())->insert($this->dataDariForm() + [
            'user_id' => (int) session()->get('user_id'),
            'image'   => $namaFile,
        ]);

        return redirect()->to('/iklan-saya')->with('success', 'Iklan berhasil dipublikasikan.');
    }

    // ---------- UPDATE ----------

    public function edit(int $id)
    {
        $product = $this->ambilMilikSendiri($id);

        return view('produk/form', [
            'title'      => 'Edit iklan',
            'product'    => $product,
            'categories' => (new CategoryModel())->orderBy('id')->findAll(),
        ]);
    }

    public function update(int $id)
    {
        $product = $this->ambilMilikSendiri($id);
        $file    = $this->request->getFile('image');
        $adFoto  = $file && $file->getError() !== UPLOAD_ERR_NO_FILE;

        if (! $this->validate($this->rules($adFoto), $this->messages())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->dataDariForm();

        if ($adFoto) {
            $namaFile = $file->getRandomName();
            $file->move(FCPATH . self::FOLDER, $namaFile);
            $this->hapusFoto($product['image']);
            $data['image'] = $namaFile;
        }

        (new ProductModel())->update($id, $data);

        return redirect()->to('/produk/' . $id)->with('success', 'Iklan berhasil diperbarui.');
    }

    // ---------- DELETE ----------

    public function delete(int $id)
    {
        $model   = new ProductModel();
        $product = $model->find($id);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Iklan tidak ditemukan.');
        }

        // otorisasi: pemilik iklan atau admin
        $pemilik = (int) $product['user_id'] === (int) session()->get('user_id');
        $admin   = session()->get('role') === 'admin';
        if (! $pemilik && ! $admin) {
            return redirect()->to('/')->with('error', 'Anda tidak berhak menghapus iklan ini.');
        }

        $this->hapusFoto($product['image']);
        $model->delete($id);

        return redirect()->to($pemilik ? '/iklan-saya' : '/')->with('success', 'Iklan berhasil dihapus.');
    }

    // ---------- helper privat ----------

    private function ambilMilikSendiri(int $id): array
    {
        $product = (new ProductModel())->find($id);
        if (! $product) {
            throw PageNotFoundException::forPageNotFound('Iklan tidak ditemukan.');
        }
        if ((int) $product['user_id'] !== (int) session()->get('user_id')) {
            throw PageNotFoundException::forPageNotFound('Iklan tidak ditemukan.');
        }

        return $product;
    }

    private function rules(bool $validasiFoto): array
    {
        $rules = [
            'title'          => 'required|min_length[3]|max_length[120]',
            'category_id'    => 'required|is_not_unique[categories.id]',
            'price'          => 'required|is_natural_no_zero|less_than[1000000000000]',
            'item_condition' => 'required|in_list[new,used]',
            'location'       => 'required|max_length[100]',
            'description'    => 'required|min_length[10]',
        ];
        if ($validasiFoto) {
            $rules['image'] = 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,2048]';
        }

        return $rules;
    }

    private function messages(): array
    {
        return [
            'title' => [
                'required'   => 'Nama produk wajib diisi.',
                'min_length' => 'Nama produk minimal 3 karakter.',
                'max_length' => 'Nama produk maksimal 120 karakter.',
            ],
            'category_id' => [
                'required'      => 'Pilih kategori.',
                'is_not_unique' => 'Kategori tidak valid.',
            ],
            'price' => [
                'required'           => 'Harga wajib diisi.',
                'is_natural_no_zero' => 'Harga harus berupa angka bulat lebih dari 0.',
                'less_than'          => 'Harga terlalu besar.',
            ],
            'item_condition' => [
                'required' => 'Pilih kondisi barang.',
                'in_list'  => 'Kondisi barang tidak valid.',
            ],
            'location' => [
                'required'   => 'Lokasi wajib diisi.',
                'max_length' => 'Lokasi maksimal 100 karakter.',
            ],
            'description' => [
                'required'   => 'Deskripsi wajib diisi.',
                'min_length' => 'Deskripsi minimal 10 karakter.',
            ],
            'image' => [
                'uploaded' => 'Foto produk wajib diunggah.',
                'is_image' => 'File harus berupa gambar.',
                'mime_in'  => 'Foto harus berformat JPG atau PNG.',
                'max_size' => 'Ukuran foto maksimal 2 MB.',
            ],
        ];
    }

    private function dataDariForm(): array
    {
        return [
            'title'          => trim($this->request->getPost('title')),
            'category_id'    => (int) $this->request->getPost('category_id'),
            'price'          => (int) $this->request->getPost('price'),
            'item_condition' => $this->request->getPost('item_condition'),
            'location'       => trim($this->request->getPost('location')),
            'description'    => trim($this->request->getPost('description')),
        ];
    }

    private function hapusFoto(?string $nama): void
    {
        if ($nama && is_file(FCPATH . self::FOLDER . '/' . $nama)) {
            @unlink(FCPATH . self::FOLDER . '/' . $nama);
        }
    }
}
