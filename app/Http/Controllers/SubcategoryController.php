<?php

namespace App\Http\Controllers;

use App\Models\Subcategory;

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
}
