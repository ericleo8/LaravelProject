<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        Brand::truncate();
        $brands = ['Samsung', 'Nike', 'Indofood', 'Aqua', 'Adidas'];
        foreach ($brands as $brand) {
            Brand::create(['name' => $brand]);
        }
    }
}
