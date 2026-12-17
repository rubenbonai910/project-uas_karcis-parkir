<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFotoToKarcis extends Migration
{
    public function up()
    {
        $this->forge->addColumn('karcis', [
            'foto' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('karcis', 'foto');
    }
}
