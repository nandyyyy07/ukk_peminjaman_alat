<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4">
                <h1 class="text-2xl font-bold text-gray-800">Import Data Siswa</h1>
                <p class="text-gray-600 mt-1">Impor data siswa dalam jumlah banyak menggunakan file Excel</p>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700 font-medium">Berhasil!</p>
                    <p class="text-sm text-green-700 mt-1"><?= esc(session()->getFlashdata('success')) ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg shadow-sm">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-red-700 font-medium">Error!</p>
                    <p class="text-sm text-red-700 mt-1"><?= esc(session()->getFlashdata('error')) ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Panduan Import -->
    <div class="bg-blue-50 border-l-4 border-blue-500 p-5 rounded-lg shadow-sm">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Panduan Import Data Siswa</h3>
                <p class="text-gray-700 mb-3">Ikuti langkah-langkah berikut untuk mengimpor data siswa dengan benar:</p>
                <ol class="space-y-2 mb-4">
                    <li class="flex items-start">
                        <span class="flex-shrink-0 h-6 w-6 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 text-sm font-medium mr-3">1</span>
                        <span class="text-gray-700">Download template Excel untuk memastikan format yang benar</span>
                    </li>
                    <li class="flex items-start">
                        <span class="flex-shrink-0 h-6 w-6 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 text-sm font-medium mr-3">2</span>
                        <span class="text-gray-700">Isi data siswa sesuai kolom pada template</span>
                    </li>
                    <li class="flex items-start">
                        <span class="flex-shrink-0 h-6 w-6 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 text-sm font-medium mr-3">3</span>
                        <span class="text-gray-700">Pastikan <strong class="font-semibold">NIS unik</strong> dan tidak duplikat</span>
                    </li>
                    <li class="flex items-start">
                        <span class="flex-shrink-0 h-6 w-6 flex items-center justify-center rounded-full bg-blue-100 text-blue-600 text-sm font-medium mr-3">4</span>
                        <span class="text-gray-700">Upload file Excel melalui form di bawah</span>
                    </li>
                </ol>
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <a href="/admin/siswa/download-template"
                       class="inline-flex items-center px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Download Template Excel
                    </a>
                    <a href="/admin/siswa"
                       class="inline-flex items-center px-4 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors duration-200">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Daftar Siswa
                    </a>
                </div>
            </div>
        </div>
    </div>

   
    <!-- Form Import -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="border-b border-gray-200 pb-4 mb-6">
            <h3 class="text-lg font-medium text-gray-900">Upload File Excel</h3>
            <p class="text-gray-600 mt-1">Pilih file Excel yang berisi data siswa untuk diimpor</p>
        </div>
        
        <form action="/admin/siswa/import" method="post" enctype="multipart/form-data" id="importForm">
            <div class="space-y-6">
                <!-- File Upload Area -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        File Excel
                        <span class="text-red-500">*</span>
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-blue-400 transition-colors duration-200" 
                         id="dropArea">
                        <div class="space-y-3 text-center" id="uploadArea">
                            <div class="flex justify-center">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                </svg>
                            </div>
                            <div>
                                <label for="excel_file" class="cursor-pointer">
                                    <span class="mt-2 block text-sm font-medium text-gray-900">Klik untuk upload atau drag & drop file Excel</span>
                                    <span class="mt-1 block text-xs text-gray-500">Format: .xls, .xlsx (Maksimal 5MB)</span>
                                </label>
                                <input type="file" 
                                       id="excel_file" 
                                       name="excel_file" 
                                       accept=".xls,.xlsx"
                                       required
                                       class="hidden">
                            </div>
                        </div>
                        
                        <!-- File Info -->
                        <div id="fileInfo" class="mt-4 hidden">
                            <div class="bg-gray-50 rounded-lg p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <svg class="w-8 h-8 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <div>
                                            <p id="fileName" class="text-sm font-medium text-gray-900"></p>
                                            <p id="fileSize" class="text-xs text-gray-500"></p>
                                        </div>
                                    </div>
                                    <button type="button" 
                                            onclick="removeFile()"
                                            class="text-red-600 hover:text-red-800">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <p class="mt-2 text-xs text-gray-500">Pastikan file Excel mengikuti format template yang telah disediakan</p>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-col sm:flex-row sm:justify-between gap-3 pt-4">
                    <div class="order-2 sm:order-1">
                        <a href="/admin/siswa" 
                           class="inline-flex items-center px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            Kembali ke Daftar Siswa
                        </a>
                    </div>
                    <div class="order-1 sm:order-2">
                        <button type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 bg-yellow-600 hover:bg-yellow-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            Proses Import Data
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('excel_file');
        const fileName = document.getElementById('fileName');
        const fileSize = document.getElementById('fileSize');
        const fileInfo = document.getElementById('fileInfo');
        const uploadArea = document.getElementById('uploadArea');
        const dropArea = document.getElementById('dropArea');
        const importForm = document.getElementById('importForm');
        
        // File input change handler
        fileInput.addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const file = e.target.files[0];
                handleFileSelection(file);
            }
        });
        
        // Handle file selection
        function handleFileSelection(file) {
            // Validate file type
            const validTypes = ['.xls', '.xlsx'];
            const fileExtension = '.' + file.name.split('.').pop().toLowerCase();
            
            if (!validTypes.includes(fileExtension)) {
                alert('Hanya file Excel (.xls, .xlsx) yang diperbolehkan');
                fileInput.value = '';
                return;
            }
            
            // Validate file size (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file terlalu besar. Maksimal 5MB');
                fileInput.value = '';
                return;
            }
            
            // Update file info
            fileName.textContent = file.name;
            fileSize.textContent = formatBytes(file.size);
            
            // Show file info and hide upload area
            fileInfo.classList.remove('hidden');
            uploadArea.classList.add('hidden');
            
            // Highlight drop area
            dropArea.classList.add('border-green-400', 'bg-green-50');
        }
        
        // Remove file
        window.removeFile = function() {
            fileInput.value = '';
            fileInfo.classList.add('hidden');
            uploadArea.classList.remove('hidden');
            dropArea.classList.remove('border-green-400', 'bg-green-50');
        }
        
        // Format bytes
        function formatBytes(bytes, decimals = 2) {
            if (bytes === 0) return '0 Bytes';
            
            const k = 1024;
            const dm = decimals < 0 ? 0 : decimals;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            
            return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
        }
        
        // Drag and drop functionality
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight() {
            dropArea.classList.add('border-blue-500', 'bg-blue-50');
        }
        
        function unhighlight() {
            dropArea.classList.remove('border-blue-500', 'bg-blue-50');
        }
        
        dropArea.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            
            if (files.length > 0) {
                fileInput.files = files;
                handleFileSelection(files[0]);
            }
        }
        
        // Form validation
        importForm.addEventListener('submit', function(e) {
            if (!fileInput.files || fileInput.files.length === 0) {
                e.preventDefault();
                alert('Silakan pilih file Excel terlebih dahulu');
                return;
            }
            
            const file = fileInput.files[0];
            const fileExtension = '.' + file.name.split('.').pop().toLowerCase();
            const validTypes = ['.xls', '.xlsx'];
            
            if (!validTypes.includes(fileExtension)) {
                e.preventDefault();
                alert('Hanya file Excel (.xls, .xlsx) yang diperbolehkan');
                return;
            }
            
            // Optional: Add confirmation dialog
            if (!confirm('Proses import data siswa? Pastikan data sudah sesuai dengan format.')) {
                e.preventDefault();
            }
        });
    });
</script>

<?= $this->endSection() ?>