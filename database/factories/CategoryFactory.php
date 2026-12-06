<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama_kategori' => fake()->randomElement([
                'Makanan',
                'Minuman',
                'Pakaian',
                'Elektronik',
                'Aksesoris',
            ]),
            'kode_kategori' => 'CAT-' . fake()->unique()->numerify('#####'),
            'deskripsi' => fake()->sentence(),
            'status' => 'Aktif',
        ];
    }
}
