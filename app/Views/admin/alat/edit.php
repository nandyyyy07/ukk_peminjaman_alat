<?= $this->extend('layout/admin') ?>
<?= $this->section('content') ?>

<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                </div>
            </div>
            <div class="ml-4">
                <h1 class="text-2xl font-bold text-gray-800">Edit Alat</h1>
                <p class="text-gray-600 mt-1">Perbarui informasi alat laboratorium</p>
            </div>
        </div>
    </div>

    <!-- Form Edit Alat -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <form action="/admin/alat/update/<?= esc($alat['id_alat']) ?>" method="post" enctype="multipart/form-data" class="space-y-6">
            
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
                               value="<?= esc($alat['nama_alat']) ?>"
                               required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                               placeholder="Masukkan nama alat">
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
                                   value="<?= esc($alat['stok']) ?>"
                                   required 
                                   min="0"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                                   placeholder="Jumlah stok tersedia">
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
                        <option value="Baik" <?= $alat['kondisi'] === 'Baik' ? 'selected' : '' ?>>Baik</option>
                        <option value="Rusak Ringan" <?= $alat['kondisi'] === 'Rusak Ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                        <option value="Rusak Berat" <?= $alat['kondisi'] === 'Rusak Berat' ? 'selected' : '' ?>>Rusak Berat</option>
                        <option value="Rusak" <?= $alat['kondisi'] === 'Rusak' ? 'selected' : '' ?>>Rusak</option>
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
                              placeholder="Tambahkan catatan atau spesifikasi alat..."><?= esc($alat['keterangan']) ?></textarea>
                    <p class="mt-1 text-xs text-gray-500">Opsional: deskripsi detail, spesifikasi, atau catatan penting</p>
                </div>
            </div>

            <!-- Foto Alat -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Foto Alat</h3>
                
                <div class="flex flex-col md:flex-row gap-6">
                    <!-- Foto Saat Ini -->
                    <div class="md:w-1/2">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Foto Saat Ini</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4">
                            <?php if (!empty($alat['foto']) && file_exists(FCPATH . 'uploads/alat/' . $alat['foto'])) : ?>
                                <div class="flex flex-col items-center">
                                    <div class="relative">
                                        <img src="<?= base_url('uploads/alat/' . esc($alat['foto'])) ?>"
                                             alt="<?= esc($alat['nama_alat']) ?>"
                                             class="h-48 w-48 object-cover rounded-lg shadow-sm">
                                        <div class="absolute top-2 right-2 bg-green-500 text-white text-xs px-2 py-1 rounded-full">
                                            Saat Ini
                                        </div>
                                    </div>
                                    <p class="mt-3 text-sm text-gray-600"><?= esc($alat['foto']) ?></p>
                                </div>
                            <?php else : ?>
                                <div class="flex flex-col items-center justify-center py-8">
                                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-500">Belum ada foto</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Upload Foto Baru -->
                    <div class="md:w-1/2">
                        <label for="foto" class="block text-sm font-medium text-gray-700 mb-3">
                            Upload Foto Baru
                        </label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-blue-400 transition-colors duration-200">
                            <div class="space-y-3">
                                <div class="flex justify-center">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                </div>
                                <div class="text-center">
                                    <label for="foto" class="cursor-pointer">
                                        <span class="mt-2 block text-sm font-medium text-gray-900">Klik untuk upload</span>
                                        <span class="mt-1 block text-xs text-gray-500">PNG, JPG, GIF up to 5MB</span>
                                    </label>
                                    <input type="file" 
                                           id="foto" 
                                           name="foto" 
                                           accept="image/*"
                                           class="hidden">
                                </div>
                            </div>
                            <div class="mt-4">
                                <p class="text-xs text-gray-500">
                                    <span class="font-medium">Kosongkan</span> jika tidak ingin mengganti foto.
                                    Jika diupload, foto lama akan diganti dengan yang baru.
                                </p>
                            </div>
                            
                            <!-- Preview Image -->
                            <div id="imagePreview" class="mt-4 hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Preview Foto Baru</label>
                                <div class="border rounded-lg p-2">
                                    <img id="previewImage" class="h-32 w-32 object-cover rounded-lg mx-auto">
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
                            class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update Alat
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fotoInput = document.getElementById('foto');
        const imagePreview = document.getElementById('imagePreview');
        const previewImage = document.getElementById('previewImage');

        fotoInput.addEventListener('change', function(e) {
            if (e.target.files.length > 0) {
                const file = e.target.files[0];
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                };
                
                reader.readAsDataURL(file);
            } else {
                imagePreview.classList.add('hidden');
            }
        });

        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const namaAlat = document.getElementById('nama_alat').value.trim();
            const stok = document.getElementById('stok').value;
            
            if (!namaAlat) {
                e.preventDefault();
                alert('Nama alat harus diisi');
                return;
            }
            
            if (stok < 0) {
                e.preventDefault();
                alert('Stok tidak boleh negatif');
                return;
            }
        });
    });
</script>

<?= $this->endSection() ?>