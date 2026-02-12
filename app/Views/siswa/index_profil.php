<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya</title>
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
        
        .profile-img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border: 4px solid white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-primary-50 to-accent-50 min-h-screen pb-20 safe-area-bottom">

<!-- Header Modern -->
<header class="bg-gradient-to-r from-primary-700 to-primary-800 text-white shadow-lg sticky top-0 z-50">
    <div class="px-4 py-3 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <a href="/dashboard-siswa" class="text-white touch-target p-2 rounded-lg active:bg-white/10">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="font-bold text-base">Profil Siswa</h1>
                <p class="text-xs text-primary-200">Detail informasi akun</p>
            </div>
        </div>
        <div class="text-xs font-medium bg-white/10 px-2 py-1 rounded-full">
            <i class="fas fa-user-graduate mr-1"></i>
            <?= session()->get('nama'); ?>
        </div>
    </div>
</header>

<!-- Container Utama -->
<main class="p-4 w-full animate-fade-in-up">
    
    <!-- Profile Card -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden mb-6 border border-primary-100">
        <!-- Profile Header -->
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 p-6 text-center">
            <div class="relative inline-block">
                <?php if ($siswa['foto']) : ?>
                    <img src="/uploads/foto_siswa/<?= $siswa['foto']; ?>" 
                         alt="Foto Profil" 
                         class="profile-img rounded-full mx-auto">
                <?php else: ?>
                    <div class="profile-img rounded-full mx-auto bg-gradient-to-br from-white to-primary-100 flex items-center justify-center">
                        <i class="fas fa-user-circle text-5xl text-primary-300"></i>
                    </div>
                <?php endif; ?>
                
                <!-- Edit Foto Button -->
                <a href="/siswa/update-profil" 
                   class="absolute bottom-0 right-0 bg-white text-primary-600 p-2 rounded-full shadow-lg hover:shadow-xl transition-shadow">
                    <i class="fas fa-camera text-sm"></i>
                </a>
            </div>
            
            <h2 class="text-xl text-white mt-4"><?= esc($siswa['nama']); ?></h2>
            <p class="text-primary-100 text-sm">Siswa Aktif</p>
            
            <div class="mt-3 inline-flex items-center bg-white/20 backdrop-blur-sm px-3 py-1 rounded-full">
                <i class="fas fa-id-card mr-2 text-sm"></i>
                <span class="text-sm font-medium">NIS: <?= esc($siswa['nis']); ?></span>
            </div>
        </div>
        
        <!-- Profile Details -->
        <div class="p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-info-circle mr-2 text-primary-500"></i>
                Informasi Detail
            </h3>
            
            <div class="space-y-4">
                <!-- Nama -->
                <div class="flex items-center p-3 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors">
                    <div class="bg-gradient-to-br from-primary-100 to-primary-50 p-2 rounded-lg mr-3">
                        <i class="fas fa-user text-primary-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs text-gray-500">Nama Lengkap</p>
                        <p class="font-medium text-gray-800"><?= esc($siswa['nama']); ?></p>
                    </div>
                </div>
                
                <!-- Kelas -->
                <div class="flex items-center p-3 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors">
                    <div class="bg-gradient-to-br from-accent-100 to-accent-50 p-2 rounded-lg mr-3">
                        <i class="fas fa-school text-accent-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs text-gray-500">Kelas</p>
                        <p class="font-medium text-gray-800"><?= esc($siswa['kelas']); ?></p>
                    </div>
                </div>
                
                <!-- Jurusan -->
                <div class="flex items-center p-3 rounded-xl bg-gray-50 hover:bg-gray-100 transition-colors">
                    <div class="bg-gradient-to-br from-secondary-100 to-secondary-50 p-2 rounded-lg mr-3">
                        <i class="fas fa-graduation-cap text-secondary-600"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-xs text-gray-500">Jurusan</p>
                        <p class="font-medium text-gray-800"><?= esc($siswa['jurusan']); ?></p>
                    </div>
                </div>
                
               
            </div>
        </div>
    </div>
    
    <!-- Quick Stats -->
    <div class="grid grid-cols-2 gap-3 mb-6">
        <div class="bg-gradient-to-r from-primary-500 to-primary-600 text-white p-4 rounded-2xl shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs opacity-90 mb-1">Total Dipinjam</p>
                    <p class="text-xl font-bold"><?= esc($totalDipinjam) ?></p>
                </div>
                <i class="fas fa-tools text-lg opacity-80"></i>
            </div>
        </div>
        
        <div class="bg-gradient-to-r from-accent-500 to-accent-600 text-white p-4 rounded-2xl shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs opacity-90 mb-1">Aktif Saat Ini</p>
                    <p class="text-xl font-bold"><?= esc($aktifSaatIni) ?></p>
                </div>
                <i class="fas fa-clock text-lg opacity-80"></i>
            </div>
        </div>
    </div>
    
    <!-- Action Buttons -->
    <div class="space-y-3">
        <a href="/siswa/update-profil"
           class="card-tap bg-white p-4 rounded-2xl shadow-md active:shadow-sm border border-primary-100 block">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-gradient-to-br from-primary-100 to-primary-50 p-2 rounded-lg mr-3">
                        <i class="fas fa-user-edit text-primary-600"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">Edit Profil & Password</h3>
                        <p class="text-xs text-gray-500">Ubah data dan keamanan akun</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-primary-400"></i>
            </div>
        </a>
        
        <a href="/logout-siswa"
           onclick="return confirm('Yakin ingin logout?')"
           class="card-tap bg-gradient-to-r from-red-50 to-rose-50 border border-red-200 p-4 rounded-2xl shadow-md active:shadow-sm block">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-gradient-to-br from-red-100 to-red-50 p-2 rounded-lg mr-3">
                        <i class="fas fa-sign-out-alt text-red-600"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800">Logout Akun</h3>
                        <p class="text-xs text-gray-500">Keluar dari sistem</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-red-400"></i>
            </div>
        </a>
    </div>
    
    <!-- Informasi Keamanan -->
    <div class="mt-6 bg-white p-4 rounded-2xl shadow-sm border border-yellow-100">
        <h4 class="font-semibold text-yellow-800 text-sm mb-2 flex items-center">
            <i class="fas fa-shield-alt mr-2"></i>
            Tips Keamanan Akun
        </h4>
        <ul class="text-xs text-gray-600 space-y-1">
            <li class="flex items-start">
                <i class="fas fa-check text-green-500 text-xs mr-2 mt-0.5"></i>
                Ganti password secara berkala
            </li>
            <li class="flex items-start">
                <i class="fas fa-check text-green-500 text-xs mr-2 mt-0.5"></i>
                Jangan bagikan password ke siapapun
            </li>
            <li class="flex items-start">
                <i class="fas fa-check text-green-500 text-xs mr-2 mt-0.5"></i>
                Logout setelah menggunakan perangkat bersama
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

<!-- Script untuk interaksi -->
<script>
    // Animasi saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        // Animate profile card
        const profileCard = document.querySelector('.bg-white.rounded-3xl');
        if (profileCard) {
            profileCard.style.opacity = '0';
            profileCard.style.transform = 'translateY(20px)';
            
            setTimeout(() => {
                profileCard.style.transition = 'all 0.4s ease';
                profileCard.style.opacity = '1';
                profileCard.style.transform = 'translateY(0)';
            }, 200);
        }
        
        // Animate detail items
        const detailItems = document.querySelectorAll('.flex.items-center.p-3');
        detailItems.forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateX(-10px)';
            
            setTimeout(() => {
                item.style.transition = 'all 0.3s ease';
                item.style.opacity = '1';
                item.style.transform = 'translateX(0)';
                item.style.transitionDelay = `${index * 0.1}s`;
            }, 300 + (index * 50));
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
    
    // Profile image preview enhancement
    const profileImg = document.querySelector('.profile-img');
    if (profileImg && profileImg.tagName === 'IMG') {
        profileImg.addEventListener('error', function() {
            // If image fails to load, show default avatar
            this.style.display = 'none';
            const parent = this.parentElement;
            const fallback = document.createElement('div');
            fallback.className = 'profile-img rounded-full mx-auto bg-gradient-to-br from-white to-primary-100 flex items-center justify-center';
            fallback.innerHTML = '<i class="fas fa-user-circle text-5xl text-primary-300"></i>';
            parent.insertBefore(fallback, this);
        });
    }
    
    // Stats animation
    const statsNumbers = document.querySelectorAll('.text-xl.font-bold');
    statsNumbers.forEach(number => {
        const target = parseInt(number.textContent);
        let current = 0;
        const increment = target / 30;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                current = target;
                clearInterval(timer);
            }
            number.textContent = Math.floor(current);
        }, 30);
    });
</script>

</body>
</html>