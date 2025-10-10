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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->string('movement_number')->unique(); // nomor transaksi
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('ruko_id')->constrained('users')->onDelete('cascade');
            $table->enum('type', ['in', 'out', 'adjustment', 'transfer']); // jenis pergerakan
            $table->integer('quantity'); // jumlah (positif untuk masuk, negatif untuk keluar)
            $table->integer('stock_before'); // stok sebelum transaksi
            $table->integer('stock_after'); // stok setelah transaksi
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
