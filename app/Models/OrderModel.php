<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table = 'orders';
    protected $allowedFields = [
        'buyer_id',
        'seller_id',
        'pickup_location',
        'class_location',
        'status',
        'total',
    ];
    protected $useTimestamps = true;
}
