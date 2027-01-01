<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Models\OrderModel;

class Profil extends BaseController
{
    public const KELAS = ['X RPL 1', 'X RPL 2', 'XI RPL 1', 'XI RPL 2', 'XII RPL 1', 'XII RPL 2'];

    public function index()
    {
        $user = (new UserModel())->find(session('id'));

        if (! $user) {
            session()->destroy();
            return redirect()->to('login');
        }

        if (strtolower((string) session('role')) === 'admin') {
            return view('admin/settings', [
                'user' => $user,
                'adminName' => session()->get('nama_lengkap') ?: 'Admin',
                'activeMenu' => 'settings',
            ]);
        }

        $totalOrders = (new OrderModel())->where('buyer_id', session('id'))->countAllResults();
        $doneOrders = (new OrderModel())->where('buyer_id', session('id'))->where('status', 'selesai')->countAllResults();
        $activeOrders = (new OrderModel())->where('buyer_id', session('id'))->whereIn('status', ['diproses', 'siap diambil'])->countAllResults();
        return view('profil', [
            'user' => $user,
            'daftarKelas' => self::KELAS,
            'totalOrders' => $totalOrders,
            'doneOrders' => $doneOrders,
            'activeOrders' => $activeOrders,
        ]);
    }

    public function update()
    {
        $rules = [
            'nama_lengkap' => 'required|max_length[100]',
            'email'        => 'permit_empty|valid_email|max_length[100]',
            'no_hp'        => 'permit_empty|regex_match[/^[0-9+]{8,15}$/]',
        ];
        if (strtolower((string) session('role')) !== 'admin') {
            $rules['kelas'] = 'permit_empty|in_list[' . implode(',', self::KELAS) . ']';
        }

        if (! $this->validate($rules)) {
            return redirect()->to('profil')->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $data = [];
        foreach (array_keys($rules) as $kolom) {
            $data[$kolom] = (string) $this->request->getPost($kolom);
        }

        (new UserModel())->update(session('id'), $data);
        session()->set('nama_lengkap', $data['nama_lengkap']);

        return redirect()->to('profil')->with('success', 'Profil berhasil disimpan.');
    }

    public function password()
    {
        $rules = [
            'password_lama'    => 'required',
            'password_baru'    => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password_baru]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('profil')->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model = new UserModel();
        $user  = $model->find(session('id'));

        if (! $user || ! password_verify((string) $this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->to('profil')->with('error', 'Password lama salah.');
        }

        $model->update($user['id'], ['password' => password_hash((string) $this->request->getPost('password_baru'), PASSWORD_DEFAULT)]);
        session()->regenerate();

        return redirect()->to('profil')->with('success', 'Password berhasil diubah.');
    }
}
