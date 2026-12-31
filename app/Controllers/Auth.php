<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (! session('logged_in')) {
            return view('login');
        }

        return $this->redirectByRole();
    }

    public function loginProcess()
    {
        $user = (new UserModel())->where('username', (string) $this->request->getPost('username'))->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        session()->regenerate();
        session()->set([
            'id'              => $user['id'],
            'nama_lengkap'    => $user['nama_lengkap'],
            'role'            => $user['role'],
            'seller_approved' => (int) ($user['seller_approved'] ?? 0),
            'logged_in'       => true,
        ]);

        return $this->redirectByRole();
    }

    public function register()
    {
        return session('logged_in') ? $this->redirectByRole() : view('register');
    }

    public function registerProcess()
    {
        $rules = [
            'nama_lengkap'     => 'required|max_length[100]',
            'username'         => 'required|alpha_numeric|min_length[4]|max_length[50]|is_unique[users.username]',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
            'role'             => 'required|in_list[pembeli,penjual]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'role'         => $this->request->getPost('role'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'created_at'   => \CodeIgniter\I18n\Time::now()->toDateTimeString(),
        ];
        if ($data['role'] === 'penjual') {
            $data['seller_approved'] = 0;
        }

        $id = (new UserModel())->insert($data);

        if (! $id) {
            return redirect()->back()->withInput()->with('error', 'Pendaftaran gagal, coba lagi.');
        }

        session()->regenerate();
        session()->set([
            'id'           => $id,
            'nama_lengkap' => $data['nama_lengkap'],
            'role'         => $data['role'],
            'seller_approved' => 0,
            'logged_in'    => true,
        ]);

        return $this->redirectByRole();
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('login');
    }

    private function redirectByRole()
    {
        $role = strtolower((string) session()->get('role'));

        if ($role === 'admin') {
            return redirect()->to('/admin/dashboard');
        }

        if (in_array($role, ['penjual', 'seller'], true)) {
            if ((int) session()->get('seller_approved') !== 1) {
                return redirect()->to('/seller/pending');
            }

            return redirect()->to('/seller/dashboard');
        }

        return redirect()->to('/dashboard');
    }
}