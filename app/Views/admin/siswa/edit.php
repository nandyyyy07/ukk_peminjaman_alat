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
                <h1 class="text-2xl font-bold text-gray-800">Edit Data Siswa</h1>
                <p class="text-gray-600 mt-1">Perbarui informasi data siswa</p>
            </div>
        </div>
    </div>

    <!-- Form Edit Siswa -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <form action="/admin/siswa/update/<?= esc($siswa['id_siswa']) ?>" method="post" class="space-y-6" id="editSiswaForm">
            
            <!-- Informasi Siswa -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Siswa</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- NIS -->
                    <div>
                        <label for="nis" class="block text-sm font-medium text-gray-700 mb-2">
                            NIS (Nomor Induk Siswa)
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="nis" 
                               name="nis"
                               value="<?= esc($siswa['nis']) ?>"
                               required
                               pattern="[0-9]+"
                               title="Hanya angka yang diperbolehkan"
                               maxlength="20"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                        <p class="mt-1 text-xs text-gray-500">Nomor induk siswa (hanya angka)</p>
                        <div id="nisError" class="mt-1 text-xs text-red-600 hidden"></div>
                    </div>

                    <!-- Nama Siswa -->
                    <div>
                        <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap Siswa
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="nama" 
                               name="nama"
                               value="<?= esc($siswa['nama']) ?>"
                               required
                               minlength="3"
                               maxlength="100"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                        <p class="mt-1 text-xs text-gray-500">Nama lengkap sesuai data sekolah</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                    <!-- Kelas -->
                    <div>
                        <label for="kelas" class="block text-sm font-medium text-gray-700 mb-2">
                            Kelas
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="kelas" 
                               name="kelas"
                               value="<?= esc($siswa['kelas']) ?>"
                               required
                               maxlength="10"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200"
                               placeholder="Contoh: X, XI, XII">
                        <p class="mt-1 text-xs text-gray-500">Tingkat kelas siswa (X, XI, XII)</p>
                    </div>

                    <!-- Jurusan -->
                    <div>
                        <label for="jurusan" class="block text-sm font-medium text-gray-700 mb-2">
                            Jurusan
                            <span class="text-red-500">*</span>
                        </label>
                        <select id="jurusan" 
                                name="jurusan"
                                required
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200">
                            <option value="" disabled>Pilih jurusan</option>
                            <option value="IPA" <?= $siswa['jurusan'] === 'IPA' ? 'selected' : '' ?>>IPA</option>
                            <option value="IPS" <?= $siswa['jurusan'] === 'IPS' ? 'selected' : '' ?>>IPS</option>
                            <option value="Bahasa" <?= $siswa['jurusan'] === 'Bahasa' ? 'selected' : '' ?>>Bahasa</option>
                            <option value="TKJ" <?= $siswa['jurusan'] === 'TKJ' ? 'selected' : '' ?>>TKJ</option>
                            <option value="RPL" <?= $siswa['jurusan'] === 'RPL' ? 'selected' : '' ?>>RPL</option>
                            <option value="MM" <?= $siswa['jurusan'] === 'MM' ? 'selected' : '' ?>>Multimedia</option>
                            <option value="Akuntansi" <?= $siswa['jurusan'] === 'Akuntansi' ? 'selected' : '' ?>>Akuntansi</option>
                            <option value="Perhotelan" <?= $siswa['jurusan'] === 'Perhotelan' ? 'selected' : '' ?>>Perhotelan</option>
                        </select>
                        <p class="mt-1 text-xs text-gray-500">Pilih jurusan sesuai kurikulum</p>
                    </div>
                </div>
            </div>

            <!-- Akun Login -->
            <div class="border-b border-gray-200 pb-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Akun Login</h3>
                
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password Baru
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="password" 
                               name="password"
                               minlength="6"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors duration-200 pr-10"
                               placeholder="Kosongkan jika tidak ingin mengganti password">
                        <button type="button" 
                                id="togglePassword"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                            <svg id="eyeIcon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </div>
                    <div class="mt-2 space-y-1">
                        <div class="flex items-center">
                            <svg id="lengthCheck" class="h-4 w-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-xs text-gray-600">Minimal 6 karakter (jika diisi)</span>
                        </div>
                        <div class="flex items-center">
                            <svg id="strengthCheck" class="h-4 w-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-xs text-gray-600">Disarankan kombinasi huruf dan angka</span>
                        </div>
                    </div>
                    <div class="mt-3">
                        <button type="button" 
                                id="generatePassword"
                                class="inline-flex items-center px-3 py-1.5 border border-blue-300 text-blue-700 text-xs font-medium rounded-lg hover:bg-blue-50 transition-colors duration-200">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                            </svg>
                            Generate Password Acak
                        </button>
                        <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak ingin mengganti password siswa</p>
                    </div>
                </div>

                <!-- Info Siswa Saat Ini -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                    <h4 class="text-sm font-medium text-gray-700 mb-2">Informasi Saat Ini</h4>
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div class="text-gray-600">ID Siswa:</div>
                        <div class="font-medium text-gray-900"><?= esc($siswa['id_siswa']) ?></div>
                        
                        <div class="text-gray-600">NIS:</div>
                        <div class="font-medium text-gray-900"><?= esc($siswa['nis']) ?></div>
                        
                        <div class="text-gray-600">Nama:</div>
                        <div class="font-medium text-gray-900"><?= esc($siswa['nama']) ?></div>
                        
                        <div class="text-gray-600">Terdaftar:</div>
                        <div class="font-medium text-gray-900">
                            <?= !empty($siswa['created_at']) ? esc(date('d M Y', strtotime($siswa['created_at']))) : '-' ?>
                        </div>
                    </div>
                </div>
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
                            class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        Update Data Siswa
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Password visibility toggle
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle eye icon
            if (type === 'text') {
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L6.59 6.59m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>';
            } else {
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
            }
        });
        
        // Generate random password
        const generatePasswordBtn = document.getElementById('generatePassword');
        const lengthCheck = document.getElementById('lengthCheck');
        const strengthCheck = document.getElementById('strengthCheck');
        
        generatePasswordBtn.addEventListener('click', function() {
            const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
            let password = '';
            
            // Generate 8-character password with at least one number
            for (let i = 0; i < 7; i++) {
                password += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            // Ensure at least one number
            password += Math.floor(Math.random() * 10);
            
            // Shuffle the password
            password = password.split('').sort(() => 0.5 - Math.random()).join('');
            
            passwordInput.value = password;
            updatePasswordChecks();
        });
        
        // Password strength checker
        passwordInput.addEventListener('input', updatePasswordChecks);
        
        function updatePasswordChecks() {
            const password = passwordInput.value;
            
            if (password.length === 0) {
                // Reset checks if password is empty
                lengthCheck.classList.remove('text-gray-400', 'text-green-500');
                lengthCheck.classList.add('text-gray-400');
                strengthCheck.classList.remove('text-gray-400', 'text-green-500');
                strengthCheck.classList.add('text-gray-400');
                return;
            }
            
            // Check minimum length
            if (password.length >= 6) {
                lengthCheck.classList.remove('text-gray-400');
                lengthCheck.classList.add('text-green-500');
            } else {
                lengthCheck.classList.remove('text-green-500');
                lengthCheck.classList.add('text-gray-400');
            }
            
            // Check strength (contains letter and number)
            const hasLetter = /[a-zA-Z]/.test(password);
            const hasNumber = /[0-9]/.test(password);
            
            if (hasLetter && hasNumber && password.length >= 6) {
                strengthCheck.classList.remove('text-gray-400');
                strengthCheck.classList.add('text-green-500');
            } else {
                strengthCheck.classList.remove('text-green-500');
                strengthCheck.classList.add('text-gray-400');
            }
        }
        
        // NIS validation
        const nisInput = document.getElementById('nis');
        const nisError = document.getElementById('nisError');
        
        nisInput.addEventListener('blur', function() {
            const nis = nisInput.value.trim();
            
            if (nis.length > 0) {
                // Check if NIS is numeric
                if (!/^\d+$/.test(nis)) {
                    nisError.textContent = 'NIS harus berupa angka';
                    nisError.classList.remove('hidden');
                    nisInput.classList.add('border-red-300');
                } else if (nis.length < 8) {
                    nisError.textContent = 'NIS minimal 8 digit';
                    nisError.classList.remove('hidden');
                    nisInput.classList.add('border-red-300');
                } else {
                    nisError.classList.add('hidden');
                    nisInput.classList.remove('border-red-300');
                }
            } else {
                nisError.classList.add('hidden');
                nisInput.classList.remove('border-red-300');
            }
        });
        
        // Form validation
        const form = document.getElementById('editSiswaForm');
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // NIS validation
            const nis = nisInput.value.trim();
            if (!/^\d{8,20}$/.test(nis)) {
                nisError.textContent = 'NIS harus berupa angka (8-20 digit)';
                nisError.classList.remove('hidden');
                nisInput.classList.add('border-red-300');
                nisInput.focus();
                isValid = false;
            }
            
            // Nama validation
            const nama = document.getElementById('nama').value.trim();
            if (nama.length < 3) {
                alert('Nama harus minimal 3 karakter');
                document.getElementById('nama').focus();
                isValid = false;
            }
            
            // Password validation (only if filled)
            const password = passwordInput.value;
            if (password.length > 0 && password.length < 6) {
                alert('Password harus minimal 6 karakter jika diisi');
                passwordInput.focus();
                isValid = false;
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
        
        // Initialize password checks
        updatePasswordChecks();
    });
</script>

<?= $this->endSection() ?>