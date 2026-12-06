<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();

        return view('categories.index', [
            'title' => 'Data Kategori',
            'categories' => $categories
        ]);
    }

    public function create()
    {
        return view('categories.create', [
            'title' => 'Tambah Kategori'
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required',
            'kode_kategori' => 'required|unique:categories,kode_kategori',
            'deskripsi' => 'required',
            'status' => 'required',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'kode_kategori.required' => 'Kode kategori wajib diisi.',
            'kode_kategori.unique' => 'Kode kategori sudah digunakan.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        Category::create($validated);

        return redirect('/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('categories.edit', [
            'title' => 'Edit Kategori',
            'category' => $category
        ]);
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'nama_kategori' => 'required',
            'kode_kategori' => 'required|unique:categories,kode_kategori,' . $id,
            'deskripsi' => 'required',
            'status' => 'required',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'kode_kategori.required' => 'Kode kategori wajib diisi.',
            'kode_kategori.unique' => 'Kode kategori sudah digunakan.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        $category->update($validated);

        return redirect('/categories')->with('success', 'Kategori berhasil diperbarui.');
    }
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return redirect('/categories')->with('success', 'Kategori berhasil dihapus.');
    }
    public function show($id)
    {
        $category = Category::findOrFail($id);

        return view('categories.show', [
            'title' => 'Detail Kategori',
            'category' => $category
        ]);
    }
}
