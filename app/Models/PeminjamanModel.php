<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table      = 'peminjaman'; // ⬅️ WAJIB sesuai nama tabel
    protected $primaryKey = 'id_peminjaman';

    protected $allowedFields = [
        'id_siswa',
        'id_alat',
        'jam_pinjam',
        'jam_kembali',
        'keperluan',
        'status'
    ];
}

