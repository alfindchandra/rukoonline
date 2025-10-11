@extends('admin.layout.app')
@section('title', 'Tambah Penerimaan Barang')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Tambah Penerimaan Barang</h2>
            <p class="text-sm text-gray-600 mt-1">Form penerimaan barang dari pusat atau supplier</p>
        </div>
        <a href="{{ route('admin.stock.receipts.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
            Kembali
        </a>
    </div>

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg">
        {{ session('error') }}
    </div>
    @endif

    <form action="{{ route('admin.stock.receipts.store') }}" method="POST" id="receiptForm">
        @csrf
        
        <!-- Header Info -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Penerimaan</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Source Selection -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Sumber Penerimaan <span class="text-red-500">*</span></label>
                    <div class="flex gap-4">
                        <label class="flex items-center">
                            <input type="radio" name="source" value="pusat" checked class="w-4 h-4 text-blue-600" onchange="updateSupplierField()">
                            <span class="ml-2 text-sm text-gray-700">
                                <svg class="w-5 h-5 inline mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                Dari Pusat
                            </span>
                        </label>
                        <label class="flex items-center">
                            <input type="radio" name="source" value="supplier" class="w-4 h-4 text-green-600" onchange="updateSupplierField()">
                            <span class="ml-2 text-sm text-gray-700">
                                <svg class="w-5 h-5 inline mr-1 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                Dari Supplier
                            </span>
                        </label>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ruko Tujuan <span class="text-red-500">*</span></label>
                    <select name="ruko_id" id="ruko_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Pilih Ruko</option>
                        @foreach($rukos as $ruko)
                            <option value="{{ $ruko->id }}" {{ old('ruko_id') == $ruko->id ? 'selected' : '' }}>
                                {{ $ruko->ruko_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('ruko_id')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Penerimaan <span class="text-red-500">*</span></label>
                    <input type="date" name="receipt_date" value="{{ old('receipt_date', date('Y-m-d')) }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('receipt_date')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div id="supplierField">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Supplier</label>
                    <input type="text" name="supplier_name" value="{{ old('supplier_name') }}" placeholder="Nama supplier" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    @error('supplier_name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Catatan tambahan (opsional)" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
            </div>

            <div id="sourceInfo" class="mt-4 p-3 bg-blue-50 border border-blue-200 rounded-lg">
                <p class="text-sm text-blue-800">ℹ️ Penerimaan dari <strong>Pusat</strong> akan mencatat stok masuk dari pusat distribusi</p>
            </div>
        </div>

        <!-- Items Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Daftar Item</h3>
                <button type="button" id="addItemBtn" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 transition">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Tambah Item
                </button>
            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto">
                <table class="w-full" id="itemsTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produk</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Harga Satuan</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subtotal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody" class="divide-y divide-gray-200">
                        <!-- Items will be added here dynamically -->
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-semibold text-gray-900">Total:</td>
                            <td class="px-4 py-3 font-bold text-gray-900" id="totalAmount">Rp 0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Mobile Items -->
            <div class="md:hidden" id="itemsMobile">
                <!-- Items will be added here for mobile -->
            </div>

            <div class="mt-4 text-right">
                <p class="text-sm text-gray-600">Total: <span class="font-bold text-lg text-gray-900" id="totalAmountMobile">Rp 0</span></p>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="flex flex-col sm:flex-row gap-3 justify-end">
            <a href="{{ route('admin.stock.receipts.index') }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-center">
                Batal
            </a>
            <button type="submit" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Simpan Penerimaan
            </button>
        </div>
    </form>
</div>

<!-- Product Data -->
<script>
const products = @json($products);
let itemCount = 0;

function formatRupiah(number) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(number);
}

function updateSupplierField() {
    const source = document.querySelector('input[name="source"]:checked').value;
    const supplierField = document.getElementById('supplierField');
    const sourceInfo = document.getElementById('sourceInfo');
    const supplierInput = document.querySelector('input[name="supplier_name"]');
    
    if (source === 'pusat') {
        supplierField.classList.add('hidden');
        supplierInput.value = '';
        sourceInfo.innerHTML = '<p class="text-sm text-blue-800">ℹ️ Penerimaan dari <strong>Pusat</strong> akan mencatat stok masuk dari pusat distribusi</p>';
    } else {
        supplierField.classList.remove('hidden');
        sourceInfo.innerHTML = '<p class="text-sm text-green-800">ℹ️ Penerimaan dari <strong>Supplier</strong> akan mencatat stok masuk dari supplier eksternal</p>';
    }
}

function addItem() {
    itemCount++;
    const itemHtml = `
        <tr class="item-row" data-index="${itemCount}">
            <td class="px-4 py-3">
                <select name="items[${itemCount}][product_id]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm product-select" required onchange="updatePrice(${itemCount})">
                    <option value="">Pilih Produk</option>
                    ${products.map(p => `<option value="${p.id}" data-price="${p.cost_price || p.price}">${p.name} - ${p.code}</option>`).join('')}
                </select>
            </td>
            <td class="px-4 py-3">
                <input type="number" name="items[${itemCount}][quantity]" min="1" value="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm quantity-input" onchange="calculateSubtotal(${itemCount})">
            </td>
            <td class="px-4 py-3">
                <input type="number" name="items[${itemCount}][unit_price]" min="0" step="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm price-input" onchange="calculateSubtotal(${itemCount})">
            </td>
            <td class="px-4 py-3">
                <span class="font-semibold subtotal-display">Rp 0</span>
            </td>
            <td class="px-4 py-3">
                <button type="button" onclick="removeItem(${itemCount})" class="text-red-600 hover:text-red-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </td>
        </tr>
    `;

    const mobileHtml = `
        <div class="border border-gray-200 rounded-lg p-4 mb-4 item-row-mobile" data-index="${itemCount}">
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Produk</label>
                    <select name="items[${itemCount}][product_id]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm product-select" required onchange="updatePrice(${itemCount})">
                        <option value="">Pilih Produk</option>
                        ${products.map(p => `<option value="${p.id}" data-price="${p.cost_price || p.price}">${p.name}</option>`).join('')}
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                        <input type="number" name="items[${itemCount}][quantity]" min="1" value="1" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm quantity-input" onchange="calculateSubtotal(${itemCount})">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
                        <input type="number" name="items[${itemCount}][unit_price]" min="0" step="0.01" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-sm price-input" onchange="calculateSubtotal(${itemCount})">
                    </div>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-gray-200">
                    <span class="text-sm text-gray-600">Subtotal:</span>
                    <span class="font-semibold text-gray-900 subtotal-display">Rp 0</span>
                </div>
                <button type="button" onclick="removeItem(${itemCount})" class="w-full px-3 py-2 bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition text-sm">
                    Hapus Item
                </button>
            </div>
        </div>
    `;

    document.getElementById('itemsBody').insertAdjacentHTML('beforeend', itemHtml);
    document.getElementById('itemsMobile').insertAdjacentHTML('beforeend', mobileHtml);
}

function updatePrice(index) {
    const select = document.querySelector(`[name="items[${index}][product_id]"]`);
    const priceInput = document.querySelector(`[name="items[${index}][unit_price]"]`);
    
    if (select && select.selectedOptions[0]) {
        const price = select.selectedOptions[0].dataset.price || 0;
        priceInput.value = price;
        calculateSubtotal(index);
    }
}

function calculateSubtotal(index) {
    const quantity = parseFloat(document.querySelector(`[name="items[${index}][quantity]"]`).value) || 0;
    const price = parseFloat(document.querySelector(`[name="items[${index}][unit_price]"]`).value) || 0;
    const subtotal = quantity * price;
    
    const displays = document.querySelectorAll(`[data-index="${index}"] .subtotal-display`);
    displays.forEach(display => {
        display.textContent = formatRupiah(subtotal);
    });
    
    calculateTotal();
}

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.quantity-input').forEach((input, index) => {
        const quantity = parseFloat(input.value) || 0;
        const price = parseFloat(document.querySelectorAll('.price-input')[index].value) || 0;
        total += quantity * price;
    });
    
    document.getElementById('totalAmount').textContent = formatRupiah(total);
    document.getElementById('totalAmountMobile').textContent = formatRupiah(total);
}

function removeItem(index) {
    document.querySelector(`tr.item-row[data-index="${index}"]`)?.remove();
    document.querySelector(`div.item-row-mobile[data-index="${index}"]`)?.remove();
    calculateTotal();
}

document.getElementById('addItemBtn').addEventListener('click', addItem);

// Initialize supplier field
updateSupplierField();

// Add first item on load
addItem();

// Form validation
document.getElementById('receiptForm').addEventListener('submit', function(e) {
    const items = document.querySelectorAll('.item-row');
    if (items.length === 0) {
        e.preventDefault();
        alert('Tambahkan minimal 1 item!');
    }
});

// Listen to source change
document.querySelectorAll('input[name="source"]').forEach(radio => {
    radio.addEventListener('change', updateSupplierField);
});
</script>
@endsection