<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendorIds = Vendor::pluck('id');
        $categoryIds = Category::pluck('id');

        Product::factory()
            ->count(500)
            ->create([
                'vendor_id' => fn() => $vendorIds->random(),
                'category_id' => fn() => $categoryIds->random(),
            ]);
    }
}
