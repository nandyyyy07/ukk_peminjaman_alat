<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LogAktivitasModel;

class LogAktivitas extends BaseController
{
    public function index()
    {
        $logModel = new LogAktivitasModel();

        $data['logs'] = $logModel
            ->orderBy('waktu', 'DESC')
            ->findAll();

        return view('admin/log_aktivitas', $data);
    }
}
