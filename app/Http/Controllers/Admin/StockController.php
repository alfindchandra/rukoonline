<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Category;
use App\Models\User;
use App\Models\StockHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StockExport;
use Barryvdh\DomPDF\Facade\Pdf;

class StockController extends Controller
{
    /**
     * Display current stock list
     */
    public function index(Request $request)
    {
        $query = Stock::with(['product.category', 'ruko'])
            ->join('products', 'stocks.product_id', '=', 'products.id')
            ->select('stocks.*');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                  ->orWhere('products.code', 'like', "%{$search}%")
                  ->orWhere('products.barcode', 'like', "%{$search}%");
            });
        }

        // Category filter
        if ($request->filled('category_id')) {
            $query->where('products.category_id', $request->category_id);
        }

        // Ruko filter
        if ($request->filled('ruko_id')) {
            $query->where('stocks.ruko_id', $request->ruko_id);
        }

        // Stock status filter
        if ($request->filled('status')) {
            if ($request->status == 'low') {
                $query->whereRaw('stocks.quantity <= products.min_stock');
            } elseif ($request->status == 'out') {
                $query->where('stocks.quantity', 0);
            } elseif ($request->status == 'available') {
                $query->whereRaw('stocks.quantity > products.min_stock');
            }
        }

        $stocks = $query->paginate(20);

        // Statistics
        $stats = [
            'total_products' => Product::where('is_active', true)->count(),
            'total_stock' => Stock::sum('quantity'),
            'low_stock' => Stock::join('products', 'stocks.product_id', '=', 'products.id')
                ->whereRaw('stocks.quantity <= products.min_stock')
                ->count(),
            'stock_value' => Stock::join('products', 'stocks.product_id', '=', 'products.id')
                ->sum(DB::raw('stocks.quantity * products.price')),
        ];

        $categories = Category::where('is_active', true)->get();
        $rukos = User::where('role', 'ruko')->where('is_active', true)->get();

        return view('admin.stock.index', compact('stocks', 'stats', 'categories', 'rukos'));
    }

    /**
     * Show stock detail for a product
     */
    public function show($id)
    {
        $stock = Stock::with(['product.category', 'ruko'])->findOrFail($id);
        
        // Get stock history
        $histories = StockHistory::where('stock_id', $id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('admin.stock.show', compact('stock', 'histories'));
    }

    /**
     * Show edit form for stock adjustment
     */
    public function edit($id)
    {
        $stock = Stock::with(['product.category', 'ruko'])->findOrFail($id);
        
        return view('admin.stock.edit', compact('stock'));
    }

    /**
     * Update stock quantity
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'adjustment_type' => 'required|in:add,subtract,set',
            'quantity' => 'required|integer|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $stock = Stock::findOrFail($id);
        $oldQuantity = $stock->quantity;
        
        DB::beginTransaction();
        try {
            // Calculate new quantity based on adjustment type
            switch ($request->adjustment_type) {
                case 'add':
                    $newQuantity = $oldQuantity + $request->quantity;
                    break;
                case 'subtract':
                    $newQuantity = max(0, $oldQuantity - $request->quantity);
                    break;
                case 'set':
                    $newQuantity = $request->quantity;
                    break;
            }

            // Update stock
            $stock->update(['quantity' => $newQuantity]);

            // Record history
            StockHistory::create([
                'stock_id' => $stock->id,
                'user_id' => auth()->id(),
                'type' => $request->adjustment_type,
                'quantity_before' => $oldQuantity,
                'quantity_after' => $newQuantity,
                'quantity_change' => $newQuantity - $oldQuantity,
                'notes' => $request->notes,
            ]);

            DB::commit();

            return redirect()->route('admin.stock.show', $id)
                ->with('success', 'Stok berhasil disesuaikan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyesuaikan stok: ' . $e->getMessage());
        }
    }

    /**
     * Export stock to Excel
     */
    public function export(Request $request)
    {
        $filename = 'stock-report-' . date('Y-m-d-His') . '.xlsx';
        
        return Excel::download(new StockExport($request->all()), $filename);
    }

    /**
     * Print stock report
     */
    public function print(Request $request)
    {
        $query = Stock::with(['product.category', 'ruko'])
            ->join('products', 'stocks.product_id', '=', 'products.id')
            ->select('stocks.*');

        // Apply same filters as index
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('products.name', 'like', "%{$search}%")
                  ->orWhere('products.code', 'like', "%{$search}%")
                  ->orWhere('products.barcode', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('products.category_id', $request->category_id);
        }

        if ($request->filled('ruko_id')) {
            $query->where('stocks.ruko_id', $request->ruko_id);
        }

        if ($request->filled('status')) {
            if ($request->status == 'low') {
                $query->whereRaw('stocks.quantity <= products.min_stock');
            } elseif ($request->status == 'out') {
                $query->where('stocks.quantity', 0);
            } elseif ($request->status == 'available') {
                $query->whereRaw('stocks.quantity > products.min_stock');
            }
        }

        $stocks = $query->get();

        $stats = [
            'total_stock' => $stocks->sum('quantity'),
            'total_value' => $stocks->sum(function($stock) {
                return $stock->quantity * $stock->product->price;
            }),
            'low_stock' => $stocks->filter(function($stock) {
                return $stock->quantity <= $stock->product->min_stock;
            })->count(),
        ];

        $pdf = Pdf::loadView('admin.stock.print', compact('stocks', 'stats'));
        
        return $pdf->stream('stock-report-' . date('Y-m-d') . '.pdf');
    }
}