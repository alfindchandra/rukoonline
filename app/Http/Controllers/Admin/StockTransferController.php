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
use Illuminate\Support\Facades\Log;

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

        // Filter by type
        if ($request->filled('type')) {
            if ($request->type == 'pusat') {
                $query->where(function($q) {
                    $q->where('transfer_type', 'pusat')
                      ->orWhereNull('from_ruko_id');
                });
            } else {
                $query->where('transfer_type', 'ruko')
                      ->whereNotNull('from_ruko_id');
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
        // Log request data
        Log::info('Transfer Store Request:', $request->all());

        $validated = $request->validate([
            'transfer_type' => 'required|in:pusat,ruko',
            'from_ruko_id' => 'nullable|exists:users,id',
            'to_ruko_id' => 'required|exists:users,id',
            'transfer_date' => 'required|date',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ], [
            'transfer_type.required' => 'Tipe transfer harus dipilih',
            'to_ruko_id.required' => 'Ruko tujuan harus dipilih',
            'items.required' => 'Minimal harus ada 1 item produk',
            'items.min' => 'Minimal harus ada 1 item produk',
        ]);

        DB::beginTransaction();
        try {
            $transferType = $request->transfer_type;
            $fromRukoId = $transferType == 'pusat' ? null : $request->from_ruko_id;
            $toRukoId = $request->to_ruko_id;

            Log::info("Transfer Type: {$transferType}, From: {$fromRukoId}, To: {$toRukoId}");

            // Validation untuk transfer antar ruko
            if ($transferType == 'ruko') {
                // Check from_ruko_id harus diisi
                if (empty($fromRukoId)) {
                    return back()->withErrors(['from_ruko_id' => 'Ruko asal harus dipilih untuk transfer antar ruko'])->withInput();
                }

                // Check ruko asal != tujuan
                if ($fromRukoId == $toRukoId) {
                    return back()->withErrors(['to_ruko_id' => 'Ruko asal dan tujuan tidak boleh sama'])->withInput();
                }

                // Check stock availability
                foreach ($request->items as $item) {
                    $stock = Stock::where('product_id', $item['product_id'])
                        ->where('ruko_id', $fromRukoId)
                        ->first();

                    if (!$stock || $stock->quantity < $item['quantity']) {
                        $product = Product::find($item['product_id']);
                        $available = $stock ? $stock->quantity : 0;
                        return back()->withErrors([
                            'items' => "Stok {$product->name} di ruko asal tidak mencukupi. Tersedia: {$available}, Diminta: {$item['quantity']}"
                        ])->withInput();
                    }
                }
            }

            // Generate transfer number
            $lastTransfer = StockTransfer::latest('id')->first();
            $number = $lastTransfer ? intval(substr($lastTransfer->transfer_number, 3)) + 1 : 1;
            $transferNumber = 'TRF' . str_pad($number, 8, '0', STR_PAD_LEFT);

            Log::info("Generated Transfer Number: {$transferNumber}");

            // Create transfer header
            $transferData = [
                'transfer_number' => $transferNumber,
                'from_ruko_id' => $fromRukoId,
                'to_ruko_id' => $toRukoId,
                'transfer_date' => $request->transfer_date,
                'transfer_type' => $transferType,
                'notes' => $request->notes,
                'status' => 'received', // Auto received
                'created_by' => Auth::id(),
                'received_by' => Auth::id(),
                'received_at' => now(),
            ];

            Log::info('Creating Transfer:', $transferData);

            $transfer = StockTransfer::create($transferData);

            if (!$transfer) {
                throw new \Exception('Gagal membuat transfer');
            }

            Log::info("Transfer created with ID: {$transfer->id}");

            // Process items
            foreach ($request->items as $index => $item) {
                Log::info("Processing item {$index}:", $item);

                // Create transfer item
                StockTransferItem::create([
                    'stock_transfer_id' => $transfer->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'received_quantity' => $item['quantity'],
                ]);

                // If transfer from ruko, decrease source stock
                if ($transferType == 'ruko' && $fromRukoId) {
                    $fromStock = Stock::where('product_id', $item['product_id'])
                        ->where('ruko_id', $fromRukoId)
                        ->lockForUpdate() // Prevent race condition
                        ->first();

                    if (!$fromStock) {
                        throw new \Exception("Stock tidak ditemukan untuk product_id: {$item['product_id']}");
                    }

                    $fromStockBefore = $fromStock->quantity;
                    $fromStock->quantity -= $item['quantity'];
                    $fromStock->save();

                    Log::info("Source stock updated: {$fromStockBefore} -> {$fromStock->quantity}");

                    // Create movement for source
                    $movementCount = StockMovement::count();
                    $movementNumber = 'MV' . str_pad($movementCount + 1, 8, '0', STR_PAD_LEFT);
                    
                    StockMovement::create([
                        'movement_number' => $movementNumber,
                        'product_id' => $item['product_id'],
                        'ruko_id' => $fromRukoId,
                        'type' => 'out',
                        'quantity' => -$item['quantity'],
                        'stock_before' => $fromStockBefore,
                        'stock_after' => $fromStock->quantity,
                        'notes' => 'Transfer keluar: ' . $transferNumber,
                        'created_by' => Auth::id(),
                    ]);
                }

                // Increase destination stock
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

                Log::info("Destination stock updated: {$toStockBefore} -> {$toStock->quantity}");

                // Create movement for destination
                $movementCount = StockMovement::count();
                $movementNumber = 'MV' . str_pad($movementCount + 1, 8, '0', STR_PAD_LEFT);
                $movementType = $transferType == 'pusat' ? 'in_pusat' : 'transfer';
                
                StockMovement::create([
                    'movement_number' => $movementNumber,
                    'product_id' => $item['product_id'],
                    'ruko_id' => $toRukoId,
                    'type' => $movementType,
                    'quantity' => $item['quantity'],
                    'stock_before' => $toStockBefore,
                    'stock_after' => $toStock->quantity,
                    'notes' => 'Transfer masuk dari ' . ($transferType == 'pusat' ? 'Pusat' : 'Ruko') . ': ' . $transferNumber,
                    'created_by' => Auth::id(),
                ]);
            }

            DB::commit();

            Log::info("Transfer completed successfully: {$transferNumber}");

            return redirect()->route('admin.stock.transfers.show', $transfer->id)
                ->with('success', 'Transfer barang berhasil disimpan dan diproses.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating transfer: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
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