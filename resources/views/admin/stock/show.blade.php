@extends('admin.layout.app')
@section('title', 'Detail Stok - ' . $stock->product->name)

@section('content')
<div class="space-y-6" x-data="{ tab: 'overview' }">
    <!-- Header dengan Breadcrumb -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div class="space-y-2">
            <!-- Breadcrumb -->
            <nav class="flex items-center space-x-2 text-sm text-gray-600">
                <a href="{{ route('admin.stock.index') }}" class="hover:text-blue-600 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </a>
                <span>/</span>
                <a href="{{ route('admin.stock.index') }}" class="hover:text-blue-600 transition">Stok</a>
                <span>/</span>
                <span class="text-gray-900 font-medium">Detail</span>
            </nav>

            <h2 class="text-2xl lg:text-3xl font-bold text-gray-900">Detail Stok Produk</h2>
            <p class="text-sm text-gray-600">Informasi lengkap dan riwayat perubahan stok</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <button onclick="window.print()"
                    class="px-4 py-2.5 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition flex items-center text-sm font-medium shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print
            </button>
            <a href="{{ route('admin.stock.edit', $stock->id) }}"
               class="px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 transition flex items-center text-sm font-medium shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                Sesuaikan Stok
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-gradient-to-r from-green-50 to-green-100 border-l-4 border-green-500 text-green-800 px-5 py-4 rounded-lg shadow-sm flex items-start"
             x-data="{ show: true }" x-show="show">
            <svg class="w-6 h-6 mr-3 flex-shrink-0 text-green-500" fill="none" stroke="currentColor"
                 viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="flex-1">
                <p class="font-medium">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-green-600 hover:text-green-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button> 
        </div>
    @endif

    {{-- Informasi Produk --}}
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
            <h3 class="text-lg font-bold text-white flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                Informasi Produk
            </h3>
        </div>
        
        <div class="p-6">
            <div class="flex flex-col lg:flex-row gap-6">
                <!-- Product Image -->
                <div class="lg:w-1/4">
                    @if($stock->product->image)
                        <img src="{{ asset('storage/' . $stock->product->image) }}" 
                             alt="{{ $stock->product->name }}"
                             class="w-full h-48 object-cover rounded-lg shadow-md">
                    @else
                        <div class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                </div>

                <!-- Product Details -->
                <div class="lg:w-3/4 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Kode Produk</label>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $stock->product->code }}</p>
                    </div>
                    
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Nama Produk</label>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $stock->product->name }}</p>
                    </div>
                    
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Kategori</label>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $stock->product->category->name }}</p>
                    </div>
                    
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Barcode</label>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $stock->product->barcode ?? '-' }}</p>
                    </div>
                    
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Lokasi (Ruko)</label>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $stock->ruko->name }}</p>
                    </div>
                    
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Satuan</label>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ $stock->product->unit }}</p>
                    </div>
                    
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Harga Jual</label>
                        <p class="text-sm font-medium text-gray-900 mt-1">Rp {{ number_format($stock->product->price, 0, ',', '.') }}</p>
                    </div>
                    
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase">Stok Minimal</label>
                        <p class="text-sm font-medium text-gray-900 mt-1">{{ number_format($stock->product->min_stock) }} {{ $stock->product->unit }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kartu Status Stok --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <!-- Stok Tersedia -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Stok Tersedia</p>
                    <h3 class="text-3xl font-bold mt-2">{{ number_format($stock->quantity) }}</h3>
                    <p class="text-green-100 text-xs mt-1">{{ $stock->product->unit }}</p>
                </div>
                <div class="bg-white/20 p-4 rounded-xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Nilai Stok -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Nilai Stok</p>
                    <h3 class="text-3xl font-bold mt-2">Rp {{ number_format($stock->quantity * $stock->product->price, 0, ',', '.') }}</h3>
                    <p class="text-blue-100 text-xs mt-1">Total nilai persediaan</p>
                </div>
                <div class="bg-white/20 p-4 rounded-xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Status Stok -->
        <div class="bg-gradient-to-br {{ $stock->quantity <= $stock->product->min_stock ? 'from-red-500 to-red-600' : 'from-purple-500 to-purple-600' }} rounded-2xl p-6 text-white shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-white/80 text-sm font-medium">Status Stok</p>
                    <h3 class="text-2xl font-bold mt-2">
                        @if($stock->quantity == 0)
                            Habis
                        @elseif($stock->quantity <= $stock->product->min_stock)
                            Rendah
                        @else
                            Aman
                        @endif
                    </h3>
                    <p class="text-white/80 text-xs mt-1">
                        @if($stock->quantity <= $stock->product->min_stock)
                            Perlu restock segera
                        @else
                            Stok dalam kondisi baik
                        @endif
                    </p>
                </div>
                <div class="bg-white/20 p-4 rounded-xl">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    {{-- Navigasi Tab --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-1">
        <nav class="flex space-x-1">
            <button @click="tab = 'overview'"
                    :class="tab === 'overview' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100'"
                    class="flex-1 px-4 py-3 rounded-lg font-medium text-sm transition-all duration-200 flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Overview
            </button>
            <button @click="tab = 'history'"
                    :class="tab === 'history' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100'"
                    class="flex-1 px-4 py-3 rounded-lg font-medium text-sm transition-all duration-200 flex items-center justify-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Riwayat Perubahan
            </button>
        </nav>
    </div>

    {{-- Tab Overview --}}
    <div x-show="tab === 'overview'" x-transition class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-teal-600 to-teal-700 px-6 py-4">
            <h3 class="text-lg font-bold text-white flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Informasi Tambahan
            </h3>
        </div>
        
        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-4">
                    <h4 class="font-semibold text-gray-900 text-sm uppercase tracking-wide">Informasi Harga</h4>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <label class="text-xs font-semibold text-gray-500 uppercase">Harga Modal</label>
                        <p class="text-lg font-bold text-gray-900 mt-1">
                            Rp {{ number_format($stock->product->cost_price ?? 0, 0, ',', '.') }}
                        </p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <label class="text-xs font-semibold text-gray-500 uppercase">Harga Jual</label>
                        <p class="text-lg font-bold text-gray-900 mt-1">
                            Rp {{ number_format($stock->product->price, 0, ',', '.') }}
                        </p>
                    </div>
                    
                    @if($stock->product->cost_price)
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <label class="text-xs font-semibold text-gray-500 uppercase">Margin Keuntungan</label>
                        <p class="text-lg font-bold text-green-600 mt-1">
                            Rp {{ number_format($stock->product->price - $stock->product->cost_price, 0, ',', '.') }}
                            <span class="text-sm">({{ number_format((($stock->product->price - $stock->product->cost_price) / $stock->product->cost_price) * 100, 1) }}%)</span>
                        </p>
                    </div>
                    @endif
                </div>
                
                <div class="space-y-4">
                    <h4 class="font-semibold text-gray-900 text-sm uppercase tracking-wide">Deskripsi Produk</h4>
                    
                    <div class="bg-gray-50 p-4 rounded-lg min-h-[150px]">
                        <p class="text-sm text-gray-700">
                            {{ $stock->product->description ?? 'Tidak ada deskripsi' }}
                        </p>
                    </div>
                    
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <label class="text-xs font-semibold text-gray-500 uppercase">Status Produk</label>
                        <p class="mt-2">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $stock->product->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $stock->product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tab Riwayat --}}
    <div x-show="tab === 'history'" x-transition class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-indigo-700 px-6 py-4">
            <h3 class="text-lg font-bold text-white flex items-center">
                <svg class="w-6 h-6 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Riwayat Perubahan Stok
            </h3>
        </div>

        <!-- Desktop View -->
        <div class="hidden lg:block overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tipe</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Perubahan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Stok Sebelum</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Stok Sesudah</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Keterangan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Petugas</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                @forelse($histories as $history)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-700 whitespace-nowrap">
                            {{ $history->created_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $typeLabels = [
                                    'add' => ['label' => 'Tambah', 'class' => 'bg-green-100 text-green-800'],
                                    'subtract' => ['label' => 'Kurang', 'class' => 'bg-red-100 text-red-800'],
                                    'set' => ['label' => 'Set', 'class' => 'bg-blue-100 text-blue-800'],
                                ];
                                $typeInfo = $typeLabels[$history->type] ?? ['label' => $history->type, 'class' => 'bg-gray-100 text-gray-800'];
                            @endphp
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $typeInfo['class'] }}">
                                {{ $typeInfo['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-bold whitespace-nowrap {{ $history->quantity_change >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $history->quantity_change >= 0 ? '+' : '' }}{{ number_format($history->quantity_change) }} {{ $stock->product->unit }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 whitespace-nowrap">
                            {{ number_format($history->quantity_before) }} {{ $stock->product->unit }}
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900 whitespace-nowrap">
                            {{ number_format($history->quantity_after) }} {{ $stock->product->unit }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">
                            {{ $history->notes ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700 whitespace-nowrap">
                            {{ $history->user->name ?? 'System' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-8">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-sm">Belum ada riwayat perubahan stok</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile View -->
        <div class="lg:hidden divide-y divide-gray-100">
            @forelse($histories as $history)
                <div class="p-4 space-y-2">
                    <div class="flex justify-between items-start">
                        <div>
                            @php
                                $typeLabels = [
                                    'add' => ['label' => 'Tambah', 'class' => 'bg-green-100 text-green-800'],
                                    'subtract' => ['label' => 'Kurang', 'class' => 'bg-red-100 text-red-800'],
                                    'set' => ['label' => 'Set', 'class' => 'bg-blue-100 text-blue-800'],
                                ];
                                $typeInfo = $typeLabels[$history->type] ?? ['label' => $history->type, 'class' => 'bg-gray-100 text-gray-800'];
                            @endphp
                            <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $typeInfo['class'] }}">
                                {{ $typeInfo['label'] }}
                            </span>
                        </div>
                        <span class="text-sm font-bold {{ $history->quantity_change >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $history->quantity_change >= 0 ? '+' : '' }}{{ number_format($history->quantity_change) }}
                        </span>
                    </div>
                    <div class="text-xs text-gray-500">
                        {{ $history->created_at->format('d M Y H:i') }}
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div>
                            <span class="text-gray-500">Sebelum:</span>
                            <span class="font-medium">{{ number_format($history->quantity_before) }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Sesudah:</span>
                            <span class="font-semibold">{{ number_format($history->quantity_after) }}</span>
                        </div>
                    </div>
                    @if($history->notes)
                    <div class="text-sm text-gray-700 bg-gray-50 p-2 rounded">
                        {{ $history->notes }}
                    </div>
                    @endif
                    <div class="text-xs text-gray-500">
                        oleh: {{ $history->user->name ?? 'System' }}
                    </div>
                </div>
            @empty
                <div class="p-8 text-center">
                    <div class="flex flex-col items-center justify-center text-gray-400">
                        <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <p class="text-sm">Belum ada riwayat perubahan stok</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($histories->hasPages())
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $histories->links() }}
        </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    @media print {
        .no-print {
            display: none !important;
        }
        
        body {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }
    }
</style>
@endpush
@endsection