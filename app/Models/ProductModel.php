<?php

namespace App\Models;

use App\Libraries\ProductModerationPolicy;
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

    public function publishedForBuyers(?int $limit = null): array
    {
        $builder = $this->select('products.*')
            ->join('users', 'users.id = products.seller_id')
            ->where('users.seller_approved', UserModel::SELLER_APPROVED)
            ->where('products.product_approved', self::APPROVAL_APPROVED)
            ->where('products.stock >', 0)
            ->orderBy('products.created_at', 'DESC');

        if ($limit !== null) {
            $builder->limit($limit);
        }

        $products = $builder->findAll();

        return array_values(array_filter(
            $products,
            static fn (array $product): bool => ! ProductModerationPolicy::isProhibited($product)
        ));
    }
}
