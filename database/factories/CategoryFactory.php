
<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory
{
    public function definition(): array
    {
        $kategori = fake()->randomElement([
            'Makanan',
            'Minuman',
            'Pakaian',
            'Elektronik',
            'Aksesoris',
        ]);

        $deskripsi = [
            'Makanan' => 'Berbagai pilihan makanan untuk kebutuhan sehari-hari.',
            'Minuman' => 'Beragam minuman segar untuk menemani aktivitas.',
            'Pakaian' => 'Berbagai jenis pakaian untuk pria dan wanita.',
            'Elektronik' => 'Produk elektronik untuk menunjang kebutuhan rumah tangga dan pekerjaan.',
            'Aksesoris' => 'Berbagai aksesoris untuk melengkapi penampilan.',
        ];

        return [
            'nama_kategori' => $kategori,
            'kode_kategori' => 'CAT-' . fake()->unique()->numerify('#####'),
            'deskripsi' => $deskripsi[$kategori],
            'status' => 'Aktif',
        ];
    }
}
