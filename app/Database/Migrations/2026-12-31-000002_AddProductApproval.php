<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProductApproval extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'product_approved' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'null'       => false,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'product_approved');
    }
}
