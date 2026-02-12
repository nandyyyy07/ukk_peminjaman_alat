<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PeminjamanModel;
use App\Models\AlatModel;
use App\Models\LogAktivitasModel;
use Dompdf\Dompdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Peminjaman extends BaseController
{
    protected $pinjamModel;
    protected $alatModel;
    protected $logModel;


    public function __construct()
    {
        $this->pinjamModel = new PeminjamanModel();
        $this->alatModel   = new AlatModel();
        $this->logModel = new LogAktivitasModel();

    }

    // 📋 Daftar semua pengajuan siswa
public function index()
{
    $data['peminjaman'] = $this->pinjamModel
        ->select('
            peminjaman.*, 
            siswa.nama, 
            siswa.kelas, 
            siswa.jurusan, 
            alat.nama_alat
        ')
        ->join('siswa', 'siswa.id_siswa = peminjaman.id_siswa')
        ->join('alat', 'alat.id_alat = peminjaman.id_alat')
        ->orderBy("FIELD(peminjaman.status, 'menunggu','dipinjam','dikembalikan','ditolak')", '', false)
        ->orderBy('peminjaman.id_peminjaman', 'DESC')
        ->findAll();

    return view('admin/peminjaman/index', $data);
}


public function acc($id)
{
    $pinjam = $this->pinjamModel->find($id);

    if (!$pinjam || $pinjam['status'] !== 'menunggu') {
        return redirect()->back()->with('error', 'Pengajuan tidak valid');
    }

    // 🚫 CEK apakah siswa masih punya pinjaman aktif
    $masihPinjam = $this->pinjamModel
        ->where('id_siswa', $pinjam['id_siswa'])
        ->whereIn('status', ['menunggu', 'dipinjam'])
        ->where('id_peminjaman !=', $id) // kecuali yang sedang diproses ini
        ->first();

$this->logModel->save([
    'username'  => session('username'),
    'aktivitas' => 'Menyetujui peminjaman alat ID ' . $pinjam['id_alat'] . ' oleh siswa ID ' . $pinjam['id_siswa']
]);


    if ($masihPinjam) {
        return redirect()->back()->with('error', 'Siswa masih memiliki alat yang belum dikembalikan');
    }

    $alat = $this->alatModel->find($pinjam['id_alat']);

    if ($alat['stok'] <= 0) {
        return redirect()->back()->with('error', 'Stok alat habis');
    }

    // Kurangi stok alat
    $this->alatModel->update($alat['id_alat'], [
        'stok' => $alat['stok'] - 1
    ]);

    // Ubah status jadi dipinjam
    $this->pinjamModel->update($id, [
        'status' => 'dipinjam'
    ]);

    return redirect()->back()->with('success', 'Peminjaman disetujui');
}


    // ❌ Tolak pengajuan
    public function tolak($id)
    {
        $pinjam = $this->pinjamModel->find($id);

        if (!$pinjam || $pinjam['status'] !== 'menunggu') {
            return redirect()->back()->with('error', 'Pengajuan tidak valid');
        }

        $this->pinjamModel->update($id, [
            'status' => 'ditolak'
        ]);

$this->logModel->save([
    'username'  => session('username'),
    'aktivitas' => 'Menerima pengembalian alat ID ' . $pinjam['id_alat'] . ' dari siswa ID ' . $pinjam['id_siswa']
]);

        return redirect()->back()->with('success', 'Pengajuan ditolak');
    }

    // 🔄 Pengembalian alat
    public function kembali($id)
    {
        $pinjam = $this->pinjamModel->find($id);

        if (!$pinjam || $pinjam['status'] !== 'dipinjam') {
            return redirect()->back()->with('error', 'Data peminjaman tidak valid');
        }

        $alat = $this->alatModel->find($pinjam['id_alat']);

        // Tambah stok kembali
        $this->alatModel->update($alat['id_alat'], [
            'stok' => $alat['stok'] + 1
        ]);

        // Update status & jam kembali
        $this->pinjamModel->update($id, [
            'status'       => 'dikembalikan',
            'jam_kembali'  => date('H:i:s')
        ]);

        $this->logModel->save([
    'username'  => session('username'),
    'aktivitas' => 'Menerima pengembalian alat ID ' . $pinjam['id_alat'] . ' dari siswa ID ' . $pinjam['id_siswa']
]);


        return redirect()->back()->with('success', 'Alat telah dikembalikan');
    }
    // 📊 Laporan Peminjaman
public function laporan()
{
    $tanggalAwal  = $this->request->getGet('awal');
    $tanggalAkhir = $this->request->getGet('akhir');

    $builder = $this->pinjamModel
        ->select('
            peminjaman.*, 
            siswa.nama, 
            siswa.kelas, 
            siswa.jurusan, 
            alat.nama_alat
        ')
        ->join('siswa', 'siswa.id_siswa = peminjaman.id_siswa')
        ->join('alat', 'alat.id_alat = peminjaman.id_alat')
        ->orderBy('peminjaman.tanggal_pinjam', 'DESC');

    // Filter tanggal kalau dipilih
    if ($tanggalAwal && $tanggalAkhir) {
        $builder->where('DATE(peminjaman.tanggal_pinjam) >=', $tanggalAwal);
        $builder->where('DATE(peminjaman.tanggal_pinjam) <=', $tanggalAkhir);
    }

    $data['peminjaman'] = $builder->findAll();
    $data['awal']  = $tanggalAwal;
    $data['akhir'] = $tanggalAkhir;

    return view('admin/peminjaman/laporan', $data);
}


public function exportPdf()
{
    $awal  = $this->request->getGet('awal');
    $akhir = $this->request->getGet('akhir');

    $builder = $this->pinjamModel
        ->select('peminjaman.*, siswa.nama, siswa.kelas, siswa.jurusan, alat.nama_alat')
        ->join('siswa', 'siswa.id_siswa = peminjaman.id_siswa')
        ->join('alat', 'alat.id_alat = peminjaman.id_alat');

    if ($awal && $akhir) {
        $builder->where('DATE(peminjaman.tanggal_pinjam) >=', $awal);
        $builder->where('DATE(peminjaman.tanggal_pinjam) <=', $akhir);
    }

    $data['peminjaman'] = $builder->findAll();

    $html = view('admin/peminjaman/laporan_pdf', $data);

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream("laporan_peminjaman.pdf", ["Attachment" => false]);
}


public function exportExcel()
{
    $awal  = $this->request->getGet('awal');
    $akhir = $this->request->getGet('akhir');

    $builder = $this->pinjamModel
        ->select('peminjaman.*, siswa.nama, siswa.kelas, siswa.jurusan, alat.nama_alat')
        ->join('siswa', 'siswa.id_siswa = peminjaman.id_siswa')
        ->join('alat', 'alat.id_alat = peminjaman.id_alat');

    if ($awal && $akhir) {
        $builder->where('DATE(peminjaman.tanggal_pinjam) >=', $awal);
        $builder->where('DATE(peminjaman.tanggal_pinjam) <=', $akhir);
    }

    $data = $builder->findAll();

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Header kolom
    $sheet->setCellValue('A1', 'Nama Siswa');
    $sheet->setCellValue('B1', 'Kelas');
    $sheet->setCellValue('C1', 'Jurusan');
    $sheet->setCellValue('D1', 'Nama Alat');
    $sheet->setCellValue('E1', 'Tanggal Pinjam');
    $sheet->setCellValue('F1', 'Jam Pinjam');
    $sheet->setCellValue('G1', 'Jam Kembali');
    $sheet->setCellValue('H1', 'Status');

    $row = 2;
    foreach ($data as $p) {
        $sheet->setCellValue('A'.$row, $p['nama']);
        $sheet->setCellValue('B'.$row, $p['kelas']);
        $sheet->setCellValue('C'.$row, $p['jurusan']);
        $sheet->setCellValue('D'.$row, $p['nama_alat']);
        $sheet->setCellValue('E'.$row, $p['tanggal_pinjam']);
        $sheet->setCellValue('F'.$row, $p['jam_pinjam']);
        $sheet->setCellValue('G'.$row, $p['jam_kembali']);
        $sheet->setCellValue('H'.$row, ucfirst($p['status']));
        $row++;
    }

    $writer = new Xlsx($spreadsheet);
    $filename = 'laporan_peminjaman.xlsx';

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header("Content-Disposition: attachment;filename=\"$filename\"");
    header('Cache-Control: max-age=0');

    $writer->save('php://output');
    exit;
}

}
