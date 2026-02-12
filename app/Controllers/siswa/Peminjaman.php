<?php

namespace App\Controllers\Siswa;

use App\Controllers\BaseController;
use App\Models\AlatModel;
use App\Models\PeminjamanModel;

class Peminjaman extends BaseController
{
    protected $alatModel;
    protected $pinjamModel;

    public function __construct()
    {
        $this->alatModel   = new AlatModel();
        $this->pinjamModel = new PeminjamanModel();
    }

    public function index()
    {
        $data['alat'] = $this->alatModel->where('stok >', 0)->findAll();
        return view('siswa/peminjaman/index', $data);
    }

public function store()
{
    $idSiswa = session()->get('id_siswa');
    $idAlat  = $this->request->getPost('id_alat');

    // ⛔ CEK JAM & HARI OPERASIONAL
    if (!$this->bolehPinjamSekarang()) {
        return redirect()->back()->with('error', 'Peminjaman hanya bisa Senin–Jumat pukul 06:30–15:00');
    }

    // Cek pengajuan/pinjaman aktif alat yang sama
    $cek = $this->pinjamModel
        ->where('id_siswa', $idSiswa)
        ->where('id_alat', $idAlat)
        ->whereIn('status', ['menunggu', 'dipinjam'])
        ->first();

    if ($cek) {
        return redirect()->back()->with('error', 'Kamu sudah mengajukan atau meminjam alat ini');
    }

    date_default_timezone_set('Asia/Jakarta');

    $this->pinjamModel->save([
        'id_siswa'    => $idSiswa,
        'id_alat'     => $idAlat,
        'jam_pinjam'  => date('H:i:s'),
        'jam_kembali' => $this->request->getPost('jam_kembali'),
        'keperluan'   => $this->request->getPost('keperluan'),
        'status'      => 'menunggu'
    ]);

    return redirect()->to('/siswa/riwayat')
        ->with('success', 'Pengajuan peminjaman berhasil dikirim, tunggu persetujuan admin');
}



public function riwayat()
{
    $idSiswa = session()->get('id_siswa');

    $data['riwayat'] = $this->pinjamModel
        ->select('peminjaman.*, alat.nama_alat')
        ->join('alat', 'alat.id_alat = peminjaman.id_alat')
        ->where('peminjaman.id_siswa', $idSiswa)
        ->orderBy('peminjaman.id_peminjaman', 'DESC')
        ->findAll();

    return view('siswa/peminjaman/riwayat', $data);
}

private function bolehPinjamSekarang()
{
    date_default_timezone_set('Asia/Jakarta');

    $hari = date('N'); // 1=Senin ... 7=Minggu
    $jam  = date('H:i');

    $mulai  = '06:30';
    $selesai = '15:00';

    // Jika Sabtu (6) atau Minggu (7)
    if ($hari >= 6) {
        return false;
    }

    // Jika di luar jam operasional
    if ($jam < $mulai || $jam > $selesai) {
        return false;
    }

    return true;
}


}
