<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Galeri;
use App\Models\Programkerja;
use Illuminate\Http\Request;

class ProgramKerjaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $programkerja = Programkerja::with('category.galeris')->get();

        $categories = Category::all();

        $query = Galeri::with('category');

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $galeris = $query->get();


        return view('admin.proker.index', compact('programkerja','galeris','categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $category = Category::all();

        return view('admin.proker.create', compact('category'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required',
            'description'=>'required',
            'category_id'=>'required'
        ]);

        Programkerja::create([
            'title'=> $request->title,
            'description'=>$request->description,
            'category_id' => $request->category_id
        ]);

        return redirect()->route('admin.proker.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        $proker = Programkerja::findOrFail($id);

        return view('admin.proker.show', compact('proker'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $proker = Programkerja::findOrFail($id);

        return view('admin.proker.edit', compact('proker'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $proker = Programkerja::findOrFail($id);

        $data = $request->validate([
        'title' => 'required',
        'description' => 'required'
        ]);

        $proker->update($data);

        return redirect()->route('admin.proker.index')
            ->with('success', 'Program Kerja berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $proker = Programkerja::findOrFail($id);

        $proker->delete();

        return redirect()->route('admin.proker.index')
        ->with('success', 'Program kerja berhasil dihapus.');
    }
}
