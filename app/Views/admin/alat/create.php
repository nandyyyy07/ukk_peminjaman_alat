<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="p-2 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4">
                <h1 class="text-2xl font-bold text-gray-800">Tambah Alat Baru</h1>
                <p class="text-gray-600 mt-1">Tambahkan alat baru ke inventaris laboratorium</p>
            </div>
        </div>
    </div>

    <!-- Form Tambah Alat -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <form action="/admin/alat/store" method="post" enctype="multipart/form-data" class="space-y-6">
            
            <!-- Informasi Alat -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Alat</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Alat -->
                    <div>
                        <label for="nama_alat" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Alat
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="nama_alat" 
                               name="nama_alat"
                               required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                               placeholder="Contoh: Mikroskop, Tabung Reaksi, Gelas Ukur"
                               maxlength="100">
                        <p class="mt-1 text-xs text-gray-500">Nama alat yang jelas dan deskriptif</p>
                    </div>

                    <!-- Stok Tersedia -->
                    <div>
                        <label for="stok" class="block text-sm font-medium text-gray-700 mb-2">
                            Stok Tersedia
                            <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="number" 
                                   id="stok" 
                                   name="stok"
                                   required 
                                   min="0"
                                   max="999"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                   placeholder="0"
                                   value="1">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 sm:text-sm">unit</span>
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Jumlah alat yang tersedia untuk dipinjam</p>
                    </div>
                </div>

                <!-- Kondisi -->
                <div class="mt-6">
                    <label for="kondisi" class="block text-sm font-medium text-gray-700 mb-2">
                        Kondisi Alat
                        <span class="text-red-500">*</span>
                    </label>
                    <select id="kondisi" 
                            name="kondisi"
                            required
                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                        <option value="" selected disabled>Pilih kondisi alat</option>
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Rusak Berat">Rusak Berat</option>
                        <option value="Rusak">Rusak</option>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Pilih kondisi alat saat ini</p>
                </div>

                <!-- Keterangan -->
                <div class="mt-6">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-2">
                        Keterangan Tambahan
                    </label>
                    <textarea id="keterangan" 
                              name="keterangan"
                              rows="3"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                              placeholder="Tambahkan catatan atau spesifikasi alat..."></textarea>
                    <p class="mt-1 text-xs text-gray-500">Opsional: deskripsi detail, spesifikasi, atau catatan penting</p>
                </div>
            </div>

            <!-- Foto Alat -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Foto Alat</h3>
                
                <div>
                    <label for="foto" class="block text-sm font-medium text-gray-700 mb-3">
                        Upload Foto Alat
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
                                <label for="foto" class="cursor-pointer">
                                    <span class="mt-2 block text-sm font-medium text-gray-900">Klik untuk upload atau drag & drop</span>
                                    <span class="mt-1 block text-xs text-gray-500">PNG, JPG, JPEG maksimal 2MB</span>
                                </label>
                                <input type="file" 
                                       id="foto" 
                                       name="foto" 
                                       accept="image/*"
                                       class="hidden"
                                       onchange="previewImage(event)">
                            </div>
                        </div>
                        
                        <!-- Preview Image -->
                        <div id="imagePreview" class="mt-4 hidden">
                            <div class="flex flex-col md:flex-row md:items-start gap-4">
                                <div class="md:w-1/3">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Preview Foto</label>
                                    <div class="border rounded-lg p-2 bg-gray-50">
                                        <img id="previewImage" class="h-40 w-full object-contain rounded-lg">
                                    </div>
                                </div>
                                <div class="md:w-2/3">
                                    <div class="space-y-2">
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Nama File</label>
                                            <p id="fileName" class="text-sm text-gray-600"></p>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Ukuran</label>
                                            <p id="fileSize" class="text-sm text-gray-600"></p>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Tipe</label>
                                            <p id="fileType" class="text-sm text-gray-600"></p>
                                        </div>
                                        <button type="button" 
                                                onclick="removeImage()"
                                                class="mt-2 inline-flex items-center px-3 py-1.5 border border-red-300 text-red-700 text-xs font-medium rounded-lg hover:bg-red-50 transition-colors duration-200">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                            Hapus Foto
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row sm:justify-between gap-3 pt-4">
                <div class="order-2 sm:order-1">
                    <a href="/admin/alat" 
                       class="inline-flex items-center px-5 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Daftar Alat
                    </a>
                </div>
                <div class="order-1 sm:order-2">
                    <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Simpan Alat Baru
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('previewImage');
        const fileName = document.getElementById('fileName');
        const fileSize = document.getElementById('fileSize');
        const fileType = document.getElementById('fileType');
        const imagePreview = document.getElementById('imagePreview');
        const uploadArea = document.getElementById('uploadArea');
        
        if (input.files && input.files[0]) {
            const file = input.files[0];
            
            // Validasi ukuran file (max 2MB)
            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file terlalu besar. Maksimal 2MB');
                input.value = '';
                return;
            }
            
            // Validasi tipe file
            if (!file.type.match('image.*')) {
                alert('Hanya file gambar yang diperbolehkan');
                input.value = '';
                return;
            }
            
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.src = e.target.result;
                
                // Update file info
                fileName.textContent = file.name;
                fileSize.textContent = formatBytes(file.size);
                fileType.textContent = file.type.split('/')[1].toUpperCase();
                
                // Tampilkan preview dan sembunyikan upload area
                imagePreview.classList.remove('hidden');
                uploadArea.classList.add('hidden');
            };
            
            reader.readAsDataURL(file);
        }
    }
    
    function removeImage() {
        const input = document.getElementById('foto');
        const imagePreview = document.getElementById('imagePreview');
        const uploadArea = document.getElementById('uploadArea');
        
        input.value = '';
        imagePreview.classList.add('hidden');
        uploadArea.classList.remove('hidden');
    }
    
    function formatBytes(bytes, decimals = 2) {
        if (bytes === 0) return '0 Bytes';
        
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        
        return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
    }
    
    // Drag and drop functionality
    document.addEventListener('DOMContentLoaded', function() {
        const dropArea = document.getElementById('dropArea');
        const fileInput = document.getElementById('foto');
        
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
                
                // Trigger change event
                const event = new Event('change', { bubbles: true });
                fileInput.dispatchEvent(event);
            }
        }
        
        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const namaAlat = document.getElementById('nama_alat').value.trim();
            const kondisi = document.getElementById('kondisi').value;
            const stok = document.getElementById('stok').value;
            
            if (!namaAlat) {
                e.preventDefault();
                alert('Nama alat harus diisi');
                document.getElementById('nama_alat').focus();
                return;
            }
            
            if (!kondisi) {
                e.preventDefault();
                alert('Kondisi alat harus dipilih');
                document.getElementById('kondisi').focus();
                return;
            }
            
            if (stok < 0) {
                e.preventDefault();
                alert('Stok tidak boleh negatif');
                document.getElementById('stok').focus();
                return;
            }
        });
    });
</script>

<?= $this->endSection() ?>