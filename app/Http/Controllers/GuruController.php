<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuruRequest;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = Guru::query()->orderBy('created_at', 'desc');

        if ($request->filled('jenis')) {
            $query->byJenis(ucfirst($request->jenis));
        }

        $guru = $query->paginate(15);

        return view('admin.guru.index', compact('guru'));
    }

    public function create()
    {
        return view('admin.guru.create');
    }

    public function store(StoreGuruRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('foto_guru')) {
            $file = $request->file('foto_guru');
            $filename = time().'_'.$file->getClientOriginalName();
            $data['foto_guru'] = $file->storeAs('guru', $filename, 'public');
        }

        Guru::create($data);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil ditambahkan');
    }

    public function edit(Guru $guru)
    {
        return view('admin.guru.edit', compact('guru'));
    }

    public function update(StoreGuruRequest $request, Guru $guru)
    {
        $data = $request->validated();

        if ($request->hasFile('foto_guru')) {
            if ($guru->foto_guru && Storage::disk('public')->exists($guru->foto_guru)) {
                Storage::disk('public')->delete($guru->foto_guru);
            }

            $file = $request->file('foto_guru');
            $filename = time().'_'.$file->getClientOriginalName();
            $data['foto_guru'] = $file->storeAs('guru', $filename, 'public');
        }

        $guru->update($data);

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil diperbarui');
    }

    public function destroy(Guru $guru)
    {
        if ($guru->foto_guru && Storage::disk('public')->exists($guru->foto_guru)) {
            Storage::disk('public')->delete($guru->foto_guru);
        }

        $guru->delete();

        return redirect()->route('admin.guru.index')->with('success', 'Data guru berhasil dihapus');
    }
}
