<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockReceipt;
use App\Models\StockReceiptItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockReceiptController extends Controller
{
    /**
     * Display list of stock receipts
     */
    public function index(Request $request)
    {
        $query = StockReceipt::with(['ruko', 'creator']);

        // Filter by ruko
        if ($request->filled('ruko_id')) {
            $query->where('ruko_id', $request->ruko_id);
        }

        // Filter by source (pusat atau supplier)
        if ($request->filled('source')) {
            if ($request->source == 'pusat') {
                $query->where('source', 'pusat');
            } else {
                $query->where('source', 'supplier');
            }
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('receipt_date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('receipt_date', '<=', $request->date_to);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                  ->orWhere('supplier_name', 'like', "%{$search}%");
            });
        }

        $receipts = $query->orderBy('created_at', 'desc')->paginate(20);
        $rukos = User::where('role', 'ruko')->where('is_active', true)->get();

        return view('admin.stock.receipts.index', compact('receipts', 'rukos'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $rukos = User::where('role', 'ruko')->where('is_active', true)->get();
        $products = Product::where('is_active', true)->with('category')->get();
        
        return view('admin.stock.receipts.create', compact('rukos', 'products'));
    }

    /**
     * Store new stock receipt
     */
    public function store(Request $request)
    {
        $request->validate([
            'ruko_id' => 'required|exists:users,id',
            'receipt_date' => 'required|date',
            'source' => 'required|in:pusat,supplier',
            'supplier_name' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Generate receipt number
            $lastReceipt = StockReceipt::latest()->first();
            $number = $lastReceipt ? intval(substr($lastReceipt->receipt_number, 3)) + 1 : 1;
            $receiptNumber = 'RCP' . str_pad($number, 8, '0', STR_PAD_LEFT);

            // Create receipt header
            $receipt = StockReceipt::create([
                'receipt_number' => $receiptNumber,
                'ruko_id' => $request->ruko_id,
                'receipt_date' => $request->receipt_date,
                'source' => $request->source, // 'pusat' atau 'supplier'
                'supplier_name' => $request->source == 'pusat' ? 'Pusat' : $request->supplier_name,
                'notes' => $request->notes,
                'status' => 'completed',
                'created_by' => Auth::id(),
                'total_amount' => 0,
            ]);

            $totalAmount = 0;

            // Create receipt items and update stock
            foreach ($request->items as $item) {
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
                        'ruko_id' => $request->ruko_id,
                    ],
                    ['quantity' => 0]
                );

                $stockBefore = $stock->quantity;
                $stock->quantity += $item['quantity'];
                $stock->save();

                // Create stock movement
                $movementNumber = 'MV' . str_pad(StockMovement::count() + 1, 8, '0', STR_PAD_LEFT);
                $movementType = $request->source == 'pusat' ? 'in_pusat' : 'in'; // Tipe berbeda untuk pusat
                
                StockMovement::create([
                    'movement_number' => $movementNumber,
                    'product_id' => $item['product_id'],
                    'ruko_id' => $request->ruko_id,
                    'type' => $movementType,
                    'quantity' => $item['quantity'],
                    'stock_before' => $stockBefore,
                    'stock_after' => $stock->quantity,
                    'notes' => 'Penerimaan dari ' . ($request->source == 'pusat' ? 'Pusat' : 'Supplier') . ': ' . $receiptNumber,
                    'created_by' => Auth::id(),
                ]);
            }

            // Update total amount
            $receipt->update(['total_amount' => $totalAmount]);

            DB::commit();

            return redirect()->route('admin.stock.receipts.show', $receipt->id)
                ->with('success', 'Penerimaan barang berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show receipt detail
     */
    public function show($id)
    {
        $receipt = StockReceipt::with(['ruko', 'items.product.category', 'creator'])
            ->findOrFail($id);
        
        return view('admin.stock.receipts.show', compact('receipt'));
    }

    /**
     * Delete receipt (only draft)
     */
    public function destroy($id)
    {
        $receipt = StockReceipt::findOrFail($id);

        if ($receipt->status !== 'draft') {
            return back()->with('error', 'Hanya draft yang bisa dihapus.');
        }

        $receipt->delete();
        return redirect()->route('admin.stock.receipts.index')
            ->with('success', 'Penerimaan barang berhasil dihapus.');
    }
}