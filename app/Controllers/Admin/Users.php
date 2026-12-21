<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Users extends BaseController
{
    protected $helpers = ['url', 'form', 'lapak'];

    public function index()
    {
        $users = (new UserModel())
            ->select('users.*, (SELECT COUNT(*) FROM products p WHERE p.user_id = users.id) AS total_iklan', false)
            ->orderBy('users.id', 'DESC')
            ->findAll();

        return view('admin/users', ['title' => 'Kelola pengguna', 'users' => $users]);
    }

    public function delete(int $id)
    {
        $model = new UserModel();
        $user  = $model->find($id);
        if (! $user) {
            throw PageNotFoundException::forPageNotFound('Pengguna tidak ditemukan.');
        }
        if ($id === (int) session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        // hapus foto-foto iklan milik user sebelum datanya ikut terhapus (ON DELETE CASCADE)
        foreach ((new ProductModel())->where('user_id', $id)->findAll() as $p) {
            if ($p['image'] && is_file(FCPATH . 'uploads/products/' . $p['image'])) {
                @unlink(FCPATH . 'uploads/products/' . $p['image']);
            }
        }
        $model->delete($id);

        return redirect()->to('/admin/users')->with('success', 'Pengguna dihapus.');
    }
}
