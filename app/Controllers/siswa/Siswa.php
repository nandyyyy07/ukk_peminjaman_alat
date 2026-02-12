<?php

namespace App\Controllers\siswa;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use App\Models\PeminjamanModel;

class Siswa extends BaseController
{
    protected $siswaModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
    }

    private function cekLogin()
    {
        if (!session()->has('id_siswa')) {
            return redirect()->to('/login');
        }
        return null;
    }

    // ================= PROFIL =================
// ================= PROFIL =================
public function index()
{
    if ($redirect = $this->cekLogin()) return $redirect;

    $idSiswa = session()->get('id_siswa');

    $data['siswa'] = $this->siswaModel->find($idSiswa);

    $peminjamanModel = new PeminjamanModel();

    // Total semua riwayat peminjaman siswa ini
    $data['totalDipinjam'] = $peminjamanModel
        ->where('id_siswa', $idSiswa)
        ->countAllResults();

    // Yang masih aktif (belum kembali)
    $data['aktifSaatIni'] = $peminjamanModel
        ->where('id_siswa', $idSiswa)
        ->groupStart()
            ->where('status', 'dipinjam')
            ->orWhere('jam_kembali', null)
        ->groupEnd()
        ->countAllResults();

    return view('siswa/index_profil', $data);
}


    // ================= HALAMAN EDIT =================
    public function profil()
    {
        if ($redirect = $this->cekLogin()) return $redirect;

        $data['siswa'] = $this->siswaModel->find(session()->get('id_siswa'));
        return view('siswa/update-profil', $data);
    }

    // ================= UPDATE PROFIL + FOTO =================
public function updateProfil()
{
    if (!session()->has('id_siswa')) {
        return redirect()->to('/login');
    }

    $model = new SiswaModel();
    $id = session()->get('id_siswa');

    $data = [
        
    ];

    $foto = $this->request->getFile('foto');

    if ($foto && $foto->getError() !== 4) { // 4 = no file uploaded

        if (!$foto->isValid()) {
            return redirect()->back()->with('error', $foto->getErrorString());
        }

        $ext = strtolower($foto->getExtension());
        if (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
            return redirect()->back()->with('error', 'Format foto harus JPG/JPEG/PNG');
        }

        if ($foto->getSize() > 2 * 1024 * 1024) {
            return redirect()->back()->with('error', 'Ukuran foto maksimal 2MB');
        }

        $namaFoto = $foto->getRandomName();

        // PATH PALING AMAN DI CI4
        $path = FCPATH . 'uploads/foto_siswa/';

        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        if (!$foto->move($path, $namaFoto)) {
            return redirect()->back()->with('error', 'Gagal memindahkan file ke folder upload');
        }

        // hapus foto lama biar tidak numpuk
        $siswaLama = $model->find($id);
        if (!empty($siswaLama['foto']) && file_exists($path . $siswaLama['foto'])) {
            unlink($path . $siswaLama['foto']);
        }

        $data['foto'] = $namaFoto;
    }

    $model->update($id, $data);

    return redirect()->to('/siswa/profil')->with('success', 'Profil berhasil diperbarui');
}

    // ================= GANTI PASSWORD =================
    public function gantiPassword()
    {
        if ($redirect = $this->cekLogin()) return $redirect;

        $id = session()->get('id_siswa');
        $passwordBaru = $this->request->getPost('password_baru');

        if (strlen($passwordBaru) < 6) {
            return redirect()->back()->with('error', 'Password minimal 6 karakter');
        }

        $this->siswaModel->update($id, [
            'password' => password_hash($passwordBaru, PASSWORD_DEFAULT)
        ]);

        return redirect()->to('/siswa/profil')->with('success', 'Password berhasil diganti');
    }
}
