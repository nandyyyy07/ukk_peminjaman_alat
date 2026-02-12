<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAlat extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_alat' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_alat' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'jumlah' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'kondisi' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
        ]);

        $this->forge->addKey('id_alat', true);
        $this->forge->createTable('alat');
    }

    public function down()
    {
        $this->forge->dropTable('alat');
    }
}
