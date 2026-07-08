<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePendaftaranRequest;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    public function store(StorePendaftaranRequest $request)
    {
        try {
            DB::beginTransaction();

            $data = $request->validated();
            $data['no_pendaftaran'] = Pendaftaran::generateNoPendaftaran();
            $data['status'] = 'menunggu';
            $data['konfirmasi_bayar'] = $data['konfirmasi_bayar'] === 'sudah';
            $data['persetujuan'] = filter_var($data['persetujuan'], FILTER_VALIDATE_BOOLEAN);

            // Handle file uploads
            $fileFields = ['foto_kk', 'foto_transkrip', 'rekaman_maryam', 'foto_keluarga', 'bukti_transfer'];

            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $filename = time() . '_' . $field . '_' . $file->getClientOriginalName();
                    $data[$field] = $file->storeAs('pendaftaran', $filename, 'public');
                }
            }

            $pendaftaran = Pendaftaran::create($data);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pendaftaran berhasil disimpan',
                'no_pendaftaran' => $pendaftaran->no_pendaftaran,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function index(Request $request)
    {
        $query = Pendaftaran::query()->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('nama_lengkap', 'like', '%' . $request->search . '%');
        }

        $pendaftaran = $query->paginate(10);

        return view('admin.pendaftaran.index', compact('pendaftaran'));
    }

    public function show(Pendaftaran $pendaftaran)
    {
        return view('admin.pendaftaran.show', compact('pendaftaran'));
    }

    public function approve(Pendaftaran $pendaftaran)
    {
        $pendaftaran->update([
            'status' => 'diterima',
            'tanggal_verifikasi' => now(),
        ]);

        return redirect()->back()->with('success', 'Pendaftaran berhasil diterima');
    }

    public function reject(Request $request, Pendaftaran $pendaftaran)
    {
        $pendaftaran->update([
            'status' => 'ditolak',
            'catatan_admin' => $request->input('catatan'),
            'tanggal_verifikasi' => now(),
        ]);

        return redirect()->back()->with('success', 'Pendaftaran berhasil ditolak');
    }

    public function pending(Pendaftaran $pendaftaran)
    {
        $pendaftaran->update([
            'status' => 'menunggu',
            'tanggal_verifikasi' => null,
        ]);

        return redirect()->back()->with('success', 'Status berhasil dikembalikan ke menunggu');
    }
}
