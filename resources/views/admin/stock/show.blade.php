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

    {{-- ==== Informasi Produk ==== --}}
    @include('admin.stock.partials._product_info')

    {{-- ==== Kartu Status Stok ==== --}}
    @include('admin.stock.partials._stock_cards')

    {{-- ==== Navigasi Tab ==== --}}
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

    {{-- ==== Konten Overview ==== --}}
    @include('admin.stock.partials._overview')

    {{-- ==== Tab Riwayat ==== --}}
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
        <div class="hidden lg:block">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tipe</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Keterangan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Petugas</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                @forelse($stock->histories as $history)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $history->created_at->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                {{ $history->type === 'in' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $history->type === 'in' ? 'Masuk' : 'Keluar' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900">
                            {{ $history->type === 'in' ? '+' : '-' }}{{ number_format($history->quantity) }} {{ $stock->product->unit }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $history->description ?? '-' }}</td>
                        <td class="px-6 py-4 text-sm text-gray-700">{{ $history->user->name ?? 'System' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500 text-sm">Belum ada riwayat perubahan stok.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile View -->
        <div class="lg:hidden divide-y divide-gray-100">
            @forelse($stock->histories as $history)
                <div class="p-4 flex justify-between items-start">
                    <div>
                        <p class="font-semibold text-gray-900">{{ $history->type === 'in' ? 'Stok Masuk' : 'Stok Keluar' }}</p>
                        <p class="text-xs text-gray-500">{{ $history->created_at->format('d M Y H:i') }}</p>
                        <p class="text-sm text-gray-700 mt-1">{{ $history->description ?? '-' }}</p>
                    </div>
                    <span class="text-sm font-bold {{ $history->type === 'in' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $history->type === 'in' ? '+' : '-' }}{{ number_format($history->quantity) }}
                    </span>
                </div>
            @empty
                <p class="text-center text-gray-500 py-6 text-sm">Belum ada riwayat perubahan stok.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
