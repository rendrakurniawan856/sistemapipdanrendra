<?php
namespace App\Controllers;

use App\Models\ProductModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $role = strtolower((string) session()->get('role'));

        if ($role === 'admin') {
            return redirect()->to('/admin/dashboard');
        }

        if (in_array($role, ['penjual', 'seller'], true)) {
            return redirect()->to('/seller/dashboard');
        }

        if (in_array($role, ['pembeli', 'user'], true)) {
            return view('dashboard', [
                'produkTersedia' => (new ProductModel())->publishedForBuyers(4),
            ]);
        }

        return service('response')->setStatusCode(403)->setBody('Akses ditolak.');
    }
}
