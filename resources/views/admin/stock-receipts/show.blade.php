@extends('admin.layout.app')

@section('content')
<div class="container mx-auto max-w-6xl">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Detail Penerimaan Barang</h1>
                <p class="text-gray-600 mt-1">{{ $receipt->receipt_number }}</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.stock-receipts.index') }}" 
                   class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                    Kembali
                </a>
                
                @if($receipt->status == 'draft')
                <a href="{{ route('admin.stock-receipts.edit', $receipt->id) }}" 
                   class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition">
                    Edit
                </a>
                
                <form action="{{ route('admin.stock-receipts.complete', $receipt->id) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" 
                            onclick="return confirm('Selesaikan penerimaan ini?')"
                            class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        Selesaikan
                    </button>
                </form>

                <form action="{{ route('admin.stock-receipts.cancel', $receipt->id) }}" method="POST" class="inline">
                    @csrf
                    @method('PATCH')
                    <button type="submit" 
                            onclick="return confirm('Batalkan penerimaan ini?')"
                            class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                        Batalkan
                    </button>
                </form>
                @endif

                <button onclick="window.print()" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak
                </button>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
        {{ session('success') }}
    </div>
    @endif

    <!-- Receipt Information -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Penerimaan</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">No. Penerimaan</label>
                <p class="text-gray-900 font-semibold">{{ $receipt->receipt_number }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Status</label>
                <div>
                    @if($receipt->status == 'draft')
                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                        Draft
                    </span>
                    @elseif($receipt->status == 'completed')
                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                        Selesai
                    </span>
                    @else
                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">
                        Dibatalkan
                    </span>
                    @endif
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Tanggal Penerimaan</label>
                <p class="text-gray-900">{{ \Carbon\Carbon::parse($receipt->receipt_date)->format('d F Y') }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Nama Supplier</label>
                <p class="text-gray-900 font-semibold">{{ $receipt->supplier_name }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Ruko/Pusat</label>
                <p class="text-gray-900">{{ $receipt->ruko->ruko_name ?? $receipt->ruko->name }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-600 mb-1">Dibuat Oleh</label>
                <p class="text-gray-900">{{ $receipt->creator->name }}</p>
                <p class="text-sm text-gray-500">{{ $receipt->created_at->format('d M Y H:i') }}</p>
            </div>

            @if($receipt->notes)
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-600 mb-1">Catatan</label>
                <p class="text-gray-900">{{ $receipt->notes }}</p>
            </div>
            @endif
        </div>
    </div>

    <!-- Items -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-6">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-800">Item Barang</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">No</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Produk</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Kategori</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase">Qty</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase">Harga Satuan</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($receipt->items as $index => $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $item->product->name }}</div>
                            <div class="text-sm text-gray-500">{{ $item->product->code }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            {{ $item->product->category->name }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 text-right">
                            {{ number_format($item->quantity) }} {{ $item->product->unit }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-900 text-right">
                            Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-900 text-right">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-right font-bold text-gray-800 text-lg">
                            Total:
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-gray-900 text-xl">
                            Rp {{ number_format($receipt->total_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Item</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $receipt->items->count() }}</h3>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Quantity</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $receipt->items->sum('quantity') }}</h3>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-600 text-sm">Total Nilai</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-1">
                        Rp {{ number_format($receipt->total_amount / 1000000, 1) }}jt
                    </h3>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .container, .container * {
            visibility: visible;
        }
        .container {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        button, .no-print {
            display: none !important;
        }
    }
</style>
@endsection