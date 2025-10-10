<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
        $product = Product::with(['category', 'stocks.ruko'])->findOrFail($id);
        
        return view('admin.stock.show', compact('product'));
    }
}