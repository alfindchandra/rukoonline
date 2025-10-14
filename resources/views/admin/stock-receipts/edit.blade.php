@extends('admin.layout.app')

@section('content')
<div class="container mx-auto max-w-6xl">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Penerimaan Barang</h1>
                <p class="text-gray-600 mt-1">Ubah data penerimaan barang dari supplier</p>
            </div>
            <a href="{{ route('admin.stock-receipts.show', $receipt->id) }}" class="text-gray-600 hover:text-gray-800 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </a>
        </div>
    </div>

    @if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
        {{ session('error') }}
    </div>
    @endif

    @if($receipt->status !== 'draft')
    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg mb-6">
        <strong>Perhatian:</strong> Hanya penerimaan dengan status "Draft" yang dapat diedit.
    </div>
    @endif

    <form action="{{ route('admin.stock-receipts.update', $receipt->id) }}" method="POST" id="receiptForm">
        @csrf
        @method('PUT')

        <!-- Receipt Info -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">Informasi Penerimaan</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">No. Penerimaan</label>
                    <input type="text" value="{{ $receipt->receipt_number }}" readonly 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg bg-gray-50 text-gray-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Penerimaan <span class="text-red-500">*</span></label>
                    <input type="date" name="receipt_date" value="{{ old('receipt_date', $receipt->receipt_date) }}" required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('receipt_date') border-red-500 @enderror">
                    @error('receipt_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Supplier <span class="text-red-500">*</span></label>
                    <input type="text" name="supplier_name" value="{{ old('supplier_name', $receipt->supplier_name) }}" required
                           placeholder="Masukkan nama supplier"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('supplier_name') border-red-500 @enderror">
                    @error('supplier_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                    <input type="text" name="notes" value="{{ old('notes', $receipt->notes) }}"
                           placeholder="Catatan tambahan (opsional)"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
        </div>

        <!-- Items -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-800">Item Barang</h2>
                <button type="button" onclick="addItem()" 
                        class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Item
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="itemsTable">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Produk</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Qty</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Harga Satuan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Subtotal</th>
                            <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody" class="divide-y divide-gray-200">
                        <!-- Items will be added here by JavaScript -->
                    </tbody>
                    <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                        <tr>
                            <td colspan="3" class="px-4 py-3 text-right font-semibold text-gray-800">Total:</td>
                            <td class="px-4 py-3 font-bold text-lg text-gray-900" id="totalAmount">Rp 0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <p class="text-sm text-gray-500 mt-4">
                <span class="text-red-500">*</span> Minimal tambahkan 1 item barang
            </p>
        </div>

        <!-- Actions -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <div class="flex flex-col sm:flex-row gap-3 justify-end">
                <a href="{{ route('admin.stock-receipts.show', $receipt->id) }}" 
                   class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition text-center">
                    Batal
                </a>
                <button type="submit" 
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                    Update Penerimaan
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    const products = @json($products);
    const existingItems = @json($receipt->items);
    let itemIndex = 0;

    function addItem(existingData = null) {
        const tbody = document.getElementById('itemsBody');
        const row = document.createElement('tr');
        row.id = `item-${itemIndex}`;
        row.className = 'item-row';
        
        const selectedProductId = existingData ? existingData.product_id : '';
        const quantity = existingData ? existingData.quantity : 1;
        const unitPrice = existingData ? existingData.unit_price : 0;
        
        row.innerHTML = `
            <td class="px-4 py-3">
                <select name="items[${itemIndex}][product_id]" required onchange="updateProductInfo(${itemIndex})"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Pilih Produk</option>
                    ${products.map(p => `
                        <option value="${p.id}" data-cost="${p.cost_price}" data-unit="${p.unit}"
                                ${p.id == selectedProductId ? 'selected' : ''}>
                            ${p.name} - ${p.category.name}
                        </option>
                    `).join('')}
                </select>
            </td>
            <td class="px-4 py-3">
                <div class="flex items-center">
                    <input type="number" name="items[${itemIndex}][quantity]" value="${quantity}" min="1" required
                           onchange="calculateSubtotal(${itemIndex})"
                           class="w-24 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <span class="ml-2 text-sm text-gray-600" id="unit-${itemIndex}">pcs</span>
                </div>
            </td>
            <td class="px-4 py-3">
                <input type="number" name="items[${itemIndex}][unit_price]" value="${unitPrice}" min="0" required
                       onchange="calculateSubtotal(${itemIndex})"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </td>
            <td class="px-4 py-3">
                <span class="font-semibold text-gray-900" id="subtotal-${itemIndex}">Rp 0</span>
            </td>
            <td class="px-4 py-3 text-center">
                <button type="button" onclick="removeItem(${itemIndex})" 
                        class="text-red-600 hover:text-red-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </td>
        `;
        
        tbody.appendChild(row);
        
        // Update unit display and calculate subtotal for existing items
        if (existingData) {
            const select = document.querySelector(`select[name="items[${itemIndex}][product_id]"]`);
            const selectedOption = select.options[select.selectedIndex];
            const unit = selectedOption.getAttribute('data-unit') || 'pcs';
            document.getElementById(`unit-${itemIndex}`).textContent = unit;
            calculateSubtotal(itemIndex);
        }
        
        itemIndex++;
    }

    function updateProductInfo(index) {
        const select = document.querySelector(`select[name="items[${index}][product_id]"]`);
        const selectedOption = select.options[select.selectedIndex];
        const costPrice = selectedOption.getAttribute('data-cost') || 0;
        const unit = selectedOption.getAttribute('data-unit') || 'pcs';
        
        // Update unit price with cost price
        const unitPriceInput = document.querySelector(`input[name="items[${index}][unit_price]"]`);
        unitPriceInput.value = costPrice;
        
        // Update unit display
        document.getElementById(`unit-${index}`).textContent = unit;
        
        calculateSubtotal(index);
    }

    function calculateSubtotal(index) {
        const quantity = parseFloat(document.querySelector(`input[name="items[${index}][quantity]"]`).value) || 0;
        const unitPrice = parseFloat(document.querySelector(`input[name="items[${index}][unit_price]"]`).value) || 0;
        const subtotal = quantity * unitPrice;
        
        document.getElementById(`subtotal-${index}`).textContent = 
            'Rp ' + subtotal.toLocaleString('id-ID');
        
        calculateTotal();
    }

    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const rowId = row.id.replace('item-', '');
            const quantityInput = document.querySelector(`input[name="items[${rowId}][quantity]"]`);
            const unitPriceInput = document.querySelector(`input[name="items[${rowId}][unit_price]"]`);
            
            if (quantityInput && unitPriceInput) {
                const quantity = parseFloat(quantityInput.value) || 0;
                const unitPrice = parseFloat(unitPriceInput.value) || 0;
                total += quantity * unitPrice;
            }
        });
        
        document.getElementById('totalAmount').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    function removeItem(index) {
        const row = document.getElementById(`item-${index}`);
        row.remove();
        calculateTotal();
    }

    // Form validation
    document.getElementById('receiptForm').addEventListener('submit', function(e) {
        const items = document.querySelectorAll('.item-row');
        if (items.length === 0) {
            e.preventDefault();
            alert('Minimal tambahkan 1 item barang!');
            return false;
        }
    });

    // Load existing items on page load
    window.addEventListener('DOMContentLoaded', function() {
        if (existingItems && existingItems.length > 0) {
            existingItems.forEach(item => {
                addItem({
                    product_id: item.product_id,
                    quantity: item.quantity,
                    unit_price: item.unit_price
                });
            });
        } else {
            // Add one empty item if no existing items
            addItem();
        }
    });
</script>
@endsection