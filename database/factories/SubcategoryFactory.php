<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubcategoryFactory extends Factory
{
    public function definition(): array
    {
        $dataSubkategori = [
            'Makanan Ringan' => [
                'kategori' => 'Makanan',
                'deskripsi' => 'Berbagai pilihan makanan ringan untuk camilan sehari-hari.',
                'keterangan' => 'Cocok dinikmati saat bersantai.',
            ],
            'Makanan Berat' => [
                'kategori' => 'Makanan',
                'deskripsi' => 'Berbagai pilihan makanan berat untuk kebutuhan sehari-hari.',
                'keterangan' => 'Tersedia dalam berbagai pilihan menu.',
            ],
            'Minuman Dingin' => [
                'kategori' => 'Minuman',
                'deskripsi' => 'Berbagai pilihan minuman segar yang disajikan dingin.',
                'keterangan' => 'Cocok dinikmati saat cuaca panas.',
            ],
            'Minuman Hangat' => [
                'kategori' => 'Minuman',
                'deskripsi' => 'Berbagai pilihan minuman hangat untuk menemani aktivitas.',
                'keterangan' => 'Cocok dinikmati saat bersantai.',
            ],
            'Pakaian Pria' => [
                'kategori' => 'Pakaian',
                'deskripsi' => 'Berbagai pilihan pakaian untuk pria.',
                'keterangan' => 'Tersedia dalam berbagai ukuran.',
            ],
            'Pakaian Wanita' => [
                'kategori' => 'Pakaian',
                'deskripsi' => 'Berbagai pilihan pakaian untuk wanita.',
                'keterangan' => 'Tersedia dalam berbagai model.',
            ],
        ];

        $namaSubkategori = fake()->randomElement(array_keys($dataSubkategori));
        $data = $dataSubkategori[$namaSubkategori];

        $category = Category::firstOrCreate(
            ['nama_kategori' => $data['kategori']],
            [
                'kode_kategori' => 'CAT-' . fake()->unique()->numerify('#####'),
                'deskripsi' => 'Kategori ' . $data['kategori'] . ' untuk berbagai kebutuhan.',
                'status' => 'Aktif',
            ]
        );

        return [
            'category_id' => $category->id,
            'nama_subkategori' => $namaSubkategori,
            'kode_subkategori' => 'SUB-' . fake()->unique()->numerify('#####'),
            'deskripsi' => $data['deskripsi'],
            'status' => 'Aktif',
            'urutan' => fake()->numberBetween(1, 10),
            'keterangan' => $data['keterangan'],
        ];
    }
}
