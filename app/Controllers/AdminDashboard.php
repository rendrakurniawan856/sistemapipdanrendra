<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\UserModel;

class AdminDashboard extends BaseController
{
    public function index()
    {
        $users = new UserModel();
        $sellers = (new UserModel())
            ->whereIn('role', ['penjual', 'seller']);

        return view('admin/dashboard', [
            'adminName' => session()->get('nama_lengkap') ?: 'Admin',
            'activeMenu' => 'dashboard',
            'userCount' => $users->countAll(),
            'sellerCount' => $sellers->countAllResults(),
            'productCount' => (new ProductModel())->countAll(),
        ]);
    }

    public function users()
    {
        return view('admin/users', [
            'adminName' => session()->get('nama_lengkap') ?: 'Admin',
            'activeMenu' => 'users',
            'users' => (new UserModel())
                ->select('id, username, nama_lengkap, role, seller_approved, created_at')
                ->orderBy('id', 'DESC')
                ->findAll(),
        ]);
    }

    public function reports()
    {
        $sellerRoles = ['penjual', 'seller'];
        $stock = (new ProductModel())->selectSum('stock', 'total_stock')->first();

        return view('admin/reports', [
            'adminName' => session()->get('nama_lengkap') ?: 'Admin',
            'activeMenu' => 'reports',
            'totalUsers' => (new UserModel())->countAll(),
            'buyers' => (new UserModel())->whereIn('role', ['pembeli', 'user'])->countAllResults(),
            'totalSellers' => (new UserModel())->whereIn('role', $sellerRoles)->countAllResults(),
            'activeSellers' => (new UserModel())->whereIn('role', $sellerRoles)->where('seller_approved', UserModel::SELLER_APPROVED)->countAllResults(),
            'pendingSellers' => (new UserModel())->whereIn('role', $sellerRoles)->where('seller_approved', UserModel::SELLER_PENDING)->countAllResults(),
            'rejectedSellers' => (new UserModel())->whereIn('role', $sellerRoles)->where('seller_approved', UserModel::SELLER_REJECTED)->countAllResults(),
            'totalProducts' => (new ProductModel())->countAll(),
            'approvedProducts' => (new ProductModel())->where('product_approved', ProductModel::APPROVAL_APPROVED)->countAllResults(),
            'pendingProducts' => (new ProductModel())->where('product_approved', ProductModel::APPROVAL_PENDING)->countAllResults(),
            'rejectedProducts' => (new ProductModel())->where('product_approved', ProductModel::APPROVAL_REJECTED)->countAllResults(),
            'totalStock' => (int) ($stock['total_stock'] ?? 0),
        ]);
    }

    public function approveSeller(int $sellerId)
    {
        $model = new UserModel();
        $seller = $model->find($sellerId);

        if (! $seller || ! in_array(strtolower((string) $seller['role']), ['penjual', 'seller'], true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Permohonan penjual tidak ditemukan.');
        }

        if ((int) $seller['seller_approved'] === UserModel::SELLER_APPROVED) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Toko ini sudah aktif.');
        }

        if ($model->update($sellerId, ['seller_approved' => UserModel::SELLER_APPROVED]) === false) {
            throw new \RuntimeException('Persetujuan penjual gagal disimpan.');
        }

        return redirect()->to('/admin/toko')->with('success', 'Akun penjual berhasil disetujui.');
    }

    public function rejectSeller(int $sellerId)
    {
        $model = new UserModel();
        $seller = $model->find($sellerId);

        if (! $seller
            || ! in_array(strtolower((string) $seller['role']), ['penjual', 'seller'], true)
            || (int) $seller['seller_approved'] === UserModel::SELLER_REJECTED) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Toko ini sudah nonaktif atau tidak ditemukan.');
        }

        if ($model->update($sellerId, ['seller_approved' => UserModel::SELLER_REJECTED]) === false) {
            throw new \RuntimeException('Penolakan penjual gagal disimpan.');
        }

        return redirect()->to('/admin/toko')->with('success', 'Permohonan akun penjual ditolak.');
    }
}
