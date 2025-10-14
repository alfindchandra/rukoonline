@extends('admin.layout.app')

@section('title', 'Buat Transfer Barang')

@section('content')
<div class="container mx-auto max-w-6xl">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center mb-2">
            <a href="{{ route('admin.stock.transfers.index') }}" class="text-gray-600 hover:text-gray-900">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1 class="text-2xl font-bold text-gray-800 ml-2">Buat Transfer Barang</h1>
        </div>
        <p class="text-gray-600">Transfer barang dari pusat atau antar ruko</p>
    </div>

    @if($errors->any())
    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('admin.stock.transfers.store') }}" method="POST" id="transferForm">
        @csrf

        <!-- Info Transfer -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Transfer</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Tipe Transfer -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tipe Transfer <span class="text-red-500">*</span>
                    </label>
                    <select name="transfer_type" id="transfer_type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="">Pilih Tipe Transfer</option>
                        <option value="pusat" {{ old('transfer_type') == 'pusat' ? 'selected' : '' }}>Dari Pusat</option>
                        <option value="ruko" {{ old('transfer_type') == 'ruko' ? 'selected' : '' }}>Antar Ruko</option>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Pilih "Dari Pusat" untuk transfer dari gudang pusat, atau "Antar Ruko" untuk transfer antar cabang</p>
                </div>

                <!-- Tanggal Transfer -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Transfer <span class="text-red-500">*</span>
                    </label>
                    <input type="date" name="transfer_date" value="{{ old('transfer_date', date('Y-m-d')) }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                </div>

                <!-- Ruko Asal -->
                <div id="fromRukoDiv" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Dari Ruko <span class="text-red-500">*</span>
                    </label>
                    <select name="from_ruko_id" id="from_ruko_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="">Pilih Ruko Asal</option>
                        @foreach($rukos as $ruko)
                        <option value="{{ $ruko->id }}" {{ old('from_ruko_id') == $ruko->id ? 'selected' : '' }}>
                            {{ $ruko->ruko_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Ruko Tujuan -->
                <div id="toRukoDiv">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Ke Ruko <span class="text-red-500">*</span>
                    </label>
                    <select name="to_ruko_id" id="to_ruko_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <option value="">Pilih Ruko Tujuan</option>
                        @foreach($rukos as $ruko)
                        <option value="{{ $ruko->id }}" {{ old('to_ruko_id') == $ruko->id ? 'selected' : '' }}>
                            {{ $ruko->ruko_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- Catatan -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                    <textarea name="notes" rows="3" placeholder="Catatan tambahan..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Item Produk -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Daftar Produk</h2>
                <button type="button" id="addItem" class="px-4 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                    <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Item
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full" id="itemsTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Stok Tersedia</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Jumlah Transfer</th>
                            <th class="px-4 py-2 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody" class="divide-y divide-gray-200">
                        <!-- Items will be added here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex justify-end space-x-3">
            <a href="{{ route('admin.stock.transfers.index') }}" class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                Batal
            </a>
            <button type="submit" class="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                Simpan Transfer
            </button>
        </div>
    </form>
</div>

<!-- Product Data -->
<script>
const products = @json($products);
let itemIndex = 0;

// Transfer Type Change Handler
document.getElementById('transfer_type').addEventListener('change', function() {
    const fromRukoDiv = document.getElementById('fromRukoDiv');
    const fromRukoSelect = document.getElementById('from_ruko_id');
    
    if (this.value === 'ruko') {
        fromRukoDiv.classList.remove('hidden');
        fromRukoSelect.required = true;
    } else {
        fromRukoDiv.classList.add('hidden');
        fromRukoSelect.required = false;
        fromRukoSelect.value = '';
    }
    
    // Clear items when type changes
    document.getElementById('itemsBody').innerHTML = '';
    itemIndex = 0;
});

// Add Item Row
document.getElementById('addItem').addEventListener('click', function() {
    const transferType = document.getElementById('transfer_type').value;
    if (!transferType) {
        alert('Pilih tipe transfer terlebih dahulu!');
        return;
    }
    
    if (transferType === 'ruko') {
        const fromRukoId = document.getElementById('from_ruko_id').value;
        if (!fromRukoId) {
            alert('Pilih ruko asal terlebih dahulu!');
            return;
        }
    }
    
    addItemRow();
});

function addItemRow(productId = '', quantity = '') {
    const transferType = document.getElementById('transfer_type').value;
    const fromRukoId = document.getElementById('from_ruko_id').value;
    
    const row = document.createElement('tr');
    row.className = 'item-row';
    row.innerHTML = `
        <td class="px-4 py-3">
            <select name="items[${itemIndex}][product_id]" required class="product-select w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500" onchange="updateStockInfo(this)">
                <option value="">Pilih Produk</option>
                ${products.map(p => `<option value="${p.id}" data-name="${p.name}" data-unit="${p.unit}" ${productId == p.id ? 'selected' : ''}>${p.name} - ${p.category.name}</option>`).join('')}
            </select>
        </td>
        <td class="px-4 py-3">
            <span class="stock-info text-sm text-gray-600">-</span>
        </td>
        <td class="px-4 py-3">
            <input type="number" name="items[${itemIndex}][quantity]" value="${quantity}" min="1" required class="quantity-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500" onchange="validateQuantity(this)">
        </td>
        <td class="px-4 py-3 text-center">
            <button type="button" onclick="removeItem(this)" class="text-red-600 hover:text-red-800">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        </td>
    `;
    document.getElementById('itemsBody').appendChild(row);
    itemIndex++;
}

function updateStockInfo(select) {
    const row = select.closest('tr');
    const stockInfo = row.querySelector('.stock-info');
    const quantityInput = row.querySelector('.quantity-input');
    const selectedOption = select.options[select.selectedIndex];
    
    if (!selectedOption.value) {
        stockInfo.textContent = '-';
        quantityInput.value = '';
        quantityInput.max = '';
        return;
    }
    
    const transferType = document.getElementById('transfer_type').value;
    
    if (transferType === 'pusat') {
        // Dari pusat = unlimited stock
        stockInfo.textContent = 'Unlimited';
        stockInfo.className = 'stock-info text-sm font-semibold text-green-600';
        quantityInput.max = '';
    } else if (transferType === 'ruko') {
        // Dari ruko = check stock
        const fromRukoId = document.getElementById('from_ruko_id').value;
        const productId = selectedOption.value;
        
        // You would need to fetch actual stock via AJAX
        // For now, we'll show a placeholder
        stockInfo.textContent = 'Checking...';
        stockInfo.className = 'stock-info text-sm text-gray-600';
        
        // Simulate stock check (in real implementation, use AJAX)
        setTimeout(() => {
            const mockStock = Math.floor(Math.random() * 100) + 10;
            stockInfo.textContent = `${mockStock} ${selectedOption.dataset.unit}`;
            stockInfo.className = 'stock-info text-sm font-semibold text-blue-600';
            quantityInput.max = mockStock;
        }, 500);
    }
}

function validateQuantity(input) {
    const max = input.max;
    if (max && parseInt(input.value) > parseInt(max)) {
        alert(`Jumlah tidak boleh melebihi stok yang tersedia (${max})`);
        input.value = max;
    }
}

function removeItem(button) {
    button.closest('tr').remove();
}

// Form validation
document.getElementById('transferForm').addEventListener('submit', function(e) {
    const itemsCount = document.querySelectorAll('.item-row').length;
    if (itemsCount === 0) {
        e.preventDefault();
        alert('Tambahkan minimal satu item produk!');
        return false;
    }
    
    const transferType = document.getElementById('transfer_type').value;
    if (transferType === 'ruko') {
        const fromRuko = document.getElementById('from_ruko_id').value;
        const toRuko = document.getElementById('to_ruko_id').value;
        
        if (fromRuko === toRuko) {
            e.preventDefault();
            alert('Ruko asal dan tujuan tidak boleh sama!');
            return false;
        }
    }
});
</script>
@endsection