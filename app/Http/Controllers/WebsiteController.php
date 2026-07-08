<?php

namespace App\Http\Controllers;

use App\Models\Pengumuman;

class WebsiteController extends Controller
{
    public function index()
    {
        $pengumuman = Pengumuman::orderBy('created_at', 'desc')->get();

        return view('admin.website.index', compact('pengumuman'));
    }
}
