<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Product;

class ProductsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    // public function run()
    // {

    //     // kosongkan tabel
    //     Product::truncate();
    //     for ($i = 1; $i <= 50; $i++) {
    //         Product::create([
    //             'name' => 'Product ' . $i,
    //             'price' => rand(10000, 100000),
    //             'stock' => rand(10, 1000),
    //         ]);
    //     }
    // }


    // tambahan baru
    public function run()
    {
        \App\Models\Product::truncate();

        $categories = \App\Models\Category::all();
        $brands = \App\Models\Brand::all();

        foreach ($categories as $category) {
            for ($i = 1; $i <= 5; $i++) {
                \App\Models\Product::create([
                    'name' => "Product {$category->name} {$i}",
                    'price' => rand(10000, 50000),
                    'stock' => rand(10, 100),
                    'category_id' => $category->id,
                    'brand_id' => $brands->random()->id,
                ]);
            }
        }
    }
}



       // $now = now();
        // DB::table('products')->insert([
        //     'name' => 'Produk A',
        //     'price' => 100,
        //     'stock' => 50,
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);
        // DB::table('products')->insert([
        //     'name' => 'Produk B',
        //     'price' => 150,
        //     'stock' => 30,
        //     'created_at' => $now,
        //     'updated_at' => $now,
        // ]);
