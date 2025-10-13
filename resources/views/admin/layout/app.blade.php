<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Ruko - {{ Auth::user()->ruko_name }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Navbar scrollable */
        .navbar-scroll {
            max-height: calc(100vh - 80px);
            overflow-y: auto;
            overflow-x: hidden;
        }
        
        /* Custom scrollbar untuk navbar */
        .navbar-scroll::-webkit-scrollbar {
            width: 6px;
        }
        
        .navbar-scroll::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .navbar-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e0;
            border-radius: 10px;
        }
        
        .navbar-scroll::-webkit-scrollbar-thumb:hover {
            background: #a0aec0;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar-transition fixed left-0 top-0 h-full w-64 bg-white shadow-xl z-50 transform -translate-x-full lg:translate-x-0">
        <!-- Logo -->
        <div class="flex items-center justify-between p-6 border-b border-gray-200">
            <div class="flex items-center overflow-hidden sidebar-text">
                <div class="w-10 h-10 rounded-full bg-gradient-to-r from-primary-500 to-emerald-600 flex items-center justify-center flex-shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div class="logo-text ml-3 sidebar-text">
                    <h1 class="text-lg font-bold text-gray-800 whitespace-nowrap">{{ config('app.name') }}</h1>
                </div>
            </div>
            
            <!-- Desktop Collapse Button -->
            <button id="collapse-btn" class="hidden lg:block p-1 rounded-lg hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5 text-gray-600 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>
        </div>

        <!-- Navigation - Dengan Scroll -->
        <div class="navbar-scroll">
            @include('admin.layout.navbar')
        </div>
    </div>

    <!-- Main Content -->
    <div id="main-content" class="content-full min-h-screen transition-all duration-300">
        <!-- Header/Navbar -->
        @include('admin.layout.header')

        <!-- Content -->
        <main class="p-6">
            <div id="searchPopup" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden items-center justify-center p-4">
                <div class="bg-white rounded-lg w-full max-w-md p-4 shadow-xl transform transition-all">
                    <!-- Header Popup -->
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">Pencarian</h3>
                        <button id="closePopup" class="p-1 hover:bg-gray-100 rounded-lg transition">
                            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                    
                    <!-- Search Input di Popup -->
                    <div class="flex items-center bg-gray-100 rounded-lg px-4 py-3">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input 
                            type="text" 
                            id="searchInput"
                            placeholder="Cari..." 
                            class="ml-2 bg-transparent border-none focus:outline-none text-base w-full"
                            autofocus
                        >
                    </div>
                </div>
            </div>
            <div class="pt-12 md:pt-4">
                @yield('content')
            </div>
            
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const collapseBtn = document.getElementById('collapse-btn');
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const sidebarOverlay = document.getElementById('sidebar-overlay');
            const collapseArrow = collapseBtn?.querySelector('svg');
            const userMenuBtn = document.getElementById('user-menu-btn');
            const userDropdown = document.getElementById('user-dropdown');
            const userMenuArrow = document.getElementById('user-menu-arrow');

            // Load sidebar state dari sessionStorage
            const sidebarCollapsed = sessionStorage.getItem('sidebarCollapsed') === 'true';
            
            // Terapkan state sidebar saat halaman dimuat
            if (sidebarCollapsed) {
                sidebar.classList.add('sidebar-collapsed');
                collapseArrow?.classList.add('rotate-180');
                mainContent.classList.remove('content-full');
                mainContent.classList.add('content-shifted');
            }

            // Dropdown menu toggles
            const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
            
            dropdownToggles.forEach(toggle => {
                toggle.addEventListener('click', (e) => {
                    e.preventDefault();
                    
                    // Jangan buka dropdown jika sidebar collapsed
                    if (sidebar.classList.contains('sidebar-collapsed')) {
                        return;
                    }
                    
                    const dropdownContent = toggle.nextElementSibling;
                    const arrow = toggle.querySelector('svg:last-child');
                    const isOpen = !dropdownContent.classList.contains('hidden');
                    
                    // Tutup semua dropdown lain
                    document.querySelectorAll('.dropdown-content').forEach(content => {
                        if (content !== dropdownContent) {
                            content.classList.add('hidden');
                        }
                    });
                    
                    document.querySelectorAll('.dropdown-toggle svg:last-child').forEach(svg => {
                        if (svg !== arrow) {
                            svg.style.transform = 'rotate(0deg)';
                        }
                    });
                    
                    // Toggle dropdown saat ini
                    if (isOpen) {
                        dropdownContent.classList.add('hidden');
                        arrow.style.transform = 'rotate(0deg)';
                    } else {
                        dropdownContent.classList.remove('hidden');
                        arrow.style.transform = 'rotate(180deg)';
                    }
                });
            });

            // Desktop Sidebar Collapse/Expand dengan persistensi
            if (collapseBtn) {
                collapseBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('sidebar-collapsed');
                    collapseArrow.classList.toggle('rotate-180');
                    
                    // Simpan state ke sessionStorage
                    const isCollapsed = sidebar.classList.contains('sidebar-collapsed');
                    sessionStorage.setItem('sidebarCollapsed', isCollapsed);
                    
                    // Tutup semua dropdown saat collapse
                    if (isCollapsed) {
                        document.querySelectorAll('.dropdown-content').forEach(content => {
                            content.classList.add('hidden');
                        });
                        document.querySelectorAll('.dropdown-toggle svg:last-child').forEach(svg => {
                            svg.style.transform = 'rotate(0deg)';
                        });
                    }
                    
                    // Adjust main content margin
                    if (isCollapsed) {
                        mainContent.classList.remove('content-full');
                        mainContent.classList.add('content-shifted');
                    } else {
                        mainContent.classList.remove('content-shifted');
                        mainContent.classList.add('content-full');
                    }
                });
            }

            // Mobile Sidebar Toggle
            if (mobileMenuBtn) {
                mobileMenuBtn.addEventListener('click', () => {
                    sidebar.classList.toggle('-translate-x-full');
                    sidebarOverlay.classList.toggle('hidden');
                });
            }

            // Close sidebar when clicking overlay
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', () => {
                    sidebar.classList.add('-translate-x-full');
                    sidebarOverlay.classList.add('hidden');
                });
            }

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', (event) => {
                const isMobile = window.innerWidth < 1024;
                const isSidebarVisible = !sidebar.classList.contains('-translate-x-full');
                const isClickInsideSidebar = sidebar.contains(event.target);
                const isClickInsideMobileBtn = mobileMenuBtn?.contains(event.target);

                if (isMobile && isSidebarVisible && !isClickInsideSidebar && !isClickInsideMobileBtn) {
                    sidebar.classList.add('-translate-x-full');
                    sidebarOverlay.classList.add('hidden');
                }
            });

            // User Menu Dropdown
            if (userMenuBtn && userDropdown) {
                userMenuBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const isHidden = userDropdown.classList.contains('hidden');
                    
                    if (isHidden) {
                        userDropdown.classList.remove('hidden');
                        setTimeout(() => {
                            userDropdown.classList.remove('opacity-0', 'scale-95');
                            userDropdown.classList.add('opacity-100', 'scale-100');
                        }, 10);
                        userMenuArrow.style.transform = 'rotate(180deg)';
                    } else {
                        userDropdown.classList.remove('opacity-100', 'scale-100');
                        userDropdown.classList.add('opacity-0', 'scale-95');
                        setTimeout(() => {
                            userDropdown.classList.add('hidden');
                        }, 200);
                        userMenuArrow.style.transform = 'rotate(0deg)';
                    }
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', (e) => {
                    if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                        userDropdown.classList.remove('opacity-100', 'scale-100');
                        userDropdown.classList.add('opacity-0', 'scale-95');
                        setTimeout(() => {
                            userDropdown.classList.add('hidden');
                        }, 200);
                        userMenuArrow.style.transform = 'rotate(0deg)';
                    }
                });

                userDropdown.addEventListener('click', (e) => {
                    e.stopPropagation();
                });
            }
        });
    </script>
    
    <script>
        const searchBtn = document.getElementById('searchBtn');
        const searchPopup = document.getElementById('searchPopup');
        const closePopup = document.getElementById('closePopup');
        const searchInput = document.getElementById('searchInput');

        // Buka popup
        searchBtn.addEventListener('click', () => {
            searchPopup.classList.remove('hidden');
            searchPopup.classList.add('flex');
            setTimeout(() => searchInput.focus(), 100);
        });

        // Tutup popup dengan tombol close
        closePopup.addEventListener('click', () => {
            searchPopup.classList.add('hidden');
            searchPopup.classList.remove('flex');
        });

        // Tutup popup dengan klik di luar area popup
        searchPopup.addEventListener('click', (e) => {
            if (e.target === searchPopup) {
                searchPopup.classList.add('hidden');
                searchPopup.classList.remove('flex');
            }
        });

        // Tutup popup dengan tombol ESC
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                searchPopup.classList.add('hidden');
                searchPopup.classList.remove('flex');
            }
        });
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>
</html>