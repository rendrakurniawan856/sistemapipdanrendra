<?php

namespace App\Controllers;

use App\Models\UserModel;

class AdminDashboard extends BaseController
{
    public function index()
    {
        $users = new UserModel();

        return view('admin/dashboard', [
            'adminName' => session()->get('nama_lengkap') ?: 'Admin',
            'activeMenu' => 'dashboard',
            'userCount' => $users->countAll(),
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
