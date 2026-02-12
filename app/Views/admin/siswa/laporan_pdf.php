<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .kop { text-align: center; }
        .kop img { width: 80px; position: absolute; left: 40px; top: 20px; }
        .kop h2, .kop h3, .kop p { margin: 2px; }
        hr { border: 1px solid black; margin-top: 70px; }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        th { background: #eee; }
    </style>
</head>
<body>

<div class="kop">
    <img src="<?= base_url('img/logo.png') ?>">
    <h2>SMK NEGERI 1 CONTOH</h2>
    <h3>LAPORAN DATA SISWA</h3>
    <p>Jl. Pendidikan No. 123, Kota Contoh, Indonesia</p>
</div>

<hr>

<p style="text-align:right;">Tanggal Cetak: <?= date('d-m-Y') ?></p>

<?php if ($kelasDipilih): ?>
<p><strong>Kelas:</strong> <?= esc($kelasDipilih) ?></p>
<?php endif; ?>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>NIS</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Jurusan</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($siswa as $s): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($s['nis']) ?></td>
            <td><?= esc($s['nama']) ?></td>
            <td><?= esc($s['kelas']) ?></td>
            <td><?= esc($s['jurusan']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<br><br><br>

<table width="100%" style="border:none;">
    <tr style="border:none;">
        <td style="border:none;"></td>
        <td style="border:none; text-align:center;">
            Mengetahui,<br>
            Kepala Sekolah<br><br><br><br>
            __________________________
        </td>
    </tr>
</table>

</body>
</html>
