<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;

// use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index()
    {
        $jumlahberita = Berita::count();

         $berita_baru = Berita::where('status','publish')
            ->latest()
            ->first();        

        $jumlah_publish = Berita::where('status', 'publish')->count();

        $berita_draft = Berita::where('status', 'draft')->count();


        return view('admin.Dashboard', compact(
            'jumlahberita',
            'jumlah_publish',
            'berita_draft',
            'berita_baru'
        ));
    }
}
