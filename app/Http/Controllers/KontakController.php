<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKontakRequest;
use App\Models\Kontak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class KontakController extends Controller
{
    public function store(StoreKontakRequest $request)
    {
        try {
            $data = $request->validated();
            $data['status'] = 'baru';

            Kontak::create($data);

            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil dikirim! Kami akan segera menghubungi Anda.',
            ]);
        } catch (\Exception $e) {
            Log::error('Gagal menyimpan pesan kontak: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan, silakan coba lagi.',
            ], 500);
        }
    }

    public function index(Request $request)
    {
        $query = Kontak::query()->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('nama_wali', 'like', '%'.$request->search.'%');
        }

        $kontak = $query->paginate(10);

        return view('admin.kontak.index', compact('kontak'));
    }

    public function show(Kontak $kontak)
    {
        if ($kontak->status === 'baru') {
            $kontak->update(['status' => 'dibaca']);
        }

        return view('admin.kontak.show', compact('kontak'));
    }

    public function markDitindaklanjuti(Kontak $kontak)
    {
        $kontak->update(['status' => 'ditindaklanjuti']);

        return redirect()->back()->with('success', 'Pesan ditandai sudah ditindaklanjuti');
    }

    public function markBaru(Kontak $kontak)
    {
        $kontak->update(['status' => 'baru']);

        return redirect()->back()->with('success', 'Status berhasil dikembalikan ke baru');
    }
}
