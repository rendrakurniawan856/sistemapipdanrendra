<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSellerApproval extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'seller_approved' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'null'       => false,
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'seller_approved');
    }
}
