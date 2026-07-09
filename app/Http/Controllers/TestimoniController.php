<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTestimoniRequest;
use App\Models\Testimoni;

class TestimoniController extends Controller
{
    public function store(StoreTestimoniRequest $request)
    {
        Testimoni::create([
            'nama' => $request->validated('nama'),
            'peran' => $request->validated('peran'),
            'isi' => $request->validated('isi'),
            'jenis_kelamin' => $request->validated('jenis_kelamin'),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->back()->with('success', 'Testimoni berhasil ditambahkan');
    }

    public function destroy(Testimoni $testimoni)
    {
        $testimoni->delete();

        return redirect()->back()->with('success', 'Testimoni berhasil dihapus');
    }

    public function toggleAktif(Testimoni $testimoni)
    {
        $testimoni->update(['aktif' => ! $testimoni->aktif]);

        return redirect()->back()->with('success', 'Status testimoni berhasil diubah');
    }
}
