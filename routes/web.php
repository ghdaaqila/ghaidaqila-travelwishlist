<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReviewController;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::resource('destinations', App\Http\Controllers\DestinationController::class);

Route::resource('categories', App\Http\Controllers\CategoryController::class);

Route::resource('reviews', App\Http\Controllers\ReviewController::class);

// Route::get('/product',[App\Http\Controllers\productController::class,'index']); //read data, menampilkan data
// Route::get('/product/create',[App\Http\Controllers\productController::class,'create']);
// Route::post('/product',[App\Http\Controllers\productController::class,'store']);
// Route::get('/product/{id}',[App\Http\Controllers\productController::class,'show']);
// Route::get('/product/{id}/edit',[App\Http\Controllers\productController::class,'edit']);
// Route::put('/product/{id}',[App\Http\Controllers\productController::class,'update']);
// Route::delete('/product/{id}',[App\Http\Controllers\productController::class,'destroy']);

//Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
?>