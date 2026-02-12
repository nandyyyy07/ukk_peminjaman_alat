<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Siswa</title>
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
        /* Custom CSS untuk mobile-first design */
        * {
            -webkit-tap-highlight-color: transparent;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Touch-friendly button sizes */
        .touch-target {
            min-height: 44px;
            min-width: 44px;
        }
        
        /* Card dengan efek tap yang jelas */
        .card-tap:active {
            transform: scale(0.98);
            opacity: 0.9;
        }
        
        /* Animasi untuk elemen yang muncul */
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
        
        .animate-fade-in-up {
            animation: fadeInUp 0.3s ease-out;
        }
        
        /* Bottom navigation untuk mobile */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        /* Safe area untuk iPhone dengan notch */
        .safe-area-bottom {
            padding-bottom: env(safe-area-inset-bottom, 1rem);
        }
        
        /* Hide scrollbar but keep functionality */
        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        
        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }
        
        /* Custom card shadow */
        .card-shadow {
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        /* Smooth transition */
        .smooth-transition {
            transition: all 0.2s ease-in-out;
        }
        
        /* Grid layout untuk alat */
        .grid-alat {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
        }
        
        @media (min-width: 640px) {
            .grid-alat {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-primary-50 to-accent-50 min-h-screen flex flex-col pb-20 safe-area-bottom">
    
    <!-- Header Mobile -->
    <header class="bg-gradient-to-r from-primary-700 to-primary-800 text-white shadow-lg sticky top-0 z-50">
        <div class="px-4 py-3 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="bg-white/20 p-2 rounded-lg">
                    <i class="fas fa-toolbox text-base"></i>
                </div>
                <h1 class="font-bold text-base">Dashboard Siswa</h1>
            </div>
            <div class="flex items-center space-x-3">
                <div class="text-xs font-medium bg-white/10 px-2 py-1 rounded-full">
                    <i class="fas fa-user-graduate mr-1"></i>
                    <?= session()->get('nama'); ?>
                </div>
               
            </div>
        </div>
    </header>

    <!-- Container Utama - Mobile Optimized -->
    <main class="flex-1 p-4 w-full animate-fade-in-up">
        
        <!-- Sambutan Personal untuk Mobile -->
        <div class="bg-gradient-to-r from-white to-primary-50 p-5 rounded-2xl shadow-sm mb-5 border border-primary-100 card-shadow">
            <div class="flex flex-col">
                <div class="mb-3">
                    <h2 class="text-xl font-bold text-primary-900 mb-1">
                        Selamat datang, <span class="text-primary-700"><?= session()->get('nama'); ?></span> 
                    </h2>
                    <p class="text-gray-600 text-sm flex items-center">
                        <i class="fas fa-id-card mr-2 text-primary-500"></i>
                        <span class="font-medium">NIS:</span> 
                        <span class="ml-1 bg-primary-100 text-primary-800 px-2 py-0.5 rounded-full text-xs font-semibold"><?= session()->get('nis'); ?></span>
                    </p>
                </div>
                <div>
                    <div class="bg-gradient-to-r from-accent-500 to-accent-600 text-white px-3 py-1.5 rounded-lg shadow-sm text-sm inline-flex items-center">
                        <i class="fas fa-calendar-alt mr-2"></i>
                        <span id="currentDate"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu Grid -->
        <div class="grid grid-cols-1 gap-3 mb-6">
            <!-- Pinjam Alat -->
            <a href="/siswa/peminjaman" class="card-tap smooth-transition bg-white rounded-xl p-4 border border-gray-200 card-shadow active:bg-gray-50 hover:shadow-md">
                <div class="flex items-center">
                    <div class="bg-gradient-to-br from-primary-100 to-primary-50 text-primary-600 p-3 rounded-xl mr-4">
                        <i class="fas fa-tools text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800 mb-1">Pinjam Alat</h3>
                        <p class="text-gray-600 text-sm">
                            Lihat daftar alat dan lakukan peminjaman
                        </p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </div>
            </a>

            <!-- Riwayat -->
            <a href="/siswa/riwayat" class="card-tap smooth-transition bg-white rounded-xl p-4 border border-gray-200 card-shadow active:bg-gray-50 hover:shadow-md">
                <div class="flex items-center">
                    <div class="bg-gradient-to-br from-secondary-100 to-secondary-50 text-secondary-600 p-3 rounded-xl mr-4">
                        <i class="fas fa-history text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800 mb-1">Riwayat Peminjaman</h3>
                        <p class="text-gray-600 text-sm">
                            Lihat alat yang pernah kamu pinjam
                        </p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </div>
            </a>

            <!-- Profil -->
            <a href="/siswa/profil" class="card-tap smooth-transition bg-white rounded-xl p-4 border border-gray-200 card-shadow active:bg-gray-50 hover:shadow-md">
                <div class="flex items-center">
                    <div class="bg-gradient-to-br from-accent-100 to-accent-50 text-accent-600 p-3 rounded-xl mr-4">
                        <i class="fas fa-user-circle text-lg"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="font-semibold text-gray-800 mb-1">Profil</h3>
                        <p class="text-gray-600 text-sm">
                            Lihat profil dan ganti password
                        </p>
                    </div>
                    <i class="fas fa-chevron-right text-gray-400"></i>
                </div>
            </a>
        </div>
        
        <!-- Section Alat Tersedia dengan Layout Baru -->
        <div class="mb-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="font-semibold text-gray-800 text-lg flex items-center">
                    <i class="fas fa-tools text-primary-600 mr-2 text-sm"></i>
                    Alat Tersedia
                </h2>
                <a href="/siswa/peminjaman" class="text-primary-600 text-sm font-medium flex items-center hover:text-primary-700">
                    Lihat Semua
                    <i class="fas fa-chevron-right ml-1 text-xs"></i>
                </a>
            </div>

            <!-- Grid Alat dengan Layout Foto di Kiri, Detail di Kanan -->
            <?php if(!empty($alat)): ?>
            <div class="grid grid-cols-1 gap-4">
                <?php 
                $limitedAlat = array_slice($alat, 0, 3);
                foreach($limitedAlat as $a): 
                    $stokColor = $a['stok'] > 0 ? 'text-green-600' : 'text-red-600';
                    $statusColor = $a['stok'] > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                    $statusText = $a['stok'] > 0 ? 'Tersedia' : 'Habis';
                ?>
                    <div class="card-tap smooth-transition bg-white rounded-xl border border-gray-200 card-shadow overflow-hidden hover:shadow-md active:bg-gray-50">
                        <div class="flex p-4">
                            <!-- Kolom Foto (Kiri) -->
                            <div class="flex-shrink-0 mr-4">
                                <div class="relative">
                                    <?php if (!empty($a['foto']) && file_exists(FCPATH . 'uploads/alat/' . $a['foto'])): ?>
                                        <div class="w-24 h-24 rounded-lg overflow-hidden border border-gray-200 bg-gray-100">
                                            <img src="<?= base_url('uploads/alat/' . $a['foto']) ?>"
                                                 class="w-full h-full object-cover"
                                                 alt="<?= $a['nama_alat'] ?>"
                                                 onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iOTYiIGhlaWdodD0iOTYiIHZpZXdCb3g9IjAgMCA5NiA5NiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iOTYiIGhlaWdodD0iOTYiIGZpbGw9IiNlNWU1ZTUiLz48cGF0aCBkPSJNNDggMzZDNTEuMzEzNyAzNiA1NCAzMy4zMTM3IDU0IDMwQzU0IDI2LjY4NjMgNTEuMzEzNyAyNCA0OCAyNEM0NC42ODYzIDI0IDQyIDI2LjY4NjMgNDIgMzBDNDIgMzMuMzEzNyA0NC42ODYzIDM2IDQ4IDM2Wk02MiA1MkgzNEMzMi44OTU0IDUyIDMyIDUxLjEwNDYgMzIgNTBWMzZDMzIgMzQuODk1NCAzMi44OTU0IDM0IDM0IDM0SDYyQzYzLjEwNDYgMzQgNjQgMzQuODk1NCA2NCAzNlY1MEM2NCA1MS4xMDQ2IDYzLjEwNDYgNTIgNjIgNTJNNjQgNjBIMzJDMzAuODk1NCA2MCAzMCA1OS4xMDQ2IDMwIDU4VjU0QzMwIDUyLjg5NTQgMzAuODk1NCA1MiAzMiA1Mkg2NEM2NS4xMDQ2IDUyIDY2IDUyLjg5NTQgNjYgNTRWNThDNjYgNTkuMTA0NiA2NS4xMDQ2IDYwIDY0IDYwWiIgZmlsbD0iIzk5OSIvPjwvc3ZnPg=='">
                                        </div>
                                    <?php else: ?>
                                        <div class="w-24 h-24 rounded-lg bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center border border-gray-200">
                                            <i class="fas fa-tools text-gray-400 text-2xl"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <!-- Badge Status -->
                                    <div class="absolute -top-2 -right-2">
                                        <span class="<?= $statusColor ?> text-xs px-2 py-1 rounded-full font-medium shadow-sm">
                                            <?= $statusText ?>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Kolom Detail (Kanan) -->
                            <div class="flex-1 flex flex-col justify-between">
                                <!-- Informasi Utama -->
                                <div>
                                    <h3 class="font-semibold text-gray-800 text-base mb-1 line-clamp-1">
                                        <?= $a['nama_alat'] ?>
                                    </h3>
                                    
                                    <?php if(isset($a['kategori'])): ?>
                                    <p class="text-gray-500 text-xs mb-2 flex items-center">
                                        <i class="fas fa-tag text-gray-400 mr-1 text-xs"></i>
                                        <?= $a['kategori'] ?>
                                    </p>
                                    <?php endif; ?>
                                    
                                    <!-- Informasi Detail -->
                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center text-gray-600">
                                                <i class="fas fa-box text-gray-400 text-xs mr-2"></i>
                                                <span class="text-xs text-gray-500">Stok:</span>
                                                <span class="ml-1 text-sm font-semibold <?= $stokColor ?>">
                                                    <?= $a['stok'] ?> unit
                                                </span>
                                            </div>
                                            
                                            <div class="flex items-center text-gray-600">
                                                <i class="fas fa-clipboard-check text-gray-400 text-xs mr-2"></i>
                                                <span class="text-xs text-gray-500">Kondisi:</span>
                                                <span class="ml-1 text-sm font-semibold text-gray-700">
                                                    <?= $a['kondisi'] ?>
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <!-- Informasi Tambahan -->
                                        <?php if(isset($a['lokasi'])): ?>
                                        <div class="flex items-center text-gray-600">
                                            <i class="fas fa-map-marker-alt text-gray-400 text-xs mr-2"></i>
                                            <span class="text-xs text-gray-500">Lokasi:</span>
                                            <span class="ml-1 text-xs font-medium text-gray-700 truncate">
                                                <?= $a['lokasi'] ?>
                                            </span>
                                        </div>
                                        <?php endif; ?>
                                        
                                        <?php if(isset($a['keterangan']) && !empty($a['keterangan'])): ?>
                                        <div class="flex items-start text-gray-600">
                                            <i class="fas fa-info-circle text-gray-400 text-xs mr-2 mt-0.5"></i>
                                            <span class="text-xs text-gray-500 line-clamp-2">
                                                <?= $a['keterangan'] ?>
                                            </span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Tombol Action -->
                                <div class="flex space-x-2 mt-3">
                                    <a href="/siswa/alat/<?= $a['id_alat'] ?>"
                                       class="flex-1 text-center bg-gradient-to-r from-primary-500 to-primary-600 text-white py-2 px-3 rounded-lg font-medium text-xs hover:from-primary-600 hover:to-primary-700 active:scale-95 smooth-transition flex items-center justify-center">
                                        <i class="fas fa-info-circle mr-1.5 text-xs"></i>
                                        Detail
                                    </a>
                                    <?php if($a['stok'] > 0): ?>
                                   
                                    <?php else: ?>
                                    <button
                                       class="flex-1 text-center bg-gradient-to-r from-gray-300 to-gray-400 text-gray-600 py-2 px-3 rounded-lg font-medium text-xs cursor-not-allowed flex items-center justify-center">
                                        <i class="fas fa-ban mr-1.5 text-xs"></i>
                                        Habis
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
                <!-- Info jika tidak ada alat -->
                <div class="text-center py-8 bg-white rounded-xl border border-gray-200 card-shadow">
                    <div class="text-gray-400 mb-3">
                        <i class="fas fa-tools text-4xl"></i>
                    </div>
                    <h3 class="text-gray-600 font-medium mb-1">Belum ada alat tersedia</h3>
                    <p class="text-gray-500 text-sm">Silakan cek kembali nanti</p>
                </div>
            <?php endif; ?>

            <!-- Tombol Lihat Semua jika ada lebih dari 3 alat -->
            <?php if(count($alat) > 3): ?>
            <div class="mt-4">
                <a href="/siswa/peminjaman" 
                   class="block w-full text-center bg-white text-primary-600 border border-primary-200 py-3 px-4 rounded-xl font-medium text-sm hover:bg-primary-50 hover:border-primary-300 smooth-transition card-shadow flex items-center justify-center">
                    <i class="fas fa-arrow-right mr-2"></i>
                    Lihat Semua Alat (<?= count($alat) ?> total)
                </a>
            </div>
            <?php endif; ?>
        </div>

    </main>

<!-- Bottom Navigation -->
<nav class="bottom-nav">
    <div class="flex justify-around items-center py-3 px-2">
        <a href="/dashboard-siswa" class="flex flex-col items-center text-primary-600 touch-target p-2 rounded-lg active:bg-primary-50">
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
        
        <a href="/siswa/profil" class="flex flex-col items-center text-gray-600 touch-target p-2 rounded-lg active:bg-gray-100">
            <i class="fas fa-user text-lg mb-1"></i>
            <span class="text-xs font-medium">Profil</span>
        </a>
    </div>
</nav>

    <!-- Script untuk Mobile -->
    <script>
        // Menampilkan tanggal terkini
        const currentDateElement = document.getElementById('currentDate');
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' };
        currentDateElement.textContent = now.toLocaleDateString('id-ID', options);
        
        // Touch feedback untuk semua tombol
        document.querySelectorAll('.card-tap, .touch-target').forEach(element => {
            element.addEventListener('touchstart', function() {
                this.classList.add('opacity-80', 'scale-95');
            });
            
            element.addEventListener('touchend', function() {
                this.classList.remove('opacity-80', 'scale-95');
            });
            
            element.addEventListener('touchcancel', function() {
                this.classList.remove('opacity-80', 'scale-95');
            });
        });
        
        // Prevent double-tap zoom
        let lastTouchEnd = 0;
        document.addEventListener('touchend', function(event) {
            const now = Date.now();
            if (now - lastTouchEnd <= 300) {
                event.preventDefault();
            }
            lastTouchEnd = now;
        }, false);
        
        // Menambahkan kelas untuk device detection
        document.body.classList.add('is-mobile');
        
        // Animation on load
        document.addEventListener('DOMContentLoaded', function() {
            // Simple loading animation
            setTimeout(() => {
                document.body.style.opacity = 1;
            }, 50);
            
            // Add animation to cards
            const cards = document.querySelectorAll('.card-tap');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
            });
        });
        
        // Handle orientation change
        window.addEventListener('orientationchange', function() {
            setTimeout(() => {
                window.scrollTo(0, 0);
            }, 100);
        });
        
        // Image error handler
        document.querySelectorAll('img').forEach(img => {
            img.onerror = function() {
                this.style.display = 'none';
                this.parentElement.innerHTML = `
                    <div class="w-full h-full rounded-lg bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center">
                        <i class="fas fa-tools text-gray-400 text-xl"></i>
                    </div>
                `;
            };
        });
        
        // Line clamp fallback
        document.querySelectorAll('.line-clamp-1').forEach(el => {
            if (el.scrollHeight > el.clientHeight) {
                el.title = el.textContent;
            }
        });
        
        document.querySelectorAll('.line-clamp-2').forEach(el => {
            if (el.scrollHeight > el.clientHeight) {
                el.title = el.textContent;
            }
        });
    </script>
</body>
</html>