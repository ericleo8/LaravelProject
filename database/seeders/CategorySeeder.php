<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::truncate();
        $names = ['Elektronik', 'Fashion', 'Makanan', 'Minuman', 'Olahraga'];
        foreach ($names as $name) {
            Category::create(['name' => $name]);
        }
    }
}
