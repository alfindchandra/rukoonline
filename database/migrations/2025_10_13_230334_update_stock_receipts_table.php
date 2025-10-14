<?php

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
        Schema::table('stock_receipts', function (Blueprint $table) {
            // Add source field if not exists
            if (!Schema::hasColumn('stock_receipts', 'source')) {
                $table->enum('source', ['pusat', 'supplier'])->default('supplier')->after('receipt_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_receipts', function (Blueprint $table) {
            if (Schema::hasColumn('stock_receipts', 'source')) {
                $table->dropColumn('source');
            }
        });
    }
};