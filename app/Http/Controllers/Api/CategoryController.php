<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() { return Category::all(); }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'kode_kategori' => 'required|string|max:10|unique:categories,kode_kategori',
        ]);
        return Category::create($data);
    }

    public function show(Category $category) { return $category; }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'nama_kategori' => 'sometimes|string|max:100',
            'deskripsi' => 'nullable|string',
            'kode_kategori' => 'sometimes|string|max:10|unique:categories,kode_kategori,' . $category->id,
        ]);
        $category->update($data);
        return $category;
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return response()->noContent();
    }
}
