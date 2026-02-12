<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AlatModel; // ⬅️ WAJIB

class DashboardSiswa extends BaseController
{
    public function index()
    {
        $alatModel = new AlatModel();

        $data['alat'] = $alatModel->findAll(); // ambil semua alat

        return view('siswa/dashboard', $data);
    }
}
