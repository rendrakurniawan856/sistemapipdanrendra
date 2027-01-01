<?php
namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class Dashboard extends BaseController
{
    private function buyerOrders(): array
    {
        $orders = (new OrderModel())
            ->where('buyer_id', session()->get('id'))
            ->orderBy('created_at', 'DESC')
            ->limit(3)
            ->findAll();
        foreach ($orders as &$order) {
            $order['items'] = (new OrderItemModel())->where('order_id', $order['id'])->findAll();
        }
        return $orders;
    }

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
                'pesanan' => $this->buyerOrders(),
            ]);
        }

        return service('response')->setStatusCode(403)->setBody('Akses ditolak.');
    }
}
