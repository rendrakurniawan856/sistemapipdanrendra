<?php

namespace App\Controllers;

class Toko extends BaseController
{
    public function index()
    {
        return view('admin/toko', [
            'adminName' => session()->get('nama_lengkap'),
            'activeMenu' => 'toko',
        ]);
    }
}
