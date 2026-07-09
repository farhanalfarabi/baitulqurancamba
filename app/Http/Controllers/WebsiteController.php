<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use App\Models\Pengumuman;
use App\Models\Testimoni;

class WebsiteController extends Controller
{
    public function index()
    {
        $pengumuman = Pengumuman::orderBy('created_at', 'desc')->get();
        $galeri = Galeri::orderBy('created_at', 'desc')->get();
        $testimoni = Testimoni::orderBy('created_at', 'desc')->get();

        return view('admin.website.index', compact('pengumuman', 'galeri', 'testimoni'));
    }
}
