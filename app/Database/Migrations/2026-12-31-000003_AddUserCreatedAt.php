<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserCreatedAt extends Migration
{
    public function up()
    {
        if (! in_array('created_at', $this->db->getFieldNames('users'), true)) {
            $this->forge->addColumn('users', [
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
        }
    }

    public function down()
    {
        if (in_array('created_at', $this->db->getFieldNames('users'), true)) {
            $this->forge->dropColumn('users', 'created_at');
        }
    }
}
