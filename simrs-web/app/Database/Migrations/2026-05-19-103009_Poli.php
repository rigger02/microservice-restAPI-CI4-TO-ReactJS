<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Poli extends Migration
{
    public function up()
    {
    $this->forge->addField([
        'id' => ['type' => 'INT','auto_increment' => true],
        'nama_poli' => ['type' => 'VARCHAR','constraint' => 50]
    ]);

    $this->forge->addPrimaryKey('id');
    $this->forge->createTable('poli');

    $data = [
        ['nama_poli' => 'poli umum'],
        ['nama_poli' => 'poli gigi']
    ];

    $this->db->table('poli')->insertBatch($data);
    }

    public function down()
    {
        $this->forge->dropTable('poli');
    }
}
