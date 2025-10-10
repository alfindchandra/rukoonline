<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $categories = [
            ['name' => 'Premium', 'description' => 'Minuman beralkohol premium umumnya memiliki proses produksi yang halus, bahan-bahan berkualitas, dan keahlian khusus. Minuman premium juga memiliki ciri khas aroma, rasa, kemurnian, dan kejernihan.'],
            ['name' => 'Beer', 'description' => 'Bir adalah minuman beralkohol yang dibuat melelui proses fermentasi bahan berpati, seperti gandum, jagung, atau beras, dengan menggunakan ragi dan hop. Proses ini menghasikan akohol dalam kadar yang bervariasi, tergantung pada jenis bir.'],
            ['name' => 'Soju', 'description' => 'Soju adalah minuman beralkohol khas Korea yang terbuat dari beras, ubi jalar, gandum, jelai, atau tapioka. Soju memiliki warna bening dan kadar alkohol yang bervariasi.'],
            ['name' => 'Anggur', 'description' => 'Minuman anggur, atau wine, adalah minuman beralkohol yang dihasilkan dari fermentasi buah anggur.'],
            ['name' => 'Vodka', 'description' => 'Vodka adalah minuman beralkohol yang bening dan tidak berwarna, biasanya disuling dari bahan nabati kaya pati seperti gandum. Kadar alkohol dalam vodka umumnya berkisaran antara 35 hingga 60%.'],
            ['name' => 'Rum', 'description' => 'Rum adalah minuman beralkohol yang berasal dari tebu yang telah memikat para peminumnya selama berabad-abad. Rum didistilasi dari jus tebu yang difermentasi atau molase, dan disimpan dalam tong kayu untuk mengembangkan citra rasanya yang kaya.'],
            ['name' => 'Whiskey', 'description' => 'Whisky adalah minuman beralkohol yang terbuat dari biji-bijian yang difermentasi dan disuling, kemudian disimpan dalam tong kayu, biasanya kayu ek, untuk memberikan rasa dan warna khas.  '],
            ['name' => 'Vibe', 'description' => 'Vibe adalah minuman beralkohol yang diproduksi oleh PT Khrisma Serasi Jaya. Minuman ini memiliki beberapa varian rasa, seperti back tea, exotic lychee, triple sec, coconut, rum, vodka premium, whisky, tequila, dry gin, sambuca, apricot, dan peach.'],
            ['name' => 'P.Bundling', 'description' => 'package gabungan'],
            ['name' => 'Food', 'description' => 'Aneka menu makanan dan cemilan'],
        ];
        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
                'is_active' => true,
            ]);
        }
    }
}
