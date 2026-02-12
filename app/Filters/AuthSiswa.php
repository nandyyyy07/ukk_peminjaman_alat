<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthSiswa implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Belum login sama sekali
        if (! $session->get('logged_in')) {
            return redirect()->to('/login-siswa')
                             ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Sudah login tapi bukan siswa
        if ($session->get('role') !== 'siswa') {
            session()->destroy(); // paksa logout biar bersih
            return redirect()->to('/login-siswa')
                             ->with('error', 'Akses hanya untuk siswa.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu isi apa-apa
    }
}
