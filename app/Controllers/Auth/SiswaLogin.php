<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\SiswaModel;

class SiswaLogin extends BaseController
{
    public function index()
    {
        return view('auth/siswa_login');
    }

    public function login()
    {
        $session = session();
        $model   = new SiswaModel();

        $nis      = $this->request->getPost('nis');
        $password = $this->request->getPost('password');

        $siswa = $model->where('nis', $nis)->first();

        if (!$siswa) {
            return redirect()->back()->with('error', 'NIS tidak ditemukan');
        }

        if (!password_verify($password, $siswa['password'])) {
            return redirect()->back()->with('error', 'Password salah');
        }

        $session->set([
            'logged_in' => true,
            'role'      => 'siswa',
            'id_siswa'  => $siswa['id_siswa'],
            'nama'      => $siswa['nama'],
            'nis'       => $siswa['nis'],
        ]);

        return redirect()->to('/dashboard-siswa');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}
