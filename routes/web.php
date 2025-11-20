<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return view('landingPage');
});
Route::get('/admin', function () {
    return view('admin/dashboard');
});

 Route::resource('buku', BukuController::class);
 Route::resource('categories', CategoryController::class);

 

