<?php
namespace App\Controllers;

use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $userCount = (new UserModel())
            ->where('role !=', 'admin')
            ->countAllResults();

        return view('admin/dashboard', [
            'adminName' => session()->get('nama_lengkap'),
            'userCount' => $userCount,
            'activeMenu' => 'dashboard',
        ]);
    }
}
