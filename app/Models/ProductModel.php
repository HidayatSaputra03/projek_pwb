<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'user_id', 'category_id', 'title', 'price',
        'item_condition', 'location', 'description', 'image',
    ];
    protected $useTimestamps = true;

    /** Daftar iklan + nama kategori + nama penjual, dengan filter pencarian. */
    public function listing(string $q = '', string $kategori = '', string $lokasi = ''): static
    {
        $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug, users.name AS seller_name')
            ->join('categories', 'categories.id = products.category_id')
            ->join('users', 'users.id = products.user_id')
            ->orderBy('products.created_at', 'DESC')
            ->orderBy('products.id', 'DESC');

        if ($q !== '') {
            $this->groupStart()
                ->like('products.title', $q)
                ->orLike('products.description', $q)
                ->groupEnd();
        }
        if ($kategori !== '') {
            $this->where('categories.slug', $kategori);
        }
        if ($lokasi !== '') {
            $this->where('products.location', $lokasi);
        }

        return $this;
    }

    /** Satu iklan lengkap dengan data kategori dan penjual. */
    public function detail(int $id): ?array
    {
        return $this->select('products.*, categories.name AS category_name, users.name AS seller_name, users.phone AS seller_phone, users.created_at AS seller_since')
            ->join('categories', 'categories.id = products.category_id')
            ->join('users', 'users.id = products.user_id')
            ->where('products.id', $id)
            ->first();
    }

    /** Daftar lokasi unik untuk filter di homepage. */
    public function daftarLokasi(): array
    {
        $rows = $this->db->table('products')->select('location')->distinct()->orderBy('location')->get()->getResultArray();

        return array_column($rows, 'location');
    }
}
