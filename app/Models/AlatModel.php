<?php

namespace App\Models;

use CodeIgniter\Model;

class AlatModel extends Model
{
    protected $table = 'alat';
    protected $primaryKey = 'id_alat';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'nama_alat',
        'stok',        // ⬅️ ini yang dipakai sistem peminjaman
        'kondisi',
        'keterangan',
        'foto'
    ];
}
