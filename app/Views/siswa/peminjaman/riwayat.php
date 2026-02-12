<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Peminjaman</title>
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
        
        /* Status color variants */
        .status-menunggu {
            background: linear-gradient(135deg, #fef3c7, #fde68a);
            color: #92400e;
            border-color: #fbbf24;
        }
        
        .status-dipinjam {
            background: linear-gradient(135deg, #dbeafe, #93c5fd);
            color: #1e40af;
            border-color: #3b82f6;
        }
        
        .status-ditolak {
            background: linear-gradient(135deg, #fee2e2, #fca5a5);
            color: #991b1b;
            border-color: #ef4444;
        }
        
        .status-dikembalikan {
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            border-color: #10b981;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-primary-50 to-accent-50 min-h-screen pb-20 safe-area-bottom">

<!-- Header Modern -->
<header class="bg-gradient-to-r from-primary-700 to-primary-800 text-white shadow-lg sticky top-0 z-50">
    <div class="px-4 py-3 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <div class="bg-white/20 p-2 rounded-lg">
                <i class="fas fa-history"></i>
            </div>
            <div>
                <h1 class="font-bold text-base">Riwayat Peminjaman</h1>
                <p class="text-xs text-primary-200"><?= session()->get('nama'); ?></p>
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
    
    <!-- Statistik Ringkas -->
    <div class="grid grid-cols-2 gap-3 mb-4">
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-primary-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Total Peminjaman</p>
                    <p class="text-xl font-bold text-primary-700"><?= count($riwayat) ?></p>
                </div>
                <div class="bg-primary-100 p-2 rounded-lg">
                    <i class="fas fa-clipboard-list text-primary-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-accent-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 mb-1">Sedang Dipinjam</p>
                    <p class="text-xl font-bold text-accent-700">
                        <?= array_reduce($riwayat, function($carry, $item) {
                            return $carry + ($item['status'] === 'dipinjam' ? 1 : 0);
                        }, 0) ?>
                    </p>
                </div>
                <div class="bg-accent-100 p-2 rounded-lg">
                    <i class="fas fa-tools text-accent-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Status -->
    <div class="bg-white p-4 rounded-2xl shadow-sm mb-4 border border-gray-100">
        <div class="flex overflow-x-auto pb-2 hide-scrollbar space-x-2">
            <button class="flex-shrink-0 px-3 py-1.5 bg-primary-100 text-primary-700 rounded-full text-xs font-medium active:bg-primary-200">
                Semua
            </button>
            <button class="flex-shrink-0 px-3 py-1.5 bg-yellow-100 text-yellow-700 rounded-full text-xs font-medium active:bg-yellow-200">
                Menunggu
            </button>
            <button class="flex-shrink-0 px-3 py-1.5 bg-blue-100 text-blue-700 rounded-full text-xs font-medium active:bg-blue-200">
                Dipinjam
            </button>
            <button class="flex-shrink-0 px-3 py-1.5 bg-green-100 text-green-700 rounded-full text-xs font-medium active:bg-green-200">
                Dikembalikan
            </button>
            <button class="flex-shrink-0 px-3 py-1.5 bg-red-100 text-red-700 rounded-full text-xs font-medium active:bg-red-200">
                Ditolak
            </button>
        </div>
    </div>

    <!-- Daftar Riwayat -->
    <div class="space-y-3">
        <?php if(empty($riwayat)): ?>
            <!-- Empty State -->
            <div class="text-center py-12">
                <div class="bg-gradient-to-br from-gray-100 to-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-history text-3xl text-gray-400"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-700 mb-2">Belum ada riwayat</h3>
                <p class="text-gray-500 text-sm">Mulai pinjam alat pertama Anda!</p>
                <a href="/siswa/peminjaman" class="mt-4 inline-block bg-gradient-to-r from-primary-500 to-primary-600 text-white px-6 py-2.5 rounded-xl font-medium text-sm hover:shadow-md transition-all duration-200">
                    Pinjam Alat Sekarang
                </a>
            </div>
        <?php else: ?>
            <?php foreach($riwayat as $r): ?>
                <div class="card-tap bg-white p-5 rounded-2xl shadow-sm active:shadow border border-gray-100">
                    <!-- Header Card -->
                    <div class="flex justify-between items-start mb-3">
                        <div class="flex-1">
                            <div class="flex items-center mb-1">
                                <div class="bg-gradient-to-br from-primary-100 to-primary-50 p-2 rounded-lg mr-3">
                                    <i class="fas fa-tools text-primary-600"></i>
                                </div>
                                <h3 class="font-bold text-gray-800 text-base"><?= esc($r['nama_alat']) ?></h3>
                            </div>
                            <div class="ml-11">
                                <span class="text-xs text-gray-500">
                                    <i class="far fa-calendar mr-1"></i>
                                    <?= date('d M Y', strtotime($r['jam_pinjam'])) ?>
                                </span>
                            </div>
                        </div>
                        
                        <!-- Status Badge -->
                        <?php
                            $statusClass = match($r['status']) {
                                'menunggu' => 'status-menunggu',
                                'dipinjam' => 'status-dipinjam',
                                'ditolak' => 'status-ditolak',
                                'dikembalikan' => 'status-dikembalikan',
                                default => 'bg-gray-100 text-gray-700'
                            };
                        ?>
                        <div class="px-3 py-1.5 rounded-full text-xs font-semibold border <?= $statusClass ?>">
                            <?= ucfirst($r['status']) ?>
                        </div>
                    </div>
                    
                    <!-- Detail Row -->
                    <div class="grid grid-cols-2 gap-3 mt-3">
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Jam Pinjam</p>
                            <p class="text-sm font-medium text-gray-800">
                                <?= date('H:i', strtotime($r['jam_pinjam'])) ?>
                            </p>
                        </div>
                        
                        <div>
                            <p class="text-xs text-gray-500 mb-1">Jam Kembali</p>
                            <p class="text-sm font-medium text-gray-800">
                                <?= $r['jam_kembali'] ? date('H:i', strtotime($r['jam_kembali'])) : '-' ?>
                            </p>
                        </div>
                    </div>
                    
                    <!-- Keperluan -->
                    <div class="mt-3 pt-3 border-t border-gray-100">
                        <p class="text-xs text-gray-500 mb-1">Keperluan</p>
                        <p class="text-sm text-gray-800"><?= esc($r['keperluan']) ?></p>
                    </div>
                    
                    <!-- Action Button jika diperlukan -->
                    <?php if($r['status'] === 'dipinjam'): ?>
                        <div class="mt-4 pt-3 border-t border-gray-100">
                            <div class="flex space-x-2">
                                <button class="flex-1 bg-gradient-to-r from-accent-500 to-accent-600 text-white py-2 rounded-lg text-sm font-medium hover:shadow-sm transition-all duration-200">
                                    Minta Perpanjangan
                                </button>
                                <button class="flex-1 bg-gradient-to-r from-green-500 to-green-600 text-white py-2 rounded-lg text-sm font-medium hover:shadow-sm transition-all duration-200">
                                    Laporkan Masalah
                                </button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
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
        
        <a href="/siswa/riwayat" class="flex flex-col items-center text-primary-600 touch-target p-2 rounded-lg active:bg-primary-50">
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
    // Filter functionality
    document.querySelectorAll('.flex.overflow-x-auto button').forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            document.querySelectorAll('.flex.overflow-x-auto button').forEach(btn => {
                btn.classList.remove('bg-primary-200', 'text-primary-800');
                btn.classList.add('active:bg-primary-200');
            });
            
            // Add active class to clicked button
            this.classList.add('bg-primary-200', 'text-primary-800');
            this.classList.remove('active:bg-primary-200');
            
            const filter = this.textContent.toLowerCase();
            const cards = document.querySelectorAll('.card-tap');
            
            cards.forEach(card => {
                const status = card.querySelector('.px-3').textContent.toLowerCase();
                if (filter === 'semua' || status.includes(filter)) {
                    card.style.display = 'block';
                    setTimeout(() => {
                        card.classList.add('animate-fade-in-up');
                    }, 50);
                } else {
                    card.style.display = 'none';
                    card.classList.remove('animate-fade-in-up');
                }
            });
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
    
    // Animasi saat halaman dimuat
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.card-tap');
        cards.forEach((card, index) => {
            setTimeout(() => {
                card.style.opacity = 0;
                card.style.transform = 'translateY(10px)';
                card.style.transition = 'all 0.3s ease';
                
                setTimeout(() => {
                    card.style.opacity = 1;
                    card.style.transform = 'translateY(0)';
                }, index * 50);
            }, 100);
        });
    });
</script>

</body>
</html>