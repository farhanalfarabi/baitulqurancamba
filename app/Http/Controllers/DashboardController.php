<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Pendaftaran;
use App\Models\Santri;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendaftar = Pendaftaran::count();
        $pendaftarMingguIni = Pendaftaran::where('created_at', '>=', now()->subDays(7))->count();
        $pendingReview = Pendaftaran::menunggu()->count();
        $santriAktif = Santri::aktif()->count();
        $totalGuru = Guru::count();

        $pendaftarTerbaru = Pendaftaran::orderBy('created_at', 'desc')->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalPendaftar',
            'pendaftarMingguIni',
            'pendingReview',
            'santriAktif',
            'totalGuru',
            'pendaftarTerbaru',
        ));
    }
}
