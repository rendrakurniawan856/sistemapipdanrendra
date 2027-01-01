<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use App\Models\ProductModel;

class Order extends BaseController
{
    public function cart()
    {
        return view('keranjang', ['cart' => $this->cartItems()]);
    }

    public function add()
    {
        $this->requireBuyer();
        $productId = (int) $this->request->getPost('product_id');
        $quantity = max(1, (int) $this->request->getPost('quantity'));
        $product = (new ProductModel())->find($productId);

        if (! $product || (int) $product['stock'] < 1) {
            return redirect()->back()->with('error', 'Produk tidak tersedia.');
        }

        $cart = session()->get('cart') ?? [];
        $cart[$productId] = min((int) $product['stock'], ((int) ($cart[$productId] ?? 0)) + $quantity);
        session()->set('cart', $cart);

        return redirect()->back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function updateCart()
    {
        $cart = session()->get('cart') ?? [];
        foreach ($this->request->getPost('quantity') ?? [] as $productId => $quantity) {
            $productId = (int) $productId;
            $product = (new ProductModel())->find($productId);
            if (! $product) {
                unset($cart[$productId]);
                continue;
            }
            $quantity = (int) $quantity;
            if ($quantity < 1) {
                unset($cart[$productId]);
            } else {
                $cart[$productId] = min($quantity, (int) $product['stock']);
            }
        }
        session()->set('cart', $cart);
        return redirect()->to('/keranjang')->with('success', 'Keranjang diperbarui.');
    }

    public function removeCart(int $productId)
    {
        $cart = session()->get('cart') ?? [];
        unset($cart[$productId]);
        session()->set('cart', $cart);
        return redirect()->to('/keranjang');
    }

    public function checkout()
    {
        $this->requireBuyer();
        $cart = $this->cartItems();
        if ($cart === []) {
            return redirect()->to('/toko')->with('error', 'Keranjang masih kosong.');
        }

        $pickup = (string) $this->request->getPost('pickup_location');
        if (! in_array($pickup, ['kantin', 'kelas'], true)) {
            return redirect()->back()->with('error', 'Pilih lokasi pengambilan.');
        }
        $classLocation = $pickup === 'kelas' ? trim((string) $this->request->getPost('class_location')) : null;
        if ($pickup === 'kelas' && $classLocation === '') {
            return redirect()->back()->with('error', 'Masukkan nama kelas untuk pengiriman.');
        }

        $grouped = [];
        foreach ($cart as $item) {
            $grouped[(int) $item['seller_id']][] = $item;
        }

        $db = db_connect();
        $db->transStart();
        $orderIds = [];
        foreach ($grouped as $sellerId => $items) {
            $total = array_sum(array_map(static fn ($item) => (float) $item['price'] * (int) $item['quantity'], $items));
            $orderId = (new OrderModel())->insert([
                'buyer_id' => session()->get('id'),
                'seller_id' => $sellerId,
                'pickup_location' => $pickup,
                'class_location' => $classLocation,
                'status' => 'diproses',
                'total' => $total,
            ]);
            if (! $orderId) {
                $db->transRollback();
                return redirect()->back()->with('error', 'Pesanan gagal dibuat.');
            }
            $orderIds[] = $orderId;

            foreach ($items as $item) {
                (new OrderItemModel())->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['id'],
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => (float) $item['price'] * (int) $item['quantity'],
                ]);
                (new ProductModel())->set('stock', 'stock - ' . (int) $item['quantity'], false)
                    ->where('id', $item['id'])->update();
            }
        }
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->with('error', 'Pesanan gagal disimpan.');
        }

        session()->remove('cart');
        return redirect()->to('/riwayat')->with('success', 'Pesanan berhasil dibuat. Nomor pesanan: ' . implode(', ', $orderIds));
    }

    public function history()
    {
        $this->requireBuyer();
        $orders = (new OrderModel())->where('buyer_id', session()->get('id'))->orderBy('created_at', 'DESC')->findAll();
        foreach ($orders as &$order) {
            $order['items'] = (new OrderItemModel())->where('order_id', $order['id'])->findAll();
        }
        return view('riwayat', ['orders' => $orders]);
    }

    public function cancel(int $orderId)
    {
        $this->requireBuyer();
        $order = (new OrderModel())->where('id', $orderId)->where('buyer_id', session()->get('id'))->first();
        if (! $order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }
        if (strtotime((string) $order['created_at']) < time() - 30) {
            return redirect()->to('/riwayat')->with('error', 'Batas pembatalan 30 detik sudah lewat.');
        }
        if ($order['status'] === 'dibatalkan') {
            return redirect()->to('/riwayat')->with('error', 'Pesanan sudah dibatalkan.');
        }

        $db = db_connect();
        $db->transStart();
        foreach ((new OrderItemModel())->where('order_id', $orderId)->findAll() as $item) {
            (new ProductModel())->set('stock', 'stock + ' . (int) $item['quantity'], false)
                ->where('id', $item['product_id'])->update();
        }
        (new OrderModel())->update($orderId, ['status' => 'dibatalkan']);
        $db->transComplete();

        return redirect()->to('/riwayat')->with('success', 'Pesanan berhasil dibatalkan.');
    }

    private function cartItems(): array
    {
        $items = [];
        foreach (session()->get('cart') ?? [] as $productId => $quantity) {
            $product = (new ProductModel())->find((int) $productId);
            if ($product && (int) $product['stock'] > 0) {
                $product['quantity'] = min((int) $quantity, (int) $product['stock']);
                $items[] = $product;
            }
        }
        return $items;
    }

    private function requireBuyer(): void
    {
        if (! session()->get('logged_in')) {
            throw new \RuntimeException('Silakan login terlebih dahulu.');
        }
        if (! in_array(strtolower((string) session()->get('role')), ['pembeli', 'user'], true)) {
            throw new \RuntimeException('Akses ini hanya untuk pembeli.');
        }
    }
}
