<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class GaleriCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();

        return view('admin.galeri.category.category', compact('categories'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.galeri.category.category', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Category::create([
            'name' => $request->name
        ]);

        return redirect()
            ->route('admin.galeri.category.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);

        return view('admin.galeri.category.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required'
        ]);

        $category->update([
            'name' => $request->name
        ]);

        return redirect()
            ->route('admin.galeri.category.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $category = Category::findOrFail($id);

        $category->delete();

        return redirect()
            ->route('admin.galeri.category.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}