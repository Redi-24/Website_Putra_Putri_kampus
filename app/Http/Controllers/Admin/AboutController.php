<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $about=About::first();

        return view('admin.about.index', compact('about'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $about = About::first();

        return view('admin.about.edit', [
            'about'=> $about
        ]);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
    $about = About::first() ?? new About();

    if ($request->hasFile('video')) {

        // Hapus video lama jika ada
        if ($about->video) {
            Storage::disk('public')->delete($about->video);
        }

        // Upload video baru
        $about->video = $request->file('video')->store('about', 'public');
    }

    if ($request->filled('vision')) {
            $about->vision = $request->vision;
        }

    if ($request->filled('mission')) {
            $about->mission = $request->mission;
        }

    if ($request->filled('title')) {
            $about->title = $request->title;
        }
    
    if ($request->filled('description')) {
            $about->description = $request->description;
        }

    if ($request->filled('banner')) {
            $about->banner = $request->banner;
        }
    
    

    $about->save();

    return redirect()->route('admin.about.index')
        ->with('success', 'Berhasil disimpan');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
