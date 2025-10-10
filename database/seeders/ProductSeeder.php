<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Stock;
use App\Models\User;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::all();
        $rukos = User::where('role', 'ruko')->get();

        $products = [
            // Makanan & Minuman
            ['name' => 'Jack Daniels', 'category' => 'Premium','description' => 'Minuman beralkohol premium 700 ml 43%','stock' => 10, 'price' => 800000, 'cost' => 780000, 'unit' => 'Btl'],
            ['name' => 'Magnolia', 'category' => 'Premium','description' => 'Minuman beralkohol premium 750ml 40%','stock' => 10, 'price' => 400000, 'cost' => 380000, 'unit' => 'Btl'],
            ['name' => 'Bintang Beer', 'category' => 'Beer','description' => '620ml 4,7%','stock' => 10, 'price' => 55000, 'cost' => 50000, 'unit' => 'Btl'],
            ['name' => 'Bintang Anggur Merah', 'category' => 'Beer','description' => '620ml 4,9%','stock' => 10, 'price' => 60000, 'cost' => 50000, 'unit' => 'pcs'],
           
        ];

        foreach ($products as $index => $productData) {
            $category = $categories->where('name', $productData['category'])->first();
            
            $product = Product::create([
                'code' => 'PRD' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'name' => $productData['name'],
                'barcode' => '899' . str_pad($index + 1, 10, '0', STR_PAD_LEFT),
                'category_id' => $category->id,
                'description' => $productData['description'],
                'price' => $productData['price'],
                'cost_price' => $productData['cost'],
                'unit' => $productData['unit'],
                'min_stock' => $productData['stock'],
                'is_active' => true,
            ]);

            // Create stock for each ruko
            foreach ($rukos as $ruko) {
                Stock::create([
                    'product_id' => $product->id,
                    'ruko_id' => $ruko->id,
                    'quantity' => rand(0, 100), // Random stock 0-100
                ]);
            }
        }
    }
}
