<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';

    protected $allowedFields = [
        'seller_id',
        'name',
        'price',
        'stock',
        'category',
        'description',
        'image',
        'product_approved',
    ];

    protected $useTimestamps = true;
}
