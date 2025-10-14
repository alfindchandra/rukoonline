<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockReceipt;
use App\Models\StockReceiptItem;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockReceiptController extends Controller
{
    public function index()
    {
        $receipts = StockReceipt::with(['ruko', 'creator', 'items.product'])
            ->where('ruko_id', Auth::user()->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.stock-receipts.index', compact('receipts'));
    }

    public function create()
    {
        $products = Product::where('is_active', true)
            ->with('category')
            ->orderBy('name')
            ->get();

        $receiptNumber = $this->generateReceiptNumber();

        return view('admin.stock-receipts.create', compact('products', 'receiptNumber'));
    }

 public function store(Request $request)
{
    $request->validate([
        'receipt_date' => 'required|date',
        'supplier_name' => 'required|string|max:255',
        'notes' => 'nullable|string',
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.unit_price' => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();
    try {
        // Create stock receipt
        $receipt = StockReceipt::create([
            'receipt_number' => $this->generateReceiptNumber(),
            'ruko_id' => Auth::user()->id,
            'receipt_date' => $request->receipt_date,
            'supplier_name' => $request->supplier_name,
            'notes' => $request->notes,
            'total_amount' => 0,
            'status' => 'draft',
            'created_by' => Auth::id(),
        ]);

        $totalAmount = 0;

        // Create receipt items and update stock
        foreach ($request->items as $index => $item) {
            $subtotal = $item['quantity'] * $item['unit_price'];
            $totalAmount += $subtotal;

            // Create receipt item
            StockReceiptItem::create([
                'stock_receipt_id' => $receipt->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $subtotal,
            ]);

            // Update or create stock
            $stock = Stock::firstOrCreate(
                [
                    'product_id' => $item['product_id'],
                    'ruko_id' => Auth::user()->id,
                ],
                ['quantity' => 0]
            );

            $quantityBefore = $stock->quantity;
            $quantityAfter = $stock->quantity + $item['quantity'];
            
            $stock->quantity = $quantityAfter;
            $stock->save();

            // Generate unique movement number for each item
            $movementNumber = $receipt->receipt_number . '-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);

            // Create stock movement
            StockMovement::create([
                'movement_number' => $movementNumber,
                'product_id' => $item['product_id'],
                'ruko_id' => Auth::user()->id,
                'type' => 'in',
                'quantity' => $item['quantity'],
                'stock_before' => $quantityBefore,
                'stock_after' => $quantityAfter,
                'notes' => 'Penerimaan dari supplier: ' . $request->supplier_name,
                'created_by' => Auth::id(),
            ]);

            // Create stock history
            StockHistory::create([
                'stock_id' => $stock->id,
                'user_id' => Auth::id(),
                'type' => 'add', // atau 'receipt' sesuai kebutuhan
                'quantity_before' => $quantityBefore,
                'quantity_after' => $quantityAfter,
                'quantity_change' => $item['quantity'],
                'notes' => 'Penerimaan barang dari' . $request->supplier_name,
            ]);
        }

        // Update total amount
        $receipt->update(['total_amount' => $totalAmount]);

        DB::commit();

        return redirect()->route('admin.stock-receipts.show', $receipt->id)
            ->with('success', 'Penerimaan barang berhasil disimpan');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->withInput()
            ->with('error', 'Gagal menyimpan penerimaan barang: ' . $e->getMessage());
    }
}

    public function show($id)
    {
        $receipt = StockReceipt::with(['ruko', 'creator', 'items.product.category'])
            ->findOrFail($id);

        return view('admin.stock-receipts.show', compact('receipt'));
    }

    public function edit($id)
    {
        $receipt = StockReceipt::with('items.product')
            ->where('status', 'draft')
            ->findOrFail($id);

        $products = Product::where('is_active', true)
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('admin.stock-receipts.edit', compact('receipt', 'products'));
    }

    public function update(Request $request, $id)
{
    $receipt = StockReceipt::where('status', 'draft')->findOrFail($id);

    $request->validate([
        'receipt_date' => 'required|date',
        'supplier_name' => 'required|string|max:255',
        'notes' => 'nullable|string',
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.unit_price' => 'required|numeric|min:0',
    ]);

    DB::beginTransaction();
    try {
        // Revert old stock changes
        foreach ($receipt->items as $oldItem) {
            $stock = Stock::where('product_id', $oldItem->product_id)
                ->where('ruko_id', $receipt->ruko_id)
                ->first();
            
            if ($stock) {
                $stock->quantity -= $oldItem->quantity;
                $stock->save();
            }

            // Delete old stock movements - PERBAIKI BAGIAN INI
            StockMovement::where('movement_number', 'LIKE', $receipt->receipt_number . '%')
                ->where('product_id', $oldItem->product_id)
                ->delete();
        }

        // Delete old items
        $receipt->items()->delete();

        // Update receipt
        $receipt->update([
            'receipt_date' => $request->receipt_date,
            'supplier_name' => $request->supplier_name,
            'notes' => $request->notes,
        ]);

        $totalAmount = 0;

        // Create new items and update stock
        foreach ($request->items as $index => $item) {
            $subtotal = $item['quantity'] * $item['unit_price'];
            $totalAmount += $subtotal;

            StockReceiptItem::create([
                'stock_receipt_id' => $receipt->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'subtotal' => $subtotal,
            ]);

            $stock = Stock::firstOrCreate(
                [
                    'product_id' => $item['product_id'],
                    'ruko_id' => $receipt->ruko_id,
                ],
                ['quantity' => 0]
            );

            $stockBefore = $stock->quantity;
            $stock->quantity += $item['quantity'];
            $stock->save();

            // Generate unique movement number - TAMBAHKAN INDEX
            $movementNumber = $receipt->receipt_number . '-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT);

            StockMovement::create([
                'movement_number' => $movementNumber, // Unique per item
                'product_id' => $item['product_id'],
                'ruko_id' => $receipt->ruko_id,
                'type' => 'in',
                'quantity' => $item['quantity'],
                'stock_before' => $stockBefore,
                'stock_after' => $stock->quantity,
                'notes' => 'Penerimaan dari supplier: ' . $request->supplier_name,
                'created_by' => Auth::id(),
            ]);
        }

        $receipt->update(['total_amount' => $totalAmount]);

        DB::commit();

        return redirect()->route('admin.stock-receipts.show', $receipt->id)
            ->with('success', 'Penerimaan barang berhasil diperbarui');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->withInput()
            ->with('error', 'Gagal memperbarui penerimaan barang: ' . $e->getMessage());
    }
}

    public function complete($id)
    {
        $receipt = StockReceipt::where('status', 'draft')->findOrFail($id);
        
        $receipt->update(['status' => 'completed']);

        return redirect()->route('admin.stock-receipts.show', $receipt->id)
            ->with('success', 'Penerimaan barang telah diselesaikan');
    }

    public function cancel($id)
    {
        $receipt = StockReceipt::where('status', 'draft')->findOrFail($id);

        DB::beginTransaction();
        try {
            // Revert stock changes
            foreach ($receipt->items as $item) {
                $stock = Stock::where('product_id', $item->product_id)
                    ->where('ruko_id', $receipt->ruko_id)
                    ->first();
                
                if ($stock) {
                    $stock->quantity -= $item->quantity;
                    $stock->save();
                }

                // Delete stock movements
                StockMovement::where('movement_number', $receipt->receipt_number)
                    ->where('product_id', $item->product_id)
                    ->delete();
            }

            $receipt->update(['status' => 'cancelled']);

            DB::commit();

            return redirect()->route('admin.stock-receipts.index')
                ->with('success', 'Penerimaan barang telah dibatalkan');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal membatalkan penerimaan barang: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $receipt = StockReceipt::where('status', 'draft')->findOrFail($id);

        DB::beginTransaction();
        try {
            // Revert stock changes
            foreach ($receipt->items as $item) {
                $stock = Stock::where('product_id', $item->product_id)
                    ->where('ruko_id', $receipt->ruko_id)
                    ->first();
                
                if ($stock) {
                    $stock->quantity -= $item->quantity;
                    $stock->save();
                }

                // Delete stock movements
                StockMovement::where('movement_number', $receipt->receipt_number)
                    ->where('product_id', $item->product_id)
                    ->delete();
            }

            $receipt->delete();

            DB::commit();

            return redirect()->route('admin.stock-receipts.index')
                ->with('success', 'Penerimaan barang berhasil dihapus');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menghapus penerimaan barang: ' . $e->getMessage());
        }
    }

    private function generateReceiptNumber()
    {
        $date = date('Ymd');
        $lastReceipt = StockReceipt::where('receipt_number', 'LIKE', "RCV-{$date}%")
            ->orderBy('receipt_number', 'desc')
            ->first();

        if ($lastReceipt) {
            $lastNumber = intval(substr($lastReceipt->receipt_number, -4));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return "RCV-{$date}-" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}