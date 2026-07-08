<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePengumumanRequest;
use App\Models\Pengumuman;

class PengumumanController extends Controller
{
    public function store(StorePengumumanRequest $request)
    {
        Pengumuman::create([
            'isi' => $request->validated('isi'),
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->back()->with('success', 'Pengumuman berhasil ditambahkan');
    }

    public function destroy(Pengumuman $pengumuman)
    {
        $pengumuman->delete();

        return redirect()->back()->with('success', 'Pengumuman berhasil dihapus');
    }

    public function toggleAktif(Pengumuman $pengumuman)
    {
        $pengumuman->update(['aktif' => ! $pengumuman->aktif]);

        return redirect()->back()->with('success', 'Status pengumuman berhasil diubah');
    }
}
