<?php

namespace App\Controllers\Admin;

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
        return view('admin/alat/index', $data);
    }

    public function create()
    {
        return view('admin/alat/create');
    }

    // ✅ SIMPAN DATA + FOTO
public function store()
{
    $foto = $this->request->getFile('foto');
    $namaFoto = null;

    if ($foto && $foto->isValid() && !$foto->hasMoved()) {

        // Pastikan folder tujuan ada
        $path = FCPATH . 'uploads/alat/';
        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        $namaFoto = $foto->getRandomName();
        $foto->move($path, $namaFoto);
    }

    $this->alatModel->insert([
        'nama_alat'  => $this->request->getPost('nama_alat'),
        'stok'       => $this->request->getPost('stok'),
        'kondisi'    => $this->request->getPost('kondisi'),
        'keterangan' => $this->request->getPost('keterangan'),
        'foto'       => $namaFoto,
    ]);

    return redirect()->to('/admin/alat')->with('success', 'Data alat berhasil ditambahkan');
}


    public function edit($id)
    {
        $data['alat'] = $this->alatModel->find($id);
        return view('admin/alat/edit', $data);
    }

    // ✅ UPDATE DATA + GANTI FOTO (OPSIONAL)
    public function update($id)
    {
        $alat = $this->alatModel->find($id);

        $foto     = $this->request->getFile('foto');
        $namaFoto = $alat['foto']; // default pakai foto lama

if ($foto && $foto->isValid() && !$foto->hasMoved()) {

    $path = FCPATH . 'uploads/alat/';
    if (!is_dir($path)) {
        mkdir($path, 0777, true);
    }

    // hapus foto lama
    if ($alat['foto'] && file_exists($path . $alat['foto'])) {
        unlink($path . $alat['foto']);
    }

    $namaFoto = $foto->getRandomName();
    $foto->move($path, $namaFoto);
}


        $this->alatModel->update($id, [
            'nama_alat'  => $this->request->getPost('nama_alat'),
            'stok'       => $this->request->getPost('stok'),
            'kondisi'    => $this->request->getPost('kondisi'),
            'keterangan' => $this->request->getPost('keterangan'),
            'foto'       => $namaFoto,
        ]);

        return redirect()->to('/admin/alat')->with('success', 'Data alat berhasil diupdate');
    }

    // ✅ HAPUS DATA + HAPUS FOTO
    public function delete($id)
    {
        $alat = $this->alatModel->find($id);

        if ($alat && $alat['foto'] && file_exists('uploads/alat/' . $alat['foto'])) {
            unlink('uploads/alat/' . $alat['foto']);
        }

        $this->alatModel->delete($id);

        return redirect()->to('/admin/alat')->with('success', 'Data alat berhasil dihapus');
    }
}
