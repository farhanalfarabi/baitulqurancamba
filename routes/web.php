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
    // TODO: implement authentication
})->name('admin.login.post');
