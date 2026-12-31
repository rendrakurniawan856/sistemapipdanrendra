<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    public const APPROVAL_PENDING  = 0;
    public const APPROVAL_APPROVED = 1;
    public const APPROVAL_REJECTED = 2;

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
