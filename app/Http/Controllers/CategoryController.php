<?php

namespace App\Http\Controllers;

use App\Models\Category;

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
}
