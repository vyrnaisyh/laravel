<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SapaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Veyrani Aisyah',
        'nim'   => '0123456789',
        'kelas' => 'TRM-00',
    ]);
});

Route::get('/latihan', function () {
    $matakuliah = ['Pemrograman Web', 'Basis Data', 'UI/UX'];

    return view('pages.latihan', [
        'matakuliah' => $matakuliah
    ]);
});

Route::post('/product', [ProductController::class, 'store']);
Route::get('/sapa', [SapaController::class, 'index']);
Route::view('/contact', 'pages.contact');
Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
Route::resource('/category', CategoryController::class);
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
Route::get('/product/{id}', [ProductController::class, 'show']);
Route::get('/product/{id}/edit', [ProductController::class, 'edit']);
Route::put('/product/{id}', [ProductController::class, 'update']);
Route::delete('/product/{id}', [ProductController::class, 'destroy']);