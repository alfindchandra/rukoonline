<nav class="mt-6">
            <div class="px-4 space-y-2">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="nav-link flex items-center px-4 py-3 text-primary-600 bg-green-50 rounded-lg group">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"/>
                    </svg>
                    <span class="sidebar-text ml-3">Dashboard</span>
                </a>
                <a href="{{ route('admin.products.index') }}" class="nav-link flex items-center px-4 py-3">
                    <svg class="w-5 h-5 flex-shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640"><!--!Font Awesome Pro v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license (Commercial License) Copyright 2025 Fonticons, Inc.--><path d="M240 64L320 64L320 120C320 133.3 330.7 144 344 144L424 144C437.3 144 448 133.3 448 120L448 64L528 64C554.5 64 576 85.5 576 112L576 528C576 554.5 554.5 576 528 576L419.2 576C427.4 561.9 432 545.5 432 528L432 368C442 354.6 448 338 448 320L448 288C448 243.8 412.2 208 368 208L192 208L192 112C192 85.5 213.5 64 240 64zM64 400L384 400L384 528C384 554.5 362.5 576 336 576L112 576C85.5 576 64 554.5 64 528L64 400zM80 256L368 256C385.7 256 400 270.3 400 288L400 320C400 337.7 385.7 352 368 352L80 352C62.3 352 48 337.7 48 320L48 288C48 270.3 62.3 256 80 256z"/></svg>
                    <span class="sidebar-text ml-3">Produk</span>
                </a>

                <!-- Penjualan Dropdown -->
                <!-- <div class="dropdown-menu">
                    <button class="dropdown-toggle nav-link flex items-center justify-between w-full px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-200 group">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="sidebar-text ml-3">Penjualan</span>
                        </div>
                        <svg class="w-4 h-4 sidebar-text transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="dropdown-content hidden ml-4 mt-2 space-y-1 sidebar-text">
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                           
                            Pencatatan Penjualan (POS)
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Daftar Transaksi
                        </a>
                    </div>
                </div> -->

                <!-- Pusat -->
                <div class="dropdown-menu">
                    <button class="dropdown-toggle nav-link flex items-center justify-between w-full px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-200 group">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="sidebar-text ml-3">Data Pusat</span>
                        </div>
                        <svg class="w-4 h-4 sidebar-text transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="dropdown-content hidden ml-4 mt-2 space-y-1 sidebar-text">
                        <a href="{{ route('admin.stock-receipts.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                           
                            Peneriamaan Barang
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Transfer Ke Ruko
                        </a>
                    </div>
                </div>

                <!-- Stok Dropdown -->
                <div class="dropdown-menu">
                    <button class="dropdown-toggle nav-link flex items-center justify-between w-full px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-200 group">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            <span class="sidebar-text ml-3">Stok</span>
                        </div>
                        <svg class="w-4 h-4 sidebar-text transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="dropdown-content hidden ml-4 mt-2 space-y-1 sidebar-text">
                        <a href="{{ route('admin.stock.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Stok Saat Ini
                        </a>
                        <a href="{{ route('admin.stock.receipts.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Penerimaan Barang
                        </a>
                        <a href="{{ route('admin.stock.transfers.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Transfer Antar Ruko
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Stock Penyesuaian
                        </a>
                    </div>
                </div>

                <!-- Produk Dropdown -->
                <!-- <div class="dropdown-menu">
                    <button class="dropdown-toggle nav-link flex items-center justify-between w-full px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-200 group">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            <span class="sidebar-text ml-3">Produk</span>
                        </div>
                        <svg class="w-4 h-4 sidebar-text transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="dropdown-content hidden ml-4 mt-2 space-y-1 sidebar-text">
                        <a href="{{ route('admin.products.index') }}" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Daftar Produk
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Tambah Produk
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Kategori
                        </a>
                    </div>
                </div> -->

                <!-- Laporan Dropdown -->
                <div class="dropdown-menu">
                    <button class="dropdown-toggle nav-link flex items-center justify-between w-full px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-200 group">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span class="sidebar-text ml-3">Laporan</span>
                        </div>
                        <svg class="w-4 h-4 sidebar-text transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="dropdown-content hidden ml-4 mt-2 space-y-1 sidebar-text">
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Laporan Penjualan
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Laporan Ruko
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Laporan Kerusakan
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Laporan Shift
                        </a>
                    </div>
                </div>

                <!-- Pengaturan Dropdown -->
                <div class="dropdown-menu">
                    <button class="dropdown-toggle nav-link flex items-center justify-between w-full px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-lg transition duration-200 group">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span class="sidebar-text ml-3">Pengaturan</span>
                        </div>
                        <svg class="w-4 h-4 sidebar-text transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="dropdown-content hidden ml-4 mt-2 space-y-1 sidebar-text">
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Profil Ruko
                        </a>
                        <a href="#" class="flex items-center px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                            Ubah Kata Sandi
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full flex items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50 rounded-lg">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>