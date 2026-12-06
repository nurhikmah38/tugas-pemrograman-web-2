<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubcategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'nama_subkategori' => fake()->randomElement([
                'Makanan Ringan',
                'Makanan Berat',
                'Minuman Dingin',
                'Minuman Hangat',
                'Pakaian Pria',
                'Pakaian Wanita',
            ]),
            'kode_subkategori' => 'SUB-' . fake()->unique()->numerify('#####'),
            'deskripsi' => fake()->sentence(),
            'status' => 'Aktif',
            'urutan' => fake()->numberBetween(1, 10),
            'keterangan' => fake()->sentence(),
        ];
    }
}
