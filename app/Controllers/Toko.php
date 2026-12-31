<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Toko extends BaseController
{
    public function index()
    {
        if (strtolower((string) session()->get('role')) === 'admin'
            && $this->request->getUri()->getPath() === 'admin/toko') {
            $produkMenunggu = (new ProductModel())
                ->select('products.*, users.nama_lengkap AS seller_name')
                ->join('users', 'users.id = products.seller_id')
                ->where('products.product_approved', 0)
                ->orderBy('products.created_at', 'DESC')
                ->findAll();

            return view('admin/toko', [
                'adminName' => session()->get('nama_lengkap') ?: 'Admin',
                'activeMenu' => 'toko',
                'pendingProducts' => $produkMenunggu,
            ]);
        }

        $produk = (new ProductModel())
            ->select('products.*')
            ->join('users', 'users.id = products.seller_id')
            ->where('users.seller_approved', 1)
            ->where('products.product_approved', 1)
            ->where('products.stock >', 0)
            ->orderBy('products.created_at', 'DESC')
            ->findAll();

        return view('toko', ['produk' => $produk]);
    }

    public function approveProduct(int $productId)
    {
        $model = new ProductModel();
        $product = $model->find($productId);

        if (! $product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Barang dagangan tidak ditemukan.');
        }

        if ((int) $product['product_approved'] !== 1
            && $model->update($productId, ['product_approved' => 1]) === false) {
            throw new \RuntimeException('Persetujuan barang dagangan gagal disimpan.');
        }

        return redirect()->to('/admin/toko')->with('success', 'Barang dagangan berhasil disetujui.');
    }
}
