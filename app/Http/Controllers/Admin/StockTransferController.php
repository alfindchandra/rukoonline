<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Stock;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StockTransferController extends Controller
{
    /**
     * Display list of stock transfers
     */
    public function index(Request $request)
    {
        $query = StockTransfer::with(['fromRuko', 'toRuko', 'creator']);

        // Filter by from ruko
        if ($request->filled('from_ruko_id')) {
            $query->where('from_ruko_id', $request->from_ruko_id);
        }

        // Filter by to ruko
        if ($request->filled('to_ruko_id')) {
            $query->where('to_ruko_id', $request->to_ruko_id);
        }

        // Filter by type (antar ruko atau dari pusat)
        if ($request->filled('type')) {
            if ($request->type == 'pusat') {
                $query->where('from_ruko_id', null); // null = dari pusat
            } else {
                $query->whereNotNull('from_ruko_id');
            }
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('transfer_number', 'like', "%{$search}%");
        }

        $transfers = $query->orderBy('created_at', 'desc')->paginate(20);
        $rukos = User::where('role', 'ruko')->where('is_active', true)->get();

        return view('admin.stock.transfers.index', compact('transfers', 'rukos'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        $rukos = User::where('role', 'ruko')->where('is_active', true)->get();
        $products = Product::where('is_active', true)->with('category')->get();
        
        return view('admin.stock.transfers.create', compact('rukos', 'products'));
    }

    /**
     * Store new stock transfer
     */
    public function store(Request $request)
    {
        $request->validate([
            'transfer_type' => 'required|in:pusat,ruko', // pusat = dari pusat, ruko = antar ruko
            'from_ruko_id' => 'required_if:transfer_type,ruko|exists:users,id',
            'to_ruko_id' => 'required|exists:users,id',
            'transfer_date' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $transferType = $request->transfer_type;
            $fromRukoId = $transferType == 'pusat' ? null : $request->from_ruko_id;
            $toRukoId = $request->to_ruko_id;

            // Jika transfer antar ruko, check stok availability
            if ($transferType == 'ruko') {
                if ($fromRukoId == $toRukoId) {
                    throw new \Exception("Ruko asal dan tujuan tidak boleh sama!");
                }

                foreach ($request->items as $item) {
                    $stock = Stock::where('product_id', $item['product_id'])
                        ->where('ruko_id', $fromRukoId)
                        ->first();

                    if (!$stock || $stock->quantity < $item['quantity']) {
                        $product = Product::find($item['product_id']);
                        throw new \Exception("Stok {$product->name} di ruko asal tidak mencukupi.");
                    }
                }
            }

            // Generate transfer number
            $lastTransfer = StockTransfer::latest()->first();
            $number = $lastTransfer ? intval(substr($lastTransfer->transfer_number, 3)) + 1 : 1;
            $transferNumber = 'TRF' . str_pad($number, 8, '0', STR_PAD_LEFT);

            // Create transfer header
            $transfer = StockTransfer::create([
                'transfer_number' => $transferNumber,
                'from_ruko_id' => $fromRukoId, // null jika dari pusat
                'to_ruko_id' => $toRukoId,
                'transfer_date' => $request->transfer_date,
                'transfer_type' => $transferType, // 'pusat' atau 'ruko'
                'notes' => $request->notes,
                'status' => 'received',
                'created_by' => Auth::id(),
                'received_by' => Auth::id(),
                'received_at' => now(),
            ]);

            // Create transfer items and update stock
            foreach ($request->items as $item) {
                // Create transfer item
                StockTransferItem::create([
                    'stock_transfer_id' => $transfer->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'received_quantity' => $item['quantity'],
                ]);

                if ($transferType == 'ruko') {
                    // Decrease stock from source ruko
                    $fromStock = Stock::where('product_id', $item['product_id'])
                        ->where('ruko_id', $fromRukoId)
                        ->first();

                    $fromStockBefore = $fromStock->quantity;
                    $fromStock->quantity -= $item['quantity'];
                    $fromStock->save();

                    // Create movement for source
                    $movementNumber = 'MV' . str_pad(StockMovement::count() + 1, 8, '0', STR_PAD_LEFT);
                    StockMovement::create([
                        'movement_number' => $movementNumber,
                        'product_id' => $item['product_id'],
                        'ruko_id' => $fromRukoId,
                        'type' => 'out',
                        'quantity' => -$item['quantity'],
                        'stock_before' => $fromStockBefore,
                        'stock_after' => $fromStock->quantity,
                        'notes' => 'Transfer keluar ke ruko lain: ' . $transferNumber,
                        'created_by' => Auth::id(),
                    ]);
                }

                // Increase stock to destination ruko
                $toStock = Stock::firstOrCreate(
                    [
                        'product_id' => $item['product_id'],
                        'ruko_id' => $toRukoId,
                    ],
                    ['quantity' => 0]
                );

                $toStockBefore = $toStock->quantity;
                $toStock->quantity += $item['quantity'];
                $toStock->save();

                // Create movement for destination
                $movementNumber = 'MV' . str_pad(StockMovement::count() + 1, 8, '0', STR_PAD_LEFT);
                $movementType = $transferType == 'pusat' ? 'in_pusat' : 'transfer';
                
                StockMovement::create([
                    'movement_number' => $movementNumber,
                    'product_id' => $item['product_id'],
                    'ruko_id' => $toRukoId,
                    'type' => $movementType,
                    'quantity' => $item['quantity'],
                    'stock_before' => $toStockBefore,
                    'stock_after' => $toStock->quantity,
                    'notes' => 'Transfer masuk dari ' . ($transferType == 'pusat' ? 'Pusat' : 'Ruko lain') . ': ' . $transferNumber,
                    'created_by' => Auth::id(),
                ]);
            }

            DB::commit();

            return redirect()->route('admin.stock.transfers.show', $transfer->id)
                ->with('success', 'Transfer stok berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show transfer detail
     */
    public function show($id)
    {
        $transfer = StockTransfer::with(['fromRuko', 'toRuko', 'items.product.category', 'creator', 'receiver'])
            ->findOrFail($id);
        
        return view('admin.stock.transfers.show', compact('transfer'));
    }

    /**
     * Cancel transfer
     */
    public function cancel($id)
    {
        $transfer = StockTransfer::findOrFail($id);

        if ($transfer->status === 'cancelled') {
            return back()->with('error', 'Transfer sudah dibatalkan.');
        }

        if ($transfer->status === 'received') {
            return back()->with('error', 'Transfer yang sudah diterima tidak bisa dibatalkan.');
        }

        $transfer->update(['status' => 'cancelled']);

        return back()->with('success', 'Transfer berhasil dibatalkan.');
    }
}