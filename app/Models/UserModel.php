<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    public const SELLER_PENDING  = 0;
    public const SELLER_APPROVED = 1;
    public const SELLER_REJECTED = 2;

    protected $table         = 'users';
    protected $allowedFields = ['username', 'password', 'nama_lengkap', 'role', 'email', 'no_hp', 'no_telepon', 'kelas', 'photo', 'seller_approved', 'created_at'];
}
