<?php

namespace App\Controllers;

use App\Libraries\ProductModerationPolicy;
use App\Models\ProductModel;
use App\Models\UserModel;

class Toko extends BaseController
{
    public function index()
    {
        $produk = (new ProductModel())
            ->select('products.*')
            ->join('users', 'users.id = products.seller_id')
            ->where('users.seller_approved', 1)
            ->where('products.product_approved', ProductModel::APPROVAL_APPROVED)
            ->where('products.stock >', 0)
            ->orderBy('products.created_at', 'DESC')
            ->findAll();
        $produk = array_values(array_filter(
            $produk,
            static fn (array $product): bool => ! ProductModerationPolicy::isProhibited($product)
        ));

        return view('toko', ['produk' => $produk]);
    }

    public function adminIndex()
    {
        return view('admin/toko', [
            'adminName' => session()->get('nama_lengkap') ?: 'Admin',
            'activeMenu' => 'toko',
            'sellers' => (new UserModel())
                ->whereIn('role', ['penjual', 'seller'])
                ->orderBy('id', 'DESC')
                ->findAll(),
        ]);
    }

    public function adminProducts()
    {
        $pendingProducts = (new ProductModel())
            ->select('products.*, users.nama_lengkap AS seller_name')
            ->join('users', 'users.id = products.seller_id')
            ->where('products.product_approved', ProductModel::APPROVAL_PENDING)
            ->orderBy('products.created_at', 'DESC')
            ->findAll();
        foreach ($pendingProducts as &$product) {
            $product['is_prohibited'] = ProductModerationPolicy::isProhibited($product);
        }
        unset($product);

        return view('admin/products', [
            'adminName' => session()->get('nama_lengkap') ?: 'Admin',
            'activeMenu' => 'products',
            'pendingProducts' => $pendingProducts,
        ]);
    }

    public function approveProduct(int $productId)
    {
        $model = new ProductModel();
        $product = $model->find($productId);

        if (! $product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Barang dagangan tidak ditemukan.');
        }

        if ((int) $product['product_approved'] !== ProductModel::APPROVAL_PENDING) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Barang dagangan ini sudah diproses.');
        }

        if (ProductModerationPolicy::isProhibited($product)) {
            return redirect()->to('/admin/products')
                ->with('error', 'Produk terdeteksi sebagai minuman beralkohol dan tidak dapat disetujui. Silakan tolak produk ini.');
        }

        if ($model->update($productId, ['product_approved' => ProductModel::APPROVAL_APPROVED]) === false) {
            throw new \RuntimeException('Persetujuan barang dagangan gagal disimpan.');
        }

        return redirect()->to('/admin/products')->with('success', 'Barang dagangan berhasil disetujui.');
    }

    public function rejectProduct(int $productId)
    {
        $model = new ProductModel();
        $product = $model->find($productId);

        if (! $product || (int) $product['product_approved'] !== ProductModel::APPROVAL_PENDING) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Barang dagangan yang menunggu persetujuan tidak ditemukan.');
        }

        if ($model->update($productId, ['product_approved' => ProductModel::APPROVAL_REJECTED]) === false) {
            throw new \RuntimeException('Penolakan barang dagangan gagal disimpan.');
        }

        return redirect()->to('/admin/products')->with('success', 'Barang dagangan ditolak. Penjual dapat mengedit dan mengajukannya kembali.');
    }
}
