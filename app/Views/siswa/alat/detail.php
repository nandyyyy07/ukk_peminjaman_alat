<?php date_default_timezone_set('Asia/Jakarta'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Alat</title>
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
        
        input[type="time"]::-webkit-calendar-picker-indicator {
            filter: invert(0.5);
        }
        
        textarea {
            resize: none;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-primary-50 to-accent-50 min-h-screen pb-20 safe-area-bottom">

<!-- Header Modern -->
<header class="bg-gradient-to-r from-primary-700 to-primary-800 text-white shadow-lg sticky top-0 z-50">
    <div class="px-4 py-3 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <a href="/siswa/peminjaman" class="text-white touch-target p-2 rounded-lg active:bg-white/10">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="font-bold text-base">Pinjam Alat</h1>
                <p class="text-xs text-primary-200">Ajukan peminjaman</p>
            </div>
        </div>
        <div class="text-xs font-medium bg-white/10 px-2 py-1 rounded-full">
            <?= session()->get('nama'); ?>
        </div>
    </div>
</header>

<!-- Container Utama -->
<main class="p-4 w-full animate-fade-in-up">
    <?php
$hari = date('N'); // 1=Senin, 7=Minggu
$jam  = date('H:i');

$mulai = '06:30';
$selesai = '15:00';

$jamOperasional = ($hari < 6 && $jam >= $mulai && $jam <= $selesai);
?>

<?php if (!$jamOperasional): ?>
<div class="bg-yellow-50 border border-yellow-200 text-yellow-800 p-4 rounded-2xl mb-4 shadow-sm flex items-start">
    <i class="fas fa-clock text-yellow-600 mr-3 mt-1"></i>
    <div class="text-sm">
        <p class="font-semibold">Di luar jam peminjaman</p>
        <p>Peminjaman hanya bisa dilakukan <b>Senin–Jumat, 06:30–15:00</b></p>
    </div>
</div>
<?php endif; ?>

    <!-- Informasi Alat -->
    <div class="bg-white p-5 rounded-2xl shadow-md mb-4 border border-primary-100">

    <!-- FOTO ALAT -->
    <div class="mb-4">
        <?php if (!empty($alat['foto']) && file_exists(FCPATH . 'uploads/alat/' . $alat['foto'])): ?>
            <img src="<?= base_url('uploads/alat/' . $alat['foto']) ?>"
                 class="w-full h-48 object-cover rounded-2xl shadow-sm border border-gray-200">
        <?php else: ?>
            <div class="w-full h-48 flex items-center justify-center bg-gradient-to-br from-primary-100 to-primary-50 rounded-2xl">
                <i class="fas fa-tools text-5xl text-primary-400"></i>
            </div>
        <?php endif; ?>
    </div>

    <!-- INFO ALAT -->
    <div>
        <h1 class="text-xl font-bold text-gray-800 mb-2"><?= esc($alat['nama_alat']) ?></h1>

                <!-- Status Stok -->
                <div class="flex items-center space-x-3 mt-3">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full <?= $alat['stok'] > 0 ? 'bg-green-500' : 'bg-red-500' ?> mr-2"></div>
                        <span class="text-sm font-medium <?= $alat['stok'] > 0 ? 'text-green-700' : 'text-red-700' ?>">
                            <?= $alat['stok'] > 0 ? $alat['stok'].' stok tersedia' : 'Stok habis' ?>
                        </span>
                    </div>
                    
                    <div class="flex items-center">
                        <i class="fas fa-clipboard-check text-gray-400 text-sm mr-2"></i>
                        <span class="text-sm text-gray-600"><?= esc($alat['kondisi']) ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Keterangan -->
        <?php if (!empty($alat['keterangan'])): ?>
            <div class="mt-4 pt-4 border-t border-gray-100">
                <h3 class="text-sm font-semibold text-gray-700 mb-2 flex items-center">
                    <i class="fas fa-info-circle mr-2 text-primary-500"></i>
                    Keterangan
                </h3>
                <p class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg">
                    <?= esc($alat['keterangan']) ?>
                </p>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($alat['stok'] > 0): ?>
        <!-- Form Peminjaman -->
        <form action="/siswa/pinjam" method="post" class="space-y-4">
            <input type="hidden" name="id_alat" value="<?= esc($alat['id_alat']) ?>">
            
            <!-- Informasi Waktu -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-accent-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-clock mr-2 text-accent-500"></i>
                    Waktu Peminjaman
                </h3>
                
                <div class="space-y-4">
                    <!-- Jam Pinjam (Auto) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-play-circle mr-1 text-green-500"></i>
                            Jam Pinjam 
                        </label>
                        <div class="flex items-center bg-gray-50 border border-gray-200 rounded-xl p-3">
                            <i class="fas fa-calendar-alt text-gray-400 mr-3"></i>
                            <div>
                                <p class="font-medium text-gray-800"><?= date('d M Y') ?></p>
                                <p class="text-2xl font-bold text-primary-600"><?= date('H:i') ?></p>
                            </div>
                            <div class="ml-auto">
                                <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full">
                                    <i class="fas fa-check mr-1"></i> Auto
                                </span>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1 ml-1">Waktu saat ini berdasarkan server</p>
                    </div>
                    
                    <!-- Jam Kembali -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="fas fa-stop-circle mr-1 text-blue-500"></i>
                            Jam Kembali
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <i class="fas fa-calendar-times absolute left-3 top-3 text-gray-400"></i>
                            <input type="time" 
                                   name="jam_kembali" 
                                   required 
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent text-lg"
                                   min="<?= date('H:i', strtotime('+1 hour')) ?>"
                                   value="<?= date('H:i', strtotime('+2 hours')) ?>">
                        </div>
                        
                    </div>
                </div>
            </div>
            
            <!-- Keperluan -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border border-secondary-100">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-edit mr-2 text-secondary-500"></i>
                    Keperluan Peminjaman
                </h3>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-sticky-note mr-1"></i>
                        Jelaskan keperluan Anda
                        <span class="text-red-500 ml-1">*</span>
                    </label>
                    <div class="relative">
                        <i class="fas fa-pen absolute left-3 top-3 text-gray-400"></i>
                        <textarea name="keperluan" 
                                  required 
                                  rows="4"
                                  placeholder=""
                                  class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent"></textarea>
                    </div>
                    <div class="flex justify-between mt-1">
                        <p class="text-xs text-gray-500">Minimal 10 karakter</p>
                        <p class="text-xs text-gray-500">Maksimal 500 karakter</p>
                    </div>
                </div>
            </div>
            

           <button type="submit"
    <?= !$jamOperasional ? 'disabled' : '' ?>
    class="w-full 
    <?= !$jamOperasional 
        ? 'bg-gray-400 cursor-not-allowed' 
        : 'bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700' ?> 
    text-white py-4 rounded-2xl font-bold text-lg shadow-lg hover:shadow-xl transition-all duration-200 active:scale-95 touch-target">

                <?php if ($jamOperasional): ?>
    <i class="fas fa-paper-plane mr-2"></i> Ajukan Peminjaman
<?php else: ?>
    <i class="fas fa-clock mr-2"></i> Di Luar Jam Peminjaman
<?php endif; ?>

            </button>
        </form>
    <?php else: ?>
        <!-- Stok Habis -->
        <div class="bg-gradient-to-r from-red-50 to-rose-50 border border-red-200 rounded-2xl p-5 text-center">
            <div class="mb-4">
                <div class="bg-gradient-to-br from-red-100 to-rose-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-times text-2xl text-red-600"></i>
                </div>
                <h3 class="text-lg font-bold text-red-800 mb-2">Stok Habis</h3>
                <p class="text-sm text-red-600">Maaf, alat ini sedang tidak tersedia untuk dipinjam.</p>
            </div>
            
            <div class="space-y-3">
                <a href="/siswa/peminjaman" 
                   class="block w-full bg-gradient-to-r from-primary-500 to-primary-600 text-white py-3 rounded-xl font-medium hover:shadow-md transition-all duration-200 touch-target">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Cari Alat Lain
                </a>
                
                <button onclick="window.location.reload()" 
                        class="block w-full bg-gradient-to-r from-gray-100 to-gray-200 text-gray-700 py-3 rounded-xl font-medium hover:shadow-sm transition-all duration-200 touch-target">
                    <i class="fas fa-redo mr-2"></i>
                    Cek Kembali Stok
                </button>
            </div>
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
    // Set minimum time for jam_kembali (1 hour from now)
    document.addEventListener('DOMContentLoaded', function() {
        const now = new Date();
        const minTime = new Date(now.getTime() + 60 * 60 * 1000); // 1 hour later
        
        const timeInput = document.querySelector('input[type="time"]');
        if (timeInput) {
            const minTimeString = minTime.getHours().toString().padStart(2, '0') + ':' + 
                                 minTime.getMinutes().toString().padStart(2, '0');
            timeInput.min = minTimeString;
            
            // Set default to 2 hours from now
            const defaultTime = new Date(now.getTime() + 2 * 60 * 60 * 1000);
            const defaultTimeString = defaultTime.getHours().toString().padStart(2, '0') + ':' + 
                                      defaultTime.getMinutes().toString().padStart(2, '0');
            timeInput.value = defaultTimeString;
        }
        
        // Character counter for keperluan
        const textarea = document.querySelector('textarea');
        if (textarea) {
            const charCounter = document.createElement('div');
            charCounter.className = 'text-xs text-gray-500 mt-1 text-right';
            charCounter.innerHTML = `<span id="charCount">0</span>/500 karakter`;
            textarea.parentNode.appendChild(charCounter);
            
            textarea.addEventListener('input', function() {
                const charCount = this.value.length;
                document.getElementById('charCount').textContent = charCount;
                
                if (charCount < 10) {
                    this.classList.add('border-red-300');
                    this.classList.remove('border-gray-300');
                } else {
                    this.classList.remove('border-red-300');
                    this.classList.add('border-gray-300');
                }
                
                if (charCount > 500) {
                    this.value = this.value.substring(0, 500);
                    document.getElementById('charCount').textContent = 500;
                }
            });
            
            // Trigger initial count
            textarea.dispatchEvent(new Event('input'));
        }
        
        // Form submission validation
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                const keperluan = form.querySelector('textarea').value;
                const jamKembali = form.querySelector('input[type="time"]').value;
                
                if (keperluan.length < 10) {
                    e.preventDefault();
                    alert('Keperluan harus minimal 10 karakter!');
                    return;
                }
                
                if (keperluan.length > 500) {
                    e.preventDefault();
                    alert('Keperluan maksimal 500 karakter!');
                    return;
                }
                
                if (!jamKembali) {
                    e.preventDefault();
                    alert('Harap pilih jam kembali!');
                    return;
                }
                
                // Show loading
                const button = form.querySelector('button[type="submit"]');
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Mengajukan...';
                button.disabled = true;
            });
        }
        
        // Touch feedback
        document.querySelectorAll('.touch-target').forEach(element => {
            element.addEventListener('touchstart', function() {
                this.classList.add('opacity-80');
            });
            
            element.addEventListener('touchend', function() {
                this.classList.remove('opacity-80');
            });
        });
    });
    function cekJamOperasionalRealtime() {
    const now = new Date();
    const hari = now.getDay(); // 0=Minggu, 6=Sabtu
    const menitSekarang = now.getHours() * 60 + now.getMinutes();

    const mulai = 6 * 60 + 30;
    const selesai = 15 * 60;

    const tombol = document.querySelector('button[type="submit"]');

    if (!tombol) return;

    if (hari === 0 || hari === 6 || menitSekarang < mulai || menitSekarang > selesai) {
        tombol.disabled = true;
        tombol.classList.remove('from-primary-500','to-primary-600');
        tombol.classList.add('bg-gray-400','cursor-not-allowed');
        tombol.innerHTML = '<i class="fas fa-clock mr-2"></i>Di Luar Jam Peminjaman';
    }
}

cekJamOperasionalRealtime();

</script>

</body>
</html>