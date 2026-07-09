<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\TestimoniController;
use App\Http\Controllers\WebsiteController;
use App\Models\Galeri;
use App\Models\Testimoni;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $testimoni = Testimoni::aktif()->orderBy('created_at', 'desc')->get();

    return view('welcome', compact('testimoni'));
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/academics', function () {
    return view('academics');
});

Route::get('/admissions', function () {
    return view('admissions');
});

Route::get('/student-life', function () {
    return view('student-life');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::post('/contact', [KontakController::class, 'store'])->name('kontak.store');

Route::get('/gallery', function () {
    $galeriByTahun = Galeri::orderBy('created_at', 'desc')
        ->get()
        ->groupBy(fn ($item) => $item->created_at->format('Y'))
        ->sortKeysDesc();

    return view('gallery', compact('galeriByTahun'));
});

Route::get('/daftar', function () {
    return view('daftar');
});

Route::post('/daftar', [PendaftaranController::class, 'store'])->name('pendaftaran.store');

Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function () {
    return redirect('/admin/dashboard');
})->name('admin.login.post');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Pendaftaran routes
    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'show'])->name('pendaftaran.show');
    Route::post('/pendaftaran/{pendaftaran}/approve', [PendaftaranController::class, 'approve'])->name('pendaftaran.approve');
    Route::post('/pendaftaran/{pendaftaran}/reject', [PendaftaranController::class, 'reject'])->name('pendaftaran.reject');
    Route::post('/pendaftaran/{pendaftaran}/pending', [PendaftaranController::class, 'pending'])->name('pendaftaran.pending');

    // Santri routes
    Route::resource('santri', SantriController::class);
    Route::post('/santri/from-pendaftaran/{pendaftaran}', [SantriController::class, 'createFromPendaftaran'])->name('santri.from-pendaftaran');

    // Kontak routes
    Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
    Route::get('/kontak/{kontak}', [KontakController::class, 'show'])->name('kontak.show');
    Route::post('/kontak/{kontak}/ditindaklanjuti', [KontakController::class, 'markDitindaklanjuti'])->name('kontak.ditindaklanjuti');
    Route::post('/kontak/{kontak}/baru', [KontakController::class, 'markBaru'])->name('kontak.baru');

    // Guru routes
    Route::resource('guru', GuruController::class)->except(['show']);

    Route::get('/website', [WebsiteController::class, 'index'])->name('website.index');

    // Pengumuman routes
    Route::post('/pengumuman', [PengumumanController::class, 'store'])->name('pengumuman.store');
    Route::delete('/pengumuman/{pengumuman}', [PengumumanController::class, 'destroy'])->name('pengumuman.destroy');
    Route::post('/pengumuman/{pengumuman}/toggle', [PengumumanController::class, 'toggleAktif'])->name('pengumuman.toggle');

    // Galeri routes
    Route::post('/galeri', [GaleriController::class, 'store'])->name('galeri.store');
    Route::delete('/galeri/{galeri}', [GaleriController::class, 'destroy'])->name('galeri.destroy');

    // Testimoni routes
    Route::post('/testimoni', [TestimoniController::class, 'store'])->name('testimoni.store');
    Route::delete('/testimoni/{testimoni}', [TestimoniController::class, 'destroy'])->name('testimoni.destroy');
    Route::post('/testimoni/{testimoni}/toggle', [TestimoniController::class, 'toggleAktif'])->name('testimoni.toggle');
});
