<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil Siswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        secondary: {
                            50: '#fdf4ff',
                            100: '#fae8ff',
                            200: '#f5d0fe',
                            300: '#f0abfc',
                            400: '#e879f9',
                            500: '#d946ef',
                            600: '#c026d3',
                            700: '#a21caf',
                            800: '#86198f',
                            900: '#701a75',
                        },
                        accent: {
                            50: '#f0fdfa',
                            100: '#ccfbf1',
                            200: '#99f6e4',
                            300: '#5eead4',
                            400: '#2dd4bf',
                            500: '#14b8a6',
                            600: '#0d9488',
                            700: '#0f766e',
                            800: '#115e59',
                            900: '#134e4a',
                        }
                    },
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <style>
        * {
            -webkit-tap-highlight-color: transparent;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        .card-tap:active {
            transform: scale(0.98);
            opacity: 0.9;
        }
        
        .animate-fade-in-up {
            animation: fadeInUp 0.3s ease-out;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .safe-area-bottom {
            padding-bottom: env(safe-area-inset-bottom, 1rem);
        }
        
        .profile-img-preview {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        
        input[type="file"] {
            display: none;
        }
        
        .file-upload-label {
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .file-upload-label:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-primary-50 to-accent-50 min-h-screen pb-20 safe-area-bottom">

<!-- Header Modern -->
<header class="bg-gradient-to-r from-primary-700 to-primary-800 text-white shadow-lg sticky top-0 z-50">
    <div class="px-4 py-3 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <a href="/siswa/profil" class="text-white touch-target p-2 rounded-lg active:bg-white/10">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="font-bold text-base">Edit Profil</h1>
                <p class="text-xs text-primary-200">Kelola data akun Anda</p>
            </div>
        </div>
        <div class="text-xs font-medium bg-white/10 px-2 py-1 rounded-full">
            <i class="fas fa-user-edit mr-1"></i>
            Edit Mode
        </div>
    </div>
</header>

<!-- Container Utama -->
<main class="p-4 w-full animate-fade-in-up">
    
    <!-- Notifikasi -->
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-800 p-4 rounded-2xl mb-4 shadow-sm flex items-start">
            <i class="fas fa-check-circle text-green-500 mr-3 mt-0.5"></i>
            <div class="flex-1">
                <p class="font-medium">Berhasil!</p>
                <p class="text-sm mt-1"><?= session()->getFlashdata('success') ?></p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="bg-gradient-to-r from-red-50 to-rose-50 border border-red-200 text-red-800 p-4 rounded-2xl mb-4 shadow-sm flex items-start">
            <i class="fas fa-exclamation-circle text-red-500 mr-3 mt-0.5"></i>
            <div class="flex-1">
                <p class="font-medium">Perhatian!</p>
                <p class="text-sm mt-1"><?= session()->getFlashdata('error') ?></p>
            </div>
            <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">
                <i class="fas fa-times"></i>
            </button>
        </div>
    <?php endif; ?>
<form action="/siswa/update-profil" method="post" enctype="multipart/form-data" class="space-y-4">

            <?= csrf_field(); ?>
    <!-- Foto Profil Section -->
    <div class="bg-white rounded-2xl shadow-md p-6 mb-6 border border-primary-100">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-camera mr-2 text-primary-500"></i>
            Foto Profil
        </h3>
        
        <div class="flex flex-col items-center">
            <div class="relative mb-4">
                <?php if ($siswa['foto']) : ?>
                    <img src="uploads/foto_siswa/<?= $siswa['foto']; ?>" 
                         id="profileImagePreview"
                         alt="Foto Profil" 
                         class="profile-img-preview rounded-full">
                <?php else : ?>
                    <div id="profileImagePreview" class="profile-img-preview rounded-full bg-gradient-to-br from-gray-100 to-primary-100 flex items-center justify-center">
                        <i class="fas fa-user-circle text-5xl text-primary-300"></i>
                    </div>
                <?php endif; ?>
                
                <div class="absolute bottom-0 right-0 bg-gradient-to-r from-primary-500 to-primary-600 text-white p-2 rounded-full shadow-lg">
                    <i class="fas fa-camera text-sm"></i>
                </div>
            </div>
            
            <label for="fotoUpload" class="file-upload-label">
                <div class="bg-gradient-to-r from-primary-500 to-primary-600 text-white px-6 py-3 rounded-xl font-medium hover:shadow-md transition-all duration-200 flex items-center space-x-2">
                    <i class="fas fa-upload"></i>
                    <span>Unggah Foto Baru</span>
                </div>
            </label>
            
            <input type="file" 
                   id="fotoUpload" 
                   name="foto" 
                   accept="image/*" 
                   class="hidden" 
                   onchange="previewImage(this)">
            
            <p class="text-xs text-gray-500 mt-3 text-center">
                Rekomendasi: Format JPG/PNG, maksimal 2MB
            </p>
        </div>
        
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-accent-500 to-accent-600 hover:from-accent-600 hover:to-accent-700 text-white py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 active:scale-95 card-tap flex items-center justify-center space-x-2">
                    <i class="fas fa-save"></i>
                    <span>Simpan Perubahan Profil</span>
                </button>
            </div>
    </div>

    
        </form>
    </div>
<br>
    <!-- Form Ganti Password -->
    <div class="bg-white rounded-2xl shadow-md p-6 mb-6 border border-secondary-100">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
            <i class="fas fa-lock mr-2 text-secondary-500"></i>
            Ganti Password
        </h3>
        
        <form action="/siswa/ganti-password" method="post" class="space-y-4">
            <?= csrf_field(); ?>
            
            <!-- Password Baru -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-key mr-2 text-gray-500"></i>
                    Password Baru
                </label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-3 top-3 text-gray-400"></i>
                    <input type="password" 
                           name="password_baru" 
                           required
                           id="newPassword"
                           class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm"
                           placeholder="Masukkan password baru"
                           minlength="6">
                    <button type="button" 
                            class="absolute right-3 top-3 text-gray-400"
                            onclick="togglePassword('newPassword', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <p class="text-xs text-gray-500 mt-1 ml-1">Minimal 6 karakter</p>
            </div>
            
            <!-- Konfirmasi Password -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <i class="fas fa-key mr-2 text-gray-500"></i>
                    Konfirmasi Password Baru
                </label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-3 top-3 text-gray-400"></i>
                    <input type="password" 
                           name="confirm_password" 
                           required
                           id="confirmPassword"
                           class="w-full pl-10 pr-10 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm"
                           placeholder="Ulangi password baru">
                    <button type="button" 
                            class="absolute right-3 top-3 text-gray-400"
                            onclick="togglePassword('confirmPassword', this)">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                <p id="passwordMatchMessage" class="text-xs mt-1 ml-1"></p>
            </div>
            
            <div class="pt-4">
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-secondary-500 to-secondary-600 hover:from-secondary-600 hover:to-secondary-700 text-white py-3 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 active:scale-95 card-tap flex items-center justify-center space-x-2">
                    <i class="fas fa-key"></i>
                    <span>Ganti Password</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Informasi Keamanan -->
    <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 rounded-2xl p-5">
        <h4 class="font-semibold text-yellow-800 text-sm mb-3 flex items-center">
            <i class="fas fa-shield-alt mr-2"></i>
            Panduan Keamanan
        </h4>
        <ul class="text-xs text-yellow-700 space-y-2">
            <li class="flex items-start">
                <i class="fas fa-check-circle text-green-500 text-xs mr-2 mt-0.5"></i>
                Password harus minimal 6 karakter dan mengandung angka
            </li>
            <li class="flex items-start">
                <i class="fas fa-check-circle text-green-500 text-xs mr-2 mt-0.5"></i>
                Foto profil maksimal 2MB, format JPG/PNG
            </li>
            <li class="flex items-start">
                <i class="fas fa-check-circle text-green-500 text-xs mr-2 mt-0.5"></i>
                Pastikan data yang dimasukkan sudah benar sebelum disimpan
            </li>
            <li class="flex items-start">
                <i class="fas fa-check-circle text-green-500 text-xs mr-2 mt-0.5"></i>
                Simpan password baru di tempat yang aman
            </li>
        </ul>
    </div>

</main>

<!-- Bottom Navigation -->
<nav class="bottom-nav">
    <div class="flex justify-around items-center py-3 px-2">
        <a href="/dashboard-siswa" class="flex flex-col items-center text-gray-600 touch-target p-2 rounded-lg active:bg-gray-100">
            <i class="fas fa-home text-lg mb-1"></i>
            <span class="text-xs font-medium">Home</span>
        </a>
        
        <a href="/siswa/peminjaman" class="flex flex-col items-center text-gray-600 touch-target p-2 rounded-lg active:bg-gray-100">
            <i class="fas fa-tools text-lg mb-1"></i>
            <span class="text-xs font-medium">Pinjam</span>
        </a>
        
        <a href="/siswa/riwayat" class="flex flex-col items-center text-gray-600 touch-target p-2 rounded-lg active:bg-gray-100">
            <i class="fas fa-history text-lg mb-1"></i>
            <span class="text-xs font-medium">Riwayat</span>
        </a>
        
        <a href="/siswa/profil" class="flex flex-col items-center text-primary-600 touch-target p-2 rounded-lg active:bg-primary-50">
            <i class="fas fa-user text-lg mb-1"></i>
            <span class="text-xs font-medium">Profil</span>
        </a>
    </div>
</nav>

<!-- JavaScript -->
<script>
    // Preview image upload
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            const maxSize = 2 * 1024 * 1024; // 2MB
            
            if (input.files[0].size > maxSize) {
                alert('Ukuran file terlalu besar. Maksimal 2MB.');
                input.value = '';
                return;
            }
            
            reader.onload = function(e) {
                let preview = document.getElementById('profileImagePreview');
                
                if (preview.tagName === 'IMG') {
                    preview.src = e.target.result;
                } else {
                    // Replace div with img
                    const img = document.createElement('img');
                    img.id = 'profileImagePreview';
                    img.className = 'profile-img-preview rounded-full';
                    img.src = e.target.result;
                    img.alt = 'Foto Profil Preview';
                    preview.parentNode.replaceChild(img, preview);
                }
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // Toggle password visibility
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');
        
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
    
    // Password match validation
    const newPassword = document.getElementById('newPassword');
    const confirmPassword = document.getElementById('confirmPassword');
    const passwordMatchMessage = document.getElementById('passwordMatchMessage');
    
    if (newPassword && confirmPassword) {
        function checkPasswordMatch() {
            if (newPassword.value && confirmPassword.value) {
                if (newPassword.value === confirmPassword.value) {
                    passwordMatchMessage.textContent = '✓ Password cocok';
                    passwordMatchMessage.className = 'text-xs text-green-600 mt-1 ml-1';
                    confirmPassword.classList.remove('border-red-300');
                    confirmPassword.classList.add('border-green-300');
                } else {
                    passwordMatchMessage.textContent = '✗ Password tidak cocok';
                    passwordMatchMessage.className = 'text-xs text-red-600 mt-1 ml-1';
                    confirmPassword.classList.remove('border-green-300');
                    confirmPassword.classList.add('border-red-300');
                }
            } else {
                passwordMatchMessage.textContent = '';
                confirmPassword.classList.remove('border-red-300', 'border-green-300');
                confirmPassword.classList.add('border-gray-300');
            }
        }
        
        newPassword.addEventListener('input', checkPasswordMatch);
        confirmPassword.addEventListener('input', checkPasswordMatch);
    }
    
    // Form validation
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('form');
        
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const submitButton = this.querySelector('button[type="submit"]');
                const originalText = submitButton.innerHTML;
                
                // Show loading
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
                submitButton.disabled = true;
                
                // Validate password form
                if (form.action.includes('ganti-password')) {
                    if (newPassword.value !== confirmPassword.value) {
                        e.preventDefault();
                        alert('Password tidak cocok!');
                        submitButton.innerHTML = originalText;
                        submitButton.disabled = false;
                        return;
                    }
                    
                    if (newPassword.value.length < 6) {
                        e.preventDefault();
                        alert('Password minimal 6 karakter!');
                        submitButton.innerHTML = originalText;
                        submitButton.disabled = false;
                        return;
                    }
                }
                
                // Validate profile form
                if (form.action.includes('update')) {
                    const nama = form.querySelector('input[name="nama"]');
                    const kelas = form.querySelector('input[name="kelas"]');
                    const jurusan = form.querySelector('input[name="jurusan"]');
                    
                    if (!nama.value.trim() || !kelas.value.trim() || !jurusan.value.trim()) {
                        e.preventDefault();
                        alert('Semua field harus diisi!');
                        submitButton.innerHTML = originalText;
                        submitButton.disabled = false;
                        return;
                    }
                }
                
                // Reset button after 5 seconds if still disabled
                setTimeout(() => {
                    if (submitButton.disabled) {
                        submitButton.innerHTML = originalText;
                        submitButton.disabled = false;
                    }
                }, 5000);
            });
        });
        
        // Touch feedback
        document.querySelectorAll('.card-tap, .touch-target').forEach(element => {
            element.addEventListener('touchstart', function() {
                this.classList.add('opacity-80');
            });
            
            element.addEventListener('touchend', function() {
                this.classList.remove('opacity-80');
            });
        });
        
        // Input focus effects
        document.querySelectorAll('input, textarea').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('ring-2', 'ring-primary-200');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('ring-2', 'ring-primary-200');
            });
        });
    });
</script>

</body>
</html>