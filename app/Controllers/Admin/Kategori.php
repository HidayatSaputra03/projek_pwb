<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Kategori extends BaseController
{
    protected $helpers = ['url', 'form', 'text', 'lapak'];

    public function index(?int $editId = null)
    {
        $model = new CategoryModel();
        $edit  = null;
        if ($editId !== null) {
            $edit = $model->find($editId);
            if (! $edit) {
                throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
            }
        }

        return view('admin/kategori', [
            'title'      => 'Kelola kategori',
            'categories' => $model->orderBy('id')->findAll(),
            'edit'       => $edit,
        ]);
    }

    public function store()
    {
        if (! $this->validate(['name' => 'required|max_length[50]'], ['name' => ['required' => 'Nama kategori wajib diisi.', 'max_length' => 'Maksimal 50 karakter.']])) {
            return redirect()->back()->withInput()->with('error', $this->validator->getError('name'));
        }

        $nama = trim($this->request->getPost('name'));
        $slug = url_title($nama, '-', true);
        $model = new CategoryModel();
        if ($model->where('slug', $slug)->first()) {
            return redirect()->back()->withInput()->with('error', 'Kategori tersebut sudah ada.');
        }
        $model->insert(['name' => $nama, 'slug' => $slug]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori ditambahkan.');
    }

    public function update(int $id)
    {
        $model = new CategoryModel();
        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }
        if (! $this->validate(['name' => 'required|max_length[50]'], ['name' => ['required' => 'Nama kategori wajib diisi.', 'max_length' => 'Maksimal 50 karakter.']])) {
            return redirect()->back()->withInput()->with('error', $this->validator->getError('name'));
        }

        $nama = trim($this->request->getPost('name'));
        $slug = url_title($nama, '-', true);
        $dup  = $model->where('slug', $slug)->where('id !=', $id)->first();
        if ($dup) {
            return redirect()->back()->withInput()->with('error', 'Kategori tersebut sudah ada.');
        }
        $model->update($id, ['name' => $nama, 'slug' => $slug]);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new CategoryModel();
        if (! $model->find($id)) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }
        if ((new ProductModel())->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->to('/admin/kategori')->with('error', 'Kategori masih dipakai oleh iklan, tidak bisa dihapus.');
        }
        $model->delete($id);

        return redirect()->to('/admin/kategori')->with('success', 'Kategori dihapus.');
    }
}
