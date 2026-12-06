<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Subcategory;

class SubcategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::all()->each(function ($category) {
            Subcategory::factory(2)->create([
                'category_id' => $category->id,
            ]);
        });
    }
}
