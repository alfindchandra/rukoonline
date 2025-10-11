@extends('admin.layout.app')
@section('title', 'Detail Transfer Antar Ruko')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Detail Transfer Antar Ruko</h2>
            <p class="text-sm text-gray-600 mt-1">{{ $transfer->transfer_number }}</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-2">
            <a href="{{ route('admin.stock.transfers.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center">
                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>
            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition text-center">
                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print
            </button>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
        {{ session('success') }}
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Info Section -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Header Info -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Informasi Transfer</h3>
                    @if($transfer->status == 'received')
                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-green-100 text-green-800">
                            Diterima
                        </span>
                    @elseif($transfer->status == 'in_transit')
                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-blue-100 text-blue-800">
                            Dalam Perjalanan
                        </span>
                    @elseif($transfer->status == 'pending')
                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-yellow-100 text-yellow-800">
                            Pending
                        </span>
                    @else
                        <span class="px-3 py-1 text-sm font-medium rounded-full bg-red-100 text-red-800">
                            Dibatalkan
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600">No. Transfer</p>
                        <p class="text-base font-semibold text-gray-900 mt-1">{{ $transfer->transfer_number }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Transfer</p>
                        <p class="text-base font-semibold text-gray-900 mt-1">{{ $transfer->transfer_date->format('d F Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Dari Ruko</p>
                        <div class="flex items-center mt-1">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-2">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <p class="text-base font-semibold text-gray-900">{{ $transfer->fromRuko->ruko_name }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Ke Ruko</p>
                        <div class="flex items-center mt-1">
                            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-2">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <p class="text-base font-semibold text-gray-900">{{ $transfer->toRuko->ruko_name }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Dibuat Oleh</p>
                        <p class="text-base font-semibold text-gray-900 mt-1">{{ $transfer->creator->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Dibuat</p>
                        <p class="text-base font-semibold text-gray-900 mt-1">{{ $transfer->created_at->format('d F Y H:i') }}</p>
                    </div>
                    @if($transfer->received_at)
                    <div>
                        <p class="text-sm text-gray-600">Diterima Oleh</p>
                        <p class="text-base font-semibold text-gray-900 mt-1">{{ $transfer->receiver->name ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Diterima</p>
                        <p class="text-base font-semibold text-gray-900 mt-1">{{ $transfer->received_at->format('d F Y H:i') }}</p>
                    </div>
                    @endif
                    @if($transfer->notes)
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-600">Catatan</p>
                        <p class="text-base text-gray-900 mt-1">{{ $transfer->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Items Table -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="p-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Daftar Item</h3>
                </div>

                <!-- Desktop View -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Jumlah Kirim</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Jumlah Terima</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach($transfer->items as $index => $item)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-gray-900">{{ $item->product->name }}</p>
                                    <p class="text-xs text-gray-500">{{ $item->product->code }}</p>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $item->product->category->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-semibold text-gray-900">
                                    {{ number_format($item->quantity) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-right font-semibold text-gray-900">
                                    {{ number_format($item->received_quantity) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if($item->quantity == $item->received_quantity)
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-green-100 text-green-800">
                                            Sesuai
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-orange-100 text-orange-800">
                                            Tidak Sesuai
                                        </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile View -->
                <div class="md:hidden divide-y divide-gray-200">
                    @foreach($transfer->items as $index => $item)
                    <div class="p-4">
                        <div class="flex items-start justify-between mb-2">
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-gray-900">{{ $item->product->name }}</p>
                                <p class="text-xs text-gray-500 mt-1">{{ $item->product->code }} • {{ $item->product->category->name }}</p>
                            </div>
                            <span class="text-xs font-medium text-gray-500 ml-2">#{{ $index + 1 }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3 mt-3 text-sm">
                            <div>
                                <span class="text-gray-600">Jumlah Kirim:</span>
                                <p class="font-semibold text-gray-900">{{ number_format($item->quantity) }}</p>
                            </div>
                            <div>
                                <span class="text-gray-600">Jumlah Terima:</span>
                                <p class="font-semibold text-gray-900">{{ number_format($item->received_quantity) }}</p>
                            </div>
                            <div class="col-span-2 pt-2 border-t border-gray-200">
                                @if($item->quantity == $item->received_quantity)
                                    <span class="text-xs font-medium text-green-800">✓ Sesuai</span>
                                @else
                                    <span class="text-xs font-medium text-orange-800">⚠ Tidak Sesuai</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Transfer Flow Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Alur Transfer</h3>
                <div class="space-y-3">
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center text-xs font-bold">
                            1
                        </div>
                        <div class="flex-1 ml-3">
                            <p class="text-sm font-medium text-gray-900">Dari Ruko</p>
                            <p class="text-xs text-gray-600">{{ $transfer->fromRuko->ruko_name }}</p>
                        </div>
                    </div>
                    <div class="ml-4 w-0.5 h-6 bg-gray-300"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full {{ $transfer->status == 'in_transit' ? 'bg-yellow-600' : 'bg-gray-400' }} text-white flex items-center justify-center text-xs font-bold">
                            2
                        </div>
                        <div class="flex-1 ml-3">
                            <p class="text-sm font-medium text-gray-900">Dalam Perjalanan</p>
                            <p class="text-xs text-gray-600">
                                @if($transfer->status == 'in_transit')
                                    Sedang dikirim...
                                @else
                                    Sudah dilalui
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="ml-4 w-0.5 h-6 bg-gray-300"></div>
                    <div class="flex items-center">
                        <div class="w-8 h-8 rounded-full {{ $transfer->status == 'received' ? 'bg-green-600' : 'bg-gray-400' }} text-white flex items-center justify-center text-xs font-bold">
                            3
                        </div>
                        <div class="flex-1 ml-3">
                            <p class="text-sm font-medium text-gray-900">Ke Ruko</p>
                            <p class="text-xs text-gray-600">{{ $transfer->toRuko->ruko_name }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                <h3 class="text-lg font-semibold mb-4">Ringkasan</h3>
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-purple-100">Total Item:</span>
                        <span class="font-bold text-xl">{{ $transfer->items->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-purple-100">Total Quantity:</span>
                        <span class="font-bold text-xl">{{ number_format($transfer->items->sum('quantity')) }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-purple-100">Total Terima:</span>
                        <span class="font-bold text-xl">{{ number_format($transfer->items->sum('received_quantity')) }}</span>
                    </div>
                    @if($transfer->items->sum('quantity') != $transfer->items->sum('received_quantity'))
                    <div class="pt-3 border-t border-purple-400">
                        <span class="text-purple-100 text-sm">Selisih:</span>
                        <span class="font-bold text-lg text-red-200">
                            @if($transfer->items->sum('received_quantity') < $transfer->items->sum('quantity'))
                                -{{ number_format($transfer->items->sum('quantity') - $transfer->items->sum('received_quantity')) }}
                            @else
                                +{{ number_format($transfer->items->sum('received_quantity') - $transfer->items->sum('quantity')) }}
                            @endif
                        </span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Actions Card -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Aksi</h3>
                <div class="space-y-2">
                    <button onclick="window.print()" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center justify-center text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                        </svg>
                        Print Dokumen
                    </button>
                    <button class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition flex items-center justify-center text-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Export PDF
                    </button>
                    @if($transfer->status != 'received' && $transfer->status != 'cancelled')
                    <form action="{{ route('admin.stock.transfers.cancel', $transfer->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan transfer ini?')">
                        @csrf
                        <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition flex items-center justify-center text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Batalkan Transfer
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            <!-- Status Info -->
            <div class="bg-gray-50 rounded-lg border border-gray-200 p-4">
                <h4 class="text-sm font-semibold text-gray-800 mb-2">Status Saat Ini</h4>
                <div class="flex items-center">
                    @if($transfer->status == 'received')
                        <div class="w-3 h-3 rounded-full bg-green-600 mr-2"></div>
                        <span class="text-sm text-gray-600">Transfer telah diterima oleh {{ $transfer->toRuko->ruko_name }}</span>
                    @elseif($transfer->status == 'in_transit')
                        <div class="w-3 h-3 rounded-full bg-blue-600 mr-2 animate-pulse"></div>
                        <span class="text-sm text-gray-600">Transfer sedang dalam perjalanan</span>
                    @elseif($transfer->status == 'pending')
                        <div class="w-3 h-3 rounded-full bg-yellow-600 mr-2"></div>
                        <span class="text-sm text-gray-600">Transfer menunggu pengiriman</span>
                    @else
                        <div class="w-3 h-3 rounded-full bg-red-600 mr-2"></div>
                        <span class="text-sm text-gray-600">Transfer telah dibatalkan</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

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
@endsection