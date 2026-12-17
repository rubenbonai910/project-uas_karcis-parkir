<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KarcisSeeder extends Seeder
{
    public function run()
    {
        $admin = $this->db->table('users')->where('email', 'admin@parkir.test')->get()->getRowArray();

        if (! $admin) {
            return;
        }

        $records = [
            ['PK-DEMO-0001', 'B 1234 ABC', 'motor', 'masuk'],
            ['PK-DEMO-0002', 'D 8821 EF', 'mobil', 'masuk'],
            ['PK-DEMO-0003', 'F 4412 GH', 'motor', 'keluar'],
            ['PK-DEMO-0004', 'B 7621 JK', 'mobil', 'keluar'],
            ['PK-DEMO-0005', 'A 1123 LM', 'motor', 'masuk'],
            ['PK-DEMO-0006', 'T 2024 NP', 'mobil', 'keluar'],
            ['PK-DEMO-0007', 'B 9191 QR', 'motor', 'masuk'],
        ];
        $table = $this->db->table('karcis');

        foreach ($records as $index => [$code, $plate, $type, $status]) {
            if ($table->where('kode_karcis', $code)->countAllResults()) {
                continue;
            }

            $entry = strtotime('-' . ($index + 1) . ' hours');
            $exit = $status === 'keluar' ? strtotime('-' . $index . ' hours') : null;
            $hours = $exit === null ? 0 : max(1, (int) ceil(($exit - $entry) / 3600));
            $table->insert([
                'kode_karcis' => $code,
                'plat_nomor' => $plate,
                'jenis_kendaraan' => $type,
                'waktu_masuk' => date('Y-m-d H:i:s', $entry),
                'waktu_keluar' => $exit === null ? null : date('Y-m-d H:i:s', $exit),
                'biaya' => $hours * ($type === 'motor' ? 2000 : 5000),
                'status' => $status,
                'petugas_id' => $admin['id'],
                'foto' => null,
                'created_at' => date('Y-m-d H:i:s', $entry),
                'updated_at' => date('Y-m-d H:i:s', $entry),
            ]);
        }
    }
}
