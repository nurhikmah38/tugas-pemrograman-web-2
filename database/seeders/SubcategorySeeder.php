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
                'Makanan Ringan' => 'Cocok dinikmati sebagai camilan saat bersantai.',
                'Makanan Berat' => 'Pilihan makanan untuk memenuhi kebutuhan makan sehari-hari.',
            ],
            'Minuman' => [
                'Minuman Dingin' => 'Pilihan minuman segar untuk menemani aktivitas.',
                'Minuman Hangat' => 'Pilihan minuman hangat untuk menemani waktu santai.',
            ],
            'Pakaian' => [
                'Pakaian Pria' => 'Beragam model pakaian untuk kebutuhan pria.',
                'Pakaian Wanita' => 'Beragam model pakaian untuk kebutuhan wanita.',
            ],
            'Elektronik' => [
                'Peralatan Rumah Tangga' => 'Membantu mempermudah pekerjaan rumah tangga.',
                'Perangkat Elektronik' => 'Perangkat elektronik untuk menunjang aktivitas sehari-hari.',
                'Aksesoris Elektronik' => 'Pelengkap untuk berbagai perangkat elektronik.',
            ],
            'Aksesoris' => [
                'Aksesoris Pria' => 'Pelengkap penampilan dan kebutuhan pria.',
                'Aksesoris Wanita' => 'Pelengkap penampilan dan kebutuhan wanita.',
            ],
        ];

        foreach ($dataSubkategori as $namaKategori => $subkategoriList) {
            $category = Category::where('nama_kategori', $namaKategori)->first();

            if (!$category) {
                continue;
            }

            $index = 0;

            foreach ($subkategoriList as $namaSubkategori => $keterangan) {
                $index++;

                Subcategory::firstOrCreate(
                    [
                        'kode_subkategori' => 'SUB-' . $category->id . '-' . $index,
                    ],
                    [
                        'category_id' => $category->id,
                        'nama_subkategori' => $namaSubkategori,
                        'deskripsi' => 'Berbagai pilihan ' . strtolower($namaSubkategori) . ' untuk kebutuhan sehari-hari.',
                        'status' => 'Aktif',
                        'urutan' => $index,
                        'keterangan' => $keterangan,
                    ]
                );
            }
        }
    }
}
