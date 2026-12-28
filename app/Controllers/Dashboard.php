<?php
namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        return 'Halo, ' . esc(session()->get('nama_lengkap')) . '! <a href="' . site_url('logout') . '">Logout</a>';
    }
}
