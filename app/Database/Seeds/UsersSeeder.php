<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run()
    {
        $table = $this->db->table('users');
        $email = 'admin@parkir.test';

        if (! $table->where('email', $email)->countAllResults()) {
            $table->insert([
                'nama' => 'Administrator',
                'email' => $email,
                'password' => password_hash('Parkir123!', PASSWORD_DEFAULT),
                'role' => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $staffEmail = 'petugas@parkir.test';
        if (! $table->where('email', $staffEmail)->countAllResults()) {
            $table->insert([
                'nama' => 'Petugas Demo',
                'email' => $staffEmail,
                'password' => password_hash('Petugas123!', PASSWORD_DEFAULT),
                'role' => 'user',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
