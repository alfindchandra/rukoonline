<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function index()
    {
        // Get statistics for admin dashboard
        $totalRuko = User::where('role', 'ruko')->where('is_active', true)->count();
        
        // You can add more statistics here as needed
        // $totalProducts = Product::count();
        // $lowStockProducts = Product::where('stock', '<', 10)->count();
        // $totalStockValue = Product::sum(\DB::raw('stock * price'));

        $stats = [
            'total_ruko' => $totalRuko,
            'total_products' => 1247, // Placeholder - replace with actual query
            'low_stock_items' => 23,  // Placeholder - replace with actual query
            'total_stock_value' => 2400000, // Placeholder - replace with actual query
        ];

        return view('admin.dashboard', compact('stats'));
    }
}