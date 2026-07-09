<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGaleriRequest;
use App\Models\Galeri;
use Illuminate\Support\Facades\Storage;

class GaleriController extends Controller
{
    public function store(StoreGaleriRequest $request)
    {
        foreach ($request->file('foto') as $file) {
            $filename = time().'_'.$file->getClientOriginalName();

            Galeri::create([
                'foto' => $file->storeAs('galeri', $filename, 'public'),
            ]);
        }

        return redirect()->back()->with('success', 'Foto berhasil diupload');
    }

    public function destroy(Galeri $galeri)
    {
        if (Storage::disk('public')->exists($galeri->foto)) {
            Storage::disk('public')->delete($galeri->foto);
        }

        $galeri->delete();

        return redirect()->back()->with('success', 'Foto berhasil dihapus');
    }
}
