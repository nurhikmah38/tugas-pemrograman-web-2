<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Subcategory;

class SubcategorySeeder extends Seeder
{
    public function run(): void
    {
        $dataSubkategori = [
            'Makanan' => [
                'Makanan Ringan',
                'Makanan Berat',
            ],
            'Minuman' => [
                'Minuman Dingin',
                'Minuman Hangat',
            ],
            'Pakaian' => [
                'Pakaian Pria',
                'Pakaian Wanita',
            ],
        ];

        foreach ($dataSubkategori as $namaKategori => $subkategoriList) {
            $category = Category::where('nama_kategori', $namaKategori)->first();

            if (!$category) {
                continue;
            }

            foreach ($subkategoriList as $index => $namaSubkategori) {
                Subcategory::create([
                    'category_id' => $category->id,
                    'nama_subkategori' => $namaSubkategori,
                    'kode_subkategori' => 'SUB-' . $category->id . '00' . ($index + 1),
                    'deskripsi' => 'Berbagai pilihan ' . strtolower($namaSubkategori) . ' untuk kebutuhan sehari-hari.',
                    'status' => 'Aktif',
                    'urutan' => $index + 1,
                    'keterangan' => 'Data subkategori ' . strtolower($namaSubkategori) . '.',
                ]);
            }
        }
    }
}
