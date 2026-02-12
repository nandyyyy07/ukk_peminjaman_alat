<?php

namespace App\Models;
use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table      = 'siswa';
    protected $primaryKey = 'id_siswa';

    protected $allowedFields = [
    'nis', 'nama', 'kelas', 'jurusan', 'foto', 'password', 'status'


    ];
}
