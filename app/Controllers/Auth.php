<?php
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return $this->redirectByRole();
        }
        return view('login');
    }

    public function loginProcess()
    {
        $user = (new UserModel())->where('username', (string) $this->request->getPost('username'))->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username atau password salah.');
        }

        session()->regenerate();
        session()->set(['id' => $user['id'], 'nama_lengkap' => $user['nama_lengkap'], 'role' => $user['role'], 'logged_in' => true]);

        return $this->redirectByRole();
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return $this->redirectByRole();
        }
        return view('register');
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

        (new UserModel())->insert([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'role'         => $this->request->getPost('role'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('login')->with('success', 'Registrasi berhasil, silakan login.');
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
            return redirect()->to('/dashboard');
        }

        if (in_array($role, ['penjual', 'seller'], true)) {
            return redirect()->to('/seller/dashboard');
        }

        return redirect()->to('/');
    }
}