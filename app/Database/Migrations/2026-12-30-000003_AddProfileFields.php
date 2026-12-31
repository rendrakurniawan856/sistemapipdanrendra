<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProfileFields extends Migration
{
    public function up()
    {
        $fields = $this->db->getFieldNames('users');

        $columns = [];

        if (! in_array('no_hp', $fields, true)) {
            $columns['no_hp'] = [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
            ];
        }

        if (! in_array('kelas', $fields, true)) {
            $columns['kelas'] = [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ];
        }

        if ($columns !== []) {
            $this->forge->addColumn('users', $columns);
        }
    }

    public function down()
    {
        $fields = $this->db->getFieldNames('users');

        if (in_array('kelas', $fields, true)) {
            $this->forge->dropColumn('users', 'kelas');
        }
    }
}
