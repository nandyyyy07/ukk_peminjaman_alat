<div class="sidebar">
    <!-- Header -->
    <div class="sidebar-header">
        <div class="app-info">
            <div class="app-name">Sistem Peminjaman</div>
            <div class="app-version">Admin Panel</div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <div class="space-y-1">
            <!-- Dashboard -->
            <a href="/admin/dashboard" class="sidebar-item group">
                <div class="sidebar-item-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </div>
                <span class="sidebar-item-text">Dashboard</span>
            </a>

            <!-- Data Alat -->
            <a href="/admin/alat" class="sidebar-item group">
                <div class="sidebar-item-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path>
                    </svg>
                </div>
                <span class="sidebar-item-text">Data Alat</span>
            </a>

            <!-- Data Siswa -->
            <a href="/admin/siswa" class="sidebar-item group">
                <div class="sidebar-item-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="5"></circle>
                        <path d="M20 21a8 8 0 1 0-16 0"></path>
                    </svg>
                </div>
                <span class="sidebar-item-text">Data Siswa</span>
            </a>

            <!-- Peminjaman -->
            <a href="/admin/peminjaman" class="sidebar-item group">
                <div class="sidebar-item-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                        <path d="M7 7h.01"></path>
                        <path d="M17 7h.01"></path>
                        <path d="M7 17h.01"></path>
                        <path d="M17 17h.01"></path>
                    </svg>
                </div>
                <span class="sidebar-item-text">Peminjaman</span>
            </a>

            <!-- Log Aktivitas -->
            <a href="/admin/log-aktivitas" class="sidebar-item group">
                <div class="sidebar-item-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 8v4l3 3"></path>
                        <circle cx="12" cy="12" r="10"></circle>
                    </svg>
                </div>
                <span class="sidebar-item-text">Log Aktivitas</span>
            </a>

            <!-- DROPDOWN LAPORAN -->
            <div class="sidebar-dropdown-container">
                <button class="sidebar-dropdown-btn group">
                    <div class="flex items-center">
                        <div class="sidebar-item-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M9 17v-6"></path>
                                <path d="M15 17V7"></path>
                                <path d="M12 17v-3"></path>
                                <path d="M4 21h16"></path>
                            </svg>
                        </div>
                        <span class="sidebar-item-text">Laporan</span>
                    </div>
                    <svg class="sidebar-dropdown-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </button>
                <div class="sidebar-dropdown-content">
                    <a href="/admin/siswa/laporan" class="sidebar-dropdown-item group">
                        <div class="sidebar-dropdown-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="8" r="5"></circle>
                                <path d="M20 21a8 8 0 1 0-16 0"></path>
                            </svg>
                        </div>
                        <span>Laporan Siswa</span>
                    </a>
                    <a href="/admin/peminjaman/laporan" class="sidebar-dropdown-item group">
                        <div class="sidebar-dropdown-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2"></rect>
                                <path d="M7 7h.01"></path>
                                <path d="M17 7h.01"></path>
                                <path d="M7 17h.01"></path>
                                <path d="M17 17h.01"></path>
                            </svg>
                        </div>
                        <span>Laporan Peminjaman</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Footer -->
    <div class="sidebar-footer">
        <a href="/logout" class="sidebar-logout-btn group">
            <div class="sidebar-logout-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </div>
            <span class="sidebar-logout-text">Logout</span>
        </a>
    </div>
</div>

<style>
    :root {
        --primary: #5c6bc0;
        --primary-dark: #3f4b9b;
        --primary-light: #e8eaf6;
        --danger: #e53e3e;
        --danger-light: #fed7d7;
        --gray-700: #2d3748;
        --gray-600: #4a5568;
        --gray-500: #718096;
        --gray-400: #a0aec0;
        --gray-300: #cbd5e0;
        --gray-200: #e2e8f0;
        --gray-100: #f7fafc;
        --gray-50: #f8fafc;
        --sidebar-width: 240px;
    }

    .sidebar {
        width: var(--sidebar-width);
        height: 100vh;
        background: white;
        border-right: 1px solid var(--gray-200);
        display: flex;
        flex-direction: column;
        position: fixed;
        left: 0;
        top: 0;
        z-index: 40;
    }

    .sidebar-header {
        padding: 1.5rem;
        border-bottom: 1px solid var(--gray-200);
    }

    .app-info {
        text-align: left;
    }

    .app-name {
        font-weight: 600;
        font-size: 1.125rem;
        color: var(--gray-700);
        line-height: 1.2;
    }

    .app-version {
        font-size: 0.75rem;
        color: var(--gray-500);
        margin-top: 0.25rem;
    }

    .sidebar-nav {
        flex: 1;
        padding: 1rem 0.75rem;
        overflow-y: auto;
    }

    .space-y-1 > * + * {
        margin-top: 0.25rem;
    }

    /* Sidebar Item Styles */
    .sidebar-item {
        display: flex;
        align-items: center;
        width: 100%;
        padding: 0.75rem 1rem;
        color: var(--gray-600);
        text-decoration: none;
        border-radius: 0.5rem;
        border-left: 3px solid transparent;
        transition: all 0.15s ease;
    }

    .sidebar-item:hover {
        background-color: var(--primary-light);
        color: var(--primary);
        border-left-color: var(--primary);
    }

    .sidebar-item.active {
        background-color: var(--primary-light);
        color: var(--primary);
        border-left-color: var(--primary);
        font-weight: 500;
    }

    .sidebar-item-icon {
        width: 1.25rem;
        height: 1.25rem;
        margin-right: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sidebar-item-icon svg {
        width: 100%;
        height: 100%;
    }

    .sidebar-item-text {
        font-size: 0.9375rem;
        font-weight: 500;
    }

    /* Dropdown Styles */
    .sidebar-dropdown-container {
        margin-top: 0.25rem;
    }

    .sidebar-dropdown-btn {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 0.75rem 1rem;
        background: transparent;
        border: none;
        border-radius: 0.5rem;
        color: var(--gray-600);
        border-left: 3px solid transparent;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .sidebar-dropdown-btn:hover {
        background-color: var(--primary-light);
        color: var(--primary);
        border-left-color: var(--primary);
    }

    .sidebar-dropdown-btn.active {
        background-color: var(--primary-light);
        color: var(--primary);
        border-left-color: var(--primary);
        font-weight: 500;
    }

    .sidebar-dropdown-btn.active .sidebar-dropdown-arrow {
        transform: rotate(180deg);
    }

    .sidebar-dropdown-arrow {
        width: 1rem;
        height: 1rem;
        color: currentColor;
        transition: transform 0.2s ease;
    }

    .sidebar-dropdown-content {
        margin-top: 0.25rem;
        margin-left: 2rem;
        background-color: white;
        border-radius: 0.375rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        border: 1px solid var(--gray-200);
        overflow: hidden;
        display: none;
    }

    .sidebar-dropdown-container.active .sidebar-dropdown-content {
        display: block;
        animation: slideDown 0.2s ease;
    }

    .sidebar-dropdown-item {
        display: flex;
        align-items: center;
        padding: 0.625rem 1rem;
        color: var(--gray-600);
        text-decoration: none;
        font-size: 0.875rem;
        border-left: 3px solid transparent;
        transition: all 0.15s ease;
    }

    .sidebar-dropdown-item:hover {
        background-color: var(--primary-light);
        color: var(--primary);
        border-left-color: var(--primary);
        padding-left: 1.25rem;
    }

    .sidebar-dropdown-item.active {
        background-color: var(--primary-light);
        color: var(--primary);
        border-left-color: var(--primary);
        font-weight: 500;
    }

    .sidebar-dropdown-icon {
        width: 1rem;
        height: 1rem;
        margin-right: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sidebar-dropdown-icon svg {
        width: 100%;
        height: 100%;
    }

    /* Footer Styles */
    .sidebar-footer {
        padding: 1.25rem 1.5rem;
        border-top: 1px solid var(--gray-200);
    }

    .sidebar-logout-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 0.75rem 1rem;
        background-color: var(--danger-light);
        color: var(--danger);
        border: 1px solid rgba(229, 62, 62, 0.15);
        border-radius: 0.5rem;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.15s ease;
    }

    .sidebar-logout-btn:hover {
        background-color: #fed7d7;
        border-color: rgba(229, 62, 62, 0.25);
    }

    .sidebar-logout-icon {
        width: 1.25rem;
        height: 1.25rem;
        margin-right: 0.625rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .sidebar-logout-icon svg {
        width: 100%;
        height: 100%;
    }

    .sidebar-logout-text {
        font-size: 0.9375rem;
    }

    /* Animations */
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Scrollbar Styling */
    .sidebar-nav::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar-nav::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .sidebar-nav::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 2px;
    }

    .sidebar-nav::-webkit-scrollbar-thumb:hover {
        background: #a1a1a1;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            width: 220px;
            transform: translateX(-100%);
        }
        
        .sidebar.active {
            transform: translateX(0);
        }
        
        .sidebar-dropdown-content {
            margin-left: 1.5rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Dropdown functionality
        const dropdownBtn = document.querySelector('.sidebar-dropdown-btn');
        const dropdownContainer = document.querySelector('.sidebar-dropdown-container');
        
        if (dropdownBtn) {
            dropdownBtn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                dropdownContainer.classList.toggle('active');
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!dropdownContainer.contains(e.target)) {
                    dropdownContainer.classList.remove('active');
                }
            });
            
            // Prevent dropdown from closing when clicking inside
            const dropdownContent = document.querySelector('.sidebar-dropdown-content');
            if (dropdownContent) {
                dropdownContent.addEventListener('click', function(e) {
                    e.stopPropagation();
                });
            }
        }
        
        // Add active class to current page
        const currentPath = window.location.pathname;
        const sidebarItems = document.querySelectorAll('.sidebar-item');
        const dropdownItems = document.querySelectorAll('.sidebar-dropdown-item');
        
        // Check regular sidebar items
        sidebarItems.forEach(item => {
            if (item.getAttribute('href') === currentPath) {
                item.classList.add('active');
            }
        });
        
        // Check dropdown items and mark active
        let isDropdownActive = false;
        dropdownItems.forEach(item => {
            if (item.getAttribute('href') === currentPath) {
                item.classList.add('active');
                isDropdownActive = true;
                
                // Open dropdown and mark button as active
                if (dropdownContainer && dropdownBtn) {
                    dropdownContainer.classList.add('active');
                    dropdownBtn.classList.add('active');
                }
            }
        });
        
        // Mark dropdown button as active if any child is active
        if (isDropdownActive && dropdownBtn) {
            dropdownBtn.classList.add('active');
        }
    });
</script>