<?php

use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/about', function () {
    return view('pages.about', [
        'nama'  => 'Sofiyah Nazifa Mayhendrison',
        'kelas' => '48-05',
        'nim'   => '707082400054',
    ]);
});

Route::view('/contact', 'pages.contact');

// Route untuk Product Controller
Route::get('/product', [ProductController::class, 'index']);
Route::get('/product/addProduct', [ProductController::class, 'addProduct']);
Route::post('/product', [ProductController::class, 'store']);

// Route untuk Soal 1 Latihan Mandiri (Mahasiswa Controller)
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);
=======

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return 'Selamat Pagi Dunia, 707082400054';
});
>>>>>>> de82fa6c9be7dfa52c4a0b2835cbbc01ed8a268b
