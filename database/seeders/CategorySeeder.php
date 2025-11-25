<?php

namespace Database\Seeders;

use App\Models\Category;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $parentCategories = Category::factory()->count(10)->create();

        Category::factory()
            ->count(20)
            ->create([
                'parent_id' => function () use ($parentCategories) {
                    return $parentCategories->random()->id;
            },
        ]);
    }
}
