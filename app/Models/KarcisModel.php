<?php

namespace App\Models;

use CodeIgniter\Model;

class KarcisModel extends Model
{
    protected $table = 'karcis';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'kode_karcis',
        'plat_nomor',
        'jenis_kendaraan',
        'waktu_masuk',
        'waktu_keluar',
        'biaya',
        'status',
        'petugas_id',
        'foto',
    ];
    protected $useTimestamps = true;
    protected $returnType = 'array';
}
