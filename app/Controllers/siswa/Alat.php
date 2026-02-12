<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\AlatModel;

class Alat extends BaseController
{
    protected $alatModel;

    public function __construct()
    {
        $this->alatModel = new AlatModel();
    }

    public function index()
    {
        $data['alat'] = $this->alatModel->findAll();
        return view('siswa/alat/index', $data);
    }

    public function detail($id)
    {
        $data['alat'] = $this->alatModel->find($id);
        return view('siswa/alat/detail', $data);
    }
}
