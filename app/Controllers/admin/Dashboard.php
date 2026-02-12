<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AlatModel;
use App\Models\PeminjamanModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $alatModel = new AlatModel();
        $pinjamModel = new PeminjamanModel();

        // Total semua alat
        $totalAlat = $alatModel->countAllResults();

        // Alat yang sedang dipinjam
        $alatDipinjam = $pinjamModel
            ->where('status', 'dipinjam')
            ->countAllResults();

       // Total semua alat
$totalAlat = $alatModel->countAllResults();

// Alat yang sedang dipinjam
$alatDipinjam = $pinjamModel
    ->where('status', 'dipinjam')
    ->countAllResults();

// Peminjaman hari ini (berdasarkan tanggal pengajuan)
$pinjamHariIni = $pinjamModel
    ->where('DATE(tanggal_pengajuan)', date('Y-m-d'))
    ->countAllResults();

// Terlambat kembali (sudah dipinjam tapi belum kembali lewat tanggal_kembali)
$terlambat = $pinjamModel
    ->where('status', 'dipinjam')
    ->where('tanggal_kembali <', date('Y-m-d'))
    ->countAllResults();

// 5 peminjaman terbaru
$peminjamanTerbaru = $pinjamModel
    ->select('peminjaman.*, alat.nama_alat, siswa.nama as nama_peminjam')
    ->join('alat', 'alat.id_alat = peminjaman.id_alat')
    ->join('siswa', 'siswa.id_siswa = peminjaman.id_siswa')
    ->orderBy('tanggal_pengajuan', 'DESC') // paling baru dulu
    ->limit(3) // cuma 3 data
    ->find();



        return view('admin/dashboard', [
            'totalAlat' => $totalAlat,
            'alatDipinjam' => $alatDipinjam,
            'pinjamHariIni' => $pinjamHariIni,
            'terlambat' => $terlambat,
            'peminjamanTerbaru' => $peminjamanTerbaru
        ]);
    }
}
