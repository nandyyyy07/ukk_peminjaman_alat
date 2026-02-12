<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Peminjaman Alat</title>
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
                            500: '#d946ef',
                            600: '#c026d3',
                        },
                        accent: {
                            500: '#14b8a6',
                            600: '#0d9488',
                        },
                        dark: {
                            100: '#f5f5f5',
                            200: '#e5e5e5',
                            300: '#d4d4d4',
                            700: '#404040',
                            800: '#262626',
                            900: '#171717'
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
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            overflow-x: hidden;
        }

        .touch-target {
            min-height: 48px;
            min-width: 48px;
        }

        .card-shadow {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08), 0 2px 4px rgba(0,0,0,0.05);
        }

        .smooth-transition {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }

        .animate-float {
            animation: float 3s ease-in-out infinite;
        }

        /* Safe area untuk iPhone */
        .safe-top {
            padding-top: env(safe-area-inset-top);
        }
        
        .safe-bottom {
            padding-bottom: env(safe-area-inset-bottom);
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #0284c7;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-gradient-to-b from-primary-50 to-white min-h-screen safe-top safe-bottom">

    <!-- Header dengan Backdrop Blur (iOS Style) -->
    <header class="bg-white/80 backdrop-blur-sm sticky top-0 z-50 border-b border-primary-100">
        <div class="px-4 py-3 flex items-center justify-center">
            <div class="flex items-center space-x-3">
                <div class="bg-gradient-to-br from-primary-500 to-primary-600 p-2.5 rounded-xl shadow-sm">
                    <i class="fas fa-toolbox text-white text-sm"></i>
                </div>
                <h1 class="font-bold text-base text-primary-900 tracking-tight">Peminjaman Alat</h1>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 px-5 py-6 animate-fade-in-up">

        <!-- Hero Section -->
        <div class="text-center mb-8">
            <div class="relative mx-auto w-28 h-28 mb-6">
                <div class="absolute inset-0 bg-gradient-to-br from-primary-400 to-accent-500 rounded-3xl shadow-lg animate-float"></div>
                <div class="absolute inset-2 bg-gradient-to-br from-primary-500 to-accent-600 rounded-2xl flex items-center justify-center">
                    <i class="fas fa-tools text-white text-4xl"></i>
                </div>
                <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-secondary-500 rounded-full flex items-center justify-center shadow-md">
                    <i class="fas fa-bolt text-white text-xs"></i>
                </div>
            </div>
            
            <h2 class="text-2xl font-bold text-dark-800 mb-3">
                Selamat Datang 
            </h2>
            <p class="text-dark-600 text-sm leading-relaxed px-2 max-w-sm mx-auto">
                Sistem peminjaman alat praktik sekolah yang mudah, cepat, dan terorganisir.
            </p>
        </div>

        <!-- Login Button - Highlighted -->
        <div class="mb-10">
            <a href="/login/siswa"
               class="touch-target smooth-transition w-full bg-gradient-to-r from-primary-600 via-primary-500 to-primary-600 text-white py-3.5 rounded-2xl font-semibold text-center shadow-lg active:scale-[0.98] active:shadow-md flex items-center justify-center relative overflow-hidden group">
                <div class="absolute inset-0 bg-gradient-to-r from-primary-500 to-primary-600 opacity-0 group-hover:opacity-100 smooth-transition"></div>
                <span class="relative flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-3 text-lg"></i>
                    <span class="text-base">Masuk ke Akun Siswa</span>
                </span>
            </a>
            <p class="text-center text-xs text-dark-500 mt-3">
                Masuk menggunakan akun yang diberikan sekolah
            </p>
        </div>

        <!-- Feature Cards Grid -->
        <div class="mb-8">
            <h3 class="text-sm font-semibold text-dark-700 mb-4 uppercase tracking-wider px-2">Mengapa Menggunakan Sistem Ini?</h3>
            
            <div class="grid grid-cols-2 gap-3">
                <div class="bg-white rounded-xl p-4 card-shadow border border-primary-50 smooth-transition active:scale-[0.98]">
                    <div class="w-10 h-10 bg-primary-100 rounded-lg flex items-center justify-center mb-3">
                        <i class="fas fa-clock text-primary-600"></i>
                    </div>
                    <h4 class="font-semibold text-dark-800 text-xs mb-1">Cepat & Praktis</h4>
                    <p class="text-dark-500 text-[11px]">Pinjam alat dalam hitungan menit tanpa antre</p>
                </div>

                <div class="bg-white rounded-xl p-4 card-shadow border border-secondary-50 smooth-transition active:scale-[0.98]">
                    <div class="w-10 h-10 bg-secondary-100 rounded-lg flex items-center justify-center mb-3">
                        <i class="fas fa-history text-secondary-600"></i>
                    </div>
                    <h4 class="font-semibold text-dark-800 text-xs mb-1">Riwayat Lengkap</h4>
                    <p class="text-dark-500 text-[11px]">Semua peminjaman tersimpan rapi</p>
                </div>

                <div class="bg-white rounded-xl p-4 card-shadow border border-accent-50 smooth-transition active:scale-[0.98]">
                    <div class="w-10 h-10 bg-accent-100 rounded-lg flex items-center justify-center mb-3">
                        <i class="fas fa-shield-alt text-accent-600"></i>
                    </div>
                    <h4 class="font-semibold text-dark-800 text-xs mb-1">Data Aman</h4>
                    <p class="text-dark-500 text-[11px]">Profil dan riwayat terlindungi</p>
                </div>

                <div class="bg-white rounded-xl p-4 card-shadow border border-primary-50 smooth-transition active:scale-[0.98]">
                    <div class="w-10 h-10 bg-gradient-to-br from-primary-100 to-accent-100 rounded-lg flex items-center justify-center mb-3">
                        <i class="fas fa-bell text-primary-600"></i>
                    </div>
                    <h4 class="font-semibold text-dark-800 text-xs mb-1">Notifikasi</h4>
                    <p class="text-dark-500 text-[11px]">Pengingat pengembalian tepat waktu</p>
                </div>
            </div>
        </div>

        <!-- Info Box -->
        <div class="bg-gradient-to-r from-primary-50 to-accent-50 border border-primary-100 rounded-2xl p-4 mb-6">
            <div class="flex items-start space-x-3">
                <div class="bg-primary-500 text-white p-2 rounded-lg">
                    <i class="fas fa-info-circle text-sm"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-dark-800 text-sm mb-1">Informasi Penting</h4>
                    <p class="text-dark-600 text-xs">Pastikan kamu sudah mendapatkan akun login dari admin sekolah sebelum menggunakan sistem ini.</p>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="space-y-3">
            <a href="#" class="touch-target bg-white rounded-xl p-3 card-shadow border border-dark-100 smooth-transition active:scale-[0.98] flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-dark-100 p-2 rounded-lg mr-3">
                        <i class="fas fa-question-circle text-dark-600"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-dark-800 text-sm">Bantuan & Panduan</h4>
                        <p class="text-dark-500 text-xs">Cara menggunakan sistem</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-dark-300 text-sm"></i>
            </a>

            <a href="#" class="touch-target bg-white rounded-xl p-3 card-shadow border border-dark-100 smooth-transition active:scale-[0.98] flex items-center justify-between">
                <div class="flex items-center">
                    <div class="bg-dark-100 p-2 rounded-lg mr-3">
                        <i class="fas fa-phone-alt text-dark-600"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-dark-800 text-sm">Kontak Admin</h4>
                        <p class="text-dark-500 text-xs">Butuh bantuan lebih lanjut?</p>
                    </div>
                </div>
                <i class="fas fa-chevron-right text-dark-300 text-sm"></i>
            </a>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-5 border-t border-primary-100 bg-white/50">
        <div class="text-center">
            <div class="flex items-center justify-center space-x-4 mb-2">
                <a href="#" class="text-dark-400 hover:text-primary-600 smooth-transition">
                    <i class="fab fa-instagram text-sm"></i>
                </a>
                <a href="#" class="text-dark-400 hover:text-primary-600 smooth-transition">
                    <i class="fas fa-globe text-sm"></i>
                </a>
                <a href="#" class="text-dark-400 hover:text-primary-600 smooth-transition">
                    <i class="fas fa-envelope text-sm"></i>
                </a>
            </div>
            <p class="text-xs text-dark-500">
                © <?= date('Y'); ?> Sistem Peminjaman Alat Sekolah
            </p>
            <p class="text-[10px] text-dark-400 mt-1">
                Versi 2.0 • Mobile Optimized
            </p>
        </div>
    </footer>

    <!-- Floating Help Button -->
    <button onclick="window.location.href='#'" 
            class="fixed bottom-20 right-4 bg-gradient-to-r from-primary-500 to-primary-600 text-white p-3 rounded-full shadow-lg touch-target smooth-transition active:scale-95 z-40">
        <i class="fas fa-question text-sm"></i>
    </button>

    <script>
        // Efek ripple untuk tombol
        document.querySelectorAll('a, button').forEach(element => {
            element.addEventListener('touchstart', function() {
                this.classList.add('opacity-90');
            });
            
            element.addEventListener('touchend', function() {
                this.classList.remove('opacity-90');
            });
        });

        // Add loading state untuk tombol login
        const loginBtn = document.querySelector('a[href="/login"]');
        if (loginBtn) {
            loginBtn.addEventListener('click', function(e) {
                this.classList.add('opacity-80');
                this.innerHTML = '<span class="flex items-center"><i class="fas fa-spinner fa-spin mr-2"></i> Memuat...</span>';
            });
        }

        // Animasi saat scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                }
            });
        }, observerOptions);

        // Observe semua card
        document.querySelectorAll('.bg-white.rounded-xl').forEach(card => {
            observer.observe(card);
        });
    </script>
</body>
</html>