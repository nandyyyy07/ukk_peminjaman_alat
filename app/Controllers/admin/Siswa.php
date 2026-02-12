<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SiswaModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Dompdf\Dompdf;
use Dompdf\Options;


class Siswa extends BaseController
{
    protected $siswaModel;

    public function __construct()
    {
        $this->siswaModel = new SiswaModel();
    }

    public function index()
    {
        $data['siswa'] = $this->siswaModel->findAll();
        return view('admin/siswa/index', $data);
    }

    public function create()
    {
        return view('admin/siswa/create');
    }

    public function store()
    {
        $password = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);

        $this->siswaModel->insert([
            'nis'      => $this->request->getPost('nis'),
            'nama'     => $this->request->getPost('nama'),
            'kelas'    => $this->request->getPost('kelas'),
            'jurusan'  => $this->request->getPost('jurusan'),
            'password' => $password,
            
        ]);

        return redirect()->to('/admin/siswa')->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['siswa'] = $this->siswaModel->find($id);
        return view('admin/siswa/edit', $data);
    }

    public function update($id)
    {
        $dataUpdate = [
            'nis'     => $this->request->getPost('nis'),
            'nama'    => $this->request->getPost('nama'),
            'kelas'   => $this->request->getPost('kelas'),
            'jurusan' => $this->request->getPost('jurusan'),
        ];

        // Kalau admin isi password baru, update password
        if ($this->request->getPost('password')) {
            $dataUpdate['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        }

        $this->siswaModel->update($id, $dataUpdate);

        return redirect()->to('/admin/siswa')->with('success', 'Data siswa berhasil diupdate');
    }

    public function delete($id)
    {
        $this->siswaModel->delete($id);
        return redirect()->to('/admin/siswa')->with('success', 'Data siswa berhasil dihapus');
    }

 // Halaman import khusus
    public function importPage()
    {
        return view('admin/siswa/import');
    }

    // Export Excel (tanpa password)
    public function export()
    {
        $siswa = $this->siswaModel->findAll();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'NIS');
        $sheet->setCellValue('C1', 'Nama');
        $sheet->setCellValue('D1', 'Kelas');
        $sheet->setCellValue('E1', 'Jurusan');
        $sheet->getStyle('A1:E1')->getFont()->setBold(true);

        // Data
        $row = 2;
        $no = 1;
        foreach ($siswa as $s) {
            $sheet->setCellValue('A'.$row, $no++);
            $sheet->setCellValue('B'.$row, $s['nis']);
            $sheet->setCellValue('C'.$row, $s['nama']);
            $sheet->setCellValue('D'.$row, $s['kelas']);
            $sheet->setCellValue('E'.$row, $s['jurusan']);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Data_Siswa_' . date('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'. $filename .'"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    // Download template Excel (termasuk kolom password)
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'NIS');
        $sheet->setCellValue('C1', 'Nama');
        $sheet->setCellValue('D1', 'Kelas');
        $sheet->setCellValue('E1', 'Jurusan');
        $sheet->setCellValue('F1', 'Password (opsional)');
        $sheet->getStyle('A1:F1')->getFont()->setBold(true);

        // Contoh 3 siswa
        $sample = [
            ['12345', 'Ahmad', '10A', 'IPA', ''],
            ['12346', 'Budi', '10B', 'IPS', 'secret123'],
            ['12347', 'Citra', '10C', 'Bahasa', '']
        ];

        $row = 2;
        $no = 1;
        foreach ($sample as $s) {
            $sheet->setCellValue('A'.$row, $no++);
            $sheet->setCellValue('B'.$row, $s[0]);
            $sheet->setCellValue('C'.$row, $s[1]);
            $sheet->setCellValue('D'.$row, $s[2]);
            $sheet->setCellValue('E'.$row, $s[3]);
            $sheet->setCellValue('F'.$row, $s[4]);
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $filename = 'Template_Import_Siswa.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="'. $filename .'"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    // Import Excel ke database dengan hash password
    public function import()
    {
        $file = $this->request->getFile('excel_file');

        if (!$file->isValid()) {
            return redirect()->back()->with('error', 'File tidak valid.');
        }

        $ext = $file->getClientExtension();
        if (!in_array($ext, ['xls', 'xlsx'])) {
            return redirect()->back()->with('error', 'File harus berformat Excel (.xls/.xlsx).');
        }

        $spreadsheet = IOFactory::load($file->getTempName());
        $sheetData = $spreadsheet->getActiveSheet()->toArray();

        $existingNIS = array_column($this->siswaModel->select('nis')->findAll(), 'nis');
        $data = [];

        foreach ($sheetData as $key => $row) {
            if ($key == 0) continue; // skip header
            $nis = $row[1];

            if (in_array($nis, $existingNIS)) continue; // skip duplikat

            $password = !empty($row[5]) ? $row[5] : '123456'; // default password
            $data[] = [
                'nis' => $nis,
                'nama' => $row[2],
                'kelas' => $row[3],
                'jurusan' => $row[4],
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ];
        }

        if (!empty($data)) {
            $this->siswaModel->insertBatch($data);
            return redirect()->back()->with('success', 'Data berhasil diimport. Duplikat diabaikan.');
        }

        return redirect()->back()->with('error', 'Tidak ada data baru untuk diimport.');
    }
    
public function laporan()
{
    $kelas = $this->request->getGet('kelas');

    if ($kelas) {
        $siswa = $this->siswaModel->where('kelas', $kelas)->findAll();
    } else {
        $siswa = $this->siswaModel->findAll();
    }

    // Ambil daftar kelas unik untuk dropdown filter
    $daftarKelas = $this->siswaModel->select('kelas')->distinct()->orderBy('kelas', 'ASC')->findAll();

    return view('admin/siswa/laporan', [
        'siswa' => $siswa,
        'daftarKelas' => $daftarKelas,
        'kelasDipilih' => $kelas
    ]);
}
public function laporanPdf()
{
    $kelas = $this->request->getGet('kelas');

    if ($kelas) {
        $siswa = $this->siswaModel->where('kelas', $kelas)->findAll();
    } else {
        $siswa = $this->siswaModel->findAll();
    }

    $data = [
        'siswa' => $siswa,
        'kelasDipilih' => $kelas
    ];

    $html = view('admin/siswa/laporan_pdf', $data);

    $options = new Options();
    $options->set('isRemoteEnabled', true); // supaya logo bisa tampil

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $filename = 'Laporan-Data-Siswa-' . date('Y-m-d') . '.pdf';
    $dompdf->stream($filename, ["Attachment" => true]); // langsung download

}

}
