<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;


Route::get('/login', function () {
    return view('Login');
})->middleware('userAuth');


Route::post('/login', [UserController::class, 'login']);


Route::get('/', [BookController::class, 'index']);


Route::get('/detail/{id}', [BookController::class, 'detail']);

Route::get('/search', [BookController::class, 'search'])->name('search');

Route::post('/add_to_cart', [BookController::class, 'addToCart'])->name('addToCart');



Route::get('/logout', [UserController::class, 'logout']); 

Route::get('/logout', function () {
    session()->forget('user');
    return redirect('/login');
});
