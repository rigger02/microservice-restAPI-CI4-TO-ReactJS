<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pasien extends Migration
{
    public function up()
{
    $this->forge->addField([
        'id' => ['type' => 'INT','auto_increment' => true],
        'nama' => ['type' => 'VARCHAR','constraint' => 50],
        'no_hp' => ['type' => 'VARCHAR','constraint' => 15],
        'poli_id' => ['type' => 'INT']
    ]);

    $this->forge->addPrimaryKey('id');
    $this->forge->addForeignKey('poli_id','poli','id','CASCADE','CASCADE');
    $this->forge->createTable('pasien');
}

    public function down()
    {
        $this->forge->dropTable('pasien');
    }
}
