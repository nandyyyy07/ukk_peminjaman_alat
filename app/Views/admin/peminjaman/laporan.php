<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Laporan Peminjaman Alat</h1>
                <p class="text-gray-600 mt-1">Rekap dan analisis data peminjaman alat laboratorium</p>
            </div>
            <div class="mt-4 md:mt-0">
                <div class="flex flex-wrap gap-2">
                    <a href="<?= base_url('peminjaman/exportPdf?awal='.urlencode($awal).'&akhir='.urlencode($akhir)) ?>"
                       class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        Export PDF
                    </a>
                    <a href="<?= base_url('peminjaman/exportExcel?awal='.urlencode($awal).'&akhir='.urlencode($akhir)) ?>"
                       class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Ringkasan -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="p-3 rounded-lg bg-blue-100">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Peminjaman</p>
                    <p class="text-xl font-bold text-gray-900"><?= esc(count($peminjaman)) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="p-3 rounded-lg bg-green-100">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Sudah Kembali</p>
                    <p class="text-xl font-bold text-gray-900">
                        <?= esc(array_reduce($peminjaman, function($carry, $item) {
                            return $carry + ($item['status'] === 'dikembalikan' ? 1 : 0);
                        }, 0)) ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="p-3 rounded-lg bg-yellow-100">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Sedang Dipinjam</p>
                    <p class="text-xl font-bold text-gray-900">
                        <?= esc(array_reduce($peminjaman, function($carry, $item) {
                            return $carry + ($item['status'] === 'dipinjam' ? 1 : 0);
                        }, 0)) ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="p-3 rounded-lg bg-red-100">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Ditolak</p>
                    <p class="text-xl font-bold text-gray-900">
                        <?= esc(array_reduce($peminjaman, function($carry, $item) {
                            return $carry + ($item['status'] === 'ditolak' ? 1 : 0);
                        }, 0)) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Tanggal -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Filter Periode</h3>
        <form method="get" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="awal" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Awal
                    </label>
                    <input type="date" 
                           id="awal" 
                           name="awal" 
                           value="<?= esc($awal) ?>" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                </div>
                
                <div>
                    <label for="akhir" class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Akhir
                    </label>
                    <input type="date" 
                           id="akhir" 
                           name="akhir" 
                           value="<?= esc($akhir) ?>" 
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                </div>
                
                <div class="flex items-end space-x-2">
                    <button type="submit"
                            class="inline-flex items-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                        </svg>
                        Filter Data
                    </button>
                    <a href="<?= base_url('admin/peminjaman/laporan') ?>"
                       class="inline-flex items-center px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabel Laporan -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <h3 class="text-lg font-medium text-gray-900">Data Peminjaman</h3>
                <p class="text-sm text-gray-600 mt-1 md:mt-0">
                    Periode: 
                    <span class="font-medium"><?= esc(date('d M Y', strtotime($awal))) ?></span> 
                    - 
                    <span class="font-medium"><?= esc(date('d M Y', strtotime($akhir))) ?></span>
                </p>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Siswa</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kelas/Jurusan</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alat</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($peminjaman)) : ?>
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    <p class="text-lg font-medium">Tidak ada data peminjaman</p>
                                    <p class="text-sm mt-1">Coba filter dengan periode yang berbeda</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php $no = 1; foreach ($peminjaman as $p) : ?>
                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                <?= esc($no++) ?>
                            </td>
                            
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10">
                                        <div class="h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
                                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900"><?= esc($p['nama']) ?></div>
                                        <div class="text-xs text-gray-500">NIS: <?= esc($p['nis'] ?? '-') ?></div>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900"><?= esc($p['kelas']) ?></div>
                                <div class="text-xs text-gray-500"><?= esc($p['jurusan']) ?></div>
                            </td>
                            
                            <td class="px-4 py-3">
                                <div class="text-sm font-medium text-gray-900"><?= esc($p['nama_alat']) ?></div>
                                <div class="text-xs text-gray-500">
                                    Tanggal: <?= esc(date('d M Y', strtotime($p['tanggal_pinjam']))) ?>
                                </div>
                            </td>
                            
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="space-y-1">
                                    <div class="text-sm text-gray-900">
                                        <span class="font-medium">Pinjam:</span> <?= esc($p['jam_pinjam']) ?>
                                    </div>
                                    <div class="text-sm text-gray-900">
                                        <span class="font-medium">Kembali:</span> 
                                        <?= $p['jam_kembali'] ? esc($p['jam_kembali']) : '<span class="text-gray-400">-</span>' ?>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="px-4 py-3 whitespace-nowrap">
                                <?php
                                $statusConfig = [
                                    'menunggu' => [
                                        'color' => 'bg-yellow-100 text-yellow-800',
                                        'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                                        'text' => 'Menunggu'
                                    ],
                                    'dipinjam' => [
                                        'color' => 'bg-blue-100 text-blue-800',
                                        'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                                        'text' => 'Dipinjam'
                                    ],
                                    'dikembalikan' => [
                                        'color' => 'bg-green-100 text-green-800',
                                        'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                                        'text' => 'Dikembalikan'
                                    ],
                                    'ditolak' => [
                                        'color' => 'bg-red-100 text-red-800',
                                        'icon' => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z',
                                        'text' => 'Ditolak'
                                    ]
                                ];
                                
                                $status = $statusConfig[$p['status']] ?? $statusConfig['menunggu'];
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $status['color'] ?>">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $status['icon'] ?>"></path>
                                    </svg>
                                    <?= $status['text'] ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        
        <!-- Footer dengan total data -->
        <?php if (!empty($peminjaman)) : ?>
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <p class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium"><?= esc(count($peminjaman)) ?></span> data peminjaman
                </p>
                <div class="mt-2 sm:mt-0">
                    <span class="text-sm text-gray-700">
                        Periode: 
                        <span class="font-medium"><?= esc(date('d M Y', strtotime($awal))) ?></span> 
                        - 
                        <span class="font-medium"><?= esc(date('d M Y', strtotime($akhir))) ?></span>
                    </span>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Date validation
        const awalInput = document.getElementById('awal');
        const akhirInput = document.getElementById('akhir');
        
        function validateDates() {
            if (awalInput.value && akhirInput.value) {
                const awalDate = new Date(awalInput.value);
                const akhirDate = new Date(akhirInput.value);
                
                if (awalDate > akhirDate) {
                    alert('Tanggal awal tidak boleh lebih besar dari tanggal akhir');
                    awalInput.value = '';
                    akhirInput.value = '';
                    return false;
                }
            }
            return true;
        }
        
        // Add validation on form submit
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            if (!validateDates()) {
                e.preventDefault();
            }
        });
        
        // Real-time validation
        awalInput.addEventListener('change', validateDates);
        akhirInput.addEventListener('change', validateDates);
        
        // Set max date to today
        const today = new Date().toISOString().split('T')[0];
        awalInput.max = today;
        akhirInput.max = today;
        
        // If akhir is empty, set it to today
        if (!akhirInput.value) {
            akhirInput.value = today;
        }
        
        // If awal is empty, set it to 30 days before akhir
        if (!awalInput.value && akhirInput.value) {
            const akhirDate = new Date(akhirInput.value);
            const awalDate = new Date(akhirDate);
            awalDate.setDate(akhirDate.getDate() - 30);
            awalInput.value = awalDate.toISOString().split('T')[0];
        }
    });
</script>

<?= $this->endSection() ?>