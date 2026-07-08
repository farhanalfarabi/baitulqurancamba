<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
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

Route::get('/gallery', function () {
    return view('gallery');
});

Route::get('/daftar', function () {
    return view('daftar');
});

Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', function () {
    return redirect('/admin/dashboard');
})->name('admin.login.post');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');

    Route::get('/pendaftaran', fn() => view('admin.pendaftaran.index'))->name('pendaftaran.index');
    Route::get('/pendaftaran/{id}', fn($id) => view('admin.pendaftaran.show', ['id' => $id]))->name('pendaftaran.show');

    Route::get('/santri', fn() => view('admin.santri.index'))->name('santri.index');
    Route::get('/santri/create', fn() => view('admin.santri.create'))->name('santri.create');

    Route::get('/guru', fn() => view('admin.guru.index'))->name('guru.index');
    Route::get('/guru/create', fn() => view('admin.guru.create'))->name('guru.create');

    Route::get('/website', fn() => view('admin.website.index'))->name('website.index');
});
