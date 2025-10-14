<?php
// database/migrations/2025_10_14_000001_add_transfer_type_to_stock_transfers.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stock_transfers', function (Blueprint $table) {
            // Add transfer_type field if not exists
            if (!Schema::hasColumn('stock_transfers', 'transfer_type')) {
                $table->enum('transfer_type', ['pusat', 'ruko'])
                      ->default('ruko')
                      ->after('transfer_date')
                      ->comment('pusat: dari pusat, ruko: antar ruko');
            }
        });
        
        // Make from_ruko_id nullable
        Schema::table('stock_transfers', function (Blueprint $table) {
            $table->foreignId('from_ruko_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_transfers', function (Blueprint $table) {
            if (Schema::hasColumn('stock_transfers', 'transfer_type')) {
                $table->dropColumn('transfer_type');
            }
        });
    }
};