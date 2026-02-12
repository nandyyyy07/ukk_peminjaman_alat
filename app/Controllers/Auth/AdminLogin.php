<?php

namespace App\Controllers\Auth;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AdminLogin extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('auth/admin_login');
    }

public function process()
{
    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    $user = $this->userModel
        ->where('username', $username)
        ->where('role', 'admin')
        ->first();

    if (! $user) {
        return redirect()->back()->with('error', 'Username tidak ditemukan');
    }

    // PAKAI MD5 (sesuai data di DB)
    if (md5($password) !== $user['password']) {
        return redirect()->back()->with('error', 'Password salah');
    }

    session()->set([
        'isLoggedIn' => true,
        'id_user'   => $user['id_user'],
        'role'      => 'admin'
    ]);

    return redirect()->to('/admin/dashboard');
}


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login/admin');
    }
}
