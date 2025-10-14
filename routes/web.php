<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Ruko\DashboardController as RukoDashboardController;
use App\Http\Controllers\Admin\StockController;
use App\Http\Controllers\Admin\StockReceiptController;
use App\Http\Controllers\Admin\StockTransferController;
use App\Http\Controllers\Admin\ProductController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'showLoginForm'])->name('fromlogin');
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::prefix('stock-receipts')->name('stock-receipts.')->group(function () {
        Route::get('/', [StockReceiptController::class, 'index'])->name('index');
        Route::get('/create', [StockReceiptController::class, 'create'])->name('create');
        Route::post('/store', [StockReceiptController::class, 'store'])->name('store');
        Route::get('/{id}', [StockReceiptController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StockReceiptController::class, 'edit'])->name('edit');
        Route::put('/{id}', [StockReceiptController::class, 'update'])->name('update');
        Route::patch('/{id}/complete', [StockReceiptController::class, 'complete'])->name('complete');
        Route::patch('/{id}/cancel', [StockReceiptController::class, 'cancel'])->name('cancel');
        Route::delete('/{id}', [StockReceiptController::class, 'destroy'])->name('destroy');
    });
    
    // Stock Routes
    Route::prefix('stock')->name('stock.')->group(function () {
        // Current Stock
        Route::get('/', [StockController::class, 'index'])->name('index');
        Route::get('/{id}', [StockController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StockController::class, 'edit'])->name('edit');
        Route::put('/{id}', [StockController::class, 'update'])->name('update');
        Route::get('/export/excel', [StockController::class, 'export'])->name('export');
        Route::get('/print/pdf', [StockController::class, 'print'])->name('print');
   
        
        // Stock Receipts (Penerimaan Barang)
        Route::prefix('receipts')->name('receipts.')->group(function () {
            Route::get('/barang', [StockReceiptController::class, 'index'])->name('index');
            Route::get('/create', [StockReceiptController::class, 'create'])->name('create');
            Route::post('/store', [StockReceiptController::class, 'store'])->name('store');
            Route::get('/{id}', [StockReceiptController::class, 'show'])->name('show');
            Route::delete('/{id}', [StockReceiptController::class, 'destroy'])->name('destroy');
        });
        
        // Stock Transfers (Transfer Antar Ruko)
         Route::prefix('transfers')->name('transfers.')->group(function () {
            Route::get('/transfer', [StockTransferController::class, 'index'])->name('index');
            Route::get('/create', [StockTransferController::class, 'create'])->name('create');
            Route::post('/transfer', [StockTransferController::class, 'store'])->name('store');
            Route::get('/{id}', [StockTransferController::class, 'show'])->name('show');
            Route::post('/{id}/cancel', [StockTransferController::class, 'cancel'])->name('cancel');
            Route::get('/{id}/print', [StockTransferController::class, 'print'])->name('print');
        });
    });

    Route::prefix('produk')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{id}', [ProductController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProductController::class, 'update'])->name('update');
        Route::patch('/{id}/toggle-status', [ProductController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');
});
});


// Ruko Routes  
Route::middleware(['auth', 'role:ruko'])->prefix('ruko')->group(function () {
    Route::get('/dashboard', [RukoDashboardController::class, 'index'])->name('ruko.dashboard');
    
    
});

// Authenticated Routes (Both Admin & Ruko)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});