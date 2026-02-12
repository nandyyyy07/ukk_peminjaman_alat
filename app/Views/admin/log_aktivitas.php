<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Log Aktivitas Admin</h1>
                <p class="text-gray-600 mt-1">Rekam jejak semua aktivitas yang dilakukan oleh administrator sistem</p>
            </div>
            <div class="mt-4 md:mt-0">
                <div class="flex flex-wrap gap-2">
                    <button onclick="clearLogs()"
                            class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Hapus Log
                    </button>
                    <button onclick="exportLogs()"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Export CSV
                    </button>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Aktivitas</p>
                    <p class="text-xl font-bold text-gray-900"><?= esc(count($logs)) ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="p-3 rounded-lg bg-green-100">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Admin Aktif</p>
                    <p class="text-xl font-bold text-gray-900">
                        <?php
                        $adminList = [];
                        foreach ($logs as $log) {
                            if (!in_array($log['username'], $adminList)) {
                                $adminList[] = $log['username'];
                            }
                        }
                        echo esc(count($adminList));
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="p-3 rounded-lg bg-purple-100">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Aktivitas Hari Ini</p>
                    <p class="text-xl font-bold text-gray-900">
                        <?php
                        $todayCount = 0;
                        $today = date('Y-m-d');
                        foreach ($logs as $log) {
                            if (date('Y-m-d', strtotime($log['waktu'])) === $today) {
                                $todayCount++;
                            }
                        }
                        echo esc($todayCount);
                        ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 rounded-lg shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="p-3 rounded-lg bg-yellow-100">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Aktivitas/Minggu</p>
                    <p class="text-xl font-bold text-gray-900">
                        <?php
                        $weekAgo = date('Y-m-d', strtotime('-7 days'));
                        $weekCount = 0;
                        foreach ($logs as $log) {
                            if (date('Y-m-d', strtotime($log['waktu'])) >= $weekAgo) {
                                $weekCount++;
                            }
                        }
                        echo esc($weekCount);
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Controls -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Filter Aktivitas</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="filterAdmin" class="block text-sm font-medium text-gray-700 mb-2">Filter Admin</label>
                <select id="filterAdmin" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                    <option value="">Semua Admin</option>
                    <?php foreach ($adminList as $admin): ?>
                        <option value="<?= esc($admin) ?>"><?= esc($admin) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div>
                <label for="filterDate" class="block text-sm font-medium text-gray-700 mb-2">Filter Tanggal</label>
                <select id="filterDate" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                    <option value="">Semua Waktu</option>
                    <option value="today">Hari Ini</option>
                    <option value="week">7 Hari Terakhir</option>
                    <option value="month">30 Hari Terakhir</option>
                </select>
            </div>
            
            <div>
                <label for="filterType" class="block text-sm font-medium text-gray-700 mb-2">Filter Tipe</label>
                <select id="filterType" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                    <option value="">Semua Tipe</option>
                    <option value="tambah">Tambah Data</option>
                    <option value="edit">Edit Data</option>
                    <option value="hapus">Hapus Data</option>
                    <option value="login">Login</option>
                    <option value="logout">Logout</option>
                </select>
            </div>
            
            <div class="flex items-end">
                <button onclick="applyFilters()"
                        class="w-full inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    Terapkan Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Tabel Log Aktivitas -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200" id="logTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Admin</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktivitas</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($logs)) : ?>
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p class="text-lg font-medium">Belum ada log aktivitas</p>
                                    <p class="text-sm mt-1">Aktivitas admin akan tercatat di sini</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>

                    <?php $no = 1; foreach ($logs as $log) : ?>
                        <?php
                        // Determine activity type and color
                        $activity = strtolower($log['aktivitas']);
                        $type = 'default';
                        $color = 'gray';
                        
                        if (strpos($activity, 'tambah') !== false || strpos($activity, 'create') !== false || strpos($activity, 'add') !== false) {
                            $type = 'tambah';
                            $color = 'green';
                        } elseif (strpos($activity, 'edit') !== false || strpos($activity, 'update') !== false || strpos($activity, 'ubah') !== false) {
                            $type = 'edit';
                            $color = 'blue';
                        } elseif (strpos($activity, 'hapus') !== false || strpos($activity, 'delete') !== false || strpos($activity, 'remove') !== false) {
                            $type = 'hapus';
                            $color = 'red';
                        } elseif (strpos($activity, 'login') !== false) {
                            $type = 'login';
                            $color = 'green';
                        } elseif (strpos($activity, 'logout') !== false) {
                            $type = 'logout';
                            $color = 'yellow';
                        } elseif (strpos($activity, 'acc') !== false || strpos($activity, 'setujui') !== false) {
                            $type = 'acc';
                            $color = 'green';
                        } elseif (strpos($activity, 'tolak') !== false || strpos($activity, 'reject') !== false) {
                            $type = 'tolak';
                            $color = 'red';
                        }
                        
                        $typeColors = [
                            'tambah' => 'bg-green-100 text-green-800',
                            'edit' => 'bg-blue-100 text-blue-800',
                            'hapus' => 'bg-red-100 text-red-800',
                            'login' => 'bg-green-100 text-green-800',
                            'logout' => 'bg-yellow-100 text-yellow-800',
                            'acc' => 'bg-green-100 text-green-800',
                            'tolak' => 'bg-red-100 text-red-800',
                            'default' => 'bg-gray-100 text-gray-800'
                        ];
                        
                        $typeIcons = [
                            'tambah' => 'M12 6v6m0 0v6m0-6h6m-6 0H6',
                            'edit' => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
                            'hapus' => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
                            'login' => 'M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1',
                            'logout' => 'M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1',
                            'acc' => 'M5 13l4 4L19 7',
                            'tolak' => 'M6 18L18 6M6 6l12 12',
                            'default' => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
                        ];
                        ?>
                        <tr class="log-row hover:bg-gray-50 transition-colors duration-150" 
                            data-admin="<?= esc($log['username']) ?>"
                            data-type="<?= $type ?>"
                            data-date="<?= date('Y-m-d', strtotime($log['waktu'])) ?>">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                <?= esc($no++) ?>
                            </td>
                            
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?= esc(date('d M Y', strtotime($log['waktu']))) ?>
                                </div>
                                <div class="text-xs text-gray-500">
                                    <?= esc(date('H:i:s', strtotime($log['waktu']))) ?>
                                </div>
                            </td>
                            
                            <td class="px-4 py-3 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8">
                                        <div class="h-8 w-8 rounded-full bg-blue-100 flex items-center justify-center">
                                            <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="ml-3">
                                        <div class="text-sm font-medium text-gray-900"><?= esc($log['username']) ?></div>
                                    </div>
                                </div>
                            </td>
                            
                            <td class="px-4 py-3">
                                <div class="text-sm text-gray-900"><?= esc($log['aktivitas']) ?></div>
                            </td>
                            
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $typeColors[$type] ?>">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="<?= $typeIcons[$type] ?>"></path>
                                    </svg>
                                    <?= ucfirst($type) ?>
                                </span>
                            </td>
                            
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">
                                <?= esc($log['ip_address'] ?? 'N/A') ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            <div class="flex items-center justify-between">
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-gray-700">
                            Menampilkan
                            <span class="font-medium"><?= $pager->getCurrentPage() ?></span>
                            dari
                            <span class="font-medium"><?= $pager->getPageCount() ?></span>
                            halaman
                        </p>
                    </div>
                    <div>
                        <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                            <?php if ($pager->hasPreviousPage()): ?>
                                <a href="<?= $pager->getPreviousPage() ?>" class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                    <span class="sr-only">Previous</span>
                                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $pager->getPageCount(); $i++): ?>
                                <a href="<?= $pager->getPageURI($i) ?>" class="<?= $i == $pager->getCurrentPage() ? 'z-10 bg-blue-50 border-blue-500 text-blue-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50' ?> relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                                    <?= $i ?>
                                </a>
                            <?php endfor; ?>
                            
                            <?php if ($pager->hasNextPage()): ?>
                                <a href="<?= $pager->getNextPage() ?>" class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                    <span class="sr-only">Next</span>
                                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </a>
                            <?php endif; ?>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize filters
        applyFilters();
        
        // Function to export logs as CSV
        window.exportLogs = function() {
            const rows = document.querySelectorAll('#logTable tbody tr.log-row:not(.hidden)');
            let csvContent = "data:text/csv;charset=utf-8,";
            csvContent += "No,Waktu,Admin,Aktivitas,Tipe,IP Address\n";
            
            rows.forEach((row, index) => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 6) {
                    const waktu = row.querySelector('.text-sm.font-medium.text-gray-900').textContent + ' ' + 
                                 row.querySelector('.text-xs.text-gray-500').textContent;
                    const admin = row.querySelector('.text-sm.font-medium.text-gray-900:nth-child(2)').textContent;
                    const aktivitas = cells[3].textContent;
                    const tipe = cells[4].querySelector('span').textContent;
                    const ip = cells[5].textContent;
                    
                    csvContent += `${index + 1},"${waktu}","${admin}","${aktivitas}","${tipe}","${ip}"\n`;
                }
            });
            
            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `log_aktivitas_${new Date().toISOString().split('T')[0]}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        };
        
        // Function to clear logs (with confirmation)
        window.clearLogs = function() {
            if (confirm('Apakah Anda yakin ingin menghapus semua log aktivitas? Tindakan ini tidak dapat dibatalkan.')) {
                fetch('/admin/log-aktivitas/clear', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ confirm: true })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Log aktivitas berhasil dihapus');
                        location.reload();
                    } else {
                        alert('Gagal menghapus log aktivitas');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menghapus log');
                });
            }
        };
        
        // Function to apply filters
        window.applyFilters = function() {
            const adminFilter = document.getElementById('filterAdmin').value.toLowerCase();
            const dateFilter = document.getElementById('filterDate').value;
            const typeFilter = document.getElementById('filterType').value;
            const today = new Date().toISOString().split('T')[0];
            
            document.querySelectorAll('#logTable tbody tr.log-row').forEach(row => {
                let showRow = true;
                
                // Filter by admin
                if (adminFilter && row.dataset.admin.toLowerCase() !== adminFilter) {
                    showRow = false;
                }
                
                // Filter by date
                if (dateFilter) {
                    const rowDate = row.dataset.date;
                    if (dateFilter === 'today' && rowDate !== today) {
                        showRow = false;
                    } else if (dateFilter === 'week') {
                        const weekAgo = new Date();
                        weekAgo.setDate(weekAgo.getDate() - 7);
                        const weekAgoStr = weekAgo.toISOString().split('T')[0];
                        if (rowDate < weekAgoStr) {
                            showRow = false;
                        }
                    } else if (dateFilter === 'month') {
                        const monthAgo = new Date();
                        monthAgo.setDate(monthAgo.getDate() - 30);
                        const monthAgoStr = monthAgo.toISOString().split('T')[0];
                        if (rowDate < monthAgoStr) {
                            showRow = false;
                        }
                    }
                }
                
                // Filter by type
                if (typeFilter && row.dataset.type !== typeFilter) {
                    showRow = false;
                }
                
                // Show/hide row
                if (showRow) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
            
            // Update visible row numbers
            updateRowNumbers();
        };
        
        // Function to update row numbers after filtering
        function updateRowNumbers() {
            let counter = 1;
            document.querySelectorAll('#logTable tbody tr.log-row:not(.hidden)').forEach(row => {
                const firstCell = row.querySelector('td:first-child');
                if (firstCell) {
                    firstCell.textContent = counter++;
                }
            });
        }
        
        // Auto-apply filters when select changes
        document.getElementById('filterAdmin').addEventListener('change', applyFilters);
        document.getElementById('filterDate').addEventListener('change', applyFilters);
        document.getElementById('filterType').addEventListener('change', applyFilters);
    });
</script>

<?= $this->endSection() ?>