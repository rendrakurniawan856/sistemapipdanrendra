<?php

namespace App\Database\Seeds;

use CodeIgniter\CLI\CLI;
use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Cek apakah admin sudah tersedia
        $admin = $this->db->table('users')
            ->where('username', 'admin')
            ->countAllResults();

        if ($admin > 0) {
            CLI::write('Admin sudah tersedia!', 'yellow');
            return;
        }

        // Membuat akun admin
        $this->db->table('users')->insert([
            'username'     => 'admin',
            'nama_lengkap' => 'Administrator',
            'password'     => password_hash(
                'Admin12345',
                PASSWORD_DEFAULT
            ),
            'role'         => 'admin'
        ]);

        CLI::write('Admin berhasil dibuat!', 'green');
    }
}