<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSantriRequest;
use App\Models\Pendaftaran;
use App\Models\Santri;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SantriController extends Controller
{
    public function index(Request $request)
    {
        $query = Santri::query()->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $santri = $query->paginate(15);

        return view('admin.santri.index', compact('santri'));
    }

    public function create()
    {
        return view('admin.santri.create');
    }

    public function show(Santri $santri)
    {
        return view('admin.santri.show', compact('santri'));
    }

    public function store(StoreSantriRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('foto_santri')) {
            $file = $request->file('foto_santri');
            $filename = time().'_'.$file->getClientOriginalName();
            $data['foto_santri'] = $file->storeAs('santri', $filename, 'public');
        }

        Santri::create($data);

        return redirect()->route('admin.santri.index')->with('success', 'Data santri berhasil ditambahkan');
    }

    public function edit(Santri $santri)
    {
        return view('admin.santri.edit', compact('santri'));
    }

    public function update(StoreSantriRequest $request, Santri $santri)
    {
        $data = $request->validated();

        if ($request->hasFile('foto_santri')) {
            if ($santri->foto_santri && Storage::disk('public')->exists($santri->foto_santri)) {
                Storage::disk('public')->delete($santri->foto_santri);
            }

            $file = $request->file('foto_santri');
            $filename = time().'_'.$file->getClientOriginalName();
            $data['foto_santri'] = $file->storeAs('santri', $filename, 'public');
        }

        $santri->update($data);

        return redirect()->route('admin.santri.index')->with('success', 'Data santri berhasil diperbarui');
    }

    public function destroy(Santri $santri)
    {
        if ($santri->foto_santri && Storage::disk('public')->exists($santri->foto_santri)) {
            Storage::disk('public')->delete($santri->foto_santri);
        }

        $santri->delete();

        return redirect()->route('admin.santri.index')->with('success', 'Data santri berhasil dihapus');
    }

    public function createFromPendaftaran(Request $request, Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->status !== 'diterima') {
            return redirect()->back()->with('error', 'Hanya pendaftaran dengan status "Diterima" yang dapat dijadikan santri');
        }

        if ($pendaftaran->santri) {
            return redirect()->back()->with('error', 'Pendaftaran ini sudah dijadikan data santri');
        }

        $validated = $request->validate([
            'jenjang' => 'required|in:SMP,SMA',
            'program' => 'required|in:Tahfizh Intensif,Regular,Tahsin,Takhassus',
            'tahun_masuk' => 'required|digits:4',
        ]);

        Santri::createFromPendaftaran($pendaftaran, $validated['jenjang'], $validated['program'], $validated['tahun_masuk']);

        return redirect()->route('admin.santri.index')->with('success', 'Data santri berhasil dibuat dari pendaftaran');
    }
}
