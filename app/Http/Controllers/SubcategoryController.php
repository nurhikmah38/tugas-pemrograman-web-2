<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;

class SubcategoryController extends Controller
{
    public function index()
    {
        $subcategories = Subcategory::with('category')->latest()->get();

        return view('subcategories.index', [
            'title' => 'Data Subkategori',
            'subcategories' => $subcategories
        ]);
    }

    public function create()
    {
        $categories = Category::selectRaw('MIN(id) as id, nama_kategori')
            ->whereIn('nama_kategori', [
                'Makanan',
                'Minuman',
                'Pakaian',
                'Aksesoris',
                'Elektronik',
            ])
            ->groupBy('nama_kategori')
            ->orderBy('nama_kategori')
            ->get();

        return view('subcategories.create', [
            'title' => 'Tambah Subkategori',
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'nama_subkategori' => 'required',
            'kode_subkategori' => 'required|unique:subcategories,kode_subkategori',
            'deskripsi' => 'required',
            'status' => 'required',
            'urutan' => 'required|integer|min:1',
            'keterangan' => 'required',
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'nama_subkategori.required' => 'Nama subkategori wajib diisi.',
            'kode_subkategori.required' => 'Kode subkategori wajib diisi.',
            'kode_subkategori.unique' => 'Kode subkategori sudah digunakan.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'urutan.required' => 'Urutan wajib diisi.',
            'urutan.integer' => 'Urutan harus berupa angka.',
            'urutan.min' => 'Urutan minimal 1.',
            'keterangan.required' => 'Keterangan wajib diisi.',
        ]);

        Subcategory::create($validated);

        return redirect('/subcategories')->with('success', 'Subkategori berhasil ditambahkan.');
    }
}
