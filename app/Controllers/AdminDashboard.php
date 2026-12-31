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
            'pendingSellers' => (new UserModel())
                ->whereIn('role', ['penjual', 'seller'])
                ->where('seller_approved', 0)
                ->orderBy('id', 'DESC')
                ->findAll(),
        ]);
    }

    public function approveSeller(int $sellerId)
    {
        $model = new UserModel();
        $seller = $model->find($sellerId);

        if (! $seller || ! in_array(strtolower((string) $seller['role']), ['penjual', 'seller'], true)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Permohonan penjual tidak ditemukan.');
        }

        if ((int) $seller['seller_approved'] !== 1 && $model->update($sellerId, ['seller_approved' => 1]) === false) {
            throw new \RuntimeException('Persetujuan penjual gagal disimpan.');
        }

        return redirect()->to('/admin/dashboard')->with('success', 'Akun penjual berhasil disetujui.');
    }
}
