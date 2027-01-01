<?php

namespace App\Controllers;

use App\Libraries\ProductModerationPolicy;
use App\Models\ProductModel;
use App\Models\UserModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;

class SellerDashboard extends BaseController
{
    public function pending()
    {
        $role = strtolower((string) session()->get('role'));
        if (! in_array($role, ['penjual', 'seller'], true)) {
            return redirect()->to('/dashboard');
        }

        $user = (new UserModel())->find(session()->get('id'));
        if (! $user) {
            session()->destroy();
            return redirect()->to('/login');
        }

        if ((int) ($user['seller_approved'] ?? 0) === 1) {
            session()->set('seller_approved', 1);
            return redirect()->to('/seller/dashboard');
        }

        return view('seller/pending_approval', [
            'sellerName' => $user['nama_lengkap'],
            'sellerApproved' => (int) ($user['seller_approved'] ?? 0),
        ]);
    }

    public function index()
    {
        $seller = $this->sellerPageData('dashboard');
        if ($seller instanceof \CodeIgniter\HTTP\RedirectResponse) return $seller;
        $seller['orders'] = (new OrderModel())->where('seller_id', session()->get('id'))->orderBy('created_at', 'DESC')->limit(5)->findAll();
        foreach ($seller['orders'] as &$order) {
            $buyer = (new UserModel())->find($order['buyer_id']);
            $order['buyer_name'] = $buyer['nama_lengkap'] ?? 'Pembeli';
        }
        return view('seller/dashboard', $seller);
    }

    public function orders()
    {
        $seller = $this->sellerPageData('orders');
        if ($seller instanceof \CodeIgniter\HTTP\RedirectResponse) return $seller;
        $seller['orders'] = (new OrderModel())->where('seller_id', session()->get('id'))->orderBy('created_at', 'DESC')->findAll();
        foreach ($seller['orders'] as &$order) {
            $buyer = (new UserModel())->find($order['buyer_id']);
            $order['buyer_name'] = $buyer['nama_lengkap'] ?? 'Pembeli';
            $order['items'] = (new OrderItemModel())->where('order_id', $order['id'])->findAll();
        }
        return view('seller/orders', $seller);
    }

    public function profile()
    {
        $seller = $this->sellerPageData('profile');
        if ($seller instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $seller;
        }

        return view('seller/profile', $seller);
    }

    public function updateProfile()
    {
        $seller = $this->sellerPageData('profile');
        if ($seller instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $seller;
        }

        $user = $seller['user'];
        $removePhoto = (string) $this->request->getPost('remove_photo') === '1';
        $photo = $this->request->getFile('photo');
        $hasNewPhoto = ! $removePhoto && $photo->getError() !== UPLOAD_ERR_NO_FILE;

        $rules = [
            'nama_lengkap' => 'required|max_length[100]',
            'email'        => 'permit_empty|valid_email|max_length[150]',
            'no_hp'        => 'permit_empty|max_length[30]',
        ];

        if ($hasNewPhoto) {
            $rules['photo'] = 'uploaded[photo]|is_image[photo]|mime_in[photo,image/jpg,image/jpeg,image/png,image/webp]|max_size[photo,2048]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId = session()->get('id');
        $email = trim((string) $this->request->getPost('email'));
        if ($email !== '' && (new UserModel())->where('email', $email)->where('id !=', $userId)->first()) {
            return redirect()->back()->withInput()->with('errors', ['Email sudah digunakan akun lain.']);
        }

        $data = [
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'email'        => $email !== '' ? $email : null,
            'no_hp'        => trim((string) $this->request->getPost('no_hp')) ?: null,
        ];

        if ($removePhoto) {
            $data['photo'] = null;
        } elseif ($hasNewPhoto) {
            $uploadDirectory = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'profiles';
            if (! is_dir($uploadDirectory) && ! mkdir($uploadDirectory, 0755, true) && ! is_dir($uploadDirectory)) {
                throw new \RuntimeException('Folder foto profil tidak dapat dibuat.');
            }

            $photoName = $photo->getRandomName();
            $photo->move($uploadDirectory, $photoName);
            $data['photo'] = 'uploads/profiles/' . $photoName;
        }

        $updated = (new UserModel())->update($userId, $data);
        if ($updated === false) {
            throw new \RuntimeException('Profil gagal disimpan ke database.');
        }

        if ($removePhoto || $hasNewPhoto) {
            $this->removeStoredProfilePhoto($user['photo'] ?? null);
        }

        session()->set('nama_lengkap', $data['nama_lengkap']);

        $message = $removePhoto ? 'Foto profil berhasil dihapus.' : 'Profil berhasil diperbarui.';

        return redirect()->to('/seller/profile')->with('success', $message);
    }

    public function updatePassword()
    {
        $seller = $this->sellerPageData('profile');
        if ($seller instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $seller;
        }

        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]|max_length[72]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $user = (new UserModel())->find(session()->get('id'));
        if (! $user || ! password_verify((string) $this->request->getPost('current_password'), $user['password'])) {
            return redirect()->back()->with('errors', ['Kata sandi lama tidak sesuai.']);
        }

        $updated = (new UserModel())->update(session()->get('id'), [
            'password' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);

        if ($updated === false) {
            throw new \RuntimeException('Kata sandi gagal diperbarui.');
        }

        return redirect()->to('/seller/profile')->with('success', 'Kata sandi berhasil diperbarui.');
    }

    public function products()
    {
        $seller = $this->sellerPageData('products');
        if ($seller instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $seller;
        }

        $seller['products'] = (new ProductModel())
            ->where('seller_id', session()->get('id'))
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('seller/products', $seller);
    }

    public function newProduct()
    {
        return $this->renderSellerPage('seller/product_form', 'products');
    }

    public function editProduct(int $productId)
    {
        $seller = $this->sellerPageData('products');
        if ($seller instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $seller;
        }

        $seller['product'] = $this->findSellerProduct($productId);

        return view('seller/product_form', $seller);
    }

    public function createProduct()
    {
        $seller = $this->sellerPageData('products');
        if ($seller instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $seller;
        }

        if (! $this->validate($this->productRules(true))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (ProductModerationPolicy::isProhibited($this->productData())) {
            return redirect()->back()->withInput()->with('errors', ['Produk minuman beralkohol tidak boleh dijual di kantin sekolah.']);
        }

        $image = $this->request->getFile('image');
        $imagePath = $this->saveProductImage($image);
        $inserted = (new ProductModel())->insert($this->productData() + [
            'seller_id'   => session()->get('id'),
            'image'       => $imagePath,
        ]);

        if ($inserted === false) {
            throw new \RuntimeException('Produk gagal disimpan ke database.');
        }

        return redirect()->to('/seller/products')->with('success', 'Produk berhasil ditambahkan dan menunggu persetujuan admin.');
    }

    public function updateProduct(int $productId)
    {
        $seller = $this->sellerPageData('products');
        if ($seller instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $seller;
        }

        $product = $this->findSellerProduct($productId);
        $image = $this->request->getFile('image');
        $hasNewImage = $image->getError() !== UPLOAD_ERR_NO_FILE;

        if (! $this->validate($this->productRules(false, $hasNewImage))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->productData();
        if (ProductModerationPolicy::isProhibited($data)) {
            return redirect()->back()->withInput()->with('errors', ['Produk minuman beralkohol tidak boleh dijual di kantin sekolah.']);
        }

        $data['product_approved'] = 0;
        $newImagePath = null;
        if ($hasNewImage) {
            $newImagePath = $this->saveProductImage($image);
            $data['image'] = $newImagePath;
        }

        $updated = (new ProductModel())->update($productId, $data);
        if ($updated === false) {
            throw new \RuntimeException('Produk gagal diperbarui.');
        }

        if ($newImagePath !== null) {
            $this->removeProductImage($product['image']);
        }

        return redirect()->to('/seller/products')->with('success', 'Produk berhasil diperbarui dan menunggu persetujuan admin.');
    }

    public function updateOrderStatus(int $orderId)
    {
        $seller = $this->sellerPageData('orders');
        if ($seller instanceof \CodeIgniter\HTTP\RedirectResponse) return $seller;

        $order = (new OrderModel())
            ->where('id', $orderId)
            ->where('seller_id', session()->get('id'))
            ->first();
        if (! $order) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Pesanan tidak ditemukan.');
        }

        $status = (string) $this->request->getPost('status');
        if (! in_array($status, ['diproses', 'siap diambil', 'selesai', 'dibatalkan'], true)) {
            return redirect()->back()->with('error', 'Status pesanan tidak valid.');
        }
        (new OrderModel())->update($orderId, ['status' => $status]);
        return redirect()->to('/seller/orders')->with('success', 'Status pesanan diperbarui.');
    }

    public function deleteProduct(int $productId)
    {
        $seller = $this->sellerPageData('products');
        if ($seller instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $seller;
        }

        $product = $this->findSellerProduct($productId);
        $deleted = db_connect()
            ->table('products')
            ->where('id', $productId)
            ->where('seller_id', session()->get('id'))
            ->delete();

        if (! $deleted) {
            throw new \RuntimeException('Produk gagal dihapus dari database.');
        }

        $this->removeProductImage($product['image']);

        return redirect()->to('/seller/products')->with('success', 'Produk berhasil dihapus.');
    }

    private function renderSellerPage(string $view, string $activeMenu)
    {
        $seller = $this->sellerPageData($activeMenu);
        if ($seller instanceof \CodeIgniter\HTTP\RedirectResponse) {
            return $seller;
        }

        return view($view, $seller);
    }

    private function findSellerProduct(int $productId): array
    {
        $product = (new ProductModel())
            ->where('seller_id', session()->get('id'))
            ->find($productId);

        if (! $product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Produk tidak ditemukan.');
        }

        return $product;
    }

    private function productRules(bool $imageRequired, bool $hasImage = false): array
    {
        $rules = [
            'name'        => 'required|max_length[120]',
            'price'       => 'required|decimal|greater_than[0]|less_than_equal_to[9999999999]',
            'stock'       => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[2147483647]',
            'category'    => 'required|in_list[Makanan,Minuman,Lainnya]',
            'description' => 'permit_empty|max_length[2000]',
        ];

        if ($imageRequired || $hasImage) {
            $rules['image'] = 'uploaded[image]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]|max_size[image,2048]';
        }

        return $rules;
    }

    private function productData(): array
    {
        return [
            'name'        => trim((string) $this->request->getPost('name')),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'category'    => $this->request->getPost('category'),
            'description' => trim((string) $this->request->getPost('description')),
        ];
    }

    private function saveProductImage(\CodeIgniter\HTTP\Files\UploadedFile $image): string
    {
        $uploadDirectory = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'products';

        if (! is_dir($uploadDirectory) && ! mkdir($uploadDirectory, 0755, true) && ! is_dir($uploadDirectory)) {
            throw new \RuntimeException('Folder upload produk tidak dapat dibuat.');
        }

        $imageName = $image->getRandomName();
        $image->move($uploadDirectory, $imageName);

        return 'uploads/products/' . $imageName;
    }

    private function removeProductImage(?string $relativePath): void
    {
        if ($relativePath === null || $relativePath === '') {
            return;
        }

        $prefix = 'uploads/products/';
        $fileName = substr($relativePath, strlen($prefix));
        if (strpos($relativePath, $prefix) !== 0 || $fileName === '' || basename($fileName) !== $fileName) {
            throw new \RuntimeException('Lokasi gambar produk tidak valid; file tidak dihapus.');
        }

        $filePath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'products' . DIRECTORY_SEPARATOR . $fileName;
        if (is_file($filePath) && ! unlink($filePath)) {
            throw new \RuntimeException('Gambar produk tidak dapat dihapus dari penyimpanan.');
        }
    }

    private function sellerPageData(string $activeMenu)
    {
        $role = strtolower((string) session()->get('role'));

        if (! in_array($role, ['penjual', 'seller'], true)) {
            if ($role === 'admin') {
                return redirect()->to('/admin/dashboard');
            }
            return redirect()->to('/dashboard');
        }

        $user = (new UserModel())->find(session()->get('id'));
        if (! $user) {
            session()->destroy();
            return redirect()->to('/login');
        }

        if ((int) ($user['seller_approved'] ?? 0) !== 1) {
            session()->set('seller_approved', 0);
            return redirect()->to('/seller/pending');
        }

        session()->set('seller_approved', 1);

        return [
            'sellerName'  => $user['nama_lengkap'] ?: 'Penjual',
            'sellerPhoto' => $user['photo'] ?? null,
            'activeMenu' => $activeMenu,
            'user'        => $user,
        ];
    }

    private function removeStoredProfilePhoto(?string $relativePath): void
    {
        if ($relativePath === null || $relativePath === '') {
            return;
        }

        $prefix = 'uploads/profiles/';
        $fileName = substr($relativePath, strlen($prefix));
        if (strpos($relativePath, $prefix) !== 0 || $fileName === '' || basename($fileName) !== $fileName) {
            throw new \RuntimeException('Lokasi foto profil tidak valid; file lama tidak dihapus.');
        }

        $filePath = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'profiles' . DIRECTORY_SEPARATOR . $fileName;
        if (is_file($filePath) && ! unlink($filePath)) {
            throw new \RuntimeException('Foto profil lama tidak dapat dihapus dari penyimpanan.');
        }
    }
}
