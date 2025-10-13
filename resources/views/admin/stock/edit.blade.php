@extends('admin.layout.app')
@section('title', 'Sesuaikan Stok - ' . $stock->product->name)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.stock.show', $stock->id) }}" class="text-gray-600 hover:text-gray-800">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
        </a>
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Penyesuaian Stok</h2>
            <p class="text-sm text-gray-600 mt-1">Tambah, kurangi, atau atur ulang jumlah stok</p>
        </div>
    </div>

    ---

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="flex items-center gap-4">
            <div class="w-20 h-20 bg-gray-200 rounded-lg flex-shrink-0 flex items-center justify-center overflow-hidden">
                @if($stock->product->image)
                    <img src="{{ asset('storage/'.$stock->product->image) }}" alt="{{ $stock->product->name }}" class="w-full h-full object-cover">
                @else
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                @endif
            </div>
            <div class="flex-1">
                <h3 class="text-lg font-semibold text-gray-900">{{ $stock->product->name }}</h3>
                <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-600">
                    <span>Kode: <span class="font-medium text-gray-900">{{ $stock->product->code }}</span></span>
                    <span>Kategori: <span class="font-medium text-gray-900">{{ $stock->product->category->name }}</span></span>
                    <span>Ruko: <span class="font-medium text-gray-900">{{ $stock->ruko->ruko_name }}</span></span>
                </div>
                <div class="mt-3 flex items-center gap-4">
                    <div class="px-4 py-2 bg-blue-50 rounded-lg">
                        <span class="text-sm text-gray-600">Stok Saat Ini:</span>
                        <span class="text-lg font-bold text-blue-600 ml-2">{{ number_format($stock->quantity) }}</span>
                        <span class="text-sm text-gray-600 ml-1">{{ $stock->product->unit }}</span>
                    </div>
                    <div class="px-4 py-2 bg-gray-50 rounded-lg">
                        <span class="text-sm text-gray-600">Stok Minimum:</span>
                        <span class="text-base font-medium text-gray-900 ml-2">{{ number_format($stock->product->min_stock) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    ---

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <form action="{{ route('admin.stock.update', $stock->id) }}" method="POST" x-data="stockAdjustment()">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-3">Tipe Penyesuaian</label>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <label class="relative flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-gray-50 transition" :class="adjustmentType === 'add' ? 'border-green-500 bg-green-50' : 'border-gray-300'">
                        <input type="radio" name="adjustment_type" value="add" x-model="adjustmentType" class="sr-only" required>
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg mr-3" :class="adjustmentType === 'add' ? 'bg-green-500' : 'bg-gray-300'">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Tambah Stok</p>
                            <p class="text-xs text-gray-600">Menambah jumlah stok</p>
                        </div>
                    </label>

                    <label class="relative flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-gray-50 transition" :class="adjustmentType === 'subtract' ? 'border-red-500 bg-red-50' : 'border-gray-300'">
                        <input type="radio" name="adjustment_type" value="subtract" x-model="adjustmentType" class="sr-only">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg mr-3" :class="adjustmentType === 'subtract' ? 'bg-red-500' : 'bg-gray-300'">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Kurangi Stok</p>
                            <p class="text-xs text-gray-600">Mengurangi jumlah stok</p>
                        </div>
                    </label>

                    <label class="relative flex items-center p-4 border-2 rounded-lg cursor-pointer hover:bg-gray-50 transition" :class="adjustmentType === 'set' ? 'border-blue-500 bg-blue-50' : 'border-gray-300'">
                        <input type="radio" name="adjustment_type" value="set" x-model="adjustmentType" class="sr-only">
                        <div class="flex items-center justify-center w-10 h-10 rounded-lg mr-3" :class="adjustmentType === 'set' ? 'bg-blue-500' : 'bg-gray-300'">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">Atur Ulang</p>
                            <p class="text-xs text-gray-600">Set jumlah stok baru</p>
                        </div>
                    </label>
                </div>
                @error('adjustment_type')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    <span x-show="adjustmentType === 'add'">Jumlah Stok yang Ditambahkan</span>
                    <span x-show="adjustmentType === 'subtract'">Jumlah Stok yang Dikurangi</span>
                    <span x-show="adjustmentType === 'set'">Jumlah Stok Baru</span>
                </label>
                <div class="relative">
                    <input type="number" name="quantity" x-model.number="quantity" min="0" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-lg font-semibold"
                        placeholder="Masukkan jumlah">
                    <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500">{{ $stock->product->unit }}</span>
                </div>
                @error('quantity')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 p-4 bg-gray-50 rounded-lg border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Perhitungan:</p>
                        <div class="flex items-center gap-2 text-lg">
                            <span class="font-semibold text-gray-900">{{ number_format($stock->quantity) }}</span>
                            <span x-show="adjustmentType === 'add'" class="text-green-600 font-medium">+</span>
                            <span x-show="adjustmentType === 'subtract'" class="text-red-600 font-medium">-</span>
                            <span x-show="adjustmentType === 'set'" class="text-blue-600 font-medium">→</span>
                            <span class="font-semibold" 
                                :class="adjustmentType === 'add' ? 'text-green-600' : (adjustmentType === 'subtract' ? 'text-red-600' : 'text-blue-600')"
                                x-text="formatNumber(quantity || 0)"></span>
                            <span x-show="adjustmentType !== 'set'" class="text-gray-600">=</span>
                            <span x-show="adjustmentType === 'set'" class="text-gray-600"></span>

                            <span class="font-bold text-xl" 
                                :class="newQuantity <= {{ $stock->product->min_stock }} ? 'text-orange-600' : 'text-green-600'"
                                x-text="formatNumber(newQuantity)">{{ number_format($stock->quantity) }}</span>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-600 mb-1">Status Baru:</p>
                        <span x-show="newQuantity == 0" class="px-3 py-1 text-sm font-medium rounded-full bg-red-100 text-red-800">
                            Habis
                        </span>
                        <span x-show="newQuantity > 0 && newQuantity <= {{ $stock->product->min_stock }}" class="px-3 py-1 text-sm font-medium rounded-full bg-orange-100 text-orange-800">
                            Rendah
                        </span>
                        <span x-show="newQuantity > {{ $stock->product->min_stock }}" class="px-3 py-1 text-sm font-medium rounded-full bg-green-100 text-green-800">
                            Tersedia
                        </span>
                    </div>
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (Opsional)</label>
                <textarea name="notes" rows="3"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    placeholder="Tambahkan catatan penyesuaian stok..."></textarea>
                @error('notes')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <button type="submit" class="flex-1 px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
                    Simpan Penyesuaian
                </button>
                <a href="{{ route('admin.stock.show', $stock->id) }}" class="flex-1 px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center font-medium">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function stockAdjustment() {
    return {
        // Default ke 'add' agar pengguna langsung bisa menambah stok tanpa memilih
        adjustmentType: 'add', 
        // Menggunakan x-model.number untuk memastikan quantity adalah angka
        quantity: 0, 
        currentStock: {{ $stock->quantity }},
        
        // Fungsi untuk memformat angka dengan pemisah ribuan
        formatNumber(number) {
            // Memastikan input adalah angka dan membulatkannya
            const num = Math.round(parseFloat(number));
            if (isNaN(num)) return '0';
            // Menggunakan toLocaleString untuk pemformatan ribuan (sesuai locale)
            return num.toLocaleString('id-ID'); 
        },

        get newQuantity() {
            // Menggunakan this.quantity karena sudah di-bind dengan x-model.number
            const qty = this.quantity; 

            if (this.adjustmentType === 'add') {
                return this.currentStock + qty;
            } else if (this.adjustmentType === 'subtract') {
                // Pastikan stok tidak menjadi negatif
                return Math.max(0, this.currentStock - qty);
            } else if (this.adjustmentType === 'set') {
                // Dalam mode 'set', stok baru adalah nilai yang dimasukkan
                return qty; 
            }
            return this.currentStock; // Fallback
        }
    }
}
</script>
@endsection