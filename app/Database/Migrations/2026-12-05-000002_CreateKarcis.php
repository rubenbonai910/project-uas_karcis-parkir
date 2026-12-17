<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKarcis extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'kode_karcis' => ['type' => 'VARCHAR', 'constraint' => 30],
            'plat_nomor' => ['type' => 'VARCHAR', 'constraint' => 15],
            'jenis_kendaraan' => ['type' => 'VARCHAR', 'constraint' => 20],
            'waktu_masuk' => ['type' => 'DATETIME'],
            'waktu_keluar' => ['type' => 'DATETIME', 'null' => true],
            'biaya' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'status' => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'masuk'],
            'petugas_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode_karcis');
        $this->forge->addKey('plat_nomor');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('petugas_id', 'users', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('karcis');
    }

    public function down()
    {
        $this->forge->dropTable('karcis');
    }
}
