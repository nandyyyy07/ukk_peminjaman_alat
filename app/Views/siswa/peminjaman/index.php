<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Alat</title>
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
    </style>
</head>
<body class="bg-gradient-to-br from-primary-50 to-accent-50 min-h-screen pb-20 safe-area-bottom">

<!-- Header Modern -->
<header class="bg-gradient-to-r from-primary-700 to-primary-800 text-white shadow-lg sticky top-0 z-50">
    <div class="px-4 py-3 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <div class="bg-white/20 p-2 rounded-lg">
                <i class="fas fa-toolbox"></i>
            </div>
            <div>
                <h1 class="font-bold text-base">Daftar Alat</h1>
                <p class="text-xs text-primary-200">Pilih alat untuk dipinjam</p>
            </div>
        </div>
        <a href="/dashboard-siswa" class="bg-white text-primary-700 hover:bg-gray-50 px-3 py-1.5 rounded-lg font-medium text-sm touch-target flex items-center space-x-1">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>
</header>

<!-- Container Utama -->
<main class="p-4 w-full animate-fade-in-up">
    
    <!-- Notifikasi -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-800 p-4 rounded-2xl mb-4 shadow-sm flex items-start">
            <i class="fas fa-check-circle text-green-500 mr-3 mt-0.5"></i>
            <div>
                <p class="font-medium">Berhasil!</p>
                <p class="text-sm mt-1"><?= session()->getFlashdata('success') ?></p>
            </div>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="bg-gradient-to-r from-red-50 to-rose-50 border border-red-200 text-red-800 p-4 rounded-2xl mb-4 shadow-sm flex items-start">
            <i class="fas fa-exclamation-circle text-red-500 mr-3 mt-0.5"></i>
            <div>
                <p class="font-medium">Perhatian!</p>
                <p class="text-sm mt-1"><?= session()->getFlashdata('error') ?></p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Filter dan Pencarian -->
    <div class="bg-white p-4 rounded-2xl shadow-sm mb-4 border border-primary-100">
        <div class="flex space-x-2">
            <div class="flex-1 relative">
                <input type="text" 
                       placeholder="Cari alat..." 
                       class="w-full pl-10 pr-4 py-2.5 border border-primary-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-sm">
                <i class="fas fa-search absolute left-3 top-3 text-primary-400"></i>
            </div>
            <button class="bg-primary-100 text-primary-700 px-3 py-2.5 rounded-xl hover:bg-primary-200 transition-colors">
                <i class="fas fa-filter"></i>
            </button>
        </div>
    </div>

    <!-- Info Summary -->
    <div class="mb-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-primary-900">
                Semua Alat <span class="text-primary-600">(<?= count($alat) ?>)</span>
            </h2>
            <div class="text-xs text-gray-500 bg-white px-3 py-1 rounded-full">
                <?= date('d M Y') ?>
            </div>
        </div>
    </div>

    <!-- Grid Alat -->
    <div class="grid gap-4">
        <?php foreach($alat as $a): ?>
            <div class="card-tap bg-white p-5 rounded-2xl shadow-md active:shadow-sm transition-all duration-150 border border-gray-100 overflow-hidden relative">
                <!-- Status Stok Indicator -->
                <div class="absolute top-4 right-4">
                    <?php if($a['stok'] > 0): ?>
                        <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-1 rounded-full">
                            <i class="fas fa-check-circle mr-1"></i> Tersedia
                        </span>
                    <?php else: ?>
                        <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-1 rounded-full">
                            <i class="fas fa-times-circle mr-1"></i> Habis
                        </span>
                    <?php endif; ?>
                </div>

                <div class="flex items-start">
<div class="mr-4">
    <?php if (!empty($a['foto']) && file_exists(FCPATH . 'uploads/alat/' . $a['foto'])): ?>
        <img src="<?= base_url('uploads/alat/' . $a['foto']) ?>"
             class="w-16 h-16 object-cover rounded-xl shadow-sm border border-gray-200">
    <?php else: ?>
        <div class="bg-gradient-to-br from-primary-100 to-primary-50 p-4 rounded-xl">
            <i class="fas fa-tools text-xl text-primary-600"></i>
        </div>
    <?php endif; ?>
</div>

                    <div class="flex-1">
                        <h3 class="font-bold text-gray-800 text-lg mb-1"><?= $a['nama_alat'] ?></h3>
                        
                        <div class="flex items-center space-x-3 mt-2">
                            <div class="flex items-center">
                                <i class="fas fa-box text-gray-400 text-sm mr-1"></i>
                                <span class="text-sm font-medium <?= $a['stok'] > 0 ? 'text-green-600' : 'text-red-600' ?>">
                                    <?= $a['stok'] ?> stok
                                </span>
                            </div>
                            
                            <div class="flex items-center">
                                <i class="fas fa-clipboard-check text-gray-400 text-sm mr-1"></i>
                                <span class="text-sm text-gray-600"><?= $a['kondisi'] ?></span>
                            </div>
                        </div>
                        
                       
                    </div>
                </div>
                
                <div class="mt-4 flex justify-between items-center">
                    <div class="text-xs text-gray-400">
                        <i class="far fa-calendar mr-1"></i>
                        Terakhir diupdate
                    </div>
                    
                    <a href="/siswa/alat/<?= $a['id_alat'] ?>"
                       class="bg-gradient-to-r from-primary-500 to-primary-600 text-white px-4 py-2 rounded-xl font-medium text-sm hover:shadow-md transition-all duration-200 flex items-center space-x-2">
                        <i class="fas fa-eye"></i>
                        <span>Lihat Detail</span>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Empty State -->
    <?php if(empty($alat)): ?>
        <div class="text-center py-12">
            <div class="bg-gradient-to-br from-gray-100 to-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-tools text-3xl text-gray-400"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-700 mb-2">Tidak ada alat tersedia</h3>
            <p class="text-gray-500 text-sm">Semua alat sedang dipinjam atau dalam perawatan.</p>
        </div>
    <?php endif; ?>

</main>

<!-- Bottom Navigation -->
<nav class="bottom-nav">
    <div class="flex justify-around items-center py-3 px-2">
        <a href="/dashboard-siswa" class="flex flex-col items-center text-gray-600 touch-target p-2 rounded-lg active:bg-gray-100">
            <i class="fas fa-home text-lg mb-1"></i>
            <span class="text-xs font-medium">Home</span>
        </a>
        
        <a href="/siswa/peminjaman" class="flex flex-col items-center text-primary-600 touch-target p-2 rounded-lg active:bg-primary-50">
            <i class="fas fa-tools text-lg mb-1"></i>
            <span class="text-xs font-medium">Pinjam</span>
        </a>
        
        <a href="/siswa/riwayat" class="flex flex-col items-center text-gray-600 touch-target p-2 rounded-lg active:bg-gray-100">
            <i class="fas fa-history text-lg mb-1"></i>
            <span class="text-xs font-medium">Riwayat</span>
        </a>
        
        <a href="/siswa/profil" class="flex flex-col items-center text-gray-600 touch-target p-2 rounded-lg active:bg-gray-100">
            <i class="fas fa-user text-lg mb-1"></i>
            <span class="text-xs font-medium">Profil</span>
        </a>
    </div>
</nav>

<!-- Script untuk interaksi -->
<script>
    // Animasi saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.card-tap');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.05}s`;
            card.classList.add('animate-fade-in-up');
        });
    });
    
    // Search functionality
    const searchInput = document.querySelector('input[type="text"]');
    if (searchInput) {
        searchInput.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const cards = document.querySelectorAll('.card-tap');
            
            cards.forEach(card => {
                const title = card.querySelector('h3').textContent.toLowerCase();
                if (title.includes(searchTerm)) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    }
    
    // Touch feedback untuk semua tombol
    document.querySelectorAll('.card-tap, .touch-target').forEach(element => {
        element.addEventListener('touchstart', function() {
            this.classList.add('opacity-80');
        });
        
        element.addEventListener('touchend', function() {
            this.classList.remove('opacity-80');
        });
    });
</script>

</body>
</html>